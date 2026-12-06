<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The stacked-bar chart's legend heading is visually hidden; a phone rule gave
 * it padding, so its 1px box grew to 32px and clipped the word (seen in a
 * crawl of the showcase at 390 px, four languages).
 */
final class ChartStackedBarLegendTest extends TestCase
{
    #[Test]
    public function theHiddenLegendHeadingGetsNoPadding(): void
    {
        $css = (string)file_get_contents(__DIR__ . '/../../ContentBlocks/ContentElements/chart-stacked-bar/assets/frontend.css');
        preg_match_all('/([^{}]+)\{([^}]*)\}/', $css, $rules, PREG_SET_ORDER);
        foreach ($rules as [, $selectors, $body]) {
            if (str_contains($selectors, '.chart-stacked-bar__legend-heading') && str_contains($body, 'padding')) {
                self::assertMatchesRegularExpression('/padding:\s*0\s*;/', $body, 'only the visually-hidden reset may set its padding: ' . trim($selectors));
            }
        }
    }
}
