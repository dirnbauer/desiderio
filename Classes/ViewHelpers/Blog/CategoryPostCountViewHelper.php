<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Blog;

use Doctrine\DBAL\ParameterType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\Cache\BlogCacheTags;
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
 *   <di:blog.categoryPostCount category="{category.uid}" />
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
    }

    public function render(): int
    {
        $categoryUid = $this->intArgument('category', 0);
        if ($categoryUid <= 0) {
            return 0;
        }
        // This count spans all folders and also changes on translation or removal.
        $this->addPageCacheTags(BlogCacheTags::CATEGORY . $categoryUid, 'sys_category_' . $categoryUid);
        $language = $this->request()?->getAttribute('language');
        $languageId = $language instanceof SiteLanguage ? $language->getLanguageId() : 0;

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->setRestrictions(new FrontendRestrictionContainer());
        $queryBuilder
            ->count('p.uid')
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
            // Only posts that exist in this language.
            $translation = $this->connectionPool->getQueryBuilderForTable('pages');
            $translation->setRestrictions(new FrontendRestrictionContainer());
            $translation
                ->select('t.l10n_parent')
                ->from('pages', 't')
                ->where(
                    $translation->expr()->eq('t.sys_language_uid', $queryBuilder->createNamedParameter($languageId, ParameterType::INTEGER)),
                );
            $queryBuilder->andWhere($queryBuilder->expr()->in('p.uid', $translation->getSQL()));
        }

        return (int)$queryBuilder->executeQuery()->fetchOne();
    }
}
