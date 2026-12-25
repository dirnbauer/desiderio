<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Command;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\ParameterType;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Core\Configuration\FlexForm\FlexFormTools;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks;
use Webconsulting\Desiderio\Data\StyleguideContentGroups;
use Webconsulting\Desiderio\Data\StyleguideShowcasePages;
use Webconsulting\Desiderio\Library\CoreContentElements;
use Webconsulting\Desiderio\Seeding\BlogPageTreeSeeder;
use Webconsulting\Desiderio\Seeding\CollectionCleanupService;
use Webconsulting\Desiderio\Seeding\ContentBlockCollectionMap;
use Webconsulting\Desiderio\Seeding\ContentElementSeeder;
use Webconsulting\Desiderio\Seeding\DatabaseSchemaHelper;
use Webconsulting\Desiderio\Seeding\DemoLinkMap;
use Webconsulting\Desiderio\Seeding\DesiderioContentCleaner;
use Webconsulting\Desiderio\Seeding\LiveWorkspaceQueryHelper;
use Webconsulting\Desiderio\Seeding\SeedPageUpserter;
use Webconsulting\Desiderio\Seeding\StarterContentBuilder;
use Webconsulting\Desiderio\Seeding\StyleguideCollectionAliasPolicy;
use Webconsulting\Desiderio\Seeding\StyleguideDemoValueGenerator;
use Webconsulting\Desiderio\Seeding\StyleguideFixtureResolver;
use Webconsulting\Desiderio\Seeding\StyleguidePageFilter;

/**
 * @phpstan-import-type ShowcasePage from ShowcaseBlocks
 * @phpstan-import-type ShowcaseBlock from ShowcaseBlocks
 * @phpstan-type PlannedPage array{title: string, parent: string|null, linkKey: string, elements: int, content: array<array-key, mixed>, formerSlugs: list<string>}
 */
#[AsCommand(
    name: 'desiderio:styleguide:seed',
    description: 'Create or update shadcn styled Desiderio content element test pages below a parent page.'
)]
final class SeedStyleguidePagesCommand extends Command
{
    public const int DEFAULT_PARENT_PID = 505;
    private const string STYLEGUIDE_FAL_FOLDER = 'desiderio-styleguide';

    /**
     * Core CTypes additionally cleared on seeder-owned showcase subpages so
     * legacy non-desiderio demo content does not linger next to the seeded
     * blocks. Never applied to the root page, which may hold other content.
     * The blog plugins cover the seeded category/tag helper pages.
     */
    private const array SHOWCASE_ADDITIONAL_CLEANUP_CTYPES = ['text', 'textmedia', 'html', 'bullets', 'blog_posts', 'blog_category', 'blog_tag'];

    private const string CONTENT_TYPES_PAGE_TITLE = 'Content types';
    private const string CONTENT_TYPES_PAGE_SLUG = '/desiderio/content-elements';
    // First below Product, before Themes and Tech facts.
    private const int CONTENT_TYPES_PAGE_SORTING = 24;

    /**
     * Canonical public content-type chapters, in the same order as the cleaned
     * live tree below /desiderio/content-elements. TYPO3 core elements are deliberately not
     * part of this public menu.
     */
    private const array CONTENT_TYPE_GROUP_SLUGS = [
        'hero' => 'hero-landing-intros',
        'navigation' => 'navigation-wayfinding',
        'content' => 'content-editorial',
        'features' => 'features-benefits',
        'pricing' => 'plans-pricing',
        'social-proof' => 'trust-social-proof',
        'team' => 'people-team',
        'data' => 'data-dashboards',
        'conversion' => 'leads-conversion',
        'footer' => 'footers-utility-areas',
    ];

    /**
     * One house preset per content-type chapter so the seeded tree doubles as
     * a live theme showcase. Applied via pages.tx_desiderio_shadcn_preset and
     * picked up by the body tag TypoScript (levelfield slide). Every key of
     * CONTENT_TYPE_GROUP_SLUGS must appear here — ContentTypeChapterPresetTest
     * enforces it, which is what makes presetForContentTypeGroup() total.
     */
    private const array CONTENT_TYPE_GROUP_PRESETS = [
        'hero' => 'lagoon',
        'navigation' => 'gold',
        'content' => 'aurora',
        'features' => 'ember',
        'pricing' => 'midnight',
        'social-proof' => 'blossom',
        'team' => 'citrus',
        'data' => 'b27GcrRo',
        'conversion' => 'marine',
        'footer' => 'bloom',
    ];

    /**
     * What visitors read for a chapter preset: the name its card has on the
     * themes page, never the identifier (a create-page id such as b27GcrRo
     * means nothing to a reader). ContentTypeChapterPresetTest checks that
     * every chapter preset has a name and that the themes page uses it.
     */
    private const array PRESET_NAMES = [
        'b6G5977cw' => 'Lyra mono olive',
        'b0' => 'Default neutral',
        'b27GcrRo' => 'Rhea modern neutral',
        'b4hb38Fyj' => 'Olive product system',
        'b3IWPgRwnI' => 'Mist dashboard',
        'aurora' => 'Aurora',
        'marine' => 'Marine',
        'forest' => 'Forest',
        'ember' => 'Ember',
        'bloom' => 'Bloom',
        'lagoon' => 'Lagoon',
        'gold' => 'Gold',
        'midnight' => 'Midnight',
        'blossom' => 'Blossom',
        'citrus' => 'Citrus',
    ];

    /**
     * Pages owned by other seeders, keyed by their existing slug.
     * Each demo belongs below its extension page and keeps its URL.
     *
     * @var array<string, array{0: string, 1: int}>
     */
    private const array PAGE_PLACEMENT = [
        '/desiderio/innesto/demo' => ['desiderio/innesto', 128],
        '/news' => ['resources', 16],
        '/extensions/powermail/forms' => ['extensions/powermail', 128],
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

    /**
     * @var list<array{title: string, slug: string, parentTarget: string, linkTarget: string, header: string, bodytext: string}>
     */
    private const array CONTENT_TYPE_SUPPORT_PAGES = [
        [
            'title' => 'Wayfinding patterns',
            'slug' => '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns',
            'parentTarget' => 'chapter-navigation',
            'linkTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns',
            'header' => 'Breadcrumb demo: level 1 of 4',
            'bodytext' => '<p>These pages show the page breadcrumb. The trail above has <strong>three crumbs</strong>: the home icon, the parent chapter and this page. A short trail is shown in full.</p><p>Go one level deeper: <a href="{{page:desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails}}">Breadcrumb trails</a>.</p>',
        ],
        [
            'title' => 'Breadcrumb trails',
            'slug' => '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails',
            'parentTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns',
            'linkTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails',
            'header' => 'Breadcrumb demo: level 2 of 4',
            'bodytext' => '<p>The trail above now has <strong>four crumbs</strong>. This is the longest trail that is still shown in full.</p><p>Go one level deeper: <a href="{{page:desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour}}">Truncation behaviour</a>.</p>',
        ],
        [
            'title' => 'Truncation behaviour',
            'slug' => '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour',
            'parentTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails',
            'linkTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour',
            'header' => 'Breadcrumb demo: level 3 of 4',
            'bodytext' => '<p>Five crumbs are over the limit, so the trail above is shortened for the first time: <strong>home icon / &hellip; / parent / current page</strong>. Screen readers announce the ellipsis with a translated label (&ldquo;More pages&rdquo; / &ldquo;Weitere Seiten&rdquo;). The current page is plain text, never a link.</p><p>Go one level deeper: <a href="{{page:desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour/deeply-nested-example}}">Deeply nested example</a>.</p>',
        ],
        [
            'title' => 'Deeply nested example',
            'slug' => '/desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour/deeply-nested-example',
            'parentTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour',
            'linkTarget' => 'desiderio/content-elements/navigation-wayfinding/wayfinding-patterns/breadcrumb-trails/truncation-behaviour/deeply-nested-example',
            'header' => 'Breadcrumb demo: level 4 of 4',
            'bodytext' => '<p>This is the deepest page of the demo. The rootline has <strong>six crumbs</strong>, and the ellipsis now hides three pages at once. However deep the tree grows, the trail always shows four items: home icon, ellipsis, parent and current page.</p>',
        ],
    ];

    private readonly StyleguideCollectionAliasPolicy $collectionAliasPolicy;
    private ?BlogPageTreeSeeder $blogPageTreeSeeder = null;
    private ?SeedPageUpserter $pageUpserter = null;
    private ?DesiderioContentCleaner $contentCleaner = null;
    private ?ContentElementSeeder $contentElementSeeder = null;
    private ?StyleguideFixtureResolver $fixtureResolver = null;
    private ?StarterContentBuilder $starterContentBuilder = null;

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly Context $context,
        private readonly StorageRepository $storageRepository,
        private readonly DatabaseSchemaHelper $databaseSchema,
        private ?PowermailDemoSeeder $powermailDemoSeeder = null,
        private ?NewsDemoSeeder $newsDemoSeeder = null,
        private readonly StyleguideDemoValueGenerator $demoValueGenerator = new StyleguideDemoValueGenerator(),
        ?StyleguideCollectionAliasPolicy $collectionAliasPolicy = null,
    ) {
        parent::__construct();
        $this->collectionAliasPolicy = $collectionAliasPolicy ?? new StyleguideCollectionAliasPolicy($this->databaseSchema);
    }

    protected function configure(): void
    {
        $this
            ->addOption(
                'parent',
                null,
                InputOption::VALUE_REQUIRED,
                'Parent page uid for the generated content element test pages.',
                (string)self::DEFAULT_PARENT_PID
            )
            ->addOption(
                'dry-run',
                null,
                InputOption::VALUE_NONE,
                'Only print the planned pages and content element count.'
            )
            ->addOption(
                'pages',
                null,
                InputOption::VALUE_REQUIRED,
                'Reseed only these pages: comma-separated page uids or slugs as the seeder writes them '
                . '(for example "/pricing/how-we-earn,/desiderio/content-elements/hero-landing-intros"; "home" or "/" is the parent page). '
                . 'The other pages are only looked up, never written; the Powermail and news demos, the legacy page cleanup and '
                . 'the menu placement are skipped. Reseeding a page deletes its translated content too: pass the uids of the '
                . 'final "Reseeded pages:" line to sitepackage:content:translate --pages=<uids> to re-create them.'
            )
            ->addOption(
                'skip-powermail',
                null,
                InputOption::VALUE_NONE,
                'Do not create the optional powermail demo form pages, even when powermail is installed.'
            )
            ->addOption(
                'skip-news',
                null,
                InputOption::VALUE_NONE,
                'Do not create the optional news demo section, even when georgringer/news is installed.'
            )
            ->addOption(
                'include-video',
                null,
                InputOption::VALUE_NONE,
                'Opt in to seeding video content elements. Video components and generation tools remain available.'
            )
            ->addOption(
                'powermail-storage-pid',
                null,
                InputOption::VALUE_REQUIRED,
                'Storage page uid for generated powermail form records. Defaults to the generated Desiderio Powermail Lab page.',
                '0'
            )
            ->addOption(
                'powermail-german-language',
                null,
                InputOption::VALUE_REQUIRED,
                'sys_language_uid used for German powermail demo translations.',
                '1'
            );
        ProductionContextGuard::addOption($this);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $parentPid = (int)$input->getOption('parent');
        $dryRun = (bool)$input->getOption('dry-run');
        $skipPowermail = (bool)$input->getOption('skip-powermail');
        $skipNews = (bool)$input->getOption('skip-news');
        $includeVideo = (bool)$input->getOption('include-video');
        $powermailStoragePid = $this->getIntegerInputOption($input, 'powermail-storage-pid');
        $powermailGermanLanguageUid = $this->getIntegerInputOption($input, 'powermail-german-language');

        $workspaceId = (int)$this->context->getPropertyFromAspect('workspace', 'id', 0);
        if ($workspaceId !== 0) {
            $io->error(sprintf(
                'Refusing to seed inside workspace #%d. The seeder writes live records and bypasses workspace overlays. Switch to the live workspace before running this command.',
                $workspaceId
            ));

            return self::FAILURE;
        }
        if (!ProductionContextGuard::allows($input, $io)) {

            return self::FAILURE;
        }
        $groups = $this->contentTypeGroups(StyleguideContentGroups::getGroupsWithFixtures());
        // A chapter's meta description states how many elements the group has,
        // counted before the video filter below: the video elements belong to
        // the group whether or not this run seeds a demo of them, and the
        // chapter intro and the content elements hub state the same number.
        $groupSizes = [];
        foreach ($groups as $unfilteredGroup) {
            $groupSizes[(string)$unfilteredGroup['groupId']] = count($unfilteredGroup['elements']);
        }
        // With EXT:blog installed the success stories seed as real blog posts
        // and get hidden category/tag listing pages for their metadata badges.
        $blogAvailable = $this->isBlogSchemaAvailable();
        $showcasePages = StyleguideShowcasePages::subpages();
        if ($blogAvailable) {
            $showcasePages = array_merge($showcasePages, StyleguideShowcasePages::blogSupportPages());
        }
        if (!$includeVideo) {
            foreach ($groups as &$group) {
                $group['elements'] = array_values(array_filter(
                    $group['elements'],
                    static fn(array $element): bool => !str_contains(strtolower((string)$element['ctype']), 'video'),
                ));
            }
            unset($group);
            foreach ($showcasePages as &$showcasePage) {
                $showcasePage['content'] = array_values(array_filter(
                    $showcasePage['content'],
                    static fn(array $block): bool => !str_contains(strtolower((string)$block['ctype']), 'video'),
                ));
            }
            unset($showcasePage);
        }
        $totalElements = array_sum(array_map(
            static fn(array $group): int => count($group['elements']),
            $groups
        )) + $this->countChapterFramingElements($groups) + count(self::CONTENT_TYPE_SUPPORT_PAGES) + StyleguideShowcasePages::contentElementCount();

        // --pages: only the selected pages are written. Every other planned
        // page is looked up once here, read-only, so links to it resolve.
        $pageFilter = null;
        $existingUids = [];
        $pagesOption = $input->getOption('pages');
        if (is_string($pagesOption)) {
            $plan = $this->buildPagePlan($groups, $showcasePages, $blogAvailable);
            $existingUids = $this->lookUpPlannedPages($plan, $parentPid, $this->databaseSchema->getColumnNames('pages'));
            try {
                $pageFilter = StyleguidePageFilter::fromSelectors(
                    $pagesOption,
                    array_keys($plan),
                    $existingUids,
                    $this->languagePathPrefixes($parentPid)[0]
                );
            } catch (\InvalidArgumentException $exception) {
                $io->error($exception->getMessage());

                return self::FAILURE;
            }
            $missing = $pageFilter->missingDependencies(
                array_map(static fn(array $entry): ?string => $entry['parent'], $plan),
                $existingUids,
                $this->linkedPlanSlugs($plan, $pageFilter)
            );
            if ($missing !== []) {
                $io->error(sprintf(
                    'The selected pages need these pages, which do not exist yet: %s. Run a full seed first (without --pages), or add them to --pages.',
                    implode(', ', $missing)
                ));

                return self::FAILURE;
            }
            if ($dryRun) {
                $io->title('Desiderio styleguide seed dry run (selected pages)');
                $io->listing(array_map(
                    static fn(string $slug): string => sprintf(
                        '%s (%s, %s): %d elements',
                        $plan[$slug]['title'],
                        $slug,
                        ($existingUids[$slug] ?? null) === null ? 'new page' : 'uid ' . $existingUids[$slug],
                        $plan[$slug]['elements']
                    ),
                    $pageFilter->slugs()
                ));
                $retiring = self::retirementListing(StyleguideShowcasePages::retiredPages(), $pageFilter->includes(...));
                if ($retiring !== []) {
                    $io->listing($retiring);
                }
                $io->success(sprintf(
                    'Would reseed %d selected pages and %d content elements below page uid %d.',
                    count($pageFilter->slugs()),
                    array_sum(array_map(static fn(string $slug): int => $plan[$slug]['elements'], $pageFilter->slugs())),
                    $parentPid
                ));

                return self::SUCCESS;
            }
            // The global side steps belong to a full seed.
            $skipPowermail = true;
            $skipNews = true;
        }

        if ($dryRun) {
            $io->title('Desiderio styleguide seed dry run');
            $listing = [];
            $listing[] = sprintf('Homepage (on parent page): %d marketing elements', count(StyleguideShowcasePages::homeContent()));
            $listing[] = sprintf('%s overview: %d content-type chapters', self::CONTENT_TYPES_PAGE_TITLE, count($groups));
            foreach ($showcasePages as $page) {
                $listing[] = sprintf('%s: %d elements', $page['title'], count($page['content']));
            }
            foreach ($groups as $index => $group) {
                $listing[] = sprintf(
                    '%s: %d elements — theme "%s"',
                    $group['groupTitle'],
                    count($group['elements']),
                    $this->presetForContentTypeGroup((string)$group['groupId'])
                );
            }
            foreach (self::CONTENT_TYPE_SUPPORT_PAGES as $page) {
                $listing[] = sprintf('%s: 1 breadcrumb demo element', $page['title']);
            }
            array_push($listing, ...self::retirementListing(StyleguideShowcasePages::retiredPages(), static fn(string $slug): bool => true));
            $io->listing($listing);
            if (!$skipPowermail) {
                $powermailForms = $this->getPowermailDemoSeeder()->getDemoForms();
                $io->listing(array_map(
                    static fn(array $form): string => sprintf('Powermail demo: %s', $form['pageTitleEn']),
                    $powermailForms
                ));
            }
            if (!$skipNews) {
                $io->listing(array_map(
                    static fn(array $news): string => sprintf('News demo: %s', $news['title']),
                    $this->getNewsDemoSeeder()->getDemoNews()
                ));
            }
            $io->success(sprintf(
                'Would create or update %d styleguide pages and %d content elements below page uid %d%s.',
                count($groups) + count(self::CONTENT_TYPE_SUPPORT_PAGES) + count($showcasePages),
                $totalElements,
                $parentPid,
                $skipPowermail ? '' : sprintf(', plus %d powermail demo forms with EN/DE pages if powermail tables are available', count($this->getPowermailDemoSeeder()->getDemoForms()))
            ));

            return self::SUCCESS;
        }

        $pageColumns = $this->databaseSchema->getColumnNames('pages');
        $contentColumns = $this->databaseSchema->getColumnNames('tt_content');
        $createdPages = 0;
        $createdContentElements = 0;
        $now = time();

        $pageUpserter = $this->getPageUpserter();
        $contentCleaner = $this->getContentCleaner();
        $contentElementSeeder = $this->getContentElementSeeder();

        $linkTargets = [];
        $movedPages = 0;
        // The uids this run wrote, for the translate command (--pages mode).
        $reseededUids = [];
        $isSelected = static fn(string $slug): bool => $pageFilter === null || $pageFilter->includes($slug);
        /** @var list<array{pageUid: int, ctype: string, name: string, fixture: array<string, mixed>, sorting: int}> $chapterContent */
        $chapterContent = [];

        // Its nav title and abstract come from the showcase definition of the
        // page (StyleguideShowcasePages), written further down in this run.
        $contentTypesPageAttributes = [
            ...$this->buildSeoPageAttributes(
                self::CONTENT_TYPES_PAGE_TITLE,
                'Desiderio content elements in 10 chapters: heroes, navigation, editorial content, features, pricing, trust, team, data, conversion and footers.'
            ),
        ];
        if ($isSelected(self::CONTENT_TYPES_PAGE_SLUG)) {
            // Found wherever the menu put it (below Product, see PAGE_PLACEMENT).
            $contentTypesPageUid = $pageUpserter->findExistingPageUid(
                $parentPid,
                self::CONTENT_TYPES_PAGE_TITLE,
                self::CONTENT_TYPES_PAGE_SLUG,
                $pageColumns
            ) ?? $pageUpserter->findPageBySlugBelow($parentPid, self::CONTENT_TYPES_PAGE_SLUG, $pageColumns);
            if ($contentTypesPageUid === null) {
                $contentTypesPageUid = $pageUpserter->create(
                    $parentPid,
                    self::CONTENT_TYPES_PAGE_TITLE,
                    self::CONTENT_TYPES_PAGE_SLUG,
                    self::CONTENT_TYPES_PAGE_SORTING,
                    $now,
                    $pageColumns,
                    $contentTypesPageAttributes
                );
                $createdPages++;
            } else {
                $pageUpserter->update(
                    $contentTypesPageUid,
                    self::CONTENT_TYPES_PAGE_TITLE,
                    self::CONTENT_TYPES_PAGE_SLUG,
                    self::CONTENT_TYPES_PAGE_SORTING,
                    $now,
                    $pageColumns,
                    $contentTypesPageAttributes
                );
            }
            $linkTargets['desiderio/content-elements'] = $contentTypesPageUid;
            if ($pageFilter !== null) {
                $reseededUids[$contentTypesPageUid] = true;
            }
        } else {
            // Looked up only: missingDependencies() made sure it exists when
            // a selected page below it needs it.
            $contentTypesPageUid = $existingUids[self::CONTENT_TYPES_PAGE_SLUG] ?? 0;
            if ($contentTypesPageUid > 0) {
                $linkTargets['desiderio/content-elements'] = $contentTypesPageUid;
            }
        }

        foreach ($groups as $index => $group) {
            $title = (string)$group['groupTitle'];
            $groupId = (string)$group['groupId'];
            $slug = $this->contentTypeSlugForGroup($groupId);
            $sorting = ($index + 1) * 256;
            if (!$isSelected($slug)) {
                if (($existingUids[$slug] ?? null) !== null) {
                    $linkTargets['chapter-' . $groupId] = $existingUids[$slug];
                }
                continue;
            }

            $preset = $this->presetForContentTypeGroup($groupId);
            // The title stays the group title of the content wizard; the
            // menu names what the elements are for.
            $chapterPage = StyleguideContentGroups::chapterPage($groupId);
            $pageAttributes = [
                'tx_desiderio_shadcn_preset' => $preset,
                ...($chapterPage === null ? [] : ['nav_title' => $chapterPage['navTitle'], 'abstract' => $chapterPage['abstract']]),
                ...$this->buildSeoPageAttributes($title, sprintf(
                    '%s: %d Desiderio content elements for TYPO3 v14, each with demo content. This chapter uses the %s theme preset.',
                    $title,
                    $groupSizes[$groupId] ?? count($group['elements']),
                    $this->presetName($preset)
                )),
            ];

            $pageUid = $pageUpserter->findExistingPageUid($contentTypesPageUid, $title, $slug, $pageColumns);
            if ($pageUid === null) {
                $pageUid = $pageUpserter->create($contentTypesPageUid, $title, $slug, $sorting, $now, $pageColumns, $pageAttributes);
                $createdPages++;
            } else {
                $pageUpserter->update($pageUid, $title, $slug, $sorting, $now, $pageColumns, $pageAttributes);
            }

            $linkTargets['chapter-' . $groupId] = $pageUid;
            $reseededUids[$pageUid] = true;

            $contentCleaner->softDeleteSeededContent($pageUid, $now, [], true);

            // The chapter content is inserted once every seeded page exists,
            // so {{page:<slug>}} placeholders in fixtures resolve to any of
            // them (a sitemap demo links pages created further down).
            // Benefit-led chapter intro above the element demos (sorting 128
            // slots it before the first demo at 256).
            $chapterIntro = StyleguideContentGroups::chapterIntro($groupId);
            if ($chapterIntro !== null) {
                $chapterContent[] = ['pageUid' => $pageUid, 'ctype' => 'desiderio_headersection', 'name' => 'Chapter intro', 'fixture' => $chapterIntro, 'sorting' => 128];
            }

            foreach ($group['elements'] as $elementIndex => $element) {
                $chapterContent[] = [
                    'pageUid' => $pageUid,
                    'ctype' => (string)$element['ctype'],
                    'name' => (string)$element['name'],
                    'fixture' => $element['fixture'],
                    'sorting' => ($elementIndex + 1) * 256,
                ];
            }

            // Closing conversion banner below the demos.
            $chapterCta = StyleguideContentGroups::chapterCta($groupId);
            if ($chapterCta !== null) {
                $chapterContent[] = [
                    'pageUid' => $pageUid,
                    'ctype' => 'desiderio_ctabanner',
                    'name' => 'Chapter CTA',
                    'fixture' => $chapterCta,
                    'sorting' => (count($group['elements']) + 1) * 256 + 128,
                ];
            }
        }

        $supportPageBlocks = $this->seedContentTypeSupportPages(
            $contentTypesPageUid,
            $linkTargets,
            $pageColumns,
            $pageUpserter,
            $now,
            $createdPages,
            $isSelected,
            $existingUids
        );
        foreach (array_keys($supportPageBlocks) as $supportPageUid) {
            $reseededUids[$supportPageUid] = true;
        }

        // Marketing showcase: subpages first (so internal links resolve), then
        // homepage content on the parent page itself, then subpage content.
        $linkTargets['home'] = $parentPid;
        $showcaseBlocks = [];
        $blogPostsToRelate = [];
        // Pages another package owns that lead a showcase page's children
        // (the skill search below the skills hub). Read only: never written,
        // moved or hidden; the seeded siblings sort after them.
        $leadingPlacements = $this->leadingChildPlacements(StyleguideShowcasePages::leadingChildPages(), $parentPid, $pageColumns);
        foreach ($showcasePages as $index => $page) {
            if (!$isSelected($page['slug'])) {
                if (($existingUids[$page['slug']] ?? null) !== null) {
                    $linkTargets[ltrim($page['slug'], '/')] = $existingUids[$page['slug']];
                }
                continue;
            }
            $sorting = $page['slug'] === self::CONTENT_TYPES_PAGE_SLUG
                ? self::CONTENT_TYPES_PAGE_SORTING
                : ($index + 1) * 16;
            $pageAttributes = [
                'nav_title' => $page['navTitle'],
                'abstract' => $page['abstract'],
                ...$this->buildSeoPageAttributes($page['title'], $page['description']),
            ];
            // A page that declares its SEO title owns it; an empty one clears
            // what an older seed or an editor left, so the page title shows.
            if (isset($page['seoTitle'])) {
                $pageAttributes['seo_title'] = $page['seoTitle'];
            }
            if (isset($page['subtitle'])) {
                $pageAttributes['subtitle'] = $page['subtitle'];
            }
            // A page that opens with a hero leads with it: the hero's headline
            // is what a visitor reads first, so the page title stays for
            // screen readers only and the breadcrumb keeps the place.
            $pageAttributes['tx_desiderio_h1_sronly'] = self::opensWithHero($page['content']) ? 1 : 0;
            if (isset($page['pageTsConfig'])) {
                $pageAttributes['TSconfig'] = $page['pageTsConfig'];
            }
            if (isset($page['noSearch'])) {
                $pageAttributes['no_search'] = (int)$page['noSearch'];
            }
            if ($page['hideInNav'] ?? false) {
                $pageAttributes['nav_hide'] = 1;
            }
            // A page that needs its own template says so (the themes page
            // renders a generated overview above the content area). Only
            // backend_layout is set, never backend_layout_next_level: the
            // special template belongs to this page, not to its subtree.
            if (isset($page['backendLayout'])) {
                $pageAttributes['backend_layout'] = $page['backendLayout'];
            }

            $blogMeta = $page['blog'] ?? null;
            if ($blogAvailable && (($page['blogList'] ?? false) || is_array($blogMeta))) {
                $pageAttributes['backend_layout'] = BlogPageTreeSeeder::DEFAULT_BACKEND_LAYOUT;
                $pageAttributes['backend_layout_next_level'] = BlogPageTreeSeeder::DEFAULT_BACKEND_LAYOUT;
            }
            if ($blogAvailable && is_array($blogMeta)) {
                $publishDate = $this->getBlogPageTreeSeeder()->timestampFromDate($blogMeta['publishDate']);
                $pageAttributes['doktype'] = BlogPageTreeSeeder::BLOG_POST_DOKTYPE;
                $pageAttributes['publish_date'] = $publishDate;
                $pageAttributes['crdate_month'] = (int)date('n', $publishDate);
                $pageAttributes['crdate_year'] = (int)date('Y', $publishDate);
                $pageAttributes['comments_active'] = 1;
            }

            // Child pages (e.g. the success stories) live below their parent
            // showcase page; the parent is defined earlier in the list.
            $pagePid = $parentPid;
            $parentSlug = $page['parentSlug'] ?? null;
            if (is_string($parentSlug) && isset($linkTargets[$parentSlug])) {
                $pagePid = $linkTargets[$parentSlug];
            }
            $leading = is_string($parentSlug) ? ($leadingPlacements[$parentSlug] ?? null) : null;
            if ($leading !== null && $leading['pid'] === $pagePid) {
                $sorting = self::sortingAfterLeadingChild($sorting, $leading['sorting']);
            }

            $pageUid = $pageUpserter->findExistingPageUid($pagePid, $page['title'], $page['slug'], $pageColumns);
            if ($pageUid === null) {
                // A page the menu moved (Themes below Product) or renamed (an
                // AI feature from /features/<x> to /ai/<x>) keeps its uid, its
                // content and its translations: found anywhere below the root,
                // it moves here.
                $formerSlug = null;
                $pageUid = $pageUpserter->findPageBySlugBelow($parentPid, $page['slug'], $pageColumns);
                foreach ($page['formerSlugs'] ?? [] as $candidate) {
                    if ($pageUid !== null) {
                        break;
                    }
                    $pageUid = $pageUpserter->findPageBySlugBelow($parentPid, $candidate, $pageColumns);
                    $formerSlug = $pageUid !== null ? $candidate : null;
                }
                if ($pageUid !== null) {
                    $pageUpserter->move($pageUid, $pagePid, $sorting, $now, $pageColumns);
                    if ($formerSlug !== null) {
                        $pageUpserter->renameTranslationSlugs($pageUid, $formerSlug, $page['slug'], $pageColumns);
                    }
                    $movedPages++;
                }
            }
            if ($pageUid === null) {
                $pageUid = $pageUpserter->create($pagePid, $page['title'], $page['slug'], $sorting, $now, $pageColumns, $pageAttributes);
                $createdPages++;
            } else {
                $pageUpserter->update($pageUid, $page['title'], $page['slug'], $sorting, $now, $pageColumns, $pageAttributes);
                // Each language renders its own copy of the page template.
                $pageUpserter->syncTranslationLayout($pageUid, $pageAttributes, $pageColumns);
            }

            // Translations keep the slug they were created with. A page found
            // by its current slug would otherwise leave a language on a former
            // path, which is how /desiderio/typo3-v14-strategy/ survived.
            foreach ($page['formerSlugs'] ?? [] as $formerSlug) {
                if (is_string($formerSlug) && $formerSlug !== '') {
                    $pageUpserter->renameTranslationSlugs($pageUid, $formerSlug, $page['slug'], $pageColumns);
                }
            }

            if ($blogAvailable && is_array($blogMeta)) {
                $blogPostsToRelate[] = ['postUid' => $pageUid, 'storagePid' => $pagePid, 'meta' => $blogMeta];
            }

            $linkTargets[ltrim($page['slug'], '/')] = $pageUid;
            $reseededUids[$pageUid] = true;
            $showcaseBlocks[$pageUid] = $page['content'];
            if ($blogAvailable && ($page['blogList'] ?? false)) {
                // The list page leads with the paginated post list.
                array_unshift($showcaseBlocks[$pageUid], ['ctype' => 'blog_posts', 'colPos' => 0, 'fields' => []]);
            }
        }

        $deletedLegacyPages = $pageFilter === null
            ? $this->softDeleteLegacyRootPages($parentPid, self::LEGACY_ROOT_PAGE_SLUGS, $now, $pageColumns, $contentCleaner)
            : 0;
        // Pages that gave way to others go once their successor is written:
        // in a full run always, with --pages when the successor is selected.
        $retirement = $this->retireShowcasePages(
            StyleguideShowcasePages::retiredPages(),
            $linkTargets,
            $isSelected,
            $parentPid,
            $now,
            $pageColumns,
            $contentCleaner
        );

        // Categories and tags live next to the posts on their list page so the
        // whole blog section stays inside the seeded subtree.
        foreach ($blogPostsToRelate as $blogPost) {
            $seeder = $this->getBlogPageTreeSeeder();
            $categoryUids = $seeder->ensureCategories($blogPost['storagePid'], $blogPost['meta']['categories']);
            $tagUids = $seeder->ensureTags($blogPost['storagePid'], $blogPost['meta']['tags']);
            $seeder->replaceCategoryRelations(
                $blogPost['postUid'],
                $seeder->mapTitlesToUids($blogPost['meta']['categories'], $categoryUids)
            );
            $seeder->replaceTagRelations(
                $blogPost['postUid'],
                $seeder->mapTitlesToUids($blogPost['meta']['tags'], $tagUids)
            );
        }

        // The Powermail demo pages come before any content, so showcase links
        // to them (the strategy page's "Book a call") resolve on the first run.
        $powermailSummary = ['pages' => 0, 'forms' => 0, 'skipped' => true];
        if (!$skipPowermail) {
            // Reuse the overview at its current depth. PAGE_PLACEMENT moves
            // it and its translations together after seeding.
            $formsUid = $pageUpserter->findPageBySlugBelow($parentPid, '/extensions/powermail/forms', $pageColumns);
            $formsParent = $formsUid === null ? null : $pageUpserter->parentOf($formsUid);
            $powermailSummary = $this->getPowermailDemoSeeder()->seed(
                $formsParent ?? $parentPid,
                $powermailStoragePid,
                $powermailGermanLanguageUid,
                $now,
                $io
            );
        }

        if ($isSelected(StyleguidePageFilter::HOME_SLUG)) {
            $showcaseBlocks[$parentPid] = StyleguideShowcasePages::homeContent();
            if ($pageFilter !== null) {
                $reseededUids[$parentPid] = true;
            }
        }
        // Placeholder links (example.com, made-up social profiles) go to the
        // demo page that fits them or become plain text (DemoLinkMap); its
        // targets are resolved with the rest, because generated values that
        // the fixture resolver fills in later are mapped too.
        foreach ($chapterContent as $index => $content) {
            $chapterContent[$index]['fixture'] = DemoLinkMap::rewrite($content['fixture']);
        }
        $linkTargets = $this->addSeededPageLinkTargets(
            $linkTargets,
            $parentPid,
            [$chapterContent, $supportPageBlocks, $showcaseBlocks, DemoLinkMap::placeholders()]
        );
        $siteRoots = $this->siteRootPages();
        $linkTargets = $this->addSiteLinkTargets(
            $linkTargets,
            $siteRoots,
            [$chapterContent, $supportPageBlocks, $showcaseBlocks],
            $pageUpserter,
            $pageColumns
        );
        // A {{page:}} target that does not exist becomes a link to the
        // Desiderio repository. Say so, so a page another package owns (the
        // skill search) can be created first and the pages reseeded.
        $unresolved = self::unresolvedPagePlaceholders([$chapterContent, $supportPageBlocks, $showcaseBlocks], $linkTargets);
        if ($unresolved !== []) {
            $io->warning(sprintf(
                'These link targets do not exist below page uid %d, so their links point to the Desiderio repository: %s. Create the pages, then reseed the pages that link to them.',
                $parentPid,
                implode(', ', $unresolved)
            ));
        }

        foreach ($chapterContent as $content) {
            $insert = $this->getFixtureResolver()->buildContentInsert(
                $content['pageUid'],
                $content['ctype'],
                $content['name'],
                $this->substituteLinkPlaceholdersInFields($content['fixture'], $linkTargets),
                $content['sorting'],
                $now,
                $contentColumns
            );
            // The resolver fills fields the fixture leaves empty with demo
            // values; their placeholder links are mapped here.
            $contentElementSeeder->insert($content['pageUid'], $now, $this->mapDemoLinks($insert, $linkTargets));
            $createdContentElements++;
        }

        foreach ($supportPageBlocks as $pageUid => $blocks) {
            $contentCleaner->softDeleteSeededContent($pageUid, $now, ['text'], true);
            foreach ($blocks as $blockIndex => $block) {
                $block = $this->substituteLinkPlaceholders($block, $linkTargets);
                $contentData = $this->getStarterContentBuilder()->buildContentInsert(
                    $pageUid,
                    $block,
                    ($blockIndex + 1) * 256,
                    $now,
                    $contentColumns
                );
                $contentData = $this->mapDemoLinks($contentData, $linkTargets);

                $contentElementSeeder->insert($pageUid, $now, $contentData);
                $createdContentElements++;
            }
        }

        foreach ($showcaseBlocks as $pageUid => $blocks) {
            // Showcase subpages are fully seeder-owned: clear leftover core
            // demo content (e.g. legacy text/textmedia articles) as well. The
            // root page may carry other site content, so it only gets the
            // regular desiderio_% cleanup.
            $additionalCTypes = $pageUid === $parentPid ? [] : self::SHOWCASE_ADDITIONAL_CLEANUP_CTYPES;
            $contentCleaner->softDeleteSeededContent($pageUid, $now, $additionalCTypes, true);
            foreach ($blocks as $blockIndex => $block) {
                $block = $this->resolveSitePlaceholders($block, $siteRoots);
                if ($block === null) {
                    continue;
                }
                $block = $this->substituteLinkPlaceholders($block, $linkTargets);
                $contentData = $this->getStarterContentBuilder()->buildContentInsert(
                    $pageUid,
                    $block,
                    ($blockIndex + 1) * 256,
                    $now,
                    $contentColumns
                );
                $contentData = $this->mapDemoLinks($contentData, $linkTargets);

                $contentElementSeeder->insert($pageUid, $now, $contentData);
                $createdContentElements++;
            }
        }

        // First-level pages another package owns (the site package's Download
        // page) open with the showcase's sales hero. Only the showcase's own
        // elements there are replaced; the page's content stays below.
        foreach (StyleguideShowcasePages::adoptedHeroes() as $slug => $hero) {
            if (!$isSelected($slug)) {
                continue;
            }
            $adoptedUid = $pageUpserter->findPageBySlugBelow($parentPid, $slug, $pageColumns);
            if ($adoptedUid === null) {
                if ($pageFilter !== null) {
                    $io->warning(sprintf('The page %s belongs to another package and does not exist below page uid %d; its hero was not seeded.', $slug, $parentPid));
                }
                continue;
            }
            if ($pageFilter !== null) {
                $reseededUids[$adoptedUid] = true;
            }
            $contentCleaner->softDeleteSeededContent($adoptedUid, $now, [], true);
            $contentElementSeeder->insert($adoptedUid, $now, $this->getStarterContentBuilder()->buildContentInsert(
                $adoptedUid,
                $this->substituteLinkPlaceholders($hero, $linkTargets),
                1,
                $now,
                $contentColumns
            ));
            $createdContentElements++;
            // The hero now leads the page, so its title stays for screen
            // readers only, in every language: the field is l10n_mode
            // exclude, and a direct update does not reach the translations.
            // $pageColumns is keyed by column name.
            if (isset($pageColumns['tx_desiderio_h1_sronly'])) {
                $pagesConnection = $this->connectionPool->getConnectionForTable('pages');
                $pagesConnection->update('pages', ['tx_desiderio_h1_sronly' => 1], ['uid' => $adoptedUid]);
                $pagesConnection->update('pages', ['tx_desiderio_h1_sronly' => 1], ['l10n_parent' => $adoptedUid]);
            }
        }

        $newsSummary = ['pages' => 0, 'records' => 0, 'contentElements' => 0, 'skipped' => true];
        if (!$skipNews) {
            $newsSummary = $this->getNewsDemoSeeder()->seed(
                $parentPid,
                $now,
                $io,
                $this->getStarterContentBuilder(),
                $this->getContentElementSeeder()
            );
        }

        // Pages other seeders own (or nobody does) move below their menu hub
        // once the hub exists; they keep their slugs, so no URL changes.
        foreach ($pageFilter === null ? self::PAGE_PLACEMENT : [] as $slug => [$hubSlug, $hubSorting]) {
            $hubUid = $linkTargets[$hubSlug] ?? null;
            $placedUid = $pageUpserter->findPageBySlugBelow($parentPid, $slug, $pageColumns);
            if ($hubUid !== null && $placedUid !== null && $pageUpserter->parentOf($placedUid) !== $hubUid) {
                $pageUpserter->move($placedUid, $hubUid, $hubSorting, $now, $pageColumns);
                $movedPages++;
            }
        }
        // Placed pages no seeder writes still get a menu name that explains
        // them and an abstract as the page summary.
        foreach (StyleguideShowcasePages::adoptedMenuTexts() as $slug => $menuTexts) {
            if (!$isSelected($slug)) {
                continue;
            }
            $adoptedUid = $pageUpserter->findPageBySlugBelow($parentPid, $slug, $pageColumns);
            if ($adoptedUid === null) {
                if ($pageFilter !== null) {
                    $io->warning(sprintf('The page %s belongs to another package and does not exist below page uid %d; its menu texts were not written.', $slug, $parentPid));
                }
                continue;
            }
            if ($pageFilter !== null) {
                $reseededUids[$adoptedUid] = true;
            }
            $this->connectionPool->getConnectionForTable('pages')->update(
                'pages',
                $this->databaseSchema->filterRow(['nav_title' => $menuTexts['navTitle'], 'abstract' => $menuTexts['abstract'], 'tstamp' => $now], $pageColumns),
                ['uid' => $adoptedUid]
            );
        }
        // Elements other seeders own (films and their transcripts) stayed on
        // the pages; put them back between the same seeded elements.
        $contentCleaner->restoreForeignElementPositions();
        $redirects = $this->ensureFormerSlugRedirects(
            array_filter($showcasePages, static fn(array $page): bool => $isSelected($page['slug'])),
            $parentPid,
            $now
        );

        if ($pageFilter !== null) {
            $uidList = array_keys($reseededUids);
            sort($uidList);
            $uidList = implode(',', $uidList);
            $io->success(sprintf(
                'Reseeded %d selected pages (%d new, %d moved, %d redirects kept) and inserted %d content elements below page uid %d.%s '
                . 'Reseeding removed the translated content of these pages; re-create it with sitepackage:content:translate --pages=%s.',
                count($reseededUids),
                $createdPages,
                $movedPages,
                $redirects,
                $createdContentElements,
                $parentPid,
                self::retirementSummary($retirement),
                $uidList
            ));
            $output->writeln('Reseeded pages: ' . $uidList);

            return self::SUCCESS;
        }

        $io->success(sprintf(
            'Created or updated %d styleguide pages (%d new, %d moved, %d redirects kept) and inserted %d content elements below page uid %d%s%s%s%s.',
            count($groups) + count(self::CONTENT_TYPE_SUPPORT_PAGES) + count($showcasePages),
            $createdPages,
            $movedPages,
            $redirects,
            $createdContentElements,
            $parentPid,
            $powermailSummary['skipped'] ? '' : sprintf(' Added %d powermail demo forms across %d EN/DE pages.', $powermailSummary['forms'], $powermailSummary['pages']),
            $newsSummary['skipped'] ? '' : sprintf(' Added %d news demo records (%d article content elements) across %d news pages.', $newsSummary['records'], $newsSummary['contentElements'], $newsSummary['pages']),
            $deletedLegacyPages > 0 ? sprintf(' Deleted %d legacy root pages.', $deletedLegacyPages) : '',
            self::retirementSummary($retirement)
        ));

        return self::SUCCESS;
    }

    /**
     * @param list<array{groupId: string, groupTitle: string, elements: list<array{name: string, ctype: string, fixture: array<string, mixed>}>}> $groups
     * @return list<array{groupId: string, groupTitle: string, elements: list<array{name: string, ctype: string, fixture: array<string, mixed>}>}>
     */
    private function contentTypeGroups(array $groups): array
    {
        $groupsById = [];
        foreach ($groups as $group) {
            $groupId = (string)$group['groupId'];
            if (isset(self::CONTENT_TYPE_GROUP_SLUGS[$groupId])) {
                $groupsById[$groupId] = $group;
            }
        }

        $orderedGroups = [];
        foreach (array_keys(self::CONTENT_TYPE_GROUP_SLUGS) as $groupId) {
            if (isset($groupsById[$groupId])) {
                $orderedGroups[] = $groupsById[$groupId];
            }
        }

        return $orderedGroups;
    }

    /**
     * @param list<array{groupId: string, elements: list<array<string, mixed>>}> $groups
     */
    private function countChapterFramingElements(array $groups): int
    {
        $count = 0;
        foreach ($groups as $group) {
            $groupId = (string)$group['groupId'];
            if (StyleguideContentGroups::chapterIntro($groupId) !== null) {
                $count++;
            }
            if (StyleguideContentGroups::chapterCta($groupId) !== null) {
                $count++;
            }
        }

        return $count;
    }

    private function contentTypeSlugForGroup(string $groupId): string
    {
        return self::CONTENT_TYPES_PAGE_SLUG . '/' . self::CONTENT_TYPE_GROUP_SLUGS[$groupId];
    }

    private function presetForContentTypeGroup(string $groupId): string
    {
        return self::CONTENT_TYPE_GROUP_PRESETS[$groupId];
    }

    private function presetName(string $preset): string
    {
        return self::PRESET_NAMES[$preset] ?? ucfirst($preset);
    }

    /**
     * @param array<string, int> $linkTargets
     * @param array<string, true> $pageColumns
     * @param int $createdPages
     * @param (callable(string): bool)|null $isSelected Whether a page is written; the others are only looked up in $existingUids
     * @param array<string, int|null> $existingUids
     * @return array<int, list<array{ctype: string, colPos: int, fields: array<string, mixed>}>>
     */
    private function seedContentTypeSupportPages(
        int $contentTypesPageUid,
        array &$linkTargets,
        array $pageColumns,
        SeedPageUpserter $pageUpserter,
        int $now,
        int &$createdPages,
        ?callable $isSelected = null,
        array $existingUids = [],
    ): array {
        $blocksByPageUid = [];
        foreach (self::CONTENT_TYPE_SUPPORT_PAGES as $page) {
            if ($isSelected !== null && !$isSelected($page['slug'])) {
                if (($existingUids[$page['slug']] ?? null) !== null) {
                    $linkTargets[$page['linkTarget']] = $existingUids[$page['slug']];
                }
                continue;
            }
            $pagePid = $linkTargets[$page['parentTarget']] ?? $contentTypesPageUid;
            $pageUid = $pageUpserter->findExistingPageUid($pagePid, $page['title'], $page['slug'], $pageColumns);
            $pageAttributes = $this->buildSeoPageAttributes(
                $page['title'],
                sprintf('A demo page for the Desiderio breadcrumb in the %s section. Together, these pages show how a long trail is shortened.', self::CONTENT_TYPES_PAGE_TITLE)
            );
            if ($pageUid === null) {
                $pageUid = $pageUpserter->create($pagePid, $page['title'], $page['slug'], 256, $now, $pageColumns, $pageAttributes);
                $createdPages++;
            } else {
                $pageUpserter->update($pageUid, $page['title'], $page['slug'], 256, $now, $pageColumns, $pageAttributes);
            }

            $linkTargets[$page['linkTarget']] = $pageUid;
            $blocksByPageUid[$pageUid] = [[
                'ctype' => 'text',
                'colPos' => 0,
                'fields' => [
                    'header' => $page['header'],
                    'bodytext' => $page['bodytext'],
                ],
            ]];
        }

        return $blocksByPageUid;
    }

    /**
     * Every page a full seed writes, by slug ("/" is the parent page), in
     * seeding order: its planned parent, its {{page:}} key, how many
     * elements it gets and the content they are made from. The pages of
     * other packages the seeder adopts (a hero, menu texts) come last; they
     * have no planned parent, as the seeder never creates them.
     *
     * @param list<array{groupId: string, groupTitle: string, elements: list<array{name: string, ctype: string, fixture: array<string, mixed>}>}> $groups
     * @param array<int, ShowcasePage> $showcasePages
     * @return array<string, PlannedPage>
     */
    private function buildPagePlan(array $groups, array $showcasePages, bool $blogAvailable): array
    {
        $showcaseBySlug = [];
        foreach ($showcasePages as $page) {
            $showcaseBySlug[$page['slug']] = $page;
        }
        $showcaseEntry = static function (array $page) use ($blogAvailable): array {
            $parentSlug = $page['parentSlug'] ?? null;

            return [
                'title' => $page['title'],
                'parent' => is_string($parentSlug) ? '/' . $parentSlug : StyleguidePageFilter::HOME_SLUG,
                'linkKey' => ltrim($page['slug'], '/'),
                'elements' => count($page['content']) + ($blogAvailable && ($page['blogList'] ?? false) ? 1 : 0),
                'content' => $page['content'],
                'formerSlugs' => array_values($page['formerSlugs'] ?? []),
            ];
        };

        $homeContent = StyleguideShowcasePages::homeContent();
        $plan = [
            StyleguidePageFilter::HOME_SLUG => [
                'title' => 'Homepage',
                'parent' => null,
                'linkKey' => 'home',
                'elements' => count($homeContent),
                'content' => $homeContent,
                'formerSlugs' => [],
            ],
        ];
        $plan[self::CONTENT_TYPES_PAGE_SLUG] = isset($showcaseBySlug[self::CONTENT_TYPES_PAGE_SLUG])
            ? $showcaseEntry($showcaseBySlug[self::CONTENT_TYPES_PAGE_SLUG])
            : ['title' => self::CONTENT_TYPES_PAGE_TITLE, 'parent' => StyleguidePageFilter::HOME_SLUG, 'linkKey' => 'desiderio/content-elements', 'elements' => 0, 'content' => [], 'formerSlugs' => []];

        foreach ($groups as $group) {
            $groupId = (string)$group['groupId'];
            $content = [
                StyleguideContentGroups::chapterIntro($groupId),
                ...array_map(static fn(array $element): array => $element['fixture'], $group['elements']),
                StyleguideContentGroups::chapterCta($groupId),
            ];
            $content = array_values(array_filter($content, static fn(?array $fixture): bool => $fixture !== null));
            $plan[$this->contentTypeSlugForGroup($groupId)] = [
                'title' => (string)$group['groupTitle'],
                'parent' => self::CONTENT_TYPES_PAGE_SLUG,
                'linkKey' => 'chapter-' . $groupId,
                'elements' => count($content),
                'content' => $content,
                'formerSlugs' => [],
            ];
        }

        foreach (self::CONTENT_TYPE_SUPPORT_PAGES as $page) {
            $parentTarget = $page['parentTarget'];
            $plan[$page['slug']] = [
                'title' => $page['title'],
                'parent' => str_starts_with($parentTarget, 'chapter-')
                    ? $this->contentTypeSlugForGroup(substr($parentTarget, strlen('chapter-')))
                    : '/' . $parentTarget,
                'linkKey' => $page['linkTarget'],
                'elements' => 1,
                'content' => [$page['bodytext']],
                'formerSlugs' => [],
            ];
        }

        foreach ($showcasePages as $page) {
            if (!isset($plan[$page['slug']])) {
                $plan[$page['slug']] = $showcaseEntry($page);
            }
        }

        foreach (StyleguideShowcasePages::adoptedHeroes() as $slug => $hero) {
            $plan[$slug] ??= ['title' => 'Adopted page ' . $slug, 'parent' => null, 'linkKey' => ltrim($slug, '/'), 'elements' => 1, 'content' => [$hero], 'formerSlugs' => []];
        }
        foreach (array_keys(StyleguideShowcasePages::adoptedMenuTexts()) as $slug) {
            $plan[$slug] ??= ['title' => 'Adopted page ' . $slug, 'parent' => null, 'linkKey' => ltrim($slug, '/'), 'elements' => 0, 'content' => [], 'formerSlugs' => []];
        }

        return $plan;
    }

    /**
     * The live default-language page of every planned slug below the root
     * (or below it under a former slug), null where none exists yet. Reads
     * only; a --pages run takes the uids of the pages it does not write
     * from here.
     *
     * @param array<string, PlannedPage> $plan
     * @param array<string, true> $pageColumns
     * @return array<string, int|null>
     */
    private function lookUpPlannedPages(array $plan, int $parentPid, array $pageColumns): array
    {
        $pageUpserter = $this->getPageUpserter();
        $uids = [];
        foreach ($plan as $slug => $entry) {
            if ($slug === StyleguidePageFilter::HOME_SLUG) {
                $uids[$slug] = $parentPid;
                continue;
            }
            $uid = $pageUpserter->findPageBySlugBelow($parentPid, $slug, $pageColumns);
            foreach ($entry['formerSlugs'] as $formerSlug) {
                $uid ??= $pageUpserter->findPageBySlugBelow($parentPid, $formerSlug, $pageColumns);
            }
            $uids[$slug] = $uid;
        }

        return $uids;
    }

    /**
     * The planned pages the content of the selected pages links to with a
     * {{page:<key>}} placeholder.
     *
     * @param array<string, PlannedPage> $plan
     * @return list<string>
     */
    private function linkedPlanSlugs(array $plan, StyleguidePageFilter $pageFilter): array
    {
        $slugsByLinkKey = [];
        foreach ($plan as $slug => $entry) {
            $slugsByLinkKey[$entry['linkKey']] ??= $slug;
        }
        $content = array_map(static fn(string $slug): array => $plan[$slug]['content'], $pageFilter->slugs());
        $linked = [];
        array_walk_recursive($content, static function (mixed $value) use (&$linked, $slugsByLinkKey): void {
            if (is_string($value) && preg_match_all('/\{\{page:([^}]+)\}\}/', $value, $matches) > 0) {
                foreach ($matches[1] as $placeholder) {
                    foreach (self::placeholderCandidates($placeholder) as $key) {
                        if (isset($slugsByLinkKey[$key])) {
                            $linked[$slugsByLinkKey[$key]] = true;
                        }
                    }
                }
            }
        });

        return array_keys($linked);
    }

    /**
     * @param list<string> $slugs
     * @param array<string, true> $pageColumns
     */
    private function softDeleteLegacyRootPages(
        int $parentPid,
        array $slugs,
        int $now,
        array $pageColumns,
        DesiderioContentCleaner $contentCleaner,
    ): int {
        if ($slugs === []) {
            return 0;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        $rows = $queryBuilder
            ->select('uid', 'slug')
            ->from('pages')
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($parentPid, ParameterType::INTEGER)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
                $queryBuilder->expr()->in('slug', $queryBuilder->createNamedParameter($slugs, ArrayParameterType::STRING)),
                ...new LiveWorkspaceQueryHelper($this->databaseSchema)->buildLiveWorkspaceConstraints($queryBuilder, 'pages')
            )
            ->executeQuery()
            ->fetchAllAssociative();

        $deleted = 0;
        $connection = $this->connectionPool->getConnectionForTable('pages');
        foreach ($rows as $row) {
            $pageUid = is_numeric($row['uid'] ?? null) ? (int)$row['uid'] : 0;
            if ($pageUid <= 0) {
                continue;
            }

            $legacySlug = is_string($row['slug'] ?? null) ? $row['slug'] : '';
            $additionalCleanupCTypes = $legacySlug === '/desiderio-core'
                ? array_values(array_unique([...CoreContentElements::cTypes(), ...self::SHOWCASE_ADDITIONAL_CLEANUP_CTYPES]))
                : self::SHOWCASE_ADDITIONAL_CLEANUP_CTYPES;
            $contentCleaner->softDeleteSeededContent($pageUid, $now, $additionalCleanupCTypes, true);
            $connection->update(
                'pages',
                $this->databaseSchema->filterRow([
                    'deleted' => 1,
                    'tstamp' => $now,
                ], $pageColumns),
                ['uid' => $pageUid]
            );
            $deleted++;
        }

        return $deleted;
    }

    /**
     * A permanent redirect from each former slug of a showcase page to its
     * current one, in every language of the site: one regular expression per
     * page covers the language prefixes. A row is found again by its source
     * path, so reseeding keeps one row per move.
     *
     * @param array<int, ShowcasePage> $showcasePages
     * @return int Redirects created or updated
     */
    private function ensureFormerSlugRedirects(array $showcasePages, int $rootPid, int $now): int
    {
        $moves = [];
        foreach ($showcasePages as $page) {
            foreach ($page['formerSlugs'] ?? [] as $formerSlug) {
                $moves[$formerSlug] = $page['slug'];
            }
        }
        $columns = $this->databaseSchema->getColumnNames('sys_redirect');
        if ($moves === [] || $columns === []) {
            return 0;
        }

        [$basePath, $prefixes] = $this->languagePathPrefixes($rootPid);
        $count = 0;
        foreach ($moves as $formerSlug => $slug) {
            $this->upsertSlugRedirect(
                self::slugRedirectRow($formerSlug, $slug, sprintf('Desiderio showcase: %s moved to %s.', $formerSlug, $slug), $basePath, $prefixes),
                $now,
                $columns
            );
            $count++;
        }

        return $count;
    }

    /**
     * A permanent redirect from a slug of this site to a path below its base,
     * in every language: one regular expression covers the language prefixes,
     * and the target may end in an anchor. The optional group always takes
     * part, so $1 is empty for the default language instead of staying
     * literal in the target.
     *
     * @param list<string> $prefixes Language path prefixes relative to the base ("de/")
     * @return array{source_host: string, source_path: string, is_regexp: int, target: string, target_statuscode: int, description: string}
     */
    private static function slugRedirectRow(string $fromSlug, string $toPath, string $description, string $basePath, array $prefixes): array
    {
        $languageGroup = '((?:' . implode('|', array_map(static fn(string $prefix): string => preg_quote($prefix, '#'), $prefixes)) . ')?)';

        return [
            'source_host' => '*',
            'source_path' => '#^' . preg_quote($basePath, '#') . $languageGroup . preg_quote(ltrim($fromSlug, '/'), '#') . '/?$#',
            'is_regexp' => 1,
            'target' => $basePath . '$1' . ltrim($toPath, '/'),
            'target_statuscode' => 301,
            'description' => $description,
        ];
    }

    /**
     * Writes a redirect row, found again by its source path, so reseeding
     * keeps one row per redirect.
     *
     * @param array{source_host: string, source_path: string, is_regexp: int, target: string, target_statuscode: int, description: string} $redirect
     * @param array<string, true> $columns
     */
    private function upsertSlugRedirect(array $redirect, int $now, array $columns): void
    {
        $row = $this->databaseSchema->filterRow(['pid' => 0, 'updatedon' => $now, ...$redirect], $columns);
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_redirect');
        $queryBuilder->getRestrictions()->removeAll();
        $existing = $queryBuilder
            ->select('uid')
            ->from('sys_redirect')
            ->where(
                $queryBuilder->expr()->eq('source_path', $queryBuilder->createNamedParameter($redirect['source_path'])),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER))
            )
            ->executeQuery()
            ->fetchOne();
        $connection = $this->connectionPool->getConnectionForTable('sys_redirect');
        if (is_numeric($existing)) {
            $connection->update('sys_redirect', $row, ['uid' => (int)$existing]);
        } else {
            $connection->insert('sys_redirect', [...$row, ...$this->databaseSchema->filterRow(['createdon' => $now], $columns)]);
        }
    }

    /**
     * Deletes the showcase pages that gave way to others once their
     * successor is written (a full run, or --pages with the successor
     * selected): the old page, its translations and their content. The old
     * URL then redirects to the successor's anchor in every language, and
     * the redirects TYPO3 made when the old page changed its slug point
     * there as well instead of at a deleted page. A rerun finds a page an
     * earlier run deleted and only refreshes its redirects.
     *
     * @param array<string, array{successor: string, anchor: string}> $retiredPages
     * @param array<string, int> $linkTargets
     * @param \Closure(string): bool $isSelected
     * @param array<string, true> $pageColumns
     * @return array{pages: int, redirects: int, repointed: int}
     */
    private function retireShowcasePages(
        array $retiredPages,
        array $linkTargets,
        \Closure $isSelected,
        int $rootPid,
        int $now,
        array $pageColumns,
        DesiderioContentCleaner $contentCleaner,
    ): array {
        $result = ['pages' => 0, 'redirects' => 0, 'repointed' => 0];
        if ($retiredPages === []) {
            return $result;
        }
        $redirectColumns = $this->databaseSchema->getColumnNames('sys_redirect');
        [$basePath, $prefixes] = $this->languagePathPrefixes($rootPid);
        $pagesConnection = $this->connectionPool->getConnectionForTable('pages');
        $deletedRow = $this->databaseSchema->filterRow(['deleted' => 1, 'tstamp' => $now], $pageColumns);
        foreach ($retiredPages as $slug => $retirement) {
            $successorUid = $linkTargets[ltrim($retirement['successor'], '/')] ?? null;
            if ($successorUid === null || !$isSelected($retirement['successor'])) {
                continue;
            }
            foreach ($this->findRetiredPageUids($rootPid, $slug) as $retiredUid => $alreadyDeleted) {
                if ($retiredUid === $successorUid) {
                    continue;
                }
                if (!$alreadyDeleted) {
                    $contentCleaner->softDeleteSeededContent($retiredUid, $now, self::SHOWCASE_ADDITIONAL_CLEANUP_CTYPES, true);
                    $pagesConnection->update('pages', $deletedRow, ['uid' => $retiredUid]);
                    if (isset($pageColumns['l10n_parent'])) {
                        $pagesConnection->update('pages', $deletedRow, ['l10n_parent' => $retiredUid]);
                    }
                    $result['pages']++;
                }
                if ($redirectColumns !== []) {
                    $result['repointed'] += $this->repointRedirects($retiredUid, $successorUid, $retirement['anchor'], $now, $redirectColumns);
                }
            }
            if ($redirectColumns !== []) {
                $this->upsertSlugRedirect(
                    self::slugRedirectRow(
                        $slug,
                        ltrim($retirement['successor'], '/') . '#' . $retirement['anchor'],
                        sprintf('Desiderio showcase: %s became %s#%s.', $slug, $retirement['successor'], $retirement['anchor']),
                        $basePath,
                        $prefixes
                    ),
                    $now,
                    $redirectColumns
                );
                $result['redirects']++;
            }
        }

        return $result;
    }

    /**
     * The default-language pages with this slug below the root, live or
     * already deleted (value true).
     *
     * @return array<int, bool>
     */
    private function findRetiredPageUids(int $rootPid, string $slug): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        $constraints = [
            $queryBuilder->expr()->eq('slug', $queryBuilder->createNamedParameter($slug)),
            ...new LiveWorkspaceQueryHelper($this->databaseSchema)->buildLiveWorkspaceConstraints($queryBuilder, 'pages'),
        ];
        if ($this->databaseSchema->tableHasColumn('pages', 'sys_language_uid')) {
            $constraints[] = $queryBuilder->expr()->eq('sys_language_uid', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER));
        }
        $rows = $queryBuilder
            ->select('uid', 'pid', 'deleted')
            ->from('pages')
            ->where(...$constraints)
            ->executeQuery()
            ->fetchAllAssociative();

        $uids = [];
        foreach ($rows as $row) {
            $uid = is_numeric($row['uid'] ?? null) ? (int)$row['uid'] : 0;
            $pid = is_numeric($row['pid'] ?? null) ? (int)$row['pid'] : 0;
            if ($uid > 0 && $this->isPageBelow($pid, $rootPid)) {
                $uids[$uid] = is_numeric($row['deleted'] ?? null) && (int)$row['deleted'] === 1;
            }
        }

        return $uids;
    }

    /**
     * Points every live redirect at the retired page (t3://page?uid=N, with
     * or without parameters such as _language) at the successor's anchor.
     *
     * @param array<string, true> $columns
     */
    private function repointRedirects(int $retiredUid, int $successorUid, string $anchor, int $now, array $columns): int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_redirect');
        $queryBuilder->getRestrictions()->removeAll();
        $rows = $queryBuilder
            ->select('uid', 'target')
            ->from('sys_redirect')
            ->where(
                $queryBuilder->expr()->like('target', $queryBuilder->createNamedParameter($queryBuilder->escapeLikeWildcards('t3://page?uid=' . $retiredUid) . '%')),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER))
            )
            ->executeQuery()
            ->fetchAllAssociative();

        $connection = $this->connectionPool->getConnectionForTable('sys_redirect');
        $count = 0;
        foreach ($rows as $row) {
            $target = self::repointedRedirectTarget(is_string($row['target'] ?? null) ? $row['target'] : '', $retiredUid, $successorUid, $anchor);
            if ($target === null || !is_numeric($row['uid'] ?? null)) {
                continue;
            }
            $connection->update('sys_redirect', $this->databaseSchema->filterRow(['target' => $target, 'updatedon' => $now], $columns), ['uid' => (int)$row['uid']]);
            $count++;
        }

        return $count;
    }

    /**
     * A redirect target at a retired page, pointed at the successor's anchor:
     * the parameters stay (the language, for one), an old anchor goes. Null
     * for a target at another page (uid 82440 is not uid 8244).
     */
    private static function repointedRedirectTarget(string $target, int $retiredUid, int $successorUid, string $anchor): ?string
    {
        if (preg_match('/^t3:\/\/page\?uid=' . $retiredUid . '(?=$|[&#])([^#]*)/', $target, $match) !== 1) {
            return null;
        }

        return 't3://page?uid=' . $successorUid . $match[1] . '#' . $anchor;
    }

    /**
     * What a dry run reports for the retired pages whose successor it writes.
     *
     * @param array<string, array{successor: string, anchor: string}> $retiredPages
     * @param callable(string): bool $isSelected
     * @return list<string>
     */
    private static function retirementListing(array $retiredPages, callable $isSelected): array
    {
        $listing = [];
        foreach ($retiredPages as $slug => $retirement) {
            if ($isSelected($retirement['successor'])) {
                $listing[] = sprintf('Retires %s (page, translations, content) and redirects it to %s#%s', $slug, $retirement['successor'], $retirement['anchor']);
            }
        }

        return $listing;
    }

    /**
     * @param array{pages: int, redirects: int, repointed: int} $retirement
     */
    private static function retirementSummary(array $retirement): string
    {
        if ($retirement['redirects'] === 0 && $retirement['pages'] === 0) {
            return '';
        }

        return sprintf(
            ' Retired %d replaced pages, wrote %d redirects to their successors and re-pointed %d older redirects.',
            $retirement['pages'],
            $retirement['redirects'],
            $retirement['repointed']
        );
    }

    /**
     * Where the pages another package owns lead a showcase page's children,
     * keyed by that showcase page's slug: their parent and the highest
     * sorting among them. Read only.
     *
     * @param array<string, string> $leadingChildren slug => parent slug without the leading slash
     * @param array<string, true> $pageColumns
     * @return array<string, array{pid: int, sorting: int}>
     */
    private function leadingChildPlacements(array $leadingChildren, int $rootPid, array $pageColumns): array
    {
        $placements = [];
        foreach ($leadingChildren as $slug => $parentSlug) {
            $uid = $this->getPageUpserter()->findPageBySlugBelow($rootPid, $slug, $pageColumns);
            if ($uid === null) {
                continue;
            }
            $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
            $queryBuilder->getRestrictions()->removeAll();
            $row = $queryBuilder
                ->select('pid', 'sorting')
                ->from('pages')
                ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, ParameterType::INTEGER)))
                ->executeQuery()
                ->fetchAssociative();
            if (!is_array($row) || !is_numeric($row['pid'] ?? null) || !is_numeric($row['sorting'] ?? null)) {
                continue;
            }
            $sorting = (int)$row['sorting'];
            if (isset($placements[$parentSlug]) && $placements[$parentSlug]['sorting'] > $sorting) {
                $sorting = $placements[$parentSlug]['sorting'];
            }
            $placements[$parentSlug] = ['pid' => (int)$row['pid'], 'sorting' => $sorting];
        }

        return $placements;
    }

    /**
     * The sorting of a seeded page below a parent whose first children
     * another package owns: its planned value counted from theirs, so the
     * seeded pages keep their order and all follow those children.
     */
    private static function sortingAfterLeadingChild(int $planned, int $leadingSorting): int
    {
        return $leadingSorting + $planned;
    }

    /**
     * The slugs a {{page:…}} placeholder names, in the order to try them:
     * {{page:ai/netresearch-talk|ai}} links the talk, or /ai when this
     * installation has no talk page.
     *
     * @return list<string>
     */
    private static function placeholderCandidates(string $placeholder): array
    {
        return array_values(array_filter(
            array_map(trim(...), explode('|', $placeholder)),
            static fn(string $slug): bool => $slug !== ''
        ));
    }

    /**
     * The page uid of the first slug of a {{page:…}} placeholder that a page answers.
     *
     * @param array<string, int> $linkTargets
     */
    private static function resolvePlaceholder(string $placeholder, array $linkTargets): ?int
    {
        foreach (self::placeholderCandidates($placeholder) as $slug) {
            if (isset($linkTargets[$slug])) {
                return $linkTargets[$slug];
            }
        }

        return null;
    }

    /**
     * The {{page:<slug>}} targets in the values that no page answers.
     *
     * @param list<array<array-key, mixed>> $valueSets
     * @param array<string, int> $linkTargets
     * @return list<string>
     */
    private static function unresolvedPagePlaceholders(array $valueSets, array $linkTargets): array
    {
        $unresolved = [];
        array_walk_recursive($valueSets, static function (mixed $value) use (&$unresolved, $linkTargets): void {
            if (is_string($value) && preg_match_all('/\{\{page:([^}]+)\}\}/', $value, $matches) > 0) {
                foreach ($matches[1] as $placeholder) {
                    if (self::resolvePlaceholder($placeholder, $linkTargets) === null) {
                        $unresolved[$placeholder] = true;
                    }
                }
            }
        });
        $slugs = array_keys($unresolved);
        sort($slugs);

        return array_map(strval(...), $slugs);
    }

    /**
     * @param array<int, ShowcaseBlock> $content
     */
    private static function opensWithHero(array $content): bool
    {
        $first = $content === [] ? null : $content[array_key_first($content)];

        return $first !== null && str_starts_with($first['ctype'], 'desiderio_hero');
    }

    /**
     * The site's base path ("/" or "/desiderio/") and the path prefixes of its
     * other languages relative to it ("de/", "zh/"), for redirect patterns.
     *
     * @return array{0: string, 1: list<string>}
     */
    private function languagePathPrefixes(int $rootPid): array
    {
        try {
            $site = GeneralUtility::makeInstance(SiteFinder::class)->getSiteByPageId($rootPid);
        } catch (SiteNotFoundException) {
            return ['/', []];
        }
        $basePath = rtrim($site->getBase()->getPath(), '/') . '/';
        $prefixes = [];
        foreach ($site->getLanguages() as $language) {
            $languagePath = rtrim($language->getBase()->getPath(), '/') . '/';
            if ($language->getLanguageId() === 0 || !str_starts_with($languagePath, $basePath) || $languagePath === $basePath) {
                continue;
            }
            $prefixes[] = substr($languagePath, strlen($basePath));
        }

        return [$basePath, $prefixes];
    }

    /**
     * SEO meta columns for a seeded page. The columns ship with EXT:seo;
     * SeedPageUpserter filters unknown columns, so this stays safe on
     * installations without the seo system extension.
     *
     * @return array<string, string>
     */
    private function buildSeoPageAttributes(string $title, string $description): array
    {
        return [
            'description' => $description,
            'og_title' => $title,
            'og_description' => $description,
            'twitter_title' => $title,
            'twitter_description' => $description,
        ];
    }

    /**
     * The root page of every site on this installation, by site identifier,
     * for {{site:<identifier>}} links in showcase blocks.
     *
     * @return array<string, int>
     */
    private function siteRootPages(): array
    {
        $roots = [];
        foreach (GeneralUtility::makeInstance(SiteFinder::class)->getAllSites() as $site) {
            $roots[$site->getIdentifier()] = $site->getRootPageId();
        }

        return $roots;
    }

    /**
     * Links {{site:<identifier>}} items to the root page of that site and
     * leaves out the items whose site this installation does not have, so the
     * showcase's cards for the other sites only name sites that exist. A block
     * that named sites and has none left is left out as a whole (null).
     *
     * @param array{ctype: string, colPos: int, fields: array<string, mixed>} $block
     * @param array<string, int> $siteRoots
     * @return array{ctype: string, colPos: int, fields: array<string, mixed>}|null
     */
    private function resolveSitePlaceholders(array $block, array $siteRoots): ?array
    {
        $items = $block['fields']['items'] ?? null;
        if (!is_array($items)) {
            return $block;
        }

        $kept = [];
        $namesSites = false;
        foreach ($items as $item) {
            $link = is_array($item) ? ($item['link'] ?? null) : null;
            if (is_array($item) && is_string($link) && preg_match('/^\{\{site:([^}]+)\}\}$/', $link, $match) === 1) {
                $namesSites = true;
                $rootPageUid = $siteRoots[$match[1]] ?? null;
                if ($rootPageUid === null) {
                    continue;
                }
                $item['link'] = 't3://page?uid=' . $rootPageUid;
            }
            $kept[] = $item;
        }

        if ($namesSites && $kept === []) {
            return null;
        }
        $block['fields']['items'] = $kept;

        return $block;
    }

    /**
     * Replaces {{page:<slug>}} placeholders in showcase block fields and
     * element fixtures with t3://page links once the target pages exist.
     *
     * @param array{ctype: string, colPos: int, fields: array<string, mixed>} $block
     * @param array<string, int> $linkTargets
     * @return array{ctype: string, colPos: int, fields: array<string, mixed>}
     */
    private function substituteLinkPlaceholders(array $block, array $linkTargets): array
    {
        $block['fields'] = $this->substituteLinkPlaceholdersInFields($block['fields'], $linkTargets);

        return $block;
    }

    /**
     * Placeholder links of a built content element (DemoLinkMap), resolved
     * like every other {{page:}} placeholder.
     *
     * @template T of array
     * @param T $contentData
     * @param array<string, int> $linkTargets
     * @return T
     */
    private function mapDemoLinks(array $contentData, array $linkTargets): array
    {
        $mapped = DemoLinkMap::rewrite($contentData);
        if (!is_array($mapped)) {
            return $contentData;
        }
        /** @var T $resolved */
        $resolved = $this->substituteLinkPlaceholdersInValue($mapped, $linkTargets);

        return $resolved;
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<string, int> $linkTargets
     * @return array<string, mixed>
     */
    private function substituteLinkPlaceholdersInFields(array $fields, array $linkTargets): array
    {
        $resolved = [];
        foreach ($this->substituteLinkPlaceholdersInValue($fields, $linkTargets) as $key => $value) {
            if (is_string($key)) {
                $resolved[$key] = $value;
            }
        }

        return $resolved;
    }

    /**
     * @param array<array-key, mixed> $values
     * @param array<string, int> $linkTargets
     * @return array<array-key, mixed>
     */
    private function substituteLinkPlaceholdersInValue(array $values, array $linkTargets): array
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $values[$key] = $this->substituteLinkPlaceholdersInValue($value, $linkTargets);
                continue;
            }
            if (!is_string($value) || (!str_contains($value, '{{page:') && !str_contains($value, '{{site:'))) {
                continue;
            }

            // {{page:<slug>}} names a page of this site ({{page:<slug>|<other>}}
            // falls back to the next slug when a page is missing), {{site:<identifier>}}
            // the root of another site and {{site:<identifier>/<slug>}} a page
            // in it (addSiteLinkTargets keys those as "site:…"). Both become
            // t3://page links, so TYPO3 writes them in the reader's language;
            // a plain "/path" never got a language prefix.
            $values[$key] = (string)preg_replace_callback(
                '/\{\{(page|site):([^}]+)\}\}/',
                static function (array $matches) use ($linkTargets): string {
                    $uid = $matches[1] === 'site'
                        ? ($linkTargets['site:' . $matches[2]] ?? null)
                        : self::resolvePlaceholder($matches[2], $linkTargets);

                    return $uid !== null
                        ? 't3://page?uid=' . $uid
                        : 'https://github.com/dirnbauer/desiderio';
                },
                $value
            );
        }

        return $values;
    }

    /**
     * Resolves every {{site:<identifier>}} and {{site:<identifier>/<slug>}}
     * the blocks name: the root page of that site, or the default-language
     * page with that slug below it. Keys are "site:<identifier>[/<slug>]";
     * a site or page this installation does not have stays unresolved.
     *
     * @param array<string, int> $linkTargets
     * @param array<string, int> $siteRoots
     * @param list<array<array-key, mixed>> $valueSets
     * @param array<string, true> $pageColumns
     * @return array<string, int>
     */
    private function addSiteLinkTargets(array $linkTargets, array $siteRoots, array $valueSets, SeedPageUpserter $pageUpserter, array $pageColumns): array
    {
        $names = [];
        array_walk_recursive($valueSets, static function (mixed $value) use (&$names): void {
            if (is_string($value) && preg_match_all('/\{\{site:([^}]+)\}\}/', $value, $matches) > 0) {
                foreach ($matches[1] as $name) {
                    $names[$name] = true;
                }
            }
        });

        foreach (array_keys($names) as $name) {
            [$identifier, $slug] = array_pad(explode('/', $name, 2), 2, '');
            $rootUid = $siteRoots[$identifier] ?? null;
            if ($rootUid === null) {
                continue;
            }
            $uid = $slug === '' ? $rootUid : $pageUpserter->findPageBySlugBelow($rootUid, '/' . trim($slug, '/'), $pageColumns);
            if ($uid !== null) {
                $linkTargets['site:' . $name] = $uid;
            }
        }

        return $linkTargets;
    }

    /**
     * Adds the pages that placeholders name but this command does not track
     * itself, such as the Powermail demo pages: found by slug (without the
     * leading slash) among the live default-language pages below the root.
     *
     * @param array<string, int> $linkTargets
     * @param list<array<array-key, mixed>> $valueSets
     * @return array<string, int>
     */
    private function addSeededPageLinkTargets(array $linkTargets, int $rootPid, array $valueSets): array
    {
        $slugs = [];
        array_walk_recursive($valueSets, static function (mixed $value) use (&$slugs): void {
            if (is_string($value) && preg_match_all('/\{\{page:([^}]+)\}\}/', $value, $matches) > 0) {
                foreach ($matches[1] as $placeholder) {
                    foreach (self::placeholderCandidates($placeholder) as $slug) {
                        $slugs[$slug] = true;
                    }
                }
            }
        });

        foreach (array_keys($slugs) as $slug) {
            $slug = (string)$slug;
            if (isset($linkTargets[$slug])) {
                continue;
            }
            // Older fixtures use the original form keys. Keep them resolvable.
            $path = match (true) {
                $slug === 'desiderio-powermail-lab' => 'extensions/powermail/forms',
                str_starts_with($slug, 'desiderio-powermail/') => 'extensions/powermail/forms/' . substr($slug, strlen('desiderio-powermail/')),
                str_starts_with($slug, 'desiderio-powermail-jev/') => 'extensions/powermail/forms/jev/' . substr($slug, strlen('desiderio-powermail-jev/')),
                default => $slug,
            };
            $pageUid = $this->findLivePageUidBelow($rootPid, '/' . $path);
            if ($pageUid === null && $path !== $slug) {
                $pageUid = $this->findLivePageUidBelow($rootPid, '/' . $slug);
            }
            if ($pageUid !== null) {
                $linkTargets[$slug] = $pageUid;
            }
        }

        return $linkTargets;
    }

    private function findLivePageUidBelow(int $rootPid, string $slug): ?int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        $constraints = [
            $queryBuilder->expr()->eq('slug', $queryBuilder->createNamedParameter($slug)),
            $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER)),
            ...new LiveWorkspaceQueryHelper($this->databaseSchema)->buildLiveWorkspaceConstraints($queryBuilder, 'pages'),
        ];
        if ($this->databaseSchema->tableHasColumn('pages', 'sys_language_uid')) {
            $constraints[] = $queryBuilder->expr()->eq('sys_language_uid', $queryBuilder->createNamedParameter(0, ParameterType::INTEGER));
        }
        $rows = $queryBuilder
            ->select('uid', 'pid')
            ->from('pages')
            ->where(...$constraints)
            ->orderBy('uid')
            ->executeQuery()
            ->fetchAllAssociative();

        foreach ($rows as $row) {
            $pageUid = is_numeric($row['uid'] ?? null) ? (int)$row['uid'] : 0;
            $pid = is_numeric($row['pid'] ?? null) ? (int)$row['pid'] : 0;
            if ($pageUid > 0 && $this->isPageBelow($pid, $rootPid)) {
                return $pageUid;
            }
        }

        return null;
    }

    /**
     * Whether $pid is $rootPid or one of its descendants (walks up at most
     * 20 levels, the depth of any seeded tree).
     */
    private function isPageBelow(int $pid, int $rootPid): bool
    {
        for ($level = 0; $pid > 0 && $level < 20; $level++) {
            if ($pid === $rootPid) {
                return true;
            }
            $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
            $queryBuilder->getRestrictions()->removeAll();
            $parent = $queryBuilder
                ->select('pid')
                ->from('pages')
                ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($pid, ParameterType::INTEGER)))
                ->executeQuery()
                ->fetchOne();
            $pid = is_numeric($parent) ? (int)$parent : 0;
        }

        return false;
    }

    private function getStarterContentBuilder(): StarterContentBuilder
    {
        return $this->starterContentBuilder ??= new StarterContentBuilder($this->databaseSchema);
    }

    private function getPowermailDemoSeeder(): PowermailDemoSeeder
    {
        // DI provides the seeder; the fallback only serves direct instantiation in tests.
        return $this->powermailDemoSeeder ??= new PowermailDemoSeeder(
            $this->connectionPool,
            $this->databaseSchema,
            GeneralUtility::makeInstance(FlexFormTools::class),
        );
    }

    private function getNewsDemoSeeder(): NewsDemoSeeder
    {
        // DI provides the seeder; the fallback only serves direct instantiation in tests.
        return $this->newsDemoSeeder ??= new NewsDemoSeeder($this->connectionPool, $this->databaseSchema);
    }

    private function getIntegerInputOption(InputInterface $input, string $name): int
    {
        $value = $input->getOption($name);
        if (is_int($value)) {
            return $value;
        }
        if (is_string($value) && is_numeric($value)) {
            return (int)$value;
        }

        return 0;
    }

    /**
     * EXT:blog is optional: the conversion of the success stories into blog
     * posts only happens when its schema (tag table plus the page columns it
     * adds) is present.
     */
    private function isBlogSchemaAvailable(): bool
    {
        return $this->databaseSchema->getColumnNames('tx_blog_domain_model_tag') !== []
            && $this->databaseSchema->tableHasColumn('pages', 'publish_date')
            && $this->databaseSchema->tableHasColumn('pages', 'comments_active');
    }

    private function getBlogPageTreeSeeder(): BlogPageTreeSeeder
    {
        return $this->blogPageTreeSeeder ??= new BlogPageTreeSeeder($this->connectionPool);
    }

    private function getPageUpserter(): SeedPageUpserter
    {
        return $this->pageUpserter ??= new SeedPageUpserter(
            $this->connectionPool,
            $this->databaseSchema,
            new LiveWorkspaceQueryHelper($this->databaseSchema),
        );
    }

    private function getContentCleaner(): DesiderioContentCleaner
    {
        if ($this->contentCleaner === null) {
            $liveWorkspaceQueryHelper = new LiveWorkspaceQueryHelper($this->databaseSchema);
            $this->contentCleaner = new DesiderioContentCleaner(
                $this->connectionPool,
                $liveWorkspaceQueryHelper,
                new CollectionCleanupService($this->connectionPool, $this->databaseSchema, $liveWorkspaceQueryHelper),
                new ContentBlockCollectionMap(),
            );
        }

        return $this->contentCleaner;
    }

    private function getContentElementSeeder(): ContentElementSeeder
    {
        return $this->contentElementSeeder ??= new ContentElementSeeder(
            $this->connectionPool,
            $this->storageRepository,
            $this->databaseSchema,
            self::STYLEGUIDE_FAL_FOLDER,
            1777100143,
        );
    }

    private function getFixtureResolver(): StyleguideFixtureResolver
    {
        return $this->fixtureResolver ??= new StyleguideFixtureResolver(
            $this->databaseSchema,
            $this->demoValueGenerator,
            $this->collectionAliasPolicy,
        );
    }
}
