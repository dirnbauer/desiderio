<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Icon\IconRegistry;

final class IconRegistryTest extends TestCase
{
    public function testRegistrySupportsConfiguredLibrariesAndPresetDefaults(): void
    {
        self::assertSame(['lucide', 'tabler', 'hugeicons', 'phosphor', 'remixicon'], IconRegistry::supportedLibraries());
        self::assertSame('lucide', IconRegistry::libraryForPreset('b0'));
        self::assertSame('phosphor', IconRegistry::libraryForPreset('b4hb38Fyj'));
        self::assertSame('phosphor', IconRegistry::libraryForPreset('b3IWPgRwnI'));
        self::assertSame('tabler', IconRegistry::libraryForPreset('b6G5977cw'));
        self::assertSame('lucide', IconRegistry::libraryForPreset('b27GcrRo'));
        self::assertSame('hugeicons', IconRegistry::libraryForPreset('ember'));
        self::assertSame('phosphor', IconRegistry::libraryForPreset('forest'));
        self::assertSame('remixicon', IconRegistry::libraryForPreset('blossom'));
        self::assertSame('tabler', IconRegistry::libraryForPreset('citrus'));
        self::assertNull(IconRegistry::libraryForPreset('custom'));
    }

    public function testEveryLibraryResolvesToABundledIconFontStylesheet(): void
    {
        $publicRoot = dirname(__DIR__, 2) . '/Resources/Public';

        foreach (IconRegistry::supportedLibraries() as $library) {
            $stylesheet = IconRegistry::fontStylesheet($library);
            self::assertStringStartsWith('EXT:desiderio/Resources/Public/IconFonts/', $stylesheet);

            $relativePath = substr($stylesheet, strlen('EXT:desiderio/Resources/Public'));
            $cssFile = $publicRoot . $relativePath;
            self::assertFileExists($cssFile, $library . ' icon font stylesheet must ship with the package');

            $css = (string)file_get_contents($cssFile);
            self::assertStringNotContainsString('url("http', $css, $library . ' stylesheet must not load external resources');
            self::assertStringNotContainsString("url('http", $css, $library . ' stylesheet must not load external resources');

            $woff2 = preg_replace('/\.css$/', '.woff2', $cssFile);
            self::assertFileExists((string)$woff2, $library . ' woff2 font must ship with the package');
        }

        self::assertSame(IconRegistry::fontStylesheet(IconRegistry::DEFAULT_LIBRARY), IconRegistry::fontStylesheet('unknown'));
    }

    public function testBundledIconFontsShipTheirLicenses(): void
    {
        $iconFontRoot = dirname(__DIR__, 2) . '/Resources/Public/IconFonts';

        foreach (IconRegistry::supportedLibraries() as $library) {
            $licenses = glob($iconFontRoot . '/' . $library . '/LICENSE-*.txt');
            self::assertNotEmpty($licenses === false ? [] : $licenses, $library . ' must ship its license file');
        }

        // The official hugeicons webfont must not be redistributed; the bundled
        // one is generated in-house from MIT SVG data and must say so.
        $hugeiconsLicense = (string)file_get_contents($iconFontRoot . '/hugeicons/LICENSE-MIT.txt');
        self::assertStringContainsString('@hugeicons/core-free-icons', $hugeiconsLicense);
        self::assertStringContainsString('NOT the official hugeicons webfont', $hugeiconsLicense);
    }

    public function testPageLayoutLoadsNoExternalIconFontCdn(): void
    {
        $layout = (string)file_get_contents(
            dirname(__DIR__, 2) . '/Resources/Private/Templates/Layouts/Pages/Default.fluid.html'
        );

        self::assertStringNotContainsString('cdn.hugeicons.com', $layout);
        self::assertStringContainsString('di:iconFont', $layout);
    }

    public function testRegistryNormalizesAliasesWithoutChangingStoredMeaning(): void
    {
        self::assertSame('sparkles', IconRegistry::normalizeKey('default'));
        self::assertSame('x-circle', IconRegistry::normalizeKey('destructive'));
        self::assertSame('check-circle', IconRegistry::normalizeKey('success'));
        self::assertSame('alert-triangle', IconRegistry::normalizeKey('warning'));
        self::assertSame('chevron-down', IconRegistry::normalizeKey('chevron-down'));
        self::assertSame('sparkles', IconRegistry::normalizeKey('unknown-icon'));
    }

    public function testEverySelectableIconHasRenderablePaths(): void
    {
        foreach (IconRegistry::selectItems() as $item) {
            if ($item['value'] === 'none') {
                continue;
            }

            $key = $item['value'];
            $artwork = [];
            foreach (IconRegistry::supportedLibraries() as $library) {
                $paths = IconRegistry::paths($key, $library);
                self::assertNotSame('', $paths, $key . ' must render for ' . $library);
                $artwork[] = $paths;
            }
            $expected = str_starts_with($key, 'brand-') ? 1 : count(IconRegistry::supportedLibraries());
            self::assertCount($expected, array_unique($artwork), $key . ' must use the intended artwork for each theme');
        }
    }
}
