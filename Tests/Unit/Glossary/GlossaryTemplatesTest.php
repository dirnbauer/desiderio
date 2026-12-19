<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Glossary;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Yaml\Yaml;

final class GlossaryTemplatesTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../../';
    private const string TEMPLATES = self::ROOT . 'Resources/Private/Extensions/DpnGlossary/';

    /**
     * @return list<array{string}>
     */
    public static function structuredDataPartials(): array
    {
        return [['StructuredData'], ['StructuredDataSet']];
    }

    /**
     * Everything between the script tags is printed raw, so each value has to
     * go through f:format.json: it escapes "<" and quotes.
     */
    #[Test]
    #[DataProvider('structuredDataPartials')]
    public function everyValueInTheStructuredDataIsJsonEncoded(string $partial): void
    {
        $source = (string)file_get_contents(self::TEMPLATES . 'Partials/Term/' . $partial . '.html');
        $script = preg_match('#<script type="application/ld\+json">(.*)</script>#s', $source, $match) === 1 ? $match[1] : '';
        $rest = (string)preg_replace(['#<f:format\.json value="\{[^"]+\}"/>#', '#<f:(if|for|variable)\b[^>]*>|</f:(if|for|variable)>#'], '', $script);

        self::assertStringContainsString('<f:format.json', $script);
        self::assertStringNotContainsString('{term', $rest);
        self::assertStringNotContainsString('{set', $rest);
        self::assertStringNotContainsString('{synonym', $rest);
    }

    #[Test]
    public function aTermInTheTextOpensItsOwnPopover(): void
    {
        $source = (string)file_get_contents(self::TEMPLATES . 'Templates/Term/Link.html');

        self::assertStringContainsString('attributes="{popovertarget: popoverId}"', $source);
        self::assertStringContainsString('popover="auto" id="{popoverId}"', $source);
        // EXT:solr would index the explanation as a part of the page.
        self::assertStringContainsString('typo3-search-exclude', $source);
    }

    #[Test]
    public function termsAreNeverLinkedInHeadingsLinksCodeControlsOrNavigation(): void
    {
        $settings = Yaml::parseFile(self::ROOT . 'Configuration/Sets/DesiderioGlossary/settings.yaml');
        self::assertIsArray($settings);
        self::assertIsString($settings['dpn-glossary.forbiddenParentTags']);
        $forbidden = explode(',', $settings['dpn-glossary.forbiddenParentTags']);

        self::assertSame([], array_diff(['a', 'button', 'label', 'code', 'pre', 'nav', 'header', 'footer', 'script', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'], $forbidden));
        self::assertSame(1, $settings['dpn-glossary.maxReplacementPerPage']);
    }

    /**
     * DataHandler evaluates TypoScript on the command line without a language.
     */
    #[Test]
    public function theLanguageConditionWorksWithoutALanguage(): void
    {
        $typoScript = (string)file_get_contents(self::ROOT . 'Configuration/Sets/DesiderioGlossary/setup.typoscript');

        self::assertStringContainsString('siteLanguage("locale")?.getLanguageCode() ?? ""', $typoScript);
        self::assertStringNotContainsString('siteLanguage("locale").', $typoScript);
    }
}
