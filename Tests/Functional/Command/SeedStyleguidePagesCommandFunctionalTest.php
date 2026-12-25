<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Command\SeedStyleguidePagesCommand;
use Webconsulting\Desiderio\Data\RteCombinationFixtures;
use Webconsulting\Desiderio\Data\StyleguideContentGroups;
use Webconsulting\Desiderio\Data\StyleguideShowcasePages;

final class SeedStyleguidePagesCommandFunctionalTest extends FunctionalTestCase
{
    private const array CONTENT_TYPE_GROUP_IDS = [
        'hero',
        'navigation',
        'content',
        'features',
        'pricing',
        'social-proof',
        'team',
        'data',
        'conversion',
        'footer',
    ];

    private const array CONTENT_TYPE_PRESETS_BY_SLUG = [
        '/desiderio/content-elements/visual-editor-inline' => '',
        '/desiderio/content-elements/hero-landing-intros' => 'lagoon',
        '/desiderio/content-elements/navigation-wayfinding' => 'gold',
        '/desiderio/content-elements/content-editorial' => 'aurora',
        '/desiderio/content-elements/features-benefits' => 'ember',
        '/desiderio/content-elements/plans-pricing' => 'midnight',
        '/desiderio/content-elements/trust-social-proof' => 'blossom',
        '/desiderio/content-elements/people-team' => 'citrus',
        '/desiderio/content-elements/data-dashboards' => 'b27GcrRo',
        '/desiderio/content-elements/leads-conversion' => 'marine',
        '/desiderio/content-elements/footers-utility-areas' => 'bloom',
    ];

    private const array CONTENT_TYPE_SUPPORT_PAGE_SLUGS = [
        '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns',
        '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails',
        '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour',
        '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour/deeply-nested-example',
    ];

    private const array LEGACY_ROOT_PAGE_SLUGS = [
        '/desiderio-content',
        '/desiderio-conversion',
        '/desiderio-data',
        '/desiderio-features',
        '/desiderio-footer',
        '/desiderio-hero',
        '/desiderio-navigation',
        '/desiderio-pricing',
        '/desiderio-social-proof',
        '/desiderio-team',
        '/desiderio-core',
        '/for-agencies',
        '/for-inhouse-teams',
        '/for-freelancers',
    ];

    protected array $coreExtensionsToLoad = [
        'fluid_styled_content',
        'form',
        'workspaces',
    ];

    protected array $testExtensionsToLoad = [
        'webconsulting/desiderio',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/SeedingBase.csv');
    }

    public function testDryRunWritesNothing(): void
    {
        $tester = $this->createCommandTester();
        $exitCode = $tester->execute(['--parent' => '1', '--dry-run' => true, '--skip-powermail' => true]);

        self::assertSame(Command::SUCCESS, $exitCode);
        self::assertSame(1, $this->countRows('pages'));
        self::assertSame(0, $this->countRows('tt_content'));
    }

    public function testSeedCreatesStyleguidePagesAndContentElements(): void
    {
        $groups = $this->seededContentTypeGroups(StyleguideContentGroups::getGroupsWithFixtures());
        $expectedDesiderioElements = $this->countGroupElements($groups)
            + $this->countShowcaseElements('desiderio_', true)
            + $this->countChapterFramingElements($groups);
        $expectedSupportElements = count(self::CONTENT_TYPE_SUPPORT_PAGE_SLUGS)
            + $this->countShowcaseElements('text');
        $expectedTopLevelPages = $this->countTopLevelShowcasePages();
        $expectedPages = count($groups) + count(self::CONTENT_TYPE_SUPPORT_PAGE_SLUGS) + count(StyleguideShowcasePages::subpages());

        $tester = $this->createCommandTester();
        $exitCode = $tester->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]);

        self::assertSame(Command::SUCCESS, $exitCode, $tester->getDisplay());
        self::assertSame($expectedTopLevelPages, $this->countRows('pages', 'pid = 1 AND deleted = 0'));
        self::assertSame($expectedPages, $this->countRows('pages', 'uid <> 1 AND deleted = 0'));
        $contentTypesUid = $this->intValue($this->fetchPageBySlug('/desiderio/content-elements'), 'uid');
        self::assertSame(
            ['/desiderio/content-elements/rte-combinations', ...array_keys(self::CONTENT_TYPE_PRESETS_BY_SLUG)],
            $this->fetchChildSlugs($contentTypesUid)
        );
        foreach (self::CONTENT_TYPE_SUPPORT_PAGE_SLUGS as $slug) {
            self::assertSame(1, $this->countRows('pages', "deleted = 0 AND slug = '" . $slug . "'"), $slug);
        }
        $rtePage = $this->fetchPageBySlug('/desiderio/content-elements/rte-combinations');
        $rtePageUid = $this->intValue($rtePage, 'uid');
        self::assertSame($contentTypesUid, $this->intValue($rtePage, 'pid'));
        self::assertSame('RTE.config.tt_content.bodytext.types.text.preset = desiderio', $rtePage['TSconfig']);
        $rteContent = $this->getConnectionPool()
            ->getConnectionForTable('tt_content')
            ->executeQuery('SELECT CType, bodytext FROM tt_content WHERE pid = ? AND deleted = 0', [$rtePageUid])
            ->fetchAssociative();
        self::assertIsArray($rteContent);
        self::assertSame('text', $rteContent['CType']);
        $visualEditorUid = $this->intValue($this->fetchPageBySlug('/extensions/visual-editor'), 'uid');
        self::assertSame(
            str_replace('{{page:extensions/visual-editor}}', 't3://page?uid=' . $visualEditorUid, RteCombinationFixtures::bodytext()),
            $rteContent['bodytext']
        );
        self::assertSame(
            $expectedDesiderioElements,
            $this->countRows('tt_content', "deleted = 0 AND CType LIKE 'desiderio_%'")
        );
        self::assertSame($expectedSupportElements, $this->countRows('tt_content', "deleted = 0 AND CType = 'text'"));
        $extensionsUid = $this->intValue($this->fetchPageBySlug('/extensions'), 'uid');
        self::assertSame(1, $this->countRows('tt_content', "deleted = 0 AND pid = $extensionsUid AND CType = 'menu_subpages'"));
        self::assertSame(
            $expectedSupportElements + $this->countShowcaseElements('menu_subpages'),
            $this->countRows('tt_content', "deleted = 0 AND CType NOT LIKE 'desiderio_%'")
        );
    }

    public function testPagePlaceholdersFindPagesTheSeederDoesNotTrackBelowTheRoot(): void
    {
        // The Powermail demo page below the root is linked, a page with the
        // same slug outside the seeded tree is not, and an unknown slug stays
        // unresolved (the seeder falls back to the repository URL).
        $this->insertPage(0, 'Callback elsewhere', '/desiderio-powermail/callback');
        $labUid = $this->insertPage(1, 'Powermail Lab', '/desiderio-powermail-lab');
        $callbackUid = $this->insertPage($labUid, 'Powermail 03: Callback request', '/desiderio-powermail/callback');

        $command = $this->get(SeedStyleguidePagesCommand::class);
        $linkTargets = new \ReflectionMethod($command, 'addSeededPageLinkTargets')->invoke(
            $command,
            ['home' => 1],
            1,
            [[['fields' => ['cta_link' => '{{page:desiderio-powermail/callback}}', 'text' => '<a href="{{page:missing}}">x</a> {{page:home}}']]]]
        );

        self::assertSame(['home' => 1, 'desiderio-powermail/callback' => $callbackUid], $linkTargets);
    }

    public function testSeedAssignsADistinctThemePresetPerPage(): void
    {
        $tester = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $tester->execute(['--parent' => '1', '--skip-powermail' => true]), $tester->getDisplay());

        $contentTypesUid = $this->intValue($this->fetchPageBySlug('/desiderio/content-elements'), 'uid');
        $presetsBySlug = $this->getConnectionPool()
            ->getConnectionForTable('pages')
            ->executeQuery(
                'SELECT slug, tx_desiderio_shadcn_preset FROM pages WHERE pid = ? AND deleted = 0 AND slug <> ? ORDER BY sorting',
                [$contentTypesUid, '/desiderio/content-elements/rte-combinations']
            )
            ->fetchAllKeyValue();

        self::assertSame(self::CONTENT_TYPE_PRESETS_BY_SLUG, $presetsBySlug);
    }

    /**
     * The menu names say what a page holds, and each page keeps an abstract:
     * on showcase pages, on chapter pages (which keep the content wizard's
     * group title) and on a page no seeder writes.
     */
    public function testSeedWritesMenuNamesAndAbstracts(): void
    {
        $innestoUid = $this->insertPage(1, 'Innesto demo (all elements)', '/desiderio/innesto/demo');
        $formsUid = $this->insertPage(1, 'Powermail Lab', '/extensions/powermail/forms');
        $tester = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $tester->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]), $tester->getDisplay());

        $contentTypes = $this->fetchPageBySlug('/desiderio/content-elements');
        self::assertSame('244 Content elements', $contentTypes['nav_title']);
        self::assertSame('Content types', $contentTypes['title']);

        $heroChapter = $this->fetchPageBySlug('/desiderio/content-elements/hero-landing-intros');
        $heroMenu = StyleguideContentGroups::chapterPage('hero');
        self::assertNotNull($heroMenu);
        self::assertSame('Hero & Landing Intros', $heroChapter['title']);
        self::assertSame($heroMenu['navTitle'], $heroChapter['nav_title']);
        self::assertSame($heroMenu['abstract'], $heroChapter['abstract']);

        self::assertSame('Single sign-on with WorkOS', $this->fetchPageBySlug('/extensions/workos')['nav_title']);

        $innesto = $this->fetchPageBySlug('/desiderio/innesto/demo');
        self::assertSame($innestoUid, $this->intValue($innesto, 'uid'));
        self::assertSame($this->intValue($this->fetchPageBySlug('/desiderio/innesto'), 'uid'), $this->intValue($innesto, 'pid'));
        self::assertSame(StyleguideShowcasePages::adoptedMenuTexts()['/desiderio/innesto/demo']['navTitle'], $innesto['nav_title']);
        self::assertSame(StyleguideShowcasePages::adoptedMenuTexts()['/desiderio/innesto/demo']['abstract'], $innesto['abstract']);

        $forms = $this->fetchPageBySlug('/extensions/powermail/forms');
        self::assertSame($formsUid, $this->intValue($forms, 'uid'));
        self::assertSame($this->intValue($this->fetchPageBySlug('/extensions/powermail'), 'uid'), $this->intValue($forms, 'pid'));
    }

    /**
     * A page another package owns (the lab's Download page) opens with the
     * showcase's sales hero, so its title becomes screen-reader-only, in the
     * default language and in its translations.
     */
    public function testAdoptedHeroPageKeepsItsTitleForScreenReadersOnly(): void
    {
        $downloadsUid = $this->insertPage(1, 'Downloads', '/downloads');
        $connection = $this->getConnectionPool()->getConnectionForTable('pages');
        $connection->insert('pages', ['pid' => 1, 'title' => 'Downloads', 'slug' => '/downloads', 'doktype' => 1, 'sys_language_uid' => 1, 'l10n_parent' => $downloadsUid]);
        $tester = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $tester->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]), $tester->getDisplay());

        $flags = $connection->createQueryBuilder()
            ->select('sys_language_uid', 'tx_desiderio_h1_sronly')
            ->from('pages')
            ->where('uid = ' . $downloadsUid . ' OR l10n_parent = ' . $downloadsUid)
            ->orderBy('sys_language_uid')
            ->executeQuery()
            ->fetchAllKeyValue();

        self::assertEquals([0 => 1, 1 => 1], $flags);
    }

    public function testReseedingIsIdempotentForPagesAndLiveContent(): void
    {
        $groups = $this->seededContentTypeGroups(StyleguideContentGroups::getGroupsWithFixtures());
        $expectedDesiderioElements = $this->countGroupElements($groups)
            + $this->countShowcaseElements('desiderio_', true)
            + $this->countChapterFramingElements($groups);
        $expectedSupportElements = count(self::CONTENT_TYPE_SUPPORT_PAGE_SLUGS)
            + $this->countShowcaseElements('text');
        $expectedTopLevelPages = $this->countTopLevelShowcasePages();
        $expectedPages = count($groups) + count(self::CONTENT_TYPE_SUPPORT_PAGE_SLUGS) + count(StyleguideShowcasePages::subpages());

        $firstRun = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $firstRun->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]));

        $secondRun = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $secondRun->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]));

        self::assertStringContainsString('(0 new, 0 moved,', $secondRun->getDisplay());
        self::assertSame($expectedTopLevelPages, $this->countRows('pages', 'pid = 1 AND deleted = 0'));
        self::assertSame($expectedPages, $this->countRows('pages', 'uid <> 1 AND deleted = 0'));
        // The previous generation is soft-deleted, the live set stays constant.
        self::assertSame(
            $expectedDesiderioElements,
            $this->countRows('tt_content', "deleted = 0 AND CType LIKE 'desiderio_%'")
        );
        self::assertSame(
            $expectedDesiderioElements,
            $this->countRows('tt_content', "deleted = 1 AND CType LIKE 'desiderio_%'")
        );
        self::assertSame($expectedSupportElements, $this->countRows('tt_content', "deleted = 0 AND CType = 'text'"));
        self::assertSame(
            $expectedSupportElements,
            $this->countRows('tt_content', "deleted = 1 AND CType = 'text'")
        );
        self::assertSame(
            0,
            $this->countRows('pages', "deleted = 0 AND slug = '/desiderio-core'")
        );
    }

    public function testSeedSoftDeletesLegacyRootPagesAfterCanonicalTreeExists(): void
    {
        $legacyCorePageUid = null;
        foreach (self::LEGACY_ROOT_PAGE_SLUGS as $index => $slug) {
            $uid = $this->insertLegacyRootPage($slug, $index);
            if ($slug === '/desiderio-core') {
                $legacyCorePageUid = $uid;
            }
        }
        self::assertIsInt($legacyCorePageUid);
        $this->getConnectionPool()->getConnectionForTable('tt_content')->insert('tt_content', [
            'pid' => $legacyCorePageUid,
            'CType' => 'text',
            'header' => 'Legacy core demo',
            'deleted' => 0,
        ]);

        $tester = $this->createCommandTester();
        self::assertSame(Command::SUCCESS, $tester->execute(['--parent' => '1', '--skip-powermail' => true, '--skip-news' => true]), $tester->getDisplay());

        foreach (self::LEGACY_ROOT_PAGE_SLUGS as $slug) {
            self::assertSame(0, $this->countRows('pages', "deleted = 0 AND slug = '" . $slug . "'"), $slug);
            self::assertSame(1, $this->countRows('pages', "deleted = 1 AND slug = '" . $slug . "'"), $slug);
        }
        self::assertSame(0, $this->countRows('tt_content', 'deleted = 0 AND pid = ' . $legacyCorePageUid));
        self::assertSame(1, $this->countRows('tt_content', 'deleted = 1 AND pid = ' . $legacyCorePageUid));
    }

    /**
     * @param list<array{groupId: string, elements: list<array<string, mixed>>}> $groups
     */
    private function countGroupElements(array $groups): int
    {
        $count = 0;
        foreach ($groups as $group) {
            $count += count($group['elements']);
        }

        return $count;
    }

    private function countShowcaseElements(string $ctype, bool $prefix = false): int
    {
        $blocks = StyleguideShowcasePages::homeContent();
        foreach (StyleguideShowcasePages::subpages() as $page) {
            array_push($blocks, ...$page['content']);
        }

        $count = 0;
        foreach ($blocks as $block) {
            // The test installation has no other sites, and the seeder leaves
            // out a block whose items only name sites it lacks (the lab
            // page's "More sites on this TYPO3 installation").
            if (self::onlyNamesOtherSites($block)) {
                continue;
            }
            $blockCtype = $block['ctype'];
            if (($prefix && str_starts_with($blockCtype, $ctype)) || (!$prefix && $blockCtype === $ctype)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @param array<string, mixed> $block
     */
    private static function onlyNamesOtherSites(array $block): bool
    {
        $fields = $block['fields'] ?? null;
        $items = is_array($fields) ? ($fields['items'] ?? null) : null;
        if (!is_array($items) || $items === []) {
            return false;
        }
        foreach ($items as $item) {
            $link = is_array($item) ? ($item['link'] ?? null) : null;
            if (!is_string($link) || preg_match('/^\{\{site:[^}]+\}\}$/', $link) !== 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param list<array{groupId: string, groupTitle: string, elements: list<array<string, mixed>>}> $groups
     * @return list<array{groupId: string, groupTitle: string, elements: list<array<string, mixed>>}>
     */
    private function seededContentTypeGroups(array $groups): array
    {
        $groupsById = [];
        foreach ($groups as $group) {
            $groupsById[(string)$group['groupId']] = $group;
        }

        $seededGroups = [];
        foreach (self::CONTENT_TYPE_GROUP_IDS as $groupId) {
            if (isset($groupsById[$groupId])) {
                $group = $groupsById[$groupId];
                $group['elements'] = array_values(array_filter(
                    $group['elements'],
                    static fn(array $element): bool => !is_string($element['ctype'] ?? null)
                        || !str_contains(strtolower($element['ctype']), 'video')
                ));
                $seededGroups[] = $group;
            }
        }

        return $seededGroups;
    }

    /**
     * Mirrors the seeder: every chapter page gets a benefit-led intro
     * (desiderio_headersection) and a closing CTA where the group defines one.
     *
     * @param list<array{groupId: string|int}> $groups
     */
    private function countChapterFramingElements(array $groups): int
    {
        $count = 0;
        foreach ($groups as $group) {
            if (StyleguideContentGroups::chapterIntro((string)$group['groupId']) !== null) {
                $count++;
            }
            if (StyleguideContentGroups::chapterCta((string)$group['groupId']) !== null) {
                $count++;
            }
        }

        return $count;
    }

    private function countTopLevelShowcasePages(): int
    {
        return count(array_filter(
            StyleguideShowcasePages::subpages(),
            static fn(array $page): bool => ($page['parentSlug'] ?? null) === null
        ));
    }

    private function createCommandTester(): CommandTester
    {
        $command = $this->get(SeedStyleguidePagesCommand::class);
        self::assertInstanceOf(SeedStyleguidePagesCommand::class, $command);

        return new CommandTester($command);
    }

    /**
     * @return array<string, mixed>
     */
    private function fetchPageBySlug(string $slug): array
    {
        $row = $this->getConnectionPool()
            ->getConnectionForTable('pages')
            ->executeQuery('SELECT * FROM pages WHERE deleted = 0 AND slug = ? LIMIT 1', [$slug])
            ->fetchAssociative();

        self::assertIsArray($row, 'Missing page with slug ' . $slug);

        return $row;
    }

    /**
     * @return list<string>
     */
    private function fetchChildSlugs(int $pageUid): array
    {
        $values = $this->getConnectionPool()
            ->getConnectionForTable('pages')
            ->executeQuery('SELECT slug FROM pages WHERE pid = ? AND deleted = 0 ORDER BY sorting', [$pageUid])
            ->fetchFirstColumn();

        $slugs = [];
        foreach ($values as $value) {
            if (is_string($value)) {
                $slugs[] = $value;
            }
        }

        return $slugs;
    }

    private function insertPage(int $pid, string $title, string $slug): int
    {
        $connection = $this->getConnectionPool()->getConnectionForTable('pages');
        $connection->insert('pages', ['pid' => $pid, 'title' => $title, 'slug' => $slug, 'doktype' => 1]);
        $uid = $connection->lastInsertId();
        self::assertTrue(is_numeric($uid));

        return (int)$uid;
    }

    private function insertLegacyRootPage(string $slug, int $index): int
    {
        $connection = $this->getConnectionPool()->getConnectionForTable('pages');
        $connection->insert('pages', [
            'pid' => 1,
            'title' => 'Legacy ' . ltrim($slug, '/'),
            'slug' => $slug,
            'doktype' => 1,
            'deleted' => 0,
            'hidden' => 0,
            'sorting' => ($index + 1) * 16,
        ]);

        $uid = $connection->lastInsertId();
        self::assertTrue(is_numeric($uid));

        return (int)$uid;
    }

    /**
     * @param array<string, mixed> $row
     */
    private function intValue(array $row, string $key): int
    {
        $value = $row[$key] ?? null;
        if (is_int($value)) {
            return $value;
        }
        if (is_string($value) && is_numeric($value)) {
            return (int)$value;
        }

        return 0;
    }

    private function countRows(string $table, string $where = '1=1'): int
    {
        $count = $this->getConnectionPool()
            ->getConnectionForTable($table)
            ->executeQuery('SELECT COUNT(*) FROM ' . $table . ' WHERE ' . $where)
            ->fetchOne();

        return is_numeric($count) ? (int)$count : 0;
    }
}
