<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Hooks;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use Webconsulting\Desiderio\Cache\BlogCacheTags;
use Webconsulting\Desiderio\Cache\JobFilterCacheTags;

/**
 * Snapshot both sides of a change. Reading MM rows immediately after the
 * record write misses relations that DataHandler still needs to remap.
 */
#[Autoconfigure(public: true, shared: false)]
final class ListCacheInvalidation
{
    /** @var array<string, array<int, true>> */
    private array $records = [];
    /** @var array<string, true> */
    private array $tags = [];

    public function __construct(
        private readonly CacheManager $caches,
        private readonly BlogCacheTags $blog,
        private readonly ConnectionPool $pool,
    ) {}

    /** @param array<string, mixed> $fields */
    public function processDatamap_preProcessFieldArray(array $fields, string $table, int|string $id, DataHandler $handler): void
    {
        if (is_numeric($id) && $this->supports($table)) {
            $this->collect($table, (int)$id);
        }
    }

    /** @param array<string, mixed> $fields */
    public function processDatamap_afterDatabaseOperations(string $status, string $table, int|string $id, array $fields, DataHandler $handler): void
    {
        if ($this->supports($table)) {
            $uid = is_numeric($id) ? (int)$id : (int)($handler->substNEWwithIDs[$id] ?? 0);
            if ($uid > 0) {
                $this->records[$table][$uid] = true;
            }
        }
    }

    public function processDatamap_afterAllOperations(DataHandler $handler): void
    {
        $this->flush();
    }

    public function processCmdmap_preProcess(string $command, string $table, int|string $id, mixed $value, DataHandler $handler): void
    {
        if (in_array($command, ['move', 'delete', 'undelete', 'version'], true) && $this->supports($table)) {
            $this->collect($table, (int)$id);
            $this->records[$table][(int)$id] = true;
        }
    }

    public function processCmdmap_afterFinish(DataHandler $handler): void
    {
        // Copies and localizations can receive remapped relations at the end of the command.
        foreach ($handler->copyMappingArray_merged as $table => $copies) {
            if ($this->supports($table)) {
                foreach ($copies as $uid) {
                    $this->records[$table][(int)$uid] = true;
                }
            }
        }
        $this->flush();
    }

    private function supports(string $table): bool
    {
        return match ($table) {
            'sys_category', JobFilterCacheTags::POSTING, JobFilterCacheTags::LOCATION => true,
            'pages', 'tx_blog_domain_model_author', 'tx_blog_domain_model_tag', 'tx_blog_domain_model_comment' => ExtensionManagementUtility::isLoaded('blog'),
            default => false,
        };
    }

    private function collect(string $table, int $uid): void
    {
        if ($table === 'tx_blog_domain_model_comment') {
            $this->tags['tx_blog_comment_' . $uid] = true;
            $comment = BackendUtility::getRecord($table, $uid, 'parentid', '', false);
            if (!empty($comment['parentid'])) {
                $this->tags['tx_blog_comments_post_' . (int)$comment['parentid']] = true;
            }
            return;
        }
        $parentField = in_array($table, ['tx_blog_domain_model_author', 'tx_blog_domain_model_tag'], true) ? 'l18n_parent' : 'l10n_parent';
        $fields = 'pid,' . $parentField . ($table === 'pages' ? ',doktype' : '');
        $row = BackendUtility::getRecord($table, $uid, $fields, '', false);
        if (!$row) {
            return;
        }
        $pid = (int)$row['pid'];
        $ids = array_unique(array_filter([$uid, (int)$row[$parentField]]));
        if ($table === JobFilterCacheTags::POSTING) {
            $this->scope(JobFilterCacheTags::FILTERS, $pid);
            return;
        }
        if ($table === JobFilterCacheTags::LOCATION) {
            // A location can be shared by postings in different folders.
            $query = $this->pool->getQueryBuilderForTable('tx_jobapplications_postings_locations_mm');
            $query->getRestrictions()->removeAll();
            $folders = $query->select('posting.pid')->distinct()
                ->from('tx_jobapplications_postings_locations_mm', 'mm')
                ->join('mm', JobFilterCacheTags::POSTING, 'posting', 'posting.uid = mm.uid_local')
                ->where($query->expr()->in('mm.uid_foreign', $ids))
                ->executeQuery()->fetchFirstColumn();
            foreach ($folders as $folder) {
                $this->scope(JobFilterCacheTags::FILTERS, (int)$folder);
            }
            return;
        }
        if ($table === 'pages') {
            if ((int)$row['doktype'] !== 137) {
                return;
            }
            $this->scope(BlogCacheTags::POSTS, $pid);
            foreach ($ids as $post) {
                $this->tags['tx_blog_post_' . $post] = true;
                foreach ($this->blog->post($post) as $tag) {
                    $this->tags[$tag] = true;
                }
            }
            return;
        }
        [$prefix, $scope, $recordTag] = match ($table) {
            'sys_category' => [BlogCacheTags::CATEGORY, BlogCacheTags::CATEGORIES, 'tx_blog_category_'],
            'tx_blog_domain_model_tag' => [BlogCacheTags::TAG, BlogCacheTags::TAGS, 'tx_blog_tag_'],
            'tx_blog_domain_model_author' => [BlogCacheTags::AUTHOR, BlogCacheTags::AUTHORS, 'tx_blog_author_'],
            default => throw new \LogicException('Unexpected list table ' . $table),
        };
        $this->scope($scope, $pid);
        if ($table === 'tx_blog_domain_model_tag') {
            $this->scope(BlogCacheTags::USAGE, $pid);
        }
        if ($table === 'tx_blog_domain_model_author') {
            // The author form can also change the relation from its reverse
            // side. Newly assigned post cards did not yet carry this author.
            $posts = $this->pool->getConnectionForTable('tx_blog_post_author_mm')->select(
                ['uid_local'],
                'tx_blog_post_author_mm',
                ['uid_foreign' => $uid],
            )->fetchFirstColumn();
            foreach ($posts as $post) {
                $this->tags['tx_blog_post_' . (int)$post] = true;
            }
        }
        foreach ($ids as $id) {
            $this->tags[$prefix . $id] = true;
            $this->tags[$recordTag . $id] = true;
            $this->tags[$table . '_' . $id] = true;
        }
    }

    private function scope(string $name, int $pid): void
    {
        $this->tags[$name] = true;
        $this->tags[$name . '_pid_' . $pid] = true;
    }

    private function flush(): void
    {
        foreach ($this->records as $table => $records) {
            foreach (array_keys($records) as $uid) {
                $this->collect($table, $uid);
            }
        }
        if ($this->tags !== []) {
            $this->caches->flushCachesInGroupByTags('pages', array_keys($this->tags));
        }
        if (isset($this->tags[JobFilterCacheTags::FILTERS]) && $this->caches->hasCache(JobFilterCacheTags::CACHE)) {
            $this->caches->getCache(JobFilterCacheTags::CACHE)->flushByTags(array_keys($this->tags));
        }
        $this->records = $this->tags = [];
    }
}
