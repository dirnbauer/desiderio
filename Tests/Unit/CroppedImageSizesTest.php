<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Pictures that CSS crops (object-fit: cover) or lays out in columns need
 * a sizes value for the width they are drawn at, not the box width: the QA
 * crawl of 2026-12-05 found gallery thumbnails at 156%, product cards at
 * 159%, culture cards at 133% and overlay cards on phones at 161% of their
 * file's width.
 */
final class CroppedImageSizesTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function templates(): array
    {
        return [
            'product card, square crop' => ['product-card', 'maxWidth: 1120)}" sizes="560px"'],
            'company culture, 4:3 crop' => ['company-culture', 'sizes="(min-width: 1280px) 520px, 100vw"'],
            'card overlay, square on a phone' => ['card-overlay', '(max-width: 768px) 160vw'],
            'gallery, two columns' => ['gallery', '(min-width: 1280px) 490px, 40vw'],
            'gallery, uses the column sizes' => ['gallery', 'sizes="{thumbSizes}"'],
            'gallery, four columns of six are three' => ['gallery', '<f:case value="4"><f:comment>Four columns holding six thumbnails become 3 + 3 (frontend.css): as wide as three.</f:comment><f:variable name="thumbSizes" value="(max-width: 768px) 42vw, (min-width: 1280px) 330px, 27vw"/>'],
        ];
    }

    #[DataProvider('templates')]
    public function testSizesMatchTheDrawnWidth(string $element, string $expected): void
    {
        $html = (string)file_get_contents(dirname(__DIR__, 2) . '/ContentBlocks/ContentElements/' . $element . '/templates/frontend.html');
        self::assertStringContainsString($expected, $html);
    }
}
