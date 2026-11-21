<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\ImageSrcsetViewHelper;

final class ImageSrcsetViewHelperTest extends TestCase
{
    #[Test]
    public function densitiesKeepTheirOrderAndDropNonsense(): void
    {
        self::assertSame([1.0, 1.5, 2.0], ImageSrcsetViewHelper::parseDensities('1, 1.5,2'));
        self::assertSame([1.0, 2.0], ImageSrcsetViewHelper::parseDensities('1,2,2,0,-1,x'));
        self::assertSame([1.0], ImageSrcsetViewHelper::parseDensities(''));
    }

    #[Test]
    public function sizeInstructionsScaleTheirNumberAndKeepTheirSuffix(): void
    {
        self::assertSame(
            ['width' => '224c', 'height' => '150m', 'maxWidth' => '1280', 'maxHeight' => ''],
            ImageSrcsetViewHelper::scaleInstructions(['width' => '112c', 'height' => '75m', 'maxWidth' => '640', 'maxHeight' => '0'], 2.0),
        );
        self::assertSame(['width' => '960c-20'], ImageSrcsetViewHelper::scaleInstructions(['width' => '640c-20'], 1.5));
        self::assertSame(['width' => ''], ImageSrcsetViewHelper::scaleInstructions(['width' => '{width}'], 2.0));
    }

    #[Test]
    public function aFixedSizeBeyondTheSourceIsNotOffered(): void
    {
        self::assertTrue(ImageSrcsetViewHelper::fitsSource(['width' => '224c', 'height' => '224c'], 400, 300));
        self::assertFalse(ImageSrcsetViewHelper::fitsSource(['width' => '448c', 'height' => '448c'], 400, 300));
        self::assertFalse(ImageSrcsetViewHelper::fitsSource(['width' => '', 'height' => '400c'], 1000, 300));
        // maxWidth stops at the source by itself; the duplicate file is dropped later.
        self::assertTrue(ImageSrcsetViewHelper::fitsSource(['maxWidth' => '5000'], 400, 300));
    }

    #[Test]
    public function widthDescriptorsNameTheRealFileWidths(): void
    {
        self::assertSame(
            'a.webp 640w, b.webp 960w, c.webp 1280w',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 640],
                ['uri' => 'b.webp', 'width' => 960],
                ['uri' => 'c.webp', 'width' => 1280],
            ]),
        );
    }

    #[Test]
    public function aSourceSmallerThanTwiceTheBoxListsItsOwnWidthOnce(): void
    {
        // A 1000 px source for a 640 px box: 1.5x gives 960, 2x stops at 1000.
        self::assertSame(
            'a.webp 640w, b.webp 960w, c.webp 1000w',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 640],
                ['uri' => 'b.webp', 'width' => 960],
                ['uri' => 'c.webp', 'width' => 1000],
            ]),
        );
        // A 700 px source: 1.5x and 2x are both the source itself.
        self::assertSame(
            'a.webp 640w, b.webp 700w',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 640],
                ['uri' => 'b.webp', 'width' => 700],
                ['uri' => 'b.webp', 'width' => 700],
            ]),
        );
    }

    #[Test]
    public function widthDescriptorsMayOfferASmallerStepAndListByWidth(): void
    {
        // densities "1,0.5,2": the 0.5 step serves narrow columns.
        self::assertSame(
            'h.webp 600w, a.webp 1200w, d.webp 2400w',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 1200],
                ['uri' => 'h.webp', 'width' => 600],
                ['uri' => 'd.webp', 'width' => 2400],
            ]),
        );
        // A density list never offers a file below 1x.
        self::assertSame(
            'a.webp 1x, d.webp 2x',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 1200],
                ['uri' => 'h.webp', 'width' => 600],
                ['uri' => 'd.webp', 'width' => 2400],
            ], 'x'),
        );
    }

    #[Test]
    public function oneFileLeavesNothingToChoose(): void
    {
        self::assertSame('', ImageSrcsetViewHelper::buildSrcset([
            ['uri' => 'a.webp', 'width' => 500],
            ['uri' => 'a.webp', 'width' => 500],
        ]));
        self::assertSame('', ImageSrcsetViewHelper::buildSrcset([]));
    }

    #[Test]
    public function densityDescriptorsNameTheRealDensity(): void
    {
        self::assertSame(
            'a.webp 1x, b.webp 1.5x, c.webp 1.88x',
            ImageSrcsetViewHelper::buildSrcset([
                ['uri' => 'a.webp', 'width' => 128],
                ['uri' => 'b.webp', 'width' => 192],
                ['uri' => 'c.webp', 'width' => 240],
            ], 'x'),
        );
    }
}
