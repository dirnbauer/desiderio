<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

/**
 * Found in a keyboard walk on 2026-12-05: keyboard focus that was invisible in the styleguide, and
 * news list titles that jumped from the page's h1 to h3.
 */
final class FocusRingAndListHeadingTest extends TestCase
{
    private const ROOT = __DIR__ . '/../..';

    private static function read(string $path): string
    {
        return (string)file_get_contents(self::ROOT . '/' . $path);
    }

    public function testATabPanelHasDesideriosFocusRing(): void
    {
        $source = self::read('Resources/Private/Css/desiderio/20-molecules.css');
        self::assertMatchesRegularExpression(
            '/\[data-slot="tabs-content"\]:focus-visible \{\s*outline: max\(2px, var\(--d-ring-width, 2px\)\) solid var\(--ring\);\s*outline-offset: calc\(-1 \* max\(2px, var\(--d-ring-width, 2px\)\)\);/',
            $source,
            'the panel takes focus (tabindex="0") and must show the ring, at least 2px, inside the panel',
        );
        self::assertStringContainsString('tabs-content"]:focus-visible{outline: max(2px,var(--d-ring-width,2px)) solid var(--ring)', self::read('Resources/Public/Css/desiderio.css'), 'the built stylesheet carries the rule');
    }

    public function testControlsWhoseFocusLivesInsideThemAreRinged(): void
    {
        $source = self::read('Resources/Private/Css/desiderio/20-molecules.css');
        self::assertStringContainsString(':is(video[controls], audio[controls], iframe, input:is([type="date"], [type="time"], [type="datetime-local"], [type="month"], [type="week"])):focus-within,', $source);
        self::assertStringContainsString('iframe[data-d-frame-focus] {', $source);
        $script = self::read('Resources/Public/Js/desiderio.js');
        self::assertStringContainsString("active.dataset.dFrameFocus = '';", $script, 'a frame that holds the focus is marked');
        self::assertStringContainsString("document.addEventListener('focusout', laterFrameFocus);", $script);
    }

    public function testTheCurrentGalleryThumbnailKeepsItsFocusRing(): void
    {
        $css = self::read('ContentBlocks/ContentElements/product-gallery/assets/frontend.css');
        $active = strpos($css, '.product-gallery__thumb--active {');
        $override = strpos($css, '.product-gallery__thumb:is([aria-current="true"], .product-gallery__thumb--active):focus-visible {');
        self::assertNotFalse($active);
        self::assertNotFalse($override);
        self::assertGreaterThan($active, $override, 'the focus rule must come after the rule for the current thumbnail');
    }

    public function testNewsListTitlesAreH2UnlessTheSiteSaysOtherwise(): void
    {
        $definitions = Yaml::parseFile(self::ROOT . '/Configuration/Sets/Desiderio/settings.definitions.yaml');
        self::assertSame(2, $definitions['settings']['desiderio.news.listHeadingLevel']['default'] ?? null);
        self::assertStringContainsString('itemHeadingLevel = {$desiderio.news.listHeadingLevel}', self::read('Configuration/Sets/DesiderioNews/setup.typoscript'));

        $item = self::read('Resources/Private/Extensions/News/Partials/List/Item.html');
        self::assertStringNotContainsString('<d:atom.typography tag="h3"', $item, 'no fixed level');
        self::assertStringContainsString('<d:atom.typography tag="{itemHeadingTag}"', $item);
        self::assertStringContainsString('<f:defaultCase><f:variable name="itemHeadingTag" value="h2"/></f:defaultCase>', $item);

        // The magazine list nests its items below "More articles" (h3).
        $magazine = self::read('Resources/Private/Extensions/News/Templates/News/MagazineList.html');
        self::assertSame(2, substr_count($magazine, "headingLevel: '4'"));
        self::assertStringContainsString('headingLevel: headingLevel}', self::read('Resources/Private/Extensions/News/Partials/List/LoadMore.html'));
    }

    public function testAuthorTextsCarryTheirLanguage(): void
    {
        foreach ([
            'Resources/Private/Extensions/Blog/Partials/Post/Author.html' => 2,
            'Resources/Private/Extensions/Blog/Partials/List/Author.html' => 2,
            'Resources/Private/Extensions/Blog/Templates/Post/ListPostsByAuthor.html' => 2,
        ] as $template => $count) {
            self::assertSame($count, substr_count(self::read($template), 'lang="{authorLang}"'), $template);
        }
        self::assertStringContainsString('lang="{di:blog.contentLanguage(record: author)}"', self::read('Resources/Private/Extensions/Blog/Modern/Templates/Post/Header.html'));
    }
}
