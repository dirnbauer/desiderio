<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * WCAG 2.5.3 (label in name): the accessible name of the pagination links
 * contains their visible text. German showed "Weiter" and was named "Zur
 * nächsten Seite" (axe label-content-name-mismatch, found by a crawl of the showcase on 2026-12-05).
 */
final class PaginationLabelInNameTest extends TestCase
{
    /**
     * @return array<string, array{string, string, string}>
     */
    public static function pairs(): array
    {
        $pairs = [];
        foreach (['en', 'de', 'zh', 'hu'] as $language) {
            $pairs[$language . ' previous'] = [$language, 'pagination.previous', 'pagination.aria.previous'];
            $pairs[$language . ' next'] = [$language, 'pagination.next', 'pagination.aria.next'];
        }

        return $pairs;
    }

    #[DataProvider('pairs')]
    public function testTheNameContainsTheVisibleText(string $language, string $visibleId, string $nameId): void
    {
        $visible = self::label($language, 'labels.xlf', $visibleId);
        $name = self::label($language, 'locallang.xlf', $nameId);
        self::assertStringContainsString(mb_strtolower($visible), mb_strtolower($name));
    }

    private static function label(string $language, string $catalogue, string $id): string
    {
        $file = ($language === 'en' ? '' : $language . '.') . $catalogue;
        $element = $language === 'en' ? 'source' : 'target';
        $xml = simplexml_load_file(dirname(__DIR__, 2) . '/Resources/Private/Language/' . $file);
        self::assertNotFalse($xml, $file);
        $xml->registerXPathNamespace('x', 'urn:oasis:names:tc:xliff:document:2.0');
        $labels = $xml->xpath('//x:unit[@id="' . $id . '"]/x:segment/x:' . $element);
        self::assertIsArray($labels);
        self::assertCount(1, $labels, $file . ' ' . $id);
        $label = trim((string)$labels[0]);
        self::assertNotSame('', $label, $file . ' ' . $id);

        return $label;
    }
}
