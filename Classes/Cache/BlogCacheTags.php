<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Cache;

use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * Match the list tags from TYPO3GmbH/blog#386. A post may leave a list
 * without ever having appeared on its cached first page.
 */
final readonly class BlogCacheTags
{
    public const string CATEGORY = 'tx_blog_category_posts_';
    public const string TAG = 'tx_blog_tag_posts_';
    public const string AUTHOR = 'tx_blog_author_posts_';
    public const string POSTS = 'tx_blog_posts';
    public const string CATEGORIES = 'tx_blog_categories';
    public const string AUTHORS = 'tx_blog_authors';
    public const string TAGS = 'tx_blog_tags';
    public const string USAGE = 'tx_blog_tag_usage';

    public function __construct(private ConnectionPool $pool) {}

    /** @return list<string> */
    public function categories(string $table, int $uid): array
    {
        $ids = $this->pool->getConnectionForTable('sys_category_record_mm')->select(
            ['uid_local'],
            'sys_category_record_mm',
            ['uid_foreign' => $uid, 'tablenames' => $table, 'fieldname' => 'categories'],
        )->fetchFirstColumn();

        return array_map(static fn(mixed $id): string => self::CATEGORY . (int)$id, $ids);
    }

    /** @return list<string> */
    public function post(int $uid, bool $relatedOnly = false): array
    {
        $tags = $this->categories('pages', $uid);
        $query = $this->pool->getQueryBuilderForTable('tx_blog_tag_pages_mm');
        $query->getRestrictions()->removeAll();
        $rows = $query->select('mm.uid_foreign', 't.pid')
            ->from('tx_blog_tag_pages_mm', 'mm')
            ->leftJoin('mm', 'tx_blog_domain_model_tag', 't', 't.uid = mm.uid_foreign')
            ->where($query->expr()->eq('mm.uid_local', $query->createNamedParameter($uid)))
            ->executeQuery();
        while ($row = $rows->fetchAssociative()) {
            $tags[] = self::TAG . (int)$row['uid_foreign'];
            if (!$relatedOnly) {
                // A previously unlisted tag can enter the top N. The widget
                // filters by the tag's storage folder, not the post's.
                $tags[] = self::USAGE;
                $tags[] = self::USAGE . '_pid_' . (int)$row['pid'];
            }
        }
        if (!$relatedOnly) {
            $authors = $this->pool->getConnectionForTable('tx_blog_post_author_mm')->select(
                ['uid_foreign'],
                'tx_blog_post_author_mm',
                ['uid_local' => $uid],
            )->fetchFirstColumn();
            foreach ($authors as $author) {
                $tags[] = self::AUTHOR . (int)$author;
            }
        }

        return $tags;
    }
}
