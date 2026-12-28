<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data;

use Webconsulting\Desiderio\Data\Showcase\ShowcaseAudiencePages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseFeaturePages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseHeroPhotos;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseHubPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseLegalPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcasePricing;
use Webconsulting\Desiderio\Data\Showcase\ShowcasePricingPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseSkillPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseStrategyPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseSuccessStories;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseTalkPages;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseVisualEditorInlinePage;

/**
 * Marketing showcase seeded by desiderio:styleguide:seed in addition to the
 * element chapters: managed homepage content on the styleguide root page plus
 * subpages.
 *
 * This class owns the homepage and the four pages that frame the element
 * catalogue; the rest of the showcase lives in Data/Showcase/, one class per
 * chapter, and is stitched together by subpages() below.
 *
 * Internal links use the placeholder syntax {{page:<slug>}}; the seeder
 * replaces them with t3://page?uid=N once the target pages exist. The special
 * slug {{page:home}} resolves to the styleguide root page, chapter-<group>
 * to a content-type chapter, and any other slug to the live page with that
 * slug below the root (the Powermail demo pages, for instance). Element
 * fixtures (fixture.json) use the same syntax. Pages with a parentSlug are
 * created below that showcase page instead of the root.
 *
 * @phpstan-import-type ShowcaseBlock from ShowcaseBlocks
 * @phpstan-import-type ShowcasePage from ShowcaseBlocks
 */
final class StyleguideShowcasePages
{
    /**
     * Every showcase page below the styleguide root, in seeding order: parents
     * come before the pages that name them as parentSlug.
     *
     * @return array<int, ShowcasePage>
     */
    public static function subpages(): array
    {
        // First-level pages: Design system, Extensions, AI, Software,
        // Resources, Pricing. Parents come before their pages.
        return [
            ShowcaseHubPages::productPage(),
            self::contentTypesHubPage(),
            self::themesPage(),
            self::technicalFeaturesPage(),
            self::rteCombinationsPage(),
            ShowcaseVisualEditorInlinePage::page(),
            ...ShowcaseFeaturePages::websitePages(),
            ...ShowcaseFeaturePages::aiPages(),
            ...ShowcaseStrategyPages::pages(),
            ...ShowcaseSkillPages::pages(),
            ...ShowcaseFeaturePages::softwarePages(),
            ShowcaseHubPages::resourcesPage(),
            ...ShowcaseTalkPages::pages(),
            ...ShowcaseSuccessStories::pages(),
            ...ShowcasePricingPages::pages(),
            ...ShowcaseAudiencePages::pages(),
            ...ShowcaseLegalPages::pages(),
        ];
    }

    /**
     * Sales heroes for first-level pages another package owns, by slug: the
     * seeder puts the hero first on the page and replaces only its own
     * elements there, so the page's own content stays. The site package's
     * Download page is the one today.
     *
     * @return array<string, ShowcaseBlock>
     */
    public static function adoptedHeroes(): array
    {
        return [
            '/downloads' => ShowcaseBlocks::salesHero(
                'On request',
                'A copy of the lab, on request',
                'The whole lab runs online: click through every page here. A copy for your own DDEV, or a guided demonstration, is available on request.',
                ['text' => 'Request a copy', 'link' => '{{page:desiderio-powermail/callback}}'],
                ['text' => 'See pricing', 'link' => '{{page:pricing}}'],
                ShowcaseHeroPhotos::for('downloads'),
            ),
        ];
    }

    /**
     * Menu texts for pages in the menu that no seeder writes, by slug: the
     * nav title the menu shows and the abstract search engines fall back to.
     * The Innesto demo page is the one today; the innesto
     * extension fills it with elements.
     *
     * @return array<string, array{navTitle: string, abstract: string}>
     */
    public static function adoptedMenuTexts(): array
    {
        return [
            '/desiderio/innesto/demo' => [
                'navTitle' => 'shadcn/ui elements with Innesto',
                'abstract' => 'Six Innesto elements, live: shadcn/ui registry components turned into TYPO3 content elements, one command each.',
            ],
        ];
    }

    /**
     * Showcase pages that gave way to others, by their slug: the page that
     * holds their content now and the anchor of that content on it. Once the
     * successor is written, the seeder deletes the old page with its
     * translations and content, and redirects its URL to the successor's
     * anchor in every language.
     *
     * The ten one-skill pages below /ai/agentic-skills gave way to twelve
     * group pages (ShowcaseSkillPages); each redirects to its skill's section.
     *
     * @return array<string, array{successor: string, anchor: string}>
     */
    public static function retiredPages(): array
    {
        return ShowcaseSkillPages::retiredPages();
    }

    /**
     * Pages another package owns that come first below a showcase page, by
     * slug => the slug of that showcase page (without the leading slash).
     * The seeder never writes, moves or hides them; it sorts its own pages
     * below the same parent after them.
     *
     * The skill search (/ai/agentic-skills/find, Skillflow and the site
     * package) is the first page below the skills hub.
     *
     * @return array<string, string>
     */
    public static function leadingChildPages(): array
    {
        return ShowcaseSkillPages::leadingChildPages();
    }

    /**
     * @return array<int, ShowcasePage>
     */
    public static function blogSupportPages(): array
    {
        return ShowcaseLegalPages::blogSupportPages();
    }

    /**
     * @return array<int, ShowcaseBlock>
     */
    public static function homeContent(): array
    {
        return [
            ShowcaseBlocks::salesHero(
                'For TYPO3 agencies',
                'Ship TYPO3 client sites in days, not weeks',
                '244 finished content elements and 15 theme presets, with backend previews and inline editing, free with every release.',
                ['text' => 'Request a demo', 'link' => '{{page:desiderio-powermail/callback}}'],
                ['text' => 'See pricing', 'link' => '{{page:pricing}}'],
                ShowcaseHeroPhotos::for('home'),
            ),

            // ----------------------------------------------------- product film
            ShowcaseBlocks::productFilm(
                'Product film',
                'Desiderio in 90 seconds',
                'Six features on real screens: elements, presets, editing, extensions, accessibility and languages. Turn the sound on for narration; the captions are in the picture.',
            ),

            // ------------------------------------------------- the problem
            ShowcaseBlocks::block('desiderio_featurecards', [
                'eyebrow' => 'Common problems',
                'header' => 'Six problems Desiderio solves',
                'subheadline' => 'Each solution below is in the free package.',
                'items' => [
                    ['title' => 'Layout changes need a developer', 'description' => 'Editors build pages from finished elements. Each element has a backend preview and can be edited inline in the Visual Editor.'],
                    ['title' => 'One edit breaks the layout', 'description' => 'Every element is built from typed Fluid components that share one set of design tokens. Spacing, colour and type stay consistent.'],
                    ['title' => 'Every extension needs its own templates', 'description' => 'News, Solr, Blog, Powermail and the Form Framework get templates built from the same components. You maintain one package instead of five template sets.'],
                    ['title' => 'A new design means a rebuild', 'description' => 'Theme presets switch colours, fonts, radius and density at runtime. Set one in the site settings, or per page tree in the page properties.'],
                    ['title' => 'Accessibility is now required', 'description' => 'The European Accessibility Act applies to many sites. The build checks WCAG 2.2 AA contrast for every preset, and the markup uses proper landmarks.'],
                    ['title' => 'AI search skips your content', 'description' => 'Semantic HTML, FAQ and how-to elements and clean page metadata make your content easy for AI search to quote.'],
                ],
            ]),

            // ------------------------------------- the create page on ui.shadcn.com
            ShowcaseBlocks::block('desiderio_featurealternating', [
                'header' => 'Change the theme in three steps',
                'subheadline' => 'Desiderio uses the same design tokens as shadcn/ui. A theme you design on the shadcn/ui create page works in TYPO3 as it is.',
                'items' => [
                    [
                        'title' => 'Design your theme',
                        'description' => 'On the shadcn/ui create page you choose colours, fonts, corner radius and a style. The page gives you the design tokens for that look.',
                        'image' => ShowcaseBlocks::screenshot('frontend-shadcn-create.png', 'The create page on ui.shadcn.com', 'The shadcn/ui create page with controls for colours, fonts and style.', 'Screenshot of the shadcn/ui create page, where Desiderio presets come from.'),
                        'link' => ShowcaseBlocks::CREATE_URL,
                    ],
                    [
                        'title' => 'Add it as your custom preset',
                        'description' => 'Paste the generated tokens into shadcn-theme.css, then choose Custom in the site settings. The 15 included presets need no file change.',
                        'image' => ShowcaseBlocks::screenshot('backend-page-properties-theme-12e5b64a.png', 'Theme preset in the page properties', 'TYPO3 page properties with the Desiderio theme preset field.'),
                        'link' => '{{page:desiderio/technology}}',
                    ],
                    [
                        'title' => 'Give each page tree its own look',
                        'description' => 'Any page can have its own preset, and its subpages inherit it. This site shows it: each chapter page uses a different theme.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-pricing-dark-e982b218.webp', 'Support plans in dark mode', 'The Desiderio pricing page in dark mode with the Community, Studio, Agency and Partner plans.'),
                        'link' => '{{page:desiderio/themes}}',
                    ],
                ],
            ]),
            // ----------------------------------------------------- the model
            // The four ways from the price source. Feature cards carry no
            // links, so the inline CTA below leads to the model page.
            ShowcaseBlocks::block('desiderio_featurecards', [
                'eyebrow' => 'Open source',
                'header' => 'Free software, paid care',
                'subheadline' => ShowcasePricing::modelSentence(),
                'items' => array_map(
                    static fn(array $way): array => ['title' => $way['title'], 'description' => $way['description']],
                    ShowcasePricing::ways(),
                ),
            ]),
            ShowcaseBlocks::block('desiderio_ctainline', [
                'header' => 'How we earn with free software',
                'description_text' => 'Why it is free, what always stays free and where the money goes.',
                'cta_text' => 'How we earn',
                'cta_link' => '{{page:pricing/how-we-earn}}',
            ]),

            // ----------------------------------------------------- 244 elements
            ShowcaseBlocks::block('desiderio_featurecards', [
                'eyebrow' => 'The library',
                'header' => '244 content elements in 10 groups',
                'subheadline' => 'Every element has a preview in the content wizard. The chapter pages of this site show all of them, each chapter in its own theme.',
                'items' => [
                    ['title' => '21 heroes and page intros', 'description' => 'Split, animated, countdown, video and stats layouts for the first screen of a page.'],
                    ['title' => '25 feature elements', 'description' => 'Grids, bento layouts, comparisons, timelines and tabs to explain a product.'],
                    ['title' => '25 pricing elements', 'description' => 'Plan tables, calculators, sliders and order summaries.'],
                    ['title' => '29 data elements', 'description' => 'Nine chart types, KPI cards, changelogs and status boards, rendered on the server with accessible tables.'],
                    ['title' => '49 trust and team elements', 'description' => 'Testimonials, case studies, logo walls and team grids.'],
                    ['title' => '95 more elements', 'description' => 'Navigation, footers, legal pages, forms and editorial content.'],
                ],
            ]),

            // ------------------------------------------------------------ forms
            ShowcaseBlocks::block('desiderio_featurecards', [
                'eyebrow' => 'Forms',
                'header' => 'Nine forms, ready to use',
                'subheadline' => 'Contact, newsletter, demo and booking elements contain real TYPO3 Form Framework forms.',
                'items' => [
                    ['title' => 'They match your theme', 'description' => 'Every form follows the active theme preset. There is no extra styling and no third-party widget.'],
                    ['title' => 'Leads go to Brevo', 'description' => 'Submissions reach Brevo through a built-in finisher. The newsletter uses double opt-in.'],
                    ['title' => 'GDPR data requests built in', 'description' => 'Friendly Captcha works without tracking cookies. A data-request form handles exports, deletions and corrections.'],
                    ['title' => 'Standard Form Framework', 'description' => 'Validation, finishers, multi-step forms and file uploads come from TYPO3 core. There is nothing proprietary to learn.'],
                ],
            ]),

            // ---------------------------------------------------------- gallery
            ShowcaseBlocks::block('desiderio_gallery', [
                'header' => 'Five elements to start with',
                'subheadline' => 'Screenshots from this site. Select one to show it large; its link opens the chapter.',
                'columns' => '3',
                'items' => [
                    ['title' => 'Parallax hero', 'description' => 'A hero that moves as you scroll. One of 21 hero layouts.', 'link' => '{{page:chapter-hero}}', 'image' => ShowcaseBlocks::screenshot('frontend-gallery-parallax-hero-6e758c41.png', 'Parallax hero element', 'The Desiderio parallax hero element in the Forest theme preset.')],
                    ['title' => 'Bento feature grid', 'description' => 'Feature cards in mixed sizes, from the features group.', 'link' => '{{page:chapter-features}}', 'image' => ShowcaseBlocks::screenshot('frontend-gallery-bento-features-56dcd554.png', 'Bento feature grid element', 'The Desiderio bento feature grid with feature tiles in mixed sizes.')],
                    ['title' => 'Toggle pricing', 'description' => 'Monthly and yearly prices with a highlighted plan.', 'link' => '{{page:chapter-pricing}}', 'image' => ShowcaseBlocks::screenshot('frontend-gallery-toggle-pricing-f8b6922b.png', 'Toggle pricing element', 'The Desiderio toggle pricing element with a monthly and yearly switch.')],
                    ['title' => 'Testimonial wall', 'description' => 'Many short quotes in a masonry grid.', 'link' => '{{page:chapter-social-proof}}', 'image' => ShowcaseBlocks::screenshot('frontend-gallery-testimonial-wall-c7826ace.png', 'Testimonial wall element', 'The Desiderio testimonial wall with quotes in a masonry grid.')],
                    ['title' => 'Demo request form', 'description' => 'A lead form that renders a real TYPO3 form.', 'link' => '{{page:chapter-conversion}}', 'image' => ShowcaseBlocks::screenshot('frontend-gallery-demo-request-f2614531.png', 'Demo request element', 'The Desiderio demo request element with a TYPO3 Form Framework form.')],
                ],
            ]),

            // ----------------------------------------------------- target groups
            ShowcaseBlocks::block('desiderio_usecasegrid', [
                'eyebrow' => 'Who it’s for',
                'header' => 'Built for three kinds of teams',
                'subheadline' => 'Each group has its own page with details and a recommended plan.',
                'items' => [
                    [
                        'title' => 'Agencies and integrators',
                        'description' => sprintf('Deliver fixed-price projects faster, with a theme per client. Free to start, Agency at %s a year, Care per site when you want it.', self::planPrice('agency')),
                        'link' => '{{page:pricing/packages/for-agencies}}',
                    ],
                    [
                        'title' => 'In-house marketing and product teams',
                        'description' => sprintf('Build campaign pages without a developer ticket. Free to start, Studio at %s a year, Care when no one in-house runs TYPO3.', self::planPrice('studio')),
                        'link' => '{{page:pricing/packages/for-inhouse-teams}}',
                    ],
                    [
                        'title' => 'Freelancers and solo developers',
                        'description' => sprintf('A complete design system with quality checks, for %s. Studio at %s a year from the first live client site.', self::planPrice('community'), self::planPrice('studio')),
                        'link' => '{{page:pricing/packages/for-freelancers}}',
                    ],
                ],
            ]),

            // ----------------------------------------------------- pricing
            ShowcaseBlocks::block('desiderio_pricingthreetier', [
                'eyebrow' => 'Pricing',
                'header' => 'Free to use. Paid plans add our time.',
                'subheadline' => sprintf('Desiderio is free under GPL-2.0, every release. Plans add guaranteed answer times and the maintenance promise; Care runs your site for %s %s.', ShowcasePricing::care()['price'], ShowcasePricing::care()['period']),
                'plans' => array_map(
                    static fn(array $plan): array => [
                        'name' => $plan['name'],
                        'price' => $plan['price'],
                        'billing_period' => $plan['period'],
                        'description' => $plan['for'],
                        'features' => array_slice($plan['features'], 0, 4),
                        'is_recommended' => $plan['featured'],
                        'button_text' => $plan['button']['text'],
                        'button_link' => $plan['button']['link'],
                    ],
                    array_values(array_filter(ShowcasePricing::plans(), static fn(array $plan): bool => $plan['key'] !== 'community')),
                ),
            ]),

            // ----------------------------------------------------- strategy
            // The five points of the strategy page; the film and the full plan
            // are on the strategy page the inline CTA leads to.
            ShowcaseBlocks::block('desiderio_featurechecklist', [
                'eyebrow' => 'Strategy 2026–2030',
                'header' => 'Five points for all our software',
                'items' => ShowcaseStrategyPages::fivePoints(),
            ]),
            ShowcaseBlocks::block('desiderio_ctainline', [
                'header' => 'Not only TYPO3',
                'description_text' => ShowcaseStrategyPages::standardLine(),
                'cta_text' => 'Watch the film',
                'cta_link' => '{{page:ai/typo3-v14-strategy}}',
            ]),

            // ------------------------------------------------- lab overview
            // The link into the lab. The lab film, the other sites and the
            // talk are on the Lab and resources page, which shows the same
            // cards; the category cards carry no button, so the inline CTA
            // below leads there.
            ShowcaseHubPages::labOverviewCards('Four groups, each with an overview page.'),
            ShowcaseBlocks::block('desiderio_ctainline', [
                'header' => 'See the lab',
                'description_text' => 'Films, more sites and Kurt’s usability talk, on one page.',
                'cta_text' => 'See the lab',
                'cta_link' => '{{page:resources}}',
            ]),

            // ----------------------------------------------------- get started
            ShowcaseBlocks::block('desiderio_howtosteps', [
                'header' => 'Set up a themed site in four steps',
                'description' => 'Install, seed, pick a theme, publish. There is no licence key and no setup wizard.',
                'items' => [
                    [
                        'title' => 'composer require webconsulting/desiderio',
                        'content' => 'Add the GitHub repositories of Desiderio and Visual Editor Enhancements; neither is on Packagist. Needs TYPO3 v14.3.6 or newer and PHP 8.4 or 8.5.',
                        'image' => ShowcaseBlocks::unsplash('desk-logan-weaver.jpg', 'Developer desk during installation', 'A tidy developer desk with a laptop.'),
                    ],
                    [
                        'title' => 'vendor/bin/typo3 desiderio:styleguide:seed',
                        'content' => 'Creates this demo site with all 244 elements, so you can test with real content.',
                        'image' => ShowcaseBlocks::screenshot('backend-page-module-hero-d7697cbc.webp', 'Seeded page in the page module', 'The TYPO3 page module with a seeded Desiderio hero element and its preview.'),
                    ],
                    [
                        'title' => 'Pick a theme preset',
                        'content' => 'Choose one of 15 presets in the site settings, or add your own as the custom preset.',
                        'image' => ShowcaseBlocks::screenshot('backend-site-settings-theme.png', 'Theme preset in the site settings', 'TYPO3 site settings with the Desiderio theme preset list open.'),
                    ],
                    [
                        'title' => 'Publish',
                        'content' => 'Editors build pages in the content wizard, check the backend preview and edit inline in the Visual Editor.',
                        'image' => ShowcaseBlocks::screenshot('frontend-hero-lagoon-3c95b392.png', 'Published Desiderio site', 'The Desiderio demo site in the Lagoon theme preset.'),
                    ],
                ],
            ]),

            // ------------------------------------------------------------- CTA
            // The example quotes stay on the audience pages; the home page
            // shows no invented testimonials.
            ShowcaseBlocks::block('desiderio_ctabanner', [
                'header' => 'Build your next TYPO3 site with Desiderio',
                'description' => 'One command built this demo site, with 10 themed chapters and 244 elements. Click through it here; a copy or a guided demo is available on request.',
                'cta_text' => 'Request a demo',
                'cta_link' => '{{page:desiderio-powermail/callback}}',
                'bg_style' => 'primary',
            ]),
        ];
    }

    /**
     * The price of one plan from the price source, by its key.
     */
    private static function planPrice(string $key): string
    {
        foreach (ShowcasePricing::plans() as $plan) {
            if ($plan['key'] === $key) {
                return $plan['price'];
            }
        }

        throw new \LogicException(sprintf('There is no plan "%s".', $key), 1793900001);
    }

    public static function contentElementCount(): int
    {
        $count = count(self::homeContent());
        foreach (self::subpages() as $page) {
            $count += count($page['content']);
        }

        return $count;
    }

    /**
     * The theme presets, each rendered live in its own preset.
     *
     * The page body is generated from the compiled preset stylesheet
     * (Build/Scripts/build-preset-overview.php) and rendered by the
     * DesiderioThemes backend layout, so the cards and the comparison matrix
     * cannot drift from the presets. The content elements below it are the
     * editorial frame around that generated part.
     *
     * @return ShowcasePage
     */
    private static function themesPage(): array
    {
        return [
            'title' => 'Themes',
            'navTitle' => 'Themes',
            'slug' => '/desiderio/themes',
            'formerSlugs' => ['/themes'],
            'backendLayout' => 'pagets__DesiderioThemes',
            'abstract' => 'All 15 Desiderio theme presets side by side. Each card is shown in its own preset, with its colours, fonts, corner radius, density, focus ring and icons.',
            'description' => 'Compare the 15 Desiderio theme presets: colours, fonts, corner radius and density. Switch them per site or per page tree, without a rebuild.',
            'parentSlug' => 'desiderio',
            'content' => [
                ShowcaseBlocks::block('desiderio_contenthighlight', [
                    'header' => 'A new theme needs no rebuild',
                    'content' => '<p>A preset is a set of OKLCH design tokens. Selecting one sets a single <code>data-shadcn-preset</code> attribute on the body tag. Every element then takes its colours from that preset, with no Tailwind build, no deployment and no change to content. The same tokens also work on a single card, which is how this page shows all 15 presets at once.</p><p>Every page has this field too. Set <strong>Theme preset</strong> in the page properties, and all pages below follow. A campaign site, a product section and the blog can each have their own look in one installation.</p>',
                    'variant' => 'muted',
                    'alignment' => 'left',
                    'link' => '{{page:desiderio/technology}}',
                    'link_text' => 'See the features',
                ]),
                ShowcaseBlocks::block('desiderio_ctabanner', [
                    'header' => 'Design your own preset',
                    'description' => 'Choose colours, fonts, radius and a style on the shadcn/ui create page. Paste the generated tokens into shadcn-theme.css as the custom preset.',
                    'cta_text' => 'Design a preset',
                    'cta_link' => ShowcaseBlocks::CREATE_URL,
                    'bg_style' => 'primary',
                ]),
            ],
        ];
    }

    /**
     * @return ShowcasePage
     */
    private static function rteCombinationsPage(): array
    {
        return [
            'title' => 'RTE combinations',
            'navTitle' => 'RTE combinations',
            'slug' => '/desiderio/content-elements/rte-combinations',
            'formerSlugs' => ['/content-types/rte-combinations'],
            'abstract' => 'A test page with 100 rich-text blocks in a fixed order. Every block type follows every other at least once, with inline styles from the editor.',
            'description' => 'Visual regression test for Desiderio rich text. 100 fixed blocks combine p, h2–h6, ul, ol and blockquote in every order, with short, long, linked, bold and italic text.',
            'parentSlug' => 'desiderio/content-elements',
            'pageTsConfig' => 'RTE.config.tt_content.bodytext.types.text.preset = desiderio',
            'hideInNav' => true,
            'content' => [
                ShowcaseBlocks::block('text', [
                    'header' => 'Every pair of block types in 100 blocks',
                    'header_layout' => 2,
                    'subheader' => 'Each ordered pair of the nine main block types appears at least once. The order is fixed, so screenshots stay comparable between releases.',
                    'bodytext' => RteCombinationFixtures::bodytext(),
                ]),
            ],
        ];
    }

    /**
     * @return ShowcasePage
     */
    private static function technicalFeaturesPage(): array
    {
        return [
            'title' => 'Technical features',
            'navTitle' => 'Technology & quality',
            'slug' => '/desiderio/technology',
            'formerSlugs' => ['/technical-features'],
            'abstract' => 'Every main technical feature of Desiderio in one list: Fluid 5.3 components, translations, the theme engine, CSS, integrations and quality checks.',
            'description' => 'How Desiderio works: typed Fluid 5.3 components, a runtime theme engine, Content Blocks 2.2 and PHPStan level 8. All of it is on GitHub.',
            'parentSlug' => 'desiderio',
            'content' => [
                ShowcaseBlocks::block('desiderio_herosaas', [
                    'badge_text' => 'For developers',
                    'header' => 'How Desiderio is built',
                    'subheadline' => 'Every element is a TYPO3 Content Block whose template combines typed Fluid components. 244 elements share 76 components and one set of design tokens, so one theme and one audit cover them all. The source is on GitHub.',
                    'primary_button_text' => 'Read the source',
                    'primary_button_link' => ShowcaseBlocks::REPO_URL,
                    'secondary_button_text' => 'See every element',
                    'secondary_button_link' => '{{page:desiderio/content-elements}}',
                    'dashboard_image' => ShowcaseBlocks::screenshot('frontend-technical-features-hero-9cacbd92.webp', 'One element, three cards', 'The 3-Column Feature Grid element on a Desiderio page: cards for 244 content elements, 76 Fluid components and 15 theme presets.', 'Live screenshot from the TYPO3 v14 lab.'),
                ]),
                ShowcaseBlocks::block('desiderio_contentgrid', [
                    'header' => 'Components, themes and quality checks',
                    'columns' => '3',
                    'items' => [
                        ['title' => 'Fluid 5.3 components', 'content' => '76 typed Fluid 5.3 components make up the d: namespace. Arguments are declared with f:argument, so a wrong type fails at render time, not in production.', 'link' => 'https://github.com/dirnbauer/desiderio/tree/main/Resources/Private/Components'],
                        ['title' => 'Runtime theme engine', 'content' => '15 presets of OKLCH design tokens switch per site or per page tree, without a rebuild. A contrast solver meets WCAG 2.2 in light and dark mode.', 'link' => '{{page:desiderio/themes}}'],
                        ['title' => 'Measured quality', 'content' => 'PHPStan level 8, unit and functional tests on PHP 8.4 and 8.5, and a template audit. CI fails when the generated CSS no longer matches the templates.', 'link' => 'https://github.com/dirnbauer/desiderio/actions/workflows/ci.yml'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_featurecards', [
                    'eyebrow' => 'Architecture',
                    'header' => 'Built from 76 typed components',
                    'subheadline' => 'All 244 content elements use shared Fluid components. Each can add the HTML and CSS its layout needs.',
                    'items' => [
                        ['title' => '19 atoms', 'description' => 'Images use the crop you set in TYPO3. File links respect storage settings. Typolinks keep the title, target and parameters you enter.'],
                        ['title' => '47 molecules', 'description' => 'Cards, accordions, tabs, tables, alerts and form fields, built from atoms. Your own elements can use them too.'],
                        ['title' => '6 layouts', 'description' => 'Editors set the space before and after each section. The layout sets the padding. Shared spacing tokens keep text, cards and buttons in step.'],
                        ['title' => '4 organisms', 'description' => 'Site header, footer, breadcrumb and page header. Page templates only arrange organisms and content areas.'],
                        ['title' => '244 content elements', 'description' => 'Heroes, pricing tables, dashboards and footers use the same components. That is why one audit can check all of them on every commit.'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_benefitcards', [
                    'eyebrow' => 'Content Blocks and Fluid components',
                    'header' => 'Why this way of building pays off',
                    'subheadline' => 'An element is a schema and a template. The template does not repeat markup: it combines components that every other element uses too.',
                    'columns' => '2',
                    'items' => [
                        ['icon' => 'file', 'title' => 'One schema file per element', 'description' => 'A config.yaml lists the fields. Content Blocks creates the database columns, the editing form, the labels and the backend preview from it. Nobody writes TCA or SQL by hand.', 'link' => 'https://docs.typo3.org/p/friendsoftypo3/content-blocks/main/en-us/'],
                        ['icon' => 'shield-check', 'title' => 'Typed components fail early', 'description' => 'Each component declares its arguments with f:argument. Pass a wrong type and the page fails when it renders on your machine, not later in production.', 'link' => 'https://github.com/dirnbauer/desiderio/tree/main/Resources/Private/Components'],
                        ['icon' => 'settings', 'title' => 'Fix a component, fix every element', 'description' => 'A card, a button or a section intro exists once. A fix or an accessibility improvement there reaches every element that uses it, and one audit checks all 244 on every commit.', 'link' => 'https://github.com/dirnbauer/desiderio/blob/main/scripts/audit-content-elements.php'],
                        ['icon' => 'sparkles', 'title' => 'One theme for everything', 'description' => 'Components paint only with design tokens. Pick another preset or switch to dark mode and all elements follow, including your own and those grafted with Innesto.', 'link' => 'https://github.com/dirnbauer/innesto'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_codeblock', [
                    'header' => 'A whole element: 3-Column Feature Grid',
                    'language' => 'Fluid',
                    'filename' => 'ContentBlocks/ContentElements/feature-grid-3/templates/frontend.html',
                    'code' => "<!-- config.yaml lists the fields: header, subheadline and items, a collection of icon cards. -->\n<!-- The template only combines components of the d: namespace. Shortened. -->\n<d:layout.section class=\"feature-grid-3\" frame=\"{data.frame_class}\"\n    spaceBefore=\"{data.space_before_class}\" spaceAfter=\"{data.space_after_class}\">\n    <d:layout.container>\n        <d:molecule.sectionIntro prefix=\"feature-grid-3\" align=\"center\">\n            <f:fragment name=\"heading\">{data -> f:render.text(field: 'header')}</f:fragment>\n            <f:fragment name=\"lead\">{data -> f:render.text(field: 'subheadline')}</f:fragment>\n        </d:molecule.sectionIntro>\n        <div class=\"feature-grid-3__grid\">\n            <f:for each=\"{data.items}\" as=\"item\">\n                <d:molecule.card class=\"feature-grid-3__item\">\n                    <d:molecule.featureItem icon=\"{item.icon}\" iconSize=\"lg\" link=\"{item.link.url}\">\n                        <f:fragment name=\"title\">{item -> f:render.text(field: 'title')}</f:fragment>\n                        <f:fragment name=\"text\">{item -> f:render.text(field: 'description')}</f:fragment>\n                    </d:molecule.featureItem>\n                </d:molecule.card>\n            </f:for>\n        </div>\n    </d:layout.container>\n</d:layout.section>",
                ]),
                ShowcaseBlocks::block('desiderio_featurestats', [
                    'header' => 'Fast to run, edit and launch',
                    'description' => 'Three kinds of speed: page performance, editing and project delivery.',
                    'items' => [
                        ['value' => '0', 'label' => 'Rebuilds for a new design', 'description_text' => 'Themes switch through CSS tokens at runtime. No Tailwind build and no deployment.'],
                        ['value' => '100%', 'label' => 'Static CSS, no JS framework', 'description_text' => 'No React or Vue in the frontend. Charts render on the server.'],
                        ['value' => '1', 'label' => 'Command for the full demo site', 'description_text' => 'The seeder builds all 244 elements with their demo content. You can run it as often as you like.'],
                        ['value' => '30', 'label' => 'Minutes from install to themed site', 'description_text' => 'Install, seed, pick a preset, publish. Or book a Kickstart workshop for your team.'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_headersection', [
                    'eyebrow' => 'Credits',
                    'header' => 'Desiderio builds on two TYPO3 projects',
                    'subheadline' => 'Desiderio is a design system on top of Fluid and Content Blocks. We thank the people who built them.',
                    'variant' => 'center',
                ]),
                ShowcaseBlocks::block('desiderio_contentgrid', [
                    'header' => 'Fluid and Content Blocks',
                    'columns' => '2',
                    'items' => [
                        ['title' => 'Fluid 5 — thank you, Simon Praetorius', 'content' => 'All 76 Desiderio components are built on Fluid 5. Simon Praetorius turned Fluid into a component-based template engine with typed arguments, which catch errors at render time.', 'link' => 'https://github.com/s2b'],
                        ['title' => 'Content Blocks — thank you, Nikita Hovratov', 'content' => 'All 244 Desiderio elements are Content Blocks. Nikita Hovratov made it possible to define an element in one schema file, with database columns and a backend preview created from it.', 'link' => 'https://github.com/nhovratov'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_benefitcards', [
                    'header' => 'Toolchain, integrations and the AI layer',
                    'eyebrow' => 'More credits',
                    'subheadline' => 'The toolchain and the integrations around Fluid and Content Blocks are other people’s work too. Thank you to each of them.',
                    'columns' => '3',
                    'items' => [
                        ['icon' => 'sparkles', 'title' => 'shadcn/ui — shadcn', 'description' => 'Components, design tokens, the OKLCH theme model and the preset format all come from shadcn/ui. Desiderio follows it one to one. Thank you.', 'link' => 'https://ui.shadcn.com'],
                        ['icon' => 'zap', 'title' => 'Tailwind CSS — Tailwind Labs', 'description' => 'Tailwind v4 compiles the whole CSS bundle with @source scanning and cascade layers. Nothing runs in the browser. Thank you, Tailwind Labs.', 'link' => 'https://tailwindcss.com'],
                        ['icon' => 'message-circle', 'title' => 'The AI layer — Lufox Digital', 'description' => 'nr_llm and nr_vault add LLM access and an encrypted vault for API keys. Thank you, Netresearch DTT GmbH (now Lufox Digital GmbH).', 'link' => 'https://github.com/lufox-digital'],
                        ['icon' => 'book-open', 'title' => 'The integration extensions', 'description' => 'The template sets cover Powermail by in2code, News by Georg Ringer, Blog by TYPO3 GmbH and Apache Solr for TYPO3 by dkd. Thank you all.', 'link' => '{{page:extensions}}'],
                        ['icon' => 'shield-check', 'title' => 'Friendly Captcha — Studio Mitte', 'description' => 'Bot protection without tracking, based on proof of work. Studio Mitte made it available for TYPO3. Thank you, and thanks to Friendly Captcha for the service.', 'link' => 'https://friendlycaptcha.com'],
                        ['icon' => 'monitor', 'title' => 'Prism and highlight.js', 'description' => 'Prism, by Lea Verou and contributors, highlights code blocks. highlight.js detects the language of snippets without a label. Thank you to both projects.', 'link' => 'https://prismjs.com'],
                        ['icon' => 'settings', 'title' => 'Alpine.js — Caleb Porzio', 'description' => 'Early versions used Alpine.js for accordions, tabs and alerts. A few lines of plain JavaScript now do the same job. Thank you, Caleb Porzio.', 'link' => 'https://alpinejs.dev'],
                        ['icon' => 'file', 'title' => 'Fonts and icon sets', 'description' => 'Geist by Vercel, Inter by Rasmus Andersson and JetBrains Mono by JetBrains. Icons come from Lucide, Tabler, HugeIcons, Phosphor and Remix. Thank you to every maintainer.', 'link' => '{{page:desiderio/themes}}'],
                        ['icon' => 'database', 'title' => 'TYPO3 — the community', 'description' => 'TYPO3 provides the permissions, records, workspaces, translations and file handling that everything above builds on. Thank you to the TYPO3 community.', 'link' => 'https://typo3.org'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_accordion', [
                    'header' => 'All technical features',
                    'allow_multiple' => 1,
                    'items' => [
                        [
                            'title' => 'Fluid 5.3: typed components and slots',
                            'content' => '<p>Components declare typed <code>f:argument</code> contracts and are combined through <code>f:slot</code>.</p><ul><li><strong>Typed arguments</strong>: string, bool and object, with defaults and optional values. A wrong type fails at render time.</li><li><strong>Own namespace</strong>: d:atom.button, d:molecule.card and d:layout.section, registered through a ComponentCollection.</li><li><strong>ICU built in</strong>: plurals and dates come out right, for example "Page 3 of 12".</li></ul>',
                            'open_by_default' => 1,
                        ],
                        [
                            'title' => 'Translations: XLIFF 2.0 in English and German',
                            'content' => '<p>Every visible string goes through <code>f:translate</code> with XLIFF 2.0 files.</p><ul><li><strong>Screen-reader text too</strong>: labels for carousel controls, close buttons and pagination are translated.</li><li><strong>Languages</strong>: English and German are complete. Element labels also exist in French, Spanish and Italian.</li><li><strong>Stable keys</strong>: switching icon libraries or themes never changes stored records.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'Content Blocks 2.2: elements with previews',
                            'content' => '<p>All 244 elements are TYPO3 Content Blocks.</p><ul><li><strong>One schema per element</strong>: a config.yaml file, with the database columns created for you.</li><li><strong>Backend previews</strong>: every element has one. Collections use child records with explicit tables.</li><li><strong>Demo content</strong>: every element has a fixture, so one command builds this whole site.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'Theme engine: OKLCH tokens and per-page presets',
                            'content' => '<p>15 presets (5 from ui.shadcn.com and 10 of our own) define the look as OKLCH custom properties.</p><ul><li><strong>Full token set</strong>: accent, radius, typography, density, focus ring width and shadows.</li><li><strong>Checked contrast</strong>: the generator meets WCAG 2.2 (4.5:1 for text, 3:1 for controls) and refuses CSS that fails. A unit test checks the bundle again.</li><li><strong>Per page</strong>: subpages inherit the preset of their parent page.</li><li><strong>Runtime switches</strong>: dark mode, 5 icon libraries, density, radius and font.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'CSS: Tailwind v4, container queries and BEM',
                            'content' => '<p>Tailwind v4 with <code>@source</code> scanning, cascade layers and tw-animate.</p><ul><li><strong>BEM per element</strong>: each element has its own BEM file, joined by a manifest.</li><li><strong>Container queries</strong>: elements respond to their own width, not only to the viewport.</li><li><strong>No runtime cost</strong>: no CSS-in-JS, no framework and no hydration.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'Integrations: News, Powermail, Solr, Blog and forms',
                            'content' => '<p>Styled template sets for georgringer/news, in2code/powermail, Apache Solr and t3g/blog.</p><ul><li><strong>Forms</strong>: nine Form Framework forms with a Brevo finisher and double opt-in.</li><li><strong>Friendly Captcha</strong>: active in production and skipped in Development. A switch turns it on in DDEV.</li><li><strong>Visual Editor</strong>: inline editing works across the whole package.</li></ul>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'Seeding and CLI: repeatable demo content',
                            'content' => '<p>Three commands, each safe to run again.</p><ul><li><strong>desiderio:styleguide:seed</strong>: this site.</li><li><strong>desiderio:starter:seed</strong>: a complete corporate starter site.</li><li><strong>desiderio:blog:seed-pages</strong>: applies the Desiderio page layouts to an existing Blog setup.</li></ul><p>A new run soft-deletes the previous content. None of them runs in a workspace or in Production without a flag.</p>',
                            'open_by_default' => 0,
                        ],
                        [
                            'title' => 'Security and platform requirements',
                            'content' => '<p>Desiderio needs TYPO3 v14.3.6 or newer and PHP 8.4 or 8.5.</p><ul><li><strong>Safe queries</strong>: strict types and QueryBuilder with named parameters.</li><li><strong>Ready for CSP</strong>: assets are rendered with nonces.</li><li><strong>Safe defaults</strong>: a middleware logs and blocks the captcha bypass in production. The seeder only writes columns that exist in the schema.</li></ul>',
                            'open_by_default' => 0,
                        ],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_codeblock', [
                    'header' => 'Install from GitHub',
                    'language' => 'Bash',
                    'filename' => 'install.sh',
                    'code' => "# Desiderio and the Visual Editor enhancements it requires are not on Packagist\ncomposer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git\ncomposer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git\ncomposer require webconsulting/desiderio\nvendor/bin/typo3 extension:setup\nvendor/bin/typo3 desiderio:styleguide:seed\n# then pick a theme preset in the site settings",
                ]),
                ShowcaseBlocks::block('desiderio_ctabanner', [
                    'header' => 'Install it yourself or book the setup',
                    'description' => sprintf(
                        'The package is free. A Kickstart workshop gets your team going for %s, and a Brand Theme turns a client’s brand into a preset for %s.',
                        ShowcasePricing::service('Kickstart workshop')['rate'],
                        ShowcasePricing::service('Brand Theme')['rate'],
                    ),
                    'cta_text' => 'Get started free',
                    'cta_link' => ShowcaseBlocks::REPO_URL,
                    'bg_style' => 'muted',
                ]),
            ],
        ];
    }

    /**
     * The content-types hub: a catalog of the ten element chapters with counts,
     * one-line benefits, and links into each live chapter.
     *
     * @return ShowcasePage
     */
    private static function contentTypesHubPage(): array
    {
        return [
            'title' => 'Content types',
            'navTitle' => '244 Content elements',
            'slug' => '/desiderio/content-elements',
            'formerSlugs' => ['/content-types'],
            'abstract' => 'All 244 Desiderio content elements in 10 groups. Each one has a backend preview, demo content and accessible markup.',
            'description' => '244 content elements in 10 groups, from heroes and navigation to charts, forms and footers. Each group is shown live in its own theme preset.',
            'parentSlug' => 'desiderio',
            'content' => [
                ShowcaseBlocks::block('desiderio_headersection', [
                    'eyebrow' => 'Content types',
                    'header' => 'All 244 elements, sorted into 10 groups',
                    'subheadline' => 'Every element is finished and checked, with a backend preview, demo content and accessible markup. Choose a group by what you need to build.',
                    'variant' => 'left',
                ]),
                ShowcaseBlocks::block('desiderio_benefitcards', [
                    'eyebrow' => 'Groups',
                    'header' => 'Find an element by what you need',
                    'subheadline' => 'Each group page shows all of its elements live, in its own theme preset.',
                    'columns' => '3',
                    'items' => [
                        ['icon' => 'sparkles', 'title' => 'Heroes and page intros', 'description' => '21 heroes, including split, video, countdown and stats layouts for the first screen.', 'link' => '{{page:chapter-hero}}'],
                        ['icon' => 'menu', 'title' => 'Navigation', 'description' => '24 elements: navigation bars, mega menus, breadcrumbs, pagination and a location map.', 'link' => '{{page:chapter-navigation}}'],
                        ['icon' => 'book-open', 'title' => 'Content and editorial', 'description' => '24 layouts for articles, with text, media, quotes, tabs and timelines.', 'link' => '{{page:chapter-content}}'],
                        ['icon' => 'layout-grid', 'title' => 'Features and benefits', 'description' => '25 grids, bento layouts and comparisons to explain a product or service.', 'link' => '{{page:chapter-features}}'],
                        ['icon' => 'tag', 'title' => 'Plans and pricing', 'description' => '25 pricing tables, monthly and yearly toggles and calculators.', 'link' => '{{page:chapter-pricing}}'],
                        ['icon' => 'shield-check', 'title' => 'Trust and social proof', 'description' => '25 testimonial walls, logo clouds and case studies.', 'link' => '{{page:chapter-social-proof}}'],
                        ['icon' => 'users', 'title' => 'People and team', 'description' => '24 team grids, organisation charts and founder stories.', 'link' => '{{page:chapter-team}}'],
                        ['icon' => 'chart', 'title' => 'Data and dashboards', 'description' => '29 KPI cards, charts and status boards, with nine chart types.', 'link' => '{{page:chapter-data}}'],
                        ['icon' => 'send', 'title' => 'Leads and conversion', 'description' => '24 elements: forms, calls to action and lead magnets. Every form is a real TYPO3 form.', 'link' => '{{page:chapter-conversion}}'],
                        ['icon' => 'layers', 'title' => 'Footers and utility areas', 'description' => '23 footers, cookie banners and legal sections.', 'link' => '{{page:chapter-footer}}'],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_ctabanner', [
                    'header' => 'All 244 elements are in the free package',
                    'description' => '244 elements, 15 theme presets and all integrations, under GPL-2.0. Paid plans add support, not features.',
                    'cta_text' => 'Get started free',
                    'cta_link' => ShowcaseBlocks::REPO_URL,
                    'bg_style' => 'primary',
                ]),
            ],
        ];
    }

}
