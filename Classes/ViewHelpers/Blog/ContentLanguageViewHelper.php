<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Blog;

use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The language tag (BCP 47, as in hreflang) of the language a record's text
 * is in: the value for a `lang` attribute around that text.
 *
 * A blog author exists in one language (EXT:blog copies a post's relations
 * to every author translation, so the lab's seeds do not translate authors).
 * On a page in another language Extbase keeps the record as it is, so its
 * biography, job title and location are in the record's language. They must
 * say so (WCAG 3.1.2, language of parts) instead of passing as the page's
 * language:
 *
 *   <div lang="{di:blog.contentLanguage(record: author)}">{author.bio}</div>
 *
 * A record in the page's language (translated, or the page is in the record's
 * language) and a record for all languages (-1) give the page's own tag, so
 * the attribute is always correct. Only a rendering without a site (a
 * backend preview) gives ''.
 */
final class ContentLanguageViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('record', AbstractDomainObject::class, 'The Extbase record (e.g. a blog author)', true);
    }

    public function render(): string
    {
        $record = $this->arguments['record'] ?? null;
        if (!$record instanceof AbstractDomainObject) {
            return '';
        }
        $pageLanguage = $this->request()?->getAttribute('language');
        $site = $this->request()?->getAttribute('site');
        if (!$pageLanguage instanceof SiteLanguage || !$site instanceof Site) {
            return '';
        }

        return self::languageTag(
            $record->_getProperty(AbstractDomainObject::PROPERTY_LANGUAGE_UID),
            $pageLanguage,
            $site,
        );
    }

    /**
     * @internal public for the unit test
     */
    public static function languageTag(mixed $recordLanguageUid, SiteLanguage $pageLanguage, Site $site): string
    {
        $recordLanguageId = is_numeric($recordLanguageUid) ? (int)$recordLanguageUid : 0;
        if ($recordLanguageId < 0 || $recordLanguageId === $pageLanguage->getLanguageId()) {
            return $pageLanguage->getHreflang();
        }
        try {
            return $site->getLanguageById($recordLanguageId)->getHreflang();
        } catch (\InvalidArgumentException) {
            return $pageLanguage->getHreflang();
        }
    }
}
