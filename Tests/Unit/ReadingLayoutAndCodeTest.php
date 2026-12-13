<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Code in rich text, steps that carry commands, joined elements and the
 * reading page (pages.layout = 1).
 *
 * - Inline code (and kbd, samp) shows its text as written: lib.parseFunc's
 *   makelinks turned "http://localhost:8080/v1" inside <code> into a link and
 *   printed it as "localhost/v1".
 * - A <pre> after a paragraph in rich text gets no empty <p>&nbsp;</p> above
 *   it (stripNL), and inside a step it scrolls in its own box.
 * - Steps with commands are one column; each step and accordion item of a
 *   named element can be linked; code boxes get a copy button.
 * - "Space before: joined" removes the seam and the doubled section padding;
 *   frame and spacing are the same in every language.
 */
final class ReadingLayoutAndCodeTest extends TestCase
{
    private const ROOT = __DIR__ . '/../..';

    private static function file(string $path): string
    {
        return (string)file_get_contents(self::ROOT . '/' . $path);
    }

    public function testInlineCodeKbdAndSampAreNeverAutoLinked(): void
    {
        $setup = self::file('Configuration/Sets/Desiderio/setup.typoscript');
        self::assertMatchesRegularExpression('/lib\.parseFunc\.tags\.code = COA\s*\nlib\.parseFunc\.tags\.code \{/', $setup);
        self::assertMatchesRegularExpression('/40\.parseFunc < lib\.parseFunc\s*\n\s*40\.parseFunc\.makelinks = 0/', $setup);
        self::assertStringContainsString('20.data = parameters:allParams', $setup, 'the tag keeps its attributes');
        self::assertStringContainsString('lib.parseFunc.tags.kbd < lib.parseFunc.tags.code', $setup);
        self::assertStringContainsString('lib.parseFunc.tags.samp < lib.parseFunc.tags.code', $setup);
        // The handlers come before lib.parseFunc_RTE copies lib.parseFunc, so rich text has them too.
        self::assertLessThan(strpos($setup, 'lib.parseFunc_RTE < lib.parseFunc'), strpos($setup, 'lib.parseFunc.tags.code = COA'));
    }

    public function testAPreBlockInRichTextGetsNoEmptyParagraphAboveIt(): void
    {
        $setup = self::file('Configuration/Sets/Desiderio/setup.typoscript');
        self::assertMatchesRegularExpression('/\n    pre \{\n(?:\s*#[^\n]*\n)*\s*stripNL = 1\n/', $setup);
    }

    public function testCodeInAStepScrollsInsideItsOwnBox(): void
    {
        $css = self::file('ContentBlocks/ContentElements/how-to-steps/assets/frontend.css');
        self::assertMatchesRegularExpression('/\.how-to-steps__text\.d-richtext pre \{[^}]*max-width: 100%;[^}]*overflow-x: auto;[^}]*white-space: pre;/s', $css);
        self::assertMatchesRegularExpression('/\.how-to-steps__list:has\(pre\) \{[^}]*flex-direction: column;/s', $css, 'steps with commands are one sequence');
    }

    public function testStepsAndAccordionItemsOfANamedElementCanBeLinked(): void
    {
        $steps = self::file('ContentBlocks/ContentElements/how-to-steps/templates/frontend.html');
        self::assertStringContainsString('<f:if condition="{data.tx_desiderio_anchor}"> id="{data.tx_desiderio_anchor}-{iter.cycle}"</f:if>', $steps);
        self::assertStringContainsString('data-astro-copy-blocks="{f:translate(key: \'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:code.copy\'', $steps);
        $accordion = self::file('ContentBlocks/ContentElements/accordion/templates/frontend.html');
        self::assertStringContainsString('<details class="accordion__item"<f:if condition="{data.tx_desiderio_anchor}"> id="{data.tx_desiderio_anchor}-{iter.cycle}"</f:if>', $accordion);
    }

    public function testTheRuntimeAddsCopyButtonsAndOpensALinkedItem(): void
    {
        $js = self::file('Resources/Public/Js/astro.js');
        self::assertMatchesRegularExpression('/this\.initCopyBlocks\(root\);\s*this\.initCopy\(root\);/', $js, 'buttons exist before the copy handler binds them');
        self::assertStringContainsString("button.dataset.astroCopy = '';", $js);
        self::assertStringContainsString("window.addEventListener('hashchange', openTarget);", $js);
        $css = self::file('Resources/Private/Css/desiderio/04-astro.css');
        self::assertStringContainsString('.d-copy-button:focus-visible', $css);
        self::assertMatchesRegularExpression('/box\.appendChild\(bar\);\s*box\.appendChild\(pre\);/', $js, 'the button bar comes before the code, never over it');
        self::assertStringContainsString("data-astro-copy: '1', data-copied-label: controlDataCopiedLabel", self::file('ContentBlocks/ContentElements/code-block/templates/frontend.html'));
        self::assertStringContainsString('body[data-page-layout="1"] .desiderio-section.how-to-steps::before', self::file('Resources/Private/Css/desiderio/03-article-layout.css'));
        foreach (['labels.xlf', 'de.labels.xlf', 'zh.labels.xlf', 'hu.labels.xlf', 'es.labels.xlf', 'fr.labels.xlf', 'it.labels.xlf'] as $file) {
            $labels = self::file('Resources/Private/Language/' . $file);
            foreach (['code.copy', 'code.copied', 'appearance.space.joined', 'pages.layout.reading', 'pages.layout.description'] as $id) {
                self::assertStringContainsString('<unit id="' . $id . '">', $labels, $file . ': ' . $id);
            }
        }
    }

    public function testAJoinedElementHasNoSeamAndNoDoubledPadding(): void
    {
        $css = self::file('Resources/Private/Css/desiderio/22-modern-base.css');
        self::assertMatchesRegularExpression('/\.desiderio-section\.frame-space-before-joined \{\s*--d-seam-line: none;\s*--d-seam-mark: none;\s*padding-block-start: var\(--d-spacing-lg\);/', $css);
        self::assertStringContainsString('.desiderio-section:has(+ a[id] + .desiderio-section.frame-space-before-joined)', $css, 'the element anchor sits between two sections');
        $tca = self::file('Configuration/TCA/Overrides/tt_content.php');
        self::assertMatchesRegularExpression("/addTcaSelectItem\('tt_content', 'space_before_class', \[\s*'label' => '[^']+appearance\.space\.joined',\s*'value' => 'joined',/", $tca);
        self::assertMatchesRegularExpression("/foreach \(\['frame_class', 'space_before_class', 'space_after_class'\] as \\\$appearanceField\)[^}]*'l10n_mode'\] = 'exclude';/s", $tca);
    }

    public function testTheReadingPageIsFrontendLayoutOne(): void
    {
        $setup = self::file('Configuration/Sets/Desiderio/setup.typoscript');
        self::assertMatchesRegularExpression('/45 \{\s*field = layout\s*intval = 1\s*required = 1\s*noTrimWrap = \| data-page-layout="\|"\|/', $setup);
        $css = self::file('Resources/Private/Css/desiderio/03-article-layout.css');
        self::assertStringContainsString('body[data-page-layout="1"] {', $css);
        self::assertMatchesRegularExpression('/body\[data-page-layout="1"\] \.desiderio-section:not\([^)]*\.data-table-section[^)]*\) > \.desiderio-container > \* \{\s*max-width: var\(--d-reading-measure\);/s', $css);
        $pages = self::file('Configuration/TCA/Overrides/pages.php');
        self::assertStringContainsString("labels.xlf:pages.layout.reading'", $pages);
        $built = self::file('Resources/Public/Css/desiderio.css');
        self::assertStringContainsString('frame-space-before-joined', $built, 'run Build/Scripts/build-desiderio-css.mjs');
        self::assertStringContainsString('data-page-layout="1"', $built);
        self::assertMatchesRegularExpression('/\.textmedia--media-above \.textmedia__media-wrapper \{\s*overflow-x: auto;/', $css, 'a wide figure scrolls on a phone instead of shrinking');
    }

    public function testTheFilmIsOneWideUnitOnTheReadingPage(): void
    {
        $css = self::file('Resources/Private/Css/desiderio/03-article-layout.css');
        // The player keeps the full container (no reading measure) ...
        self::assertMatchesRegularExpression('/body\[data-page-layout="1"\] \.desiderio-section:not\([^)]*\[class\*="feature-"\][^)]*\) > \.desiderio-container > \* \{\s*max-width: var\(--d-reading-measure\);/s', $css);
        // ... and the heading and lead stay centred over it, after the rules that start-align every intro.
        $rule = 'body[data-page-layout="1"] .desiderio-section.feature-video > .desiderio-container > .feature-video__intro {';
        self::assertMatchesRegularExpression('/' . preg_quote($rule, '/') . '\s*margin-inline: auto;\s*text-align: center;/', $css);
        self::assertGreaterThan(strpos($css, '> :is(h2, [class$="__headline"], [class*="__intro"]) {'), strpos($css, $rule));
        self::assertStringContainsString('.desiderio-section.feature-video > .desiderio-container > .feature-video__intro', self::file('Resources/Public/Css/desiderio.css'), 'run Build/Scripts/build-desiderio-css.mjs');
    }
}
