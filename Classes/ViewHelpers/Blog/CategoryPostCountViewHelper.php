<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Blog;

use Doctrine\DBAL\ParameterType;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * Number of blog posts (EXT:blog doktype 137) in a category, in the language
 * of the request.
 *
 * The category widget counted {category.posts}: Extbase follows that
 * relation from the translated category record, which has no relations of
 * its own (they belong to the default-language category), so the Chinese
 * blog listed "Blog 0" beside 23 posts (found by a crawl of the showcase on 2026-12-05). Here the
 * relation of the default-language category counts, and a post counts in
 * the language of the page when it has a translation there.
 *
 *   <di:blog.categoryPostCount category="{category.uid}" storagePid="{settings.storagePid}" />
 */
final class CategoryPostCountViewHelper extends AbstractRequestAwareViewHelper
{
    private const int DOKTYPE_BLOG_POST = 137;

    public function __construct(
        private readonly ConnectionPool $connectionPool,
    ) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('category', 'int', 'uid of the category (default language)', true);
        $this->registerArgument('storagePid', 'string', 'Comma-separated blog post folders. Empty or zero counts all folders.', false, '');
    }

    public function render(): int
    {
        $categoryUid = $this->intArgument('category', 0);
        if ($categoryUid <= 0) {
            return 0;
        }
        $language = $this->request()?->getAttribute('language');
        $languageId = $language instanceof SiteLanguage ? $language->getLanguageId() : 0;

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->setRestrictions(new FrontendRestrictionContainer());
        $queryBuilder
            ->select('p.uid')
            ->from('pages', 'p')
            ->join('p', 'sys_category_record_mm', 'mm', (string)$queryBuilder->expr()->and(
                $queryBuilder->expr()->eq('mm.uid_foreign', $queryBuilder->quoteIdentifier('p.uid')),
                $queryBuilder->expr()->eq('mm.tablenames', $queryBuilder->createNamedParameter('pages')),
                $queryBuilder->expr()->eq('mm.fieldname', $queryBuilder->createNamedParameter('categories')),
            ))
            ->where(
                $queryBuilder->expr()->eq('mm.uid_local', $queryBuilder->createNamedParameter($categoryUid, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('p.doktype', $queryBuilder->createNamedParameter(self::DOKTYPE_BLOG_POST, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('p.sys_language_uid', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
            );
        if ($languageId > 0) {
            $queryBuilder->addSelect('t.uid AS translation_uid')
                ->join('p', 'pages', 't', (string)$queryBuilder->expr()->and(
                    $queryBuilder->expr()->eq('t.l10n_parent', $queryBuilder->quoteIdentifier('p.uid')),
                    $queryBuilder->expr()->eq('t.sys_language_uid', $queryBuilder->createNamedParameter($languageId, ParameterType::INTEGER)),
                ));
        }

        $folders = array_filter(
            GeneralUtility::intExplode(',', $this->stringArgument('storagePid'), true),
            static fn(int $pid): bool => $pid > 0,
        );
        $categoryTag = 'sys_category_' . $categoryUid;
        if ($folders === []) {
            // Callers without a storage folder still count across the entire page tree.
            $this->addPageCacheTags($categoryTag, 'pages');
            return (int)$queryBuilder->selectLiteral('COUNT(DISTINCT ' . $queryBuilder->quoteIdentifier('p.uid') . ')')
                ->executeQuery()->fetchOne();
        }

        // Even a count of zero depends on the folder where the first post can appear.
        $tags = [$categoryTag];
        foreach ($folders as $pid) {
            $tags[] = 'pageId_' . $pid;
        }
        $queryBuilder->andWhere($queryBuilder->expr()->in(
            'p.pid',
            $queryBuilder->createNamedParameter(array_values($folders), Connection::PARAM_INT_ARRAY),
        ));

        // A deleted or moved page can no longer be found under its former parent.
        // Track the actual records, including the translation, in the same query.
        $posts = [];
        foreach ($queryBuilder->executeQuery()->iterateAssociative() as $row) {
            $uid = (int)$row['uid'];
            $posts[$uid] = true;
            $tags[] = 'pages_' . $uid;
            if (isset($row['translation_uid'])) {
                $tags[] = 'pages_' . (int)$row['translation_uid'];
            }
        }
        $this->addPageCacheTags(...$tags);
        return count($posts);
    }
}
