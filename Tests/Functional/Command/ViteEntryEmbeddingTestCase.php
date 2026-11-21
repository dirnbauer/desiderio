<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Package\PackageManager;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * How the page shells hand Desiderio's Vite entries to the asset collector.
 *
 * Main.entry.css loads after page.includeCSS: presets and site package
 * overrides are added through includeCSS and rely on that order. And the
 * woff2 subsets referenced by the CSS are not preloaded; browsers fetch them
 * by unicode-range. vite-asset-collector 2.x does the opposite by default
 * unless <vite:asset.css priority="{false}"/> and
 * <vite:asset.font preload="{false}"/> say otherwise.
 *
 * Run with the built manifest and with the development server, one subclass
 * each: the extension configuration is fixed per test instance.
 */
abstract class ViteEntryEmbeddingTestCase extends FunctionalTestCase
{
    use ShowcasePreviewRendering;

    private const PROBE_STYLESHEET = 'EXT:desiderio/Resources/Public/Css/preset-corporate.css';

    /**
     * Subclasses set EXTENSIONS.vite_asset_collector.useDevServer in
     * $configurationToUseInTestInstance, along with these two settings.
     */
    protected const BASE_CONFIGURATION = [
        'FE' => ['cacheHash' => ['enforceValidation' => false]],
        'BE' => ['lockIP' => 0, 'lockIPv6' => 0],
    ];

    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces', 'rte_ckeditor'];
    protected array $testExtensionsToLoad = ['friendsoftypo3/content-blocks', 'friendsoftypo3/visual-editor', 'praetorius/vite-asset-collector', 'webconsulting/desiderio'];

    abstract protected function usesDevServer(): bool;

    public function testMainEntryStylesheetFollowsIncludeCssWithoutFontPreloads(): void
    {
        $useDevServer = $this->usesDevServer();
        $this->writeManifest();
        $pageUid = $this->seedShowcaseWithPreviewSite();
        // A root template on top of the site sets, like a site package adding includeCSS
        $this->getConnectionPool()->getConnectionForTable('sys_template')->insert('sys_template', [
            'pid' => 1,
            'title' => 'includeCSS probe',
            'root' => 1,
            'config' => 'elementLibraryPreview.includeCSS.cascadeProbe = ' . self::PROBE_STYLESHEET,
        ]);
        $uid = (int)$this->getConnectionPool()->getConnectionForTable('tt_content')
            ->executeQuery('SELECT uid FROM tt_content WHERE pid = ? AND deleted = 0 ORDER BY sorting LIMIT 1', [$pageUid])
            ->fetchOne();
        self::assertGreaterThan(0, $uid);

        $html = $this->renderElement($uid, false);

        $probe = strpos($html, 'preset-corporate.css');
        $main = strpos($html, $useDevServer ? 'Main.entry.css' : 'assets/Main-test.css');
        self::assertNotFalse($probe, 'The includeCSS probe is rendered');
        self::assertNotFalse($main, 'The Vite entry stylesheet is rendered');
        self::assertGreaterThan($probe, $main, 'Main.entry.css comes after page.includeCSS');
        self::assertStringContainsString($useDevServer ? 'Components.entry.js' : 'assets/Components-test.js', $html);
        self::assertStringNotContainsString('as="font"', $html, 'No font preloads');
        self::assertStringNotContainsString('.woff2', $html, 'No font file in the HTML');
    }

    /**
     * A manifest as vite-plugin-typo3 writes it: keys are project-relative
     * paths of the extension, the CSS entry references a woff2 file.
     */
    private function writeManifest(): void
    {
        $packagePath = GeneralUtility::makeInstance(PackageManager::class)->getPackage('desiderio')->getPackagePath();
        $projectPath = Environment::getProjectPath() . '/';
        $prefix = str_starts_with($packagePath, $projectPath) ? substr($packagePath, strlen($projectPath)) : $packagePath;
        $manifest = [
            $prefix . 'Resources/Private/Assets/Main.entry.css' => [
                'file' => 'assets/Main-test.css',
                'src' => $prefix . 'Resources/Private/Assets/Main.entry.css',
                'isEntry' => true,
                'names' => ['Main.css'],
                'assets' => ['assets/inter-latin-wght-normal-test.woff2'],
            ],
            $prefix . 'Resources/Private/Assets/Components.entry.js' => [
                'file' => 'assets/Components-test.js',
                'name' => 'Components.entry',
                'src' => $prefix . 'Resources/Private/Assets/Components.entry.js',
                'isEntry' => true,
            ],
        ];
        $directory = Environment::getPublicPath() . '/_assets/vite/.vite';
        GeneralUtility::mkdir_deep($directory);
        GeneralUtility::writeFile($directory . '/manifest.json', json_encode($manifest, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));
    }
}
