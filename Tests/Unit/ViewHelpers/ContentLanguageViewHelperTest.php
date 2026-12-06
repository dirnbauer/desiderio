<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Site\Entity\Site;
use Webconsulting\Desiderio\ViewHelpers\Blog\ContentLanguageViewHelper;

/**
 * A blog author exists in one language. On a page in another language its
 * biography must carry the record's language (lang attribute), never pass as
 * the page's language (found by a crawl of the showcase on 2026-12-05: German biographies on the English
 * and Chinese pages of Blog classico).
 */
final class ContentLanguageViewHelperTest extends TestCase
{
    private function site(): Site
    {
        return new Site('blog', 15, [
            'base' => 'https://example.org/blog/',
            'languages' => [
                ['languageId' => 0, 'title' => 'German', 'base' => '/', 'locale' => 'de_DE.UTF-8', 'hreflang' => 'de-DE'],
                ['languageId' => 1, 'title' => 'English', 'base' => '/en/', 'locale' => 'en_US.UTF-8', 'hreflang' => 'en-US'],
                ['languageId' => 2, 'title' => 'Chinese', 'base' => '/zh/', 'locale' => 'zh_CN.UTF-8', 'hreflang' => 'zh-CN'],
            ],
        ]);
    }

    public function testAGermanRecordOnAnEnglishPageIsMarkedGerman(): void
    {
        $site = $this->site();

        self::assertSame('de-DE', ContentLanguageViewHelper::languageTag(0, $site->getLanguageById(1), $site));
        self::assertSame('de-DE', ContentLanguageViewHelper::languageTag(0, $site->getLanguageById(2), $site));
    }

    public function testARecordInThePageLanguageGetsThePageLanguage(): void
    {
        $site = $this->site();

        self::assertSame('de-DE', ContentLanguageViewHelper::languageTag(0, $site->getLanguageById(0), $site));
        self::assertSame('en-US', ContentLanguageViewHelper::languageTag(1, $site->getLanguageById(1), $site));
    }

    public function testARecordForAllLanguagesOrOfAnUnknownLanguageGetsThePageLanguage(): void
    {
        $site = $this->site();

        self::assertSame('zh-CN', ContentLanguageViewHelper::languageTag(-1, $site->getLanguageById(2), $site));
        self::assertSame('zh-CN', ContentLanguageViewHelper::languageTag(7, $site->getLanguageById(2), $site));
        // No stored language: the default language, as Extbase reads a missing sys_language_uid.
        self::assertSame('de-DE', ContentLanguageViewHelper::languageTag(null, $site->getLanguageById(1), $site));
    }
}
