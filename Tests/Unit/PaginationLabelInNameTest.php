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
        foreach (['de', 'zh', 'hu'] as $language) {
            $pairs[$language . ' previous'] = [$language, 'pagination.previous', 'pagination.aria.previous'];
            $pairs[$language . ' next'] = [$language, 'pagination.next', 'pagination.aria.next'];
        }

        return $pairs;
    }

    #[DataProvider('pairs')]
    public function testTheNameContainsTheVisibleText(string $language, string $visibleId, string $nameId): void
    {
        $file = dirname(__DIR__, 2) . '/Resources/Private/Language/' . $language . '.locallang.xlf';
        $visible = self::target($file, $visibleId);
        $name = self::target($file, $nameId);
        if ($visible === null || $name === null) {
            self::markTestSkipped($language . ' has no translation of ' . $visibleId);
        }
        self::assertStringContainsString(mb_strtolower($visible), mb_strtolower($name));
    }

    private static function target(string $file, string $id): ?string
    {
        $xml = (string)file_get_contents($file);
        if (preg_match('#<unit id="' . preg_quote($id, '#') . '">.*?<target>(.*?)</target>#s', $xml, $match) !== 1) {
            return null;
        }

        return html_entity_decode($match[1], ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
