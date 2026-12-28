<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data\Showcase;

/**
 * Copy and screenshots of the /extensions section: one definition per feature
 * built in the lab, grouped into the categories the hub and the menu follow.
 * ShowcaseFeaturePages turns them into pages. The screenshots come from
 * Build/Scripts/capture-feature-screenshots.mjs (Build/Data/feature-screenshots.json);
 * its --rewrite option keeps the file names below current.
 *
 * A feature that presents other people's work credits them: the names as the
 * installed package states them (composer.json authors, ext_emconf.php, the
 * README or third-party notices it ships), the project and its upstream
 * repository. The page then thanks them below its main content. Our own
 * extensions have no credits.
 *
 * A definition may add its own sections: blocks the page shows between the
 * benefits and the questions. A page whose own sections say more may leave
 * out the problem, the tour and the benefits (null): the agentic-skills page
 * leads with its superfeatures instead. A category may ask for another
 * column count on its hub, and a hub may add sections before its closing
 * call to action.
 *
 * @phpstan-import-type ShowcaseBlock from ShowcaseBlocks
 * @phpstan-import-type ShowcaseMedia from ShowcaseBlocks
 * @phpstan-import-type ShowcaseCredits from ShowcaseBlocks
 * @phpstan-type FeatureButton array{text: string, link: string}
 * @phpstan-type FeatureShot array{tab: string, title: string, description: string, image: ShowcaseMedia}
 * @phpstan-type FeatureDefinition array{slug: string, product: string, badge: string, title: string, navTitle: string, description: string, abstract: string, hero: array{header: string, subheadline: string, primaryButton: FeatureButton, secondaryButton: FeatureButton, image: ShowcaseMedia}, problem: array{header: string, content: string}|null, tour: array{header: string, subheadline: string, shots: list<FeatureShot>}|null, benefits: array{header: string, items: list<array{icon: string, title: string, description: string}>}|null, faq: array{header: string, subheadline: string, items: list<array{question: string, answer: string}>}, sections?: list<ShowcaseBlock>, install: array{header: string, code: string}|null, credits?: ShowcaseCredits, cta: array{header: string, description: string, text: string, link: string}}
 * @phpstan-type FeatureCategory array{label: string, header: string, subheadline: string, columns?: string, features: list<FeatureDefinition>}
 * @phpstan-type FeatureHub array{title: string, navTitle: string, seoTitle: string, description: string, abstract: string, badge: string, header: string, subheadline: string, primaryButton: FeatureButton, secondaryButton: FeatureButton, image: ShowcaseMedia, sections?: list<ShowcaseBlock>, cta: array{header: string, description: string, text: string, link: string}}
 */
final class ShowcaseFeatureDefinitions
{
    /** The Netresearch AI chat the lab runs as its backend chat. */
    private const string NR_MCP_AGENT_URL = 'https://github.com/lufox-digital/t3x-nr-mcp-agent';

    /**
     * The Extensions hub: the tools for websites and editors.
     *
     * @return FeatureHub
     */
    public static function hub(): array
    {
        return [
            'title' => 'Extensions',
            'navTitle' => 'Extensions',
            'seoTitle' => 'Extensions for TYPO3 v14 websites',
            'description' => 'Extensions for TYPO3 v14 websites: design systems, news, editing and publishing, search and forms, sign-in, payments and APIs, with live screenshots.',
            'abstract' => 'The TYPO3 extensions used in this lab, with live screenshots: design systems, news, editing and publishing, search and forms, sign-in, payments and APIs.',
            'badge' => 'TYPO3 extensions',
            'header' => 'Extensions you can try before you install',
            'subheadline' => 'Design systems, editing, publishing, search, forms, sign-in and payments, each shown working in this TYPO3 v14 lab.',
            'primaryButton' => ['text' => 'Start with Desiderio', 'link' => '{{page:desiderio/design-system}}'],
            'secondaryButton' => ['text' => 'See AI tools', 'link' => '{{page:ai}}'],
            'image' => ShowcaseHeroPhotos::for('features'),
            'cta' => [
                'header' => 'Start with the free design system',
                'description' => 'Desiderio is free under GPL-2.0. Add the other tools when a project needs them.',
                'text' => 'Get Desiderio free',
                'link' => 'https://github.com/dirnbauer/desiderio',
            ],
        ];
    }

    /**
     * The AI hub: the 11 AI and agent tools.
     *
     * @return FeatureHub
     */
    public static function aiHub(): array
    {
        return [
            'title' => 'AI',
            'navTitle' => 'AI & agents',
            'seoTitle' => 'AI for TYPO3 v14, with people in charge',
            'description' => '11 AI tools for TYPO3 v14: Netresearch’s AI chat that asks before it writes, model setup, AI form logic, agent skills, MCP and agent protocols.',
            'abstract' => 'The AI tools in this lab, with live screenshots: an AI chat, model setup, AI form logic, skills, MCP, agent protocols and llms.txt.',
            'badge' => '11 AI tools',
            'header' => 'AI in TYPO3, with people in charge',
            'subheadline' => 'An AI chat, one model setup, AI form logic, agent skills and open agent protocols. The chat asks before every write.',
            'primaryButton' => ['text' => 'Meet the AI chat', 'link' => '{{page:ai/ai-assistant}}'],
            'secondaryButton' => ['text' => 'Read our strategy', 'link' => '{{page:ai/typo3-v14-strategy}}'],
            'image' => ShowcaseHeroPhotos::for('ai'),
            'sections' => [
                ShowcaseBlocks::block('desiderio_benefitcards', [
                    'eyebrow' => 'Strategy',
                    'header' => 'AI search and our TYPO3 v14 plan',
                    'subheadline' => 'How your content gets quoted by AI search, and how we build for AI agents.',
                    'columns' => '2',
                    'items' => [
                        ['icon' => 'search', 'title' => 'GEO and AI search', 'description' => 'What makes AI search quote a page, and how Desiderio helps.', 'link' => '{{page:ai/geo-ai-search}}'],
                        ['icon' => 'trending-up', 'title' => 'TYPO3 v14 and AI agents', 'description' => 'Our strategy for TYPO3 v14, AI agents and the next LTS.', 'link' => '{{page:ai/typo3-v14-strategy}}'],
                    ],
                ]),
            ],
            'cta' => [
                'header' => 'See every AI tool at work',
                'description' => 'Each AI tool runs in this lab; click through them online. A copy for your own provider key, or a guided demo, is available on request. There is no AI fee from us.',
                'text' => 'Request a demo',
                'link' => '{{page:desiderio-powermail/callback}}',
            ],
        ];
    }

    /**
     * The website tools, in the order the Features hub and menu list them.
     *
     * @return list<FeatureCategory>
     */
    public static function categories(): array
    {
        return [
            ['label' => 'Design systems', 'header' => 'Design systems for finished pages', 'subheadline' => 'Two component libraries, shadcn/ui components as new elements, and templates for blog and news. All of them follow your theme.', 'features' => [self::desiderio(), self::innesto(), self::astryx(), self::blog(), self::news()]],
            ['label' => 'Editing and publishing', 'header' => 'Editing that saves editors clicks', 'subheadline' => 'Work on the page, in the Records module, in Word files and on images, then publish in one click.', 'features' => [self::visualEditor(), self::recordsList(), self::contextEditRecords(), self::easyWorkspace(), self::docxEditor(), self::imageWorkbench()]],
            ['label' => 'Search and forms', 'header' => 'Search and forms that fit your site', 'subheadline' => 'Styled Solr search and Powermail forms your editors build themselves.', 'features' => [self::solr(), self::powermail()]],
            ['label' => 'Sign-in, payments and APIs', 'header' => 'Sign-in, payments and APIs without custom code', 'subheadline' => 'Single sign-on, a paywall for people and AI agents, a REST API, and encrypted storage for the API keys they need.', 'features' => [self::workos(), self::x402Paywall(), self::sgApicore(), self::nrVault()]],
        ];
    }

    /**
     * The AI tools, in the order the AI hub and menu list them.
     *
     * @return list<FeatureCategory>
     */
    public static function aiCategories(): array
    {
        return [
            ['label' => 'AI for editors', 'header' => 'AI your editors can control', 'subheadline' => 'An AI chat that asks before it writes, one model setup for every extension, and forms that understand what people write.', 'features' => [self::aiAssistant(), self::nrLlmManual(), self::jev()]],
            ['label' => 'Skills and safety', 'header' => 'Reusable skills, checked before they run', 'subheadline' => 'Agent skills your team shares, and security checks for every skill.', 'features' => [self::agenticSkills(), self::skillflow(), self::skillspector()]],
            ['label' => 'Agents and the open web', 'header' => 'Open TYPO3 to agents, within limits you set', 'subheadline' => 'MCP, a permission registry, agent protocols, visual feedback and llms.txt.', 'features' => [self::mcpServer(), self::typo3Abilities(), self::agentNexus(), self::agentation(), self::llmsTxt()]],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function desiderio(): array
    {
        return [
            'slug' => 'desiderio',
            'product' => 'Desiderio + Innesto',
            'badge' => 'Desiderio design system',
            'title' => 'Desiderio: TYPO3 pages without template work',
            'navTitle' => 'Desiderio design system',
            'description' => 'The Desiderio design system for TYPO3 v14.3: 244 ready-made elements, 15 theme presets in the site settings, and Innesto for elements from shadcn registries.',
            'abstract' => 'The Desiderio design system gives editors 244 ready-made elements in 10 groups, themed from the site settings. Innesto turns shadcn registry components into new elements with one command.',
            'hero' => [
                'header' => 'Build finished TYPO3 pages from one design system',
                'subheadline' => 'Desiderio brings shadcn/ui to TYPO3 v14 as 244 elements in 10 groups, from heroes to pricing tables, charts and forms. Change the theme in the site settings, and every page follows without a rebuild.',
                'primaryButton' => ['text' => 'Get Desiderio', 'link' => 'https://github.com/dirnbauer/desiderio'],
                'secondaryButton' => ['text' => 'See every element', 'link' => '{{page:desiderio/content-elements}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-desiderio-home-hero-04e5dabd.webp', 'The home page, built from its own elements', 'Desiderio home page with the headline “Desiderio — TYPO3 as we always wanted it”, buttons to all features and the plans, and the film “Desiderio in 100 seconds”.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every relaunch rebuilds the same sections', 'content' => '<p>You build heroes, pricing tables and footers again for each client, and editors wait for a developer to add a section. A new brand colour means CSS changes and another deployment. The budget goes into rework instead of content.</p>'],
            'tour' => [
                'header' => 'From content wizard to finished page',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Themes',
                        'title' => 'Six of the 15 theme presets, rendered live',
                        'description' => 'Each card renders the same markup in the preset it names. <strong>Colours, fonts, corners and control sizes</strong> change; the content does not.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-desiderio-theme-presets-f63d31b0.webp', 'Six of the 15 theme presets, rendered live', 'Six Desiderio preset cards in teal, blue, violet, blue, green and orange, each with buttons, badges and font details.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Chapter page',
                        'title' => 'A chapter page for each group',
                        'description' => 'Plans & Pricing shows all <strong>25 pricing elements</strong> live, in the Midnight preset set for this page tree only.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-desiderio-chapter-pricing-c1cd90b1.webp', 'A chapter page for each group', 'Plans & Pricing chapter page in an indigo theme with the intro 25 pricing elements and three pricing plan cards.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Content wizard',
                        'title' => 'Ten Desiderio groups in the content wizard',
                        'description' => 'The wizard lists <strong>ten Desiderio groups</strong> next to the core types. Each element has its own icon and a description.',
                        'image' => ShowcaseBlocks::screenshot('feature-desiderio-content-wizard-f80cbefc.webp', 'Ten Desiderio groups in the content wizard', 'TYPO3 New Page Content wizard with the Plans & Pricing group open, listing pricing elements with icons and descriptions.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Page module',
                        'title' => 'Preview cards in the page module',
                        'description' => 'Each element shows a <strong>preview card</strong> with its type, headline and key fields, so editors find content without opening forms.',
                        'image' => ShowcaseBlocks::screenshot('feature-desiderio-page-module-903906e4.webp', 'Preview cards in the page module', 'TYPO3 page module in dark mode with a Desiderio feature grid, one icon per item, readable content and a subtle record footer.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with the Desiderio design system',
                'items' => [
                    ['icon' => 'rocket', 'title' => '244 elements, ready to use', 'description' => 'Heroes, pricing tables, charts, forms and footers come finished, with English and German demo content. Install the package, enable the site sets and start building.'],
                    ['icon' => 'sparkles', 'title' => 'One setting changes the look', 'description' => 'Pick one of 15 presets in the site settings, or one per page tree. Colours, fonts, corners and icons change together.'],
                    ['icon' => 'file-text', 'title' => 'Blog, news, search and forms match', 'description' => 'Site sets restyle t3g/blog, georgringer/news, Solr and Powermail with the same components, so every page and form follows the active preset.'],
                    ['icon' => 'zap', 'title' => 'New elements in one command', 'description' => 'Innesto turns a shadcn registry component into a content element that follows every preset and dark mode. It ships with 19 finished elements.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What makes Desiderio a design system?', 'answer' => 'Every part reads the same design tokens for colour, type, corners, spacing and icons: 244 elements, 76 Fluid components, 15 presets and 5 icon libraries. So content, forms, blog and search follow one look. Innesto adds elements that read the same tokens.'],
                    ['question' => 'How much work is the setup?', 'answer' => 'Add the GitHub repositories to Composer, require the package and run extension:setup. Then enable the Desiderio site sets for your site. One command seeds a demo page tree with every element.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'TYPO3 v14.3.6 or newer on the 14.3 LTS branch, with PHP 8.4 or 8.5. Innesto needs TYPO3 v14.3.7 and Content Blocks 2.4. Neither installs on TYPO3 v13.'],
                    ['question' => 'What does it cost?', 'answer' => 'Nothing. Desiderio and Innesto are free under GPL-2.0-or-later, with no licence key and no locked features. The bundled icon fonts keep their own licences.'],
                    ['question' => 'What happens when I switch the theme?', 'answer' => 'Nothing. Records store field values and semantic icon keys, not colours or CSS classes. A preset switch only swaps design tokens, so the same content renders in the new look.'],
                ],
            ],
            'install' => ['header' => 'Install the Desiderio design system', 'code' => implode("\n", ['# Desiderio and the Visual Editor enhancements it requires are not on Packagist', 'composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer require webconsulting/desiderio', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 cache:flush', '', '# Optional: a demo page tree with every element below page 1', 'vendor/bin/typo3 desiderio:styleguide:seed --parent=1', '', '# Optional: Innesto, then graft a registry component as a new element', 'composer config repositories.innesto vcs https://github.com/dirnbauer/innesto.git', 'composer require webconsulting/innesto:^2.3', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 innesto:add magicui/marquee --key partner-marquee'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>The agentic features in the Desiderio styleguide run on <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a>, the shared AI foundation for TYPO3 by Netresearch DTT GmbH (now Lufox Digital GmbH). Thank you very much for building and sharing it.</p>'],
            'cta' => ['header' => 'Start your next TYPO3 site on Desiderio', 'description' => 'Install Desiderio, enable its site sets and seed the demo page tree. Then pick a preset and start building pages.', 'text' => 'Get Desiderio', 'link' => 'https://github.com/dirnbauer/desiderio'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function astryx(): array
    {
        return [
            'slug' => 'astryx',
            'product' => 'Astryx for TYPO3',
            'badge' => 'Astryx for TYPO3',
            'title' => 'Astryx for TYPO3: 25 themes, one content set',
            'navTitle' => 'Astryx design system',
            'description' => 'Meta’s Astryx design system for TYPO3 v14: 250 server-rendered content elements and 25 themes you switch per site or per page, without React.',
            'abstract' => 'Astryx for TYPO3 brings Meta’s open-source design system to TYPO3 as 250 content elements and 25 themes. Fluid renders everything on the server, without React.',
            'hero' => [
                'header' => 'Run Meta’s design system on TYPO3, without React',
                'subheadline' => '250 content elements and 25 themes you switch per site or per page. Fluid renders everything on the server, with no build step after you save.',
                'primaryButton' => ['text' => 'Get Astryx', 'link' => 'https://github.com/dirnbauer/astryx-typo3'],
                'secondaryButton' => ['text' => 'See it live', 'link' => '{{site:astryx-typo3}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-astryx-home-49b56de0.webp', 'The Astryx lab site, rendered by TYPO3', 'Astryx lab start page with a team photo beside the headline Meta’s design system, rendered by TYPO3.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Design systems usually come with a JavaScript stack', 'content' => '<p>Most current design systems ship as React components. Bringing one to TYPO3 means a Node build, a JavaScript runtime on every page and a rebuild whenever the look changes.</p>'],
            'tour' => [
                'header' => 'One set of content, 25 themes',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Themes',
                        'title' => 'Six of the 25 themes, side by side',
                        'description' => 'Each card renders the same markup in its theme: <strong>fonts, colours and corners</strong> change. Matcha even sets headings in handwriting.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-astryx-themes-ec012da4.webp', 'Six of the 25 themes, side by side', 'Six Astryx theme cards: Neutral, Butter, Chocolate, Matcha with handwritten headings, Stone and the dark Gothic theme.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Chapter page',
                        'title' => 'A pricing element in the Matcha theme',
                        'description' => 'The Plans & Pricing chapter uses <strong>Matcha</strong>, chosen in its page properties. Every element on the page follows.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-astryx-pricing-matcha-7e6d0d04.webp', 'A pricing element in the Matcha theme', 'Astryx pricing section in the green Matcha theme: a handwritten heading, a laptop photo and an offer card at €89 a month.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dark mode',
                        'title' => 'Every theme also works in dark mode',
                        'description' => 'Colour tokens are <strong>light and dark pairs</strong>, so the colour scheme and the theme switch independently.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-astryx-dark-e5307387.webp', 'Every theme also works in dark mode', 'The same six Astryx theme cards in dark mode, each keeping its own accent colour and fonts.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Page theme',
                        'title' => 'A theme for a page and its subpages',
                        'description' => 'The <strong>Astryx theme</strong> field overrides the site theme for this page and everything below it. Empty inherits.',
                        'image' => ShowcaseBlocks::screenshot('feature-astryx-page-theme-field-f07df322.webp', 'A theme for a page and its subpages', 'TYPO3 page properties for Plans & Pricing on the Appearance tab, with the Astryx theme field set to Matcha.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Astryx for TYPO3',
                'items' => [
                    ['icon' => 'layout-sidebar-right', 'title' => '250 elements in 10 groups', 'description' => 'Heroes, pricing, data, team and footers: 25 elements per group, each with demo content in English and German and a backend preview.'],
                    ['icon' => 'sparkles', 'title' => '25 themes, switched per page', 'description' => 'Seven themes come from Meta’s release and 18 more follow the same tokens. Set one per site, or per page and its subpages.'],
                    ['icon' => 'zap', 'title' => 'No React, no build step', 'description' => '205 Fluid components render every element on the server. Native HTML handles menus, dialogs and carousels, and one small script covers the rest.'],
                    ['icon' => 'shield-check', 'title' => 'Contrast checked in every theme', 'description' => 'A build gate measures 9,256 colour pairs against WCAG 2.2 AA, in light and dark. A palette change that fails it breaks the build.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How much work is the setup?', 'answer' => 'Composer installs it together with the rendering engine it runs on. TYPO3\'s own setup cannot add this many columns, so run the included schema script once; it currently expects DDEV. Then add two site sets and seed the demo.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'TYPO3 v14.3.7 or newer and PHP 8.4 or newer, with Content Blocks 2.2 or newer. The Visual Editor is optional: it adds inline editing and the element picker.'],
                    ['question' => 'Can we use it for client work?', 'answer' => 'Yes. The extension is GPL-2.0-or-later. Astryx itself is MIT-licensed by Meta, and the bundled fonts use the SIL Open Font License.'],
                    ['question' => 'Does anything load from Meta or a CDN?', 'answer' => 'No. The fonts are self-hosted, and no React or StyleX runtime ships with it. Only the design tokens and the component inventory come from Astryx release 0.6.2.'],
                ],
            ],
            'install' => ['header' => 'Install Astryx for TYPO3', 'code' => implode("\n", ['# astryx-typo3 and the packages it builds on are not on Packagist', 'composer config repositories.astryx-typo3 vcs https://github.com/dirnbauer/astryx-typo3.git', 'composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer require webconsulting/astryx-typo3', '', '# extension:setup cannot add the tt_content columns once the table is this wide:', '# dry run first, then --apply (the script expects the DDEV docroot /var/www/html)', 'ddev exec php vendor/webconsulting/astryx-typo3/Build/Scripts/apply-schema.php', 'ddev exec php vendor/webconsulting/astryx-typo3/Build/Scripts/apply-schema.php --apply', '', '# Add webconsulting/astryx-typo3 and webconsulting/astryx-typo3-content-elements', '# to config/sites/<site>/config.yaml, then seed the showcase:', 'ddev exec vendor/bin/typo3 astryx-typo3:site:seed --content'])],
            // packages/astryx_typo3/THIRD_PARTY_NOTICES.md: Astryx is MIT, © Meta Platforms, Inc.
            'credits' => ['names' => ['Meta’s Astryx team'], 'project' => 'Astryx', 'link' => 'https://github.com/meta/astryx'],
            'cta' => ['header' => 'See all 250 elements on the live site', 'description' => 'Browse the ten chapters and the 25 theme pages of the Astryx lab site. Then install it from GitHub.', 'text' => 'See the elements', 'link' => '{{site:astryx-typo3/components}}'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function blog(): array
    {
        return [
            'slug' => 'blog',
            'product' => 'TYPO3 Blog',
            'badge' => 'TYPO3 Blog',
            'title' => 'TYPO3 Blog: blogging with the tools you know',
            'navTitle' => 'Blogging with TYPO3 Blog',
            'description' => 'The TYPO3 Blog extension with Desiderio templates: posts are pages, 20 plugins, moderated comments, RSS feeds and a theme that follows your site.',
            'abstract' => 'The TYPO3 Blog extension turns pages into posts, so editors write with the content elements they know. Desiderio’s templates give lists, posts, widgets and comments your site’s theme.',
            'hero' => [
                'header' => 'Run your blog with the pages you know',
                'subheadline' => 'Posts are TYPO3 pages built from ordinary content elements. Desiderio’s templates style lists, posts, widgets and comments in your theme, in light and dark mode.',
                'primaryButton' => ['text' => 'Get the extension', 'link' => 'https://github.com/TYPO3GmbH/blog'],
                'secondaryButton' => ['text' => 'See the blog', 'link' => '{{site:blog}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-blog-list-d008ab46.webp', 'Blog classico: herbs on the balcony', 'Blog classico homepage with a photo of potted herbs and a sidebar listing recent posts.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Blog add-ons pull editors out of TYPO3', 'content' => '<p>Many blog setups keep posts in their own tables, with their own editor and rules. Editors learn a second tool, and staging a post needs a workaround. The blog rarely looks like the rest of the site.</p>'],
            'tour' => [
                'header' => 'A blog built from pages',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Post',
                        'title' => 'Posts open with metadata and a featured image',
                        'description' => 'Blog – Classic opens a post with a <strong>date leaf</strong>, the title, the teaser and a byline with the reading time. Content elements follow.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-blog-post-66dc22d4.webp', 'Posts open with metadata and a featured image', 'Article on keeping tulips fresh, with a calendar date, author, reading time and a photo of pink tulips.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Comments',
                        'title' => 'Comments with moderation and spam protection',
                        'description' => 'Readers comment under the post, and editors can <strong>approve each comment</strong>. Friendly Captcha guards the form in production.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-blog-comments-c0a1f95d.webp', 'Comments with moderation and spam protection', 'Comment section in dark mode with a sample comment from the editorial team and a reply form.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Page module',
                        'title' => 'Posts are pages in the page module',
                        'description' => 'Editors write posts in the <strong>page module</strong>, with the same content elements as every other page.',
                        'image' => ShowcaseBlocks::screenshot('feature-blog-page-module-7d57906f.webp', 'Posts are pages in the page module', 'TYPO3 page module showing the blog post What’s new for editors in TYPO3 v14 with its text elements.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Posts module',
                        'title' => 'All posts of a blog in one list',
                        'description' => 'The <strong>Posts</strong> module lists each post with author, categories, tags and date, filtered per blog.',
                        'image' => ShowcaseBlocks::screenshot('feature-blog-posts-module-62a80ef2.webp', 'All posts of a blog in one list', 'TYPO3 Blog Posts module listing eight posts of The TYPO3 blog with authors, categories, tags and dates.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with TYPO3 Blog',
                'items' => [
                    ['icon' => 'file-text', 'title' => 'Posts are pages', 'description' => 'Editors create posts in the page tree and fill them with the content elements they already use. Access rights and workspaces apply as usual.'],
                    ['icon' => 'layout-sidebar-right', 'title' => '20 plugins for every blog block', 'description' => 'Post lists, archives, category, tag and author pages, related posts, sidebar widgets and RSS feeds, placed like any content element.'],
                    ['icon' => 'message-circle', 'title' => 'Comments you control', 'description' => 'Turn on moderation and each comment waits for approval; the author and an admin can get an email. Friendly Captcha guards the form if installed.'],
                    ['icon' => 'layout-grid', 'title' => 'Two templates, your theme', 'description' => 'Blog – Classic reads like a journal, Blog – Modern like a magazine. Both follow the active preset, light and dark.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How much work is the setup?', 'answer' => 'Require t3g/blog and Desiderio with Composer, then add the blog site sets to your site. For an existing blog, one command applies the Desiderio page layouts to its page tree, with a dry run first.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'Version 14 of the Blog extension runs on TYPO3 13.4 and 14.3 with PHP 8.2 or newer. The Desiderio templates need TYPO3 v14.3.6 or newer and PHP 8.4.'],
                    ['question' => 'What does it cost?', 'answer' => 'Nothing. The Blog extension by TYPO3 GmbH and the Desiderio templates are both free under GPL-2.0-or-later. Thank you to TYPO3 GmbH for maintaining the extension.'],
                    ['question' => 'Where do comments and reader data go?', 'answer' => 'Comments are stored in your TYPO3 database, unless you switch to Disqus. Friendly Captcha stops bots by proof of work instead of tracking, and Google reCAPTCHA stays optional.'],
                ],
            ],
            'install' => ['header' => 'Install TYPO3 Blog', 'code' => implode("\n", ['composer require t3g/blog', '', '# Desiderio and the Visual Editor enhancements it requires are not on Packagist', 'composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer require webconsulting/desiderio', 'vendor/bin/typo3 extension:setup', '', '# In config/sites/<site>/config.yaml add blog/integration and webconsulting/desiderio-blog', '# (or webconsulting/desiderio-blog-standalone for a site that is only a blog), then:', 'vendor/bin/typo3 desiderio:blog:seed-pages --root=<blog-root-uid> --dry-run', 'vendor/bin/typo3 cache:flush'])],
            // vendor/t3g/blog/composer.json and ext_emconf.php
            'credits' => ['names' => ['TYPO3 GmbH'], 'project' => 'The Blog extension', 'link' => 'https://github.com/TYPO3GmbH/blog'],
            'cta' => ['header' => 'Start a blog your editors can run', 'description' => 'Install the Blog extension and Desiderio, add the blog sets and publish your first post from the page tree.', 'text' => 'Get the extension', 'link' => 'https://github.com/TYPO3GmbH/blog'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function visualEditor(): array
    {
        return [
            'slug' => 'visual-editor',
            'product' => 'Visual Editor Enhancements',
            'badge' => 'Visual Editor add-on',
            'title' => 'Visual Editor Enhancements: edit more on the page',
            'navTitle' => 'Visual editing with VE Enhancements',
            'description' => 'Edit accordion entries, cards and lists from the page. Add a preview library, field settings and link editing to the TYPO3 Visual Editor.',
            'abstract' => 'Choose elements from live previews and adjust their settings. Add entries from the toolbar, then rename, reorder, show or hide them in the Entries inspector.',
            'hero' => [
                'header' => 'Edit the element. Manage its entries.',
                'subheadline' => 'Choose elements from live previews and set their options beside the content. Add an entry from the toolbar, then rename, reorder or hide it in Entries.',
                'primaryButton' => ['text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-visual-editor-enhancements'],
                'secondaryButton' => ['text' => 'See the manual', 'link' => 'https://github.com/dirnbauer/typo3-visual-editor-enhancements/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('feature-visual-editor-entries-936063d6.webp', 'Your entries, in one clear panel', 'Accordion in the Visual Editor with the Entries inspector: three questions, each with move, visibility and remove buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'One element can hold many entries', 'content' => '<p>A FAQ has questions. A card grid has cards. Add entry and the Entries inspector manage them beside the preview.</p>'],
            'tour' => [
                'header' => 'More editing, right on the page',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Entries',
                        'title' => 'Your entries, in one clear panel',
                        'description' => 'Choose <strong>Entries</strong> in the toolbar. Each entry gets a title field, a visibility switch and buttons to move, insert or remove it.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-entries-936063d6.webp', 'Your entries, in one clear panel', 'Accordion in the Visual Editor with the Entries inspector: three questions, each with move, visibility and remove buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Add entry',
                        'title' => 'Add an entry in one click',
                        'description' => 'Point at a toolbar button and a small label names it. <strong>Add entry</strong> creates a new entry and opens it in the inspector.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-add-entry-233c62da.webp', 'Add an entry in one click', 'Visual Editor toolbar of an accordion with the Add entry button under the pointer and its small label below the icons.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Edit an entry',
                        'title' => 'Rename here. Edit the rest in the form.',
                        'description' => 'Rename an entry in the inspector. <strong>Edit in form</strong> opens its text and media. New entries start hidden; show them with the eye, then Save.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-entry-form-6ed8efcf.webp', 'Rename here. Edit the rest in the form.', 'TYPO3’s contextual editing form for an accordion question, with its title, answer, Save and Close controls.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Translations',
                        'title' => 'Each language keeps its own visibility',
                        'description' => 'In a translation, the inspector names the language and its link to the default language. Each language shows or hides its entries on its own.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-entries-translation-0146cf72.webp', 'Each language keeps its own visibility', 'Entries inspector on the German accordion: live site, Austrian German, connected translation and three translated questions.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Search',
                        'title' => 'Search that forgives typos',
                        'description' => 'A typo like <strong>testimonal</strong> still finds the testimonial elements and offers a \'Did you mean\' link.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-search-23103be8.webp', 'Search that forgives typos', 'Element library search for the misspelt word testimonal, listing testimonial elements and a Did you mean suggestion.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Drop zones',
                        'title' => 'Drop zones show exactly where an element lands',
                        'description' => 'Drag a preview from the library and a <strong>labelled drop line</strong> marks the target slot, with other overlays tucked away until you release.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-drop-zones-0f90dd60.webp', 'Drop zones show exactly where an element lands', 'Visual Editor dragging a 3-Column Feature Grid from the element library onto a highlighted purple drop line labelled after Feature Cards Grid in column Content.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Field settings',
                        'title' => 'Change layout options without the backend form',
                        'description' => '<strong>Field settings</strong> shows layout choices in the form’s tabs. Field changes and titles wait for Save; adding, removing and moving save immediately.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-collection-settings-02c1b2d6.webp', 'Change layout options without the backend form', 'Accordion field settings with General, Appearance and Categories tabs, an Allow Multiple Open checkbox and a compact entries shortcut.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Layouts',
                        'title' => 'Inspector, tray or anchored panel',
                        'description' => 'Choose where Entries opens in your user settings: docked on the right, as a tray along the bottom, or below the element’s toolbar.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-entries-tray-98e58e8d.webp', 'Inspector, tray or anchored panel', 'Entries as a tray along the bottom of the Visual Editor, with title, state and action columns for three accordion questions.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Rich text',
                        'title' => 'A rich-text toolbar that stays on screen',
                        'description' => 'The toolbar sits in <strong>one row</strong> above the text; buttons that do not fit move into \'Show more items\'.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-rte-toolbar-3a2e263b.webp', 'A rich-text toolbar that stays on screen', 'Visual Editor with a one-row text toolbar above a card’s description and the Show more items menu open.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Links',
                        'title' => 'Edit a button’s link where it sits',
                        'description' => 'Hover a button and a <strong>chain icon</strong> opens the TYPO3 link browser for its link field.',
                        'image' => ShowcaseBlocks::screenshot('feature-visual-editor-link-helper-0579b9b7.webp', 'Edit a button’s link where it sits', 'Hero section in the Visual Editor with a chain icon next to the Get started free button for editing its link.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Visual Editor Enhancements',
                'items' => [
                    ['icon' => 'list', 'title' => 'Manage the entries inside an element', 'description' => 'Questions, cards and list items appear in the Entries inspector. Rename, reorder, show or hide them, or insert a new one after any entry.'],
                    ['icon' => 'edit', 'title' => 'A toolbar that names its buttons', 'description' => 'Point at or focus a toolbar button and a small label names it. Edit in form opens an entry’s text and media in TYPO3’s form.'],
                    ['icon' => 'monitor', 'title' => 'See elements before you add them', 'description' => 'Each card in the library is a rendered preview with demo content. Drag it onto a labelled drop zone and the new section arrives pre-filled.'],
                    ['icon' => 'search', 'title' => 'Search that forgives typos', 'description' => 'Type \'testimonal\' and the library still finds testimonials, with a \'Did you mean\' link. Elements you used recently stay at the top.'],
                    ['icon' => 'settings', 'title' => 'Layout options next to the content', 'description' => 'Selects, categories, links, checkboxes and colours open in a popover, grouped like the backend form. Nothing is written until you save.'],
                    ['icon' => 'shield-check', 'title' => 'Built on the Visual Editor', 'description' => 'Saving, permissions and workspaces stay with the Visual Editor. Drops coordinate with the save toolbar and work across Visual Editor 1.12 and 1.13.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How do I enable Entries?', 'answer' => 'In User settings > Visual editor, enable Edit collection entries. Entries and Add entry then appear on elements with collections. The same tab sets the Entries panel position and the action bar labels.'],
                    ['question' => 'When are changes saved?', 'answer' => 'Adding, removing and moving an entry save immediately; Reset does not undo them. Titles, visibility and field settings wait for the Visual Editor’s Save button. Removal asks for confirmation first.'],
                    ['question' => 'Can every collection be changed here?', 'answer' => 'Supported inline collections can add, move, hide and remove entries within their limits and your permissions. Required media, entries with nested lists and some workspace steps need the backend form. The inspector names the limit and links to that form.'],
                    ['question' => 'Does it need a special theme?', 'answer' => 'Field settings, link editing and the text toolbar work on Visual Editor sites. Collection controls use the site’s inline record definitions. The element library needs a catalogue provider for its previews.'],
                    ['question' => 'Which versions does it support?', 'answer' => 'TYPO3 v14.3.7 or newer and PHP 8.4 or newer, with Visual Editor 1.10.2 or newer. In this lab it runs with Visual Editor {{installed:friendsoftypo3/visual-editor}}.'],
                    ['question' => 'What does it cost to run?', 'answer' => 'It is free under GPL-2.0-or-later and ships through Composer and Git. Features can be restricted per installation, user or page tree. Collection editing is opt-in for each user.'],
                ],
            ],
            'install' => ['header' => 'Install Visual Editor Enhancements', 'code' => implode("\n", ['# Not on Packagist: add the Git repository first', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer require webconsulting/visual-editor-enhancements', 'vendor/bin/typo3 cache:flush'])],
            // The add-on extends the Visual Editor: vendor/friendsoftypo3/visual-editor/ext_emconf.php
            // names Matthis Vogel, its README.md credits anders und sehr
            'credits' => ['names' => ['Matthis Vogel', 'anders und sehr'], 'project' => 'The Visual Editor', 'link' => 'https://github.com/FriendsOfTYPO3/visual_editor'],
            'cta' => ['header' => 'Give editors more to do on the page', 'description' => 'Install the extension and enable Edit collection entries. Add an entry from the toolbar, then rename, reorder or hide entries in the inspector.', 'text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-visual-editor-enhancements'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function recordsList(): array
    {
        return [
            'slug' => 'records-list',
            'product' => 'Records List Types',
            'badge' => 'Records List Types',
            'title' => 'Records List Types: records at a glance',
            'navTitle' => 'Record views with Records List Types',
            'description' => 'Grid, compact, teaser, canvas and custom views for the TYPO3 v14 Records module. Editors find records, relations and drafts faster.',
            'abstract' => 'Records List Types shows TYPO3 records as photo cards, dense tables, teasers, a canvas or custom layouts. Editors pick the view that suits each table.',
            'hero' => [
                'header' => 'Find any record faster with the right view',
                'subheadline' => 'Show news as photo cards, map relations on a canvas and keep dense tables compact. Editors switch views in the Records module, and you add new ones in TSconfig.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-records-list-types'],
                'secondaryButton' => ['text' => 'See the examples', 'link' => 'https://github.com/dirnbauer/typo3-records-list-examples'],
                'image' => ShowcaseBlocks::screenshot('feature-records-list-grid-4e1a55d1.webp', 'Grid view: news as photo cards', 'Records module grid view: news cards with Easter-egg photos, German titles, dates and language flags.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'One table does not fit every record', 'content' => '<p>The Records module shows news, contacts and products as the same rows of text. Editors scroll sideways to find the article with the right photo. Hidden records and drafts look almost like every other row.</p>'],
            'tour' => [
                'header' => 'Six views of the same records',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Canvas',
                        'title' => 'Canvas view: tables and relations together',
                        'description' => '<strong>Canvas view</strong> puts every table on a zoomable board, links related records with lines and saves each editor’s arrangement.',
                        'image' => ShowcaseBlocks::screenshot('feature-records-list-canvas-f295d40f.webp', 'Canvas view: tables and relations together', 'Records module canvas view: Category, News and News Tag zones with labelled relation lines and a floating action bar.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'List',
                        'title' => 'The core list, with the columns you choose',
                        'description' => 'The standard <strong>List view</strong> stays one click away, with your chosen columns and every core record action.',
                        'image' => ShowcaseBlocks::screenshot('feature-records-list-list-4bc85527.webp', 'The core list, with the columns you choose', 'TYPO3 Records module in list view: German news records with date, teaser and top-news columns.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Compact',
                        'title' => 'Compact view: long lists on one screen',
                        'description' => '<strong>Compact view</strong> keeps icon, ID and title fixed while the other columns scroll, with sortable column headers.',
                        'image' => ShowcaseBlocks::screenshot('feature-records-list-compact-80d4eba3.webp', 'Compact view: long lists on one screen', 'Records module compact view: a dense table of news with fixed title column and sortable headers.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Teaser',
                        'title' => 'Teaser view: title, date and summary together',
                        'description' => '<strong>Teaser view</strong> reads like a news list: title, date and a two-line excerpt for every record.',
                        'image' => ShowcaseBlocks::screenshot('feature-records-list-teaser-e14c4ff4.webp', 'Teaser view: title, date and summary together', 'Records module teaser view: news cards with title, date and a short excerpt for each record.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Catalogue',
                        'title' => 'Catalogue view: a custom layout from TSconfig',
                        'description' => '<strong>Catalogue</strong> is one of six example views: large image cards, built from TSconfig, a Fluid template and a stylesheet.',
                        'image' => ShowcaseBlocks::screenshot('feature-records-list-catalog-abf11319.webp', 'Catalogue view: a custom layout from TSconfig', 'Records module catalogue view: large photo cards with title and teaser for each news record.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Records List Types',
                'items' => [
                    ['icon' => 'monitor', 'title' => 'The right view for each table', 'description' => 'Photo cards for news, dense rows for lists, teasers for articles and a canvas for relations. Each editor’s choice stays saved.'],
                    ['icon' => 'settings', 'title' => 'New views without PHP', 'description' => 'Register a view in Page TSconfig, then reuse a built-in template or add your own Fluid template. Six example views show how.'],
                    ['icon' => 'search', 'title' => 'Filters editors can use', 'description' => 'Filter by title, date, visibility, category or select fields. Switch between built-in filters and recordlist_filter in Extension Configuration.'],
                    ['icon' => 'history', 'title' => 'Drafts stay visible', 'description' => 'In a workspace, every view shows draft rows with state markers. Search and filters also find text that only exists in a draft.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How much work is the installation?', 'answer' => 'Two Composer packages and an extension:setup run. The views appear in the View menu straight away; Canvas view is enabled in Page TSconfig.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'TYPO3 v14.3.11 or newer on the v14 line, PHP 8.4 or 8.5 and a Composer installation. Install Records List Types and Records List Examples in the same release, because they ship together.'],
                    ['question' => 'What does it cost?', 'answer' => 'Nothing. Both packages are open source under GPL-2.0-or-later. Records List Types ships English and German labels, plus French, Spanish and Italian drafts.'],
                    ['question' => 'Does it change records or permissions?', 'answer' => 'No. Every view reads through the same record pipeline as the core list, so permissions, translations and workspaces work as before. Canvas arrangements live in their own table.'],
                ],
            ],
            'install' => ['header' => 'Install Records List Types', 'code' => implode("\n", ['composer config repositories.records-list-types vcs https://github.com/dirnbauer/typo3-records-list-types.git', 'composer config repositories.records-list-examples vcs https://github.com/dirnbauer/typo3-records-list-examples.git', 'composer require webconsulting/records-list-types:^2.1 webconsulting/records-list-examples:^2.1', 'vendor/bin/typo3 extension:setup -e records_list_types', 'vendor/bin/typo3 extension:setup -e records_list_examples', 'vendor/bin/typo3 cache:flush'])],
            'cta' => ['header' => 'Give every table the view it needs', 'description' => 'Install both packages, open the Records module and pick a view from the View menu. Add your own views in TSconfig when you need them.', 'text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-records-list-types'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function easyWorkspace(): array
    {
        return [
            'slug' => 'easy-workspace',
            'product' => 'Easy Workspace',
            'badge' => 'Easy Workspace',
            'title' => 'Easy Workspace: review and publish in one click',
            'navTitle' => 'One-click publishing with Easy Workspace',
            'description' => 'Publish TYPO3 workspace changes from the toolbar: see what changed on the page in every language, pick what goes live and optionally translate with Autotranslate.',
            'abstract' => 'Easy Workspace adds a publishing dropdown to the TYPO3 toolbar. Editors review pending changes on the current page, publish in one click and optionally trigger Autotranslate.',
            'hero' => [
                'header' => 'Review and publish a page in one click',
                'subheadline' => 'A toolbar dropdown lists the pending changes of the page you are on, in every language. Tick what is ready, publish in one click and optionally translate right after.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-webcon-easy-workspace'],
                'secondaryButton' => ['text' => 'See the manual', 'link' => 'https://github.com/dirnbauer/typo3-webcon-easy-workspace/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-dropdown-ba2be060.webp', 'Everything pending on this page, in one list', 'Easy Workspace 1.11 dropdown showing pending edits on the People & Team page, with unchanged translations grouped under their original edit.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Publishing should not need an expert', 'content' => '<p>The Workspaces module lists changes for whole page trees, not for the page you are on. Editors hunt for their page, guess which records belong to it and leave publishing to an admin. Other languages get missed.</p>'],
            'tour' => [
                'header' => 'Review and publish from the top bar',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Badge',
                        'title' => 'The toolbar counts pending changes per page',
                        'description' => 'The <strong>Workspace publish</strong> icon shows how many changes wait on the page you are on, not in the whole site.',
                        'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-toolbar-badge-d0e3a646.webp', 'The toolbar counts pending changes per page', 'TYPO3 toolbar showing the number of pending edits on the People & Team page.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Languages',
                        'title' => 'Changes in other languages are never left behind',
                        'description' => 'Rows the current <strong>language view</strong> hides get their own section. They stay selected and publish with the rest.',
                        'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-languages-23de7971.webp', 'Changes in other languages are never left behind', 'Easy Workspace dropdown showing English edits and an expanded German translation section.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Selection',
                        'title' => 'Publish what is ready, keep the rest staged',
                        'description' => 'Every change starts <strong>selected</strong>. Untick what is not ready, and the button says exactly how many records go live.',
                        'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-selection-440f2fe1.webp', 'Publish what is ready, keep the rest staged', 'Easy Workspace dropdown with only the ready changes selected for publishing.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Translate',
                        'title' => 'Publish and translate in one flow',
                        'description' => 'When <strong>Autotranslate</strong> is configured, tick Also translate, pick the target languages and choose between changed fields or missing translations.',
                        'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-translate-f9f53a38.webp', 'Publish and translate in one flow', 'Easy Workspace dropdown with Also translate ticked, target language pills for DE, ZH and HU, update mode options and a Publish and translate button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Published',
                        'title' => 'Published to live, the rest waits for later',
                        'description' => 'After <strong>Publish</strong>, TYPO3 confirms the result, the badge updates and the unselected changes stay in the workspace.',
                        'image' => ShowcaseBlocks::screenshot('feature-easy-workspace-published-f5f8a356.webp', 'Published to live, the rest waits for later', 'Easy Workspace after publishing the selected changes, with the remaining drafts still in Staging.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Easy Workspace',
                'items' => [
                    ['icon' => 'send', 'title' => 'Publish from where you work', 'description' => 'The dropdown sits in the backend’s top bar. Editors review and publish the page they are on without opening the Workspaces module.'],
                    ['icon' => 'globe', 'title' => 'Clean language lists', 'description' => 'Real translation edits appear under their own language and publish with the rest. Technical layout or template companions stay out of the way.'],
                    ['icon' => 'sparkles', 'title' => 'Optional Publish and translate', 'description' => 'When Autotranslate is installed, tick Also translate to update changed fields or fill missing languages through TYPO3’s DataHandler.'],
                    ['icon' => 'check-circle', 'title' => 'Choose what goes live', 'description' => 'Every change starts selected. Untick what isn’t ready, check the diff and history, or discard one draft, then publish the rest.'],
                    ['icon' => 'shield-check', 'title' => 'Runs on TYPO3 core', 'description' => 'The list comes from the same core code as the Workspaces module. Publishing, discarding and translation writes go through the DataHandler.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How long does installation take?', 'answer' => 'Add the GitHub repository, require the package and run extension:setup. The dropdown appears for every editor who can use a workspace, and TSconfig switches single features off per user or group.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'TYPO3 v14.3.6 or newer on the 14.3 LTS line and PHP 8.4 or 8.5, with the core Workspaces extension. EXT:news, the Visual Editor and EXT:autotranslate are optional.'],
                    ['question' => 'Is Autotranslate required?', 'answer' => 'No. Autotranslate is an optional integration. Without it, Easy Workspace shows no translation controls. When installed and configured for a site, editors can translate on publish or translate a whole page.'],
                    ['question' => 'What does it cost?', 'answer' => 'Nothing. Easy Workspace is open source under GPL-2.0-or-later and is released as tags on GitHub.'],
                    ['question' => 'Does it change how TYPO3 publishes?', 'answer' => 'No. It reads the same data as the core Workspaces module and publishes through the DataHandler, so permissions, stages and history stay as they are. The dropdown is hidden in Live.'],
                ],
            ],
            'install' => ['header' => 'Install Easy Workspace', 'code' => implode("\n", ['composer config repositories.webcon-easy-workspace vcs https://github.com/dirnbauer/typo3-webcon-easy-workspace.git', 'composer require webconsulting/webcon-easy-workspace:^1.9', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 cache:flush'])],
            'cta' => ['header' => 'Let editors publish without a detour', 'description' => 'Install Easy Workspace, switch to a workspace and open a page. The toolbar shows what is pending and publishes it in one click.', 'text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-webcon-easy-workspace'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function docxEditor(): array
    {
        return [
            'slug' => 'docx-editor',
            'product' => 'DOCX Editor',
            'badge' => 'DOCX Editor',
            'title' => 'DOCX Editor: edit Word files inside TYPO3',
            'navTitle' => 'Word documents with DOCX Editor',
            'description' => 'Edit .docx files from the TYPO3 v14 file list with Word’s layout. Send whole pages to Word and back, with a review before anything is saved.',
            'abstract' => 'DOCX Editor opens Word files from the file list in a full-page editor and saves them back to the same file. It also turns a page into a Word document and imports the edits after a review.',
            'hero' => [
                'header' => 'Edit Word documents without leaving TYPO3',
                'subheadline' => 'Open a .docx from the file list, edit it with Word’s layout and save it back. Or edit a whole page in Word and review each change before import.',
                'primaryButton' => ['text' => 'Get DOCX Editor', 'link' => 'https://github.com/dirnbauer/typo3-docx'],
                'secondaryButton' => ['text' => 'See the manual', 'link' => 'https://github.com/dirnbauer/typo3-docx/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('feature-docx-editor-word-menu-ec67045e.webp', 'A Word menu on every page', 'TYPO3 page module with the Word menu open, offering Edit in Word, Download as Word document and import as subpages.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Word files and web pages live apart', 'content' => '<p>To fix one line in a Word file, you download it, edit it and upload it again, hoping nobody changed it meanwhile. Page text travels between Word and TYPO3 by copy and paste, and the formatting breaks.</p>'],
            'tour' => [
                'header' => 'Word and TYPO3, in both directions',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Word view',
                        'title' => 'The page as a Word document',
                        'description' => 'Each content element becomes a <strong>framed block</strong>; each field is a frame inside it, labelled while you edit it.',
                        'image' => ShowcaseBlocks::screenshot('feature-docx-editor-page-in-word-f0f618c5.webp', 'The page as a Word document', 'A TYPO3 page open as a Word document in the backend, with framed blocks for each text element and its fields.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Review',
                        'title' => 'Review every change before it reaches the page',
                        'description' => 'Before an import, a review lists each element as <strong>new, changed, conflicting or removed</strong>. Nothing is written until you confirm.',
                        'image' => ShowcaseBlocks::screenshot('feature-docx-editor-review-651b124b.webp', 'Review every change before it reaches the page', 'Review changes before saving dialog listing a changed text element, its field marked changed in Word and an Import button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Import',
                        'title' => 'Turn a Word document into new pages',
                        'description' => 'Split a document into <strong>one page, a page per Heading 1 or per page break</strong>. New pages start hidden for review.',
                        'image' => ShowcaseBlocks::screenshot('feature-docx-editor-import-pages-a26fa4f1.webp', 'Turn a Word document into new pages', 'TYPO3 form to import a Word document as subpages, with a file field and three options for splitting it into pages.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'File editor',
                        'title' => 'Edit .docx files from the file list',
                        'description' => '<strong>Edit DOCX</strong> opens the file full-page with Word’s layout; Save writes it back to the same file.',
                        'image' => ShowcaseBlocks::screenshot('feature-docx-editor-file-editor-d97eb528.webp', 'Edit .docx files from the file list', 'DOCX Editor showing a Word document with a ruler and heading buttons, opened from the TYPO3 file list.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with DOCX Editor',
                'items' => [
                    ['icon' => 'file-word', 'title' => 'Edit .docx files where they live', 'description' => 'Open a Word file from the file list, edit it full-page and save it back. Save as makes a copy elsewhere.'],
                    ['icon' => 'file-text', 'title' => 'Word’s layout, kept intact', 'description' => 'Pages, headers, tables and images look as they do in Word. Tracked changes, comments and content controls survive a save, even when not shown.'],
                    ['icon' => 'history', 'title' => 'Pages round-trip through Word', 'description' => 'Send a page to Word, edit it there or in the browser, and bring it back. A review lists every new, changed and conflicting element.'],
                    ['icon' => 'users', 'title' => 'No overwritten work', 'description' => 'A badge shows how many editors have the document open. If someone saved a newer version, your save stops and offers a reload instead.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do I need to install?', 'answer' => 'Composer, the PHP extensions dom, libxml and zip, and a current browser with WebAssembly. The editor bundle is committed, so you need no Node.js. Running extension:setup creates two small tables.'],
                    ['question' => 'Which TYPO3 and PHP versions does it support?', 'answer' => 'TYPO3 v14.3 LTS from 14.3.7 on, with PHP 8.4 or 8.5; CI tests both. Current Chrome, Edge, Firefox and Safari run the editor.'],
                    ['question' => 'Do I need a docx-editor.dev licence?', 'answer' => 'No. The extension is GPL-2.0-or-later and uses only the Apache-2.0 packages of docx-editor.dev. The paid Pro packages are not installed, and the editor shows no trace of them.'],
                    ['question' => 'Is it safe to import documents from outside?', 'answer' => 'Documents are read with XML entities refused, network access off and size limits against zip bombs. An import runs through the DataHandler with your permissions, workspace and language, and only after your review.'],
                ],
            ],
            'install' => ['header' => 'Install DOCX Editor', 'code' => implode("\n", ['# Not on Packagist: add the Git repository first', 'composer config repositories.docx-editor vcs https://github.com/dirnbauer/typo3-docx.git', 'composer require webconsulting/docx-editor:^2.2', 'vendor/bin/typo3 extension:setup'])],
            'cta' => ['header' => 'Edit Word files where they are stored', 'description' => 'Install DOCX Editor and run extension:setup. Edit DOCX appears in the file list, and every page gets a Word menu.', 'text' => 'Get DOCX Editor', 'link' => 'https://github.com/dirnbauer/typo3-docx'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function imageWorkbench(): array
    {
        return [
            'slug' => 'image-workbench',
            'product' => 'Image Workbench',
            'badge' => 'Image Workbench',
            'title' => 'Image Workbench: crop and create images in TYPO3',
            'navTitle' => 'Image editing with Image Workbench',
            'description' => 'Crop, adjust, filter and annotate JPEG, PNG and WebP images in the TYPO3 v14 file list, and generate new images from a prompt through nr-llm.',
            'abstract' => 'Image Workbench opens JPEG, PNG and WebP files from the file list in a full-page editor and saves a copy next to the original. A side panel creates new images from a prompt through nr-llm.',
            'hero' => [
                'header' => 'Crop, adjust and generate images inside TYPO3',
                'subheadline' => 'Edit JPEG, PNG and WebP files from the file list and keep the original. Describe a new image, and it arrives as a PNG in the same folder.',
                'primaryButton' => ['text' => 'Get Image Workbench', 'link' => 'https://github.com/dirnbauer/typo3-image-workbench'],
                'secondaryButton' => ['text' => 'See the manual', 'link' => 'https://github.com/dirnbauer/typo3-image-workbench/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('feature-image-workbench-file-list-7d739b89.webp', 'Edit image, right from the file list', 'TYPO3 file list with photo thumbnails and an open context menu that offers Edit image for cafe-morning.jpg.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'A small crop turns into a detour', 'content' => '<p>Editors download the image, open a desktop tool, crop it and upload it again. The old file may still be in use, and nobody knows which version is current. A new visual means waiting for a designer.</p>'],
            'tour' => [
                'header' => 'Crop, adjust, generate, save',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Editor',
                        'title' => 'A full-page editor with filters, crop and resize',
                        'description' => 'Tabs to <strong>adjust, fine-tune, filter, annotate and resize</strong> sit beside the photo. The original stays untouched until you save.',
                        'image' => ShowcaseBlocks::screenshot('feature-image-workbench-editor-dfb370fb.webp', 'A full-page editor with filters, crop and resize', 'Image Workbench editing a café photo with the Filters tab open and Save as copy and Overwrite original buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'AI panel',
                        'title' => 'Describe a new image, get a PNG',
                        'description' => 'The prompt goes through <strong>nr-llm</strong>, with your model, budget and cost tracking. The photo itself is never sent.',
                        'image' => ShowcaseBlocks::screenshot('feature-image-workbench-ai-panel-c9e705fb.webp', 'Describe a new image, get a PNG', 'Generate with AI panel with a prompt about a café counter, a size menu set to landscape and a Generate image button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Save copy',
                        'title' => 'Save a copy and keep the original',
                        'description' => '<strong>Save as copy</strong> writes a new file next to the original. An existing file is never replaced; a number is added.',
                        'image' => ShowcaseBlocks::screenshot('feature-image-workbench-save-copy-6396bd39.webp', 'Save a copy and keep the original', 'Save as copy dialog with a file name field and the note that an existing file is never replaced.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Image Workbench',
                'items' => [
                    ['icon' => 'file-image', 'title' => 'Edit without leaving TYPO3', 'description' => 'Crop, rotate, adjust, filter, annotate and resize in a full-page editor opened from the file list. No download, no desktop tool, no re-upload.'],
                    ['icon' => 'shield-check', 'title' => 'The original stays safe', 'description' => 'Save as copy is the default and never replaces a file. Overwriting asks first and refreshes every thumbnail and crop of the image.'],
                    ['icon' => 'sparkles', 'title' => 'New images from a prompt', 'description' => 'Describe the image, pick a size the model supports, and a new PNG lands next to the source. Generation never overwrites a file.'],
                    ['icon' => 'lock', 'title' => 'AI costs under central control', 'description' => 'nr-llm holds the API key, the model and each user’s budget, and books each image to the user. Only the prompt leaves the server.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What does the install involve?', 'answer' => 'Require the package with Composer and run extension:setup. There are no database tables and no site set. For AI images, store the provider key in nr-llm and set up an image configuration.'],
                    ['question' => 'Which versions does it support?', 'answer' => 'TYPO3 v14.3 LTS and PHP 8.4 or newer with the GD extension. AI generation uses nr-llm 0.34, 0.35, 0.41.3 or a later 0.41 release, or 0.51.1 and every later release (tested up to 0.55.2). It has no compatibility layers for older TYPO3 versions.'],
                    ['question' => 'What does it cost?', 'answer' => 'The extension is free under GPL-2.0-or-later, and the bundled Filerobot Image Editor is open source. Generated images cost what your provider charges, and nr-llm books the spend per user.'],
                    ['question' => 'Is my image sent to an AI provider?', 'answer' => 'No. Only the prompt is sent; the image you edit stays on your server. Every read and write goes through TYPO3\'s file permissions, and the editor calls no third-party service.'],
                ],
            ],
            'install' => ['header' => 'Install Image Workbench', 'code' => implode("\n", ['# Not on Packagist: add the Git repository first', 'composer config repositories.image-workbench vcs https://github.com/dirnbauer/typo3-image-workbench.git', 'composer require webconsulting/image-workbench', 'vendor/bin/typo3 extension:setup'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>Image generation in Image Workbench runs through <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> by Netresearch DTT GmbH (now Lufox Digital GmbH), which keeps models, budgets and costs in one place. Thank you very much for building and maintaining it.</p>'],
            'cta' => ['header' => 'Let editors fix images where they find them', 'description' => 'Install Image Workbench and open the file list: Edit image is ready for JPEG, PNG and WebP files. Add an nr-llm image configuration to switch on generation.', 'text' => 'Get Image Workbench', 'link' => 'https://github.com/dirnbauer/typo3-image-workbench'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function solr(): array
    {
        return [
            'slug' => 'solr',
            'product' => 'Apache Solr for TYPO3',
            'badge' => 'Apache Solr',
            'title' => 'Apache Solr: search results in your design',
            'navTitle' => 'Site search with Apache Solr',
            'description' => 'Apache Solr search for TYPO3 v14 with ready templates: results, filters, sorting and page numbers follow your theme in light and dark mode.',
            'abstract' => 'Apache Solr finds your content fast, and Desiderio’s templates make the results page match the rest of your site, from filters to page numbers.',
            'hero' => [
                'header' => 'Search results that look like your site',
                'subheadline' => 'Solr finds your pages and news. Desiderio’s templates style results, filters and page numbers with your theme, so search needs no design work.',
                'primaryButton' => ['text' => 'Get the templates', 'link' => 'https://github.com/dirnbauer/desiderio'],
                'secondaryButton' => ['text' => 'Try a search', 'link' => '{{page:search}}&tx_solr%5Bq%5D=Desiderio'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-solr-results-facets-9ce127b2.webp', 'Results, filters and page numbers in your theme', 'Search results for “Desiderio”: 98 results with filters for content type, category and tag, and menus for sorting and results per page.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Good search, off-brand results', 'content' => '<p>Solr’s default templates don’t match your design. Someone restyles results, filters and pagination on every project, and again after each redesign. Until then, visitors land on a search page that looks like another site.</p>'],
            'tour' => [
                'header' => 'Search that looks like your site',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Filters',
                        'title' => 'One click narrows the results to news',
                        'description' => 'Active filters show as <strong>removable chips</strong>, and every option keeps its own count while you filter.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-solr-active-filter-4d0c9899.webp', 'One click narrows the results to news', 'Search results narrowed to 11 news articles with an active “Content type: News” filter chip and compact Frequent searches badges.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dark mode',
                        'title' => 'The same results page in dark mode',
                        'description' => 'Search follows the <strong>theme preset</strong> and the colour scheme, with no CSS of its own to maintain.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-solr-dark-mode-31146e1f.webp', 'The same results page in dark mode', 'Search results for “Desiderio” in dark mode with content-type filters, compact Frequent searches badges, result cards and numbered pagination.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Suggestions',
                        'title' => 'Suggestions and top results while you type',
                        'description' => 'After three letters, <strong>suggestions</strong> and the best matching pages appear, fully usable with the keyboard.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-solr-suggest-85633349.webp', 'Suggestions and top results while you type', 'Search field with the letters \'them\' and a dropdown of suggested terms and top results.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Apache Solr for TYPO3',
                'items' => [
                    ['icon' => 'sparkles', 'title' => 'Styled from the first search', 'description' => 'Results, filters, sorting, page size and page numbers use your theme tokens. Point your results page at the templates and search looks finished.'],
                    ['icon' => 'moon', 'title' => 'Follows every theme change', 'description' => 'Switch the theme preset or turn on dark mode, and the results page changes with it. No extra CSS is needed.'],
                    ['icon' => 'search', 'title' => 'Filters people understand', 'description' => 'Each filter is a group of checkboxes with result counts. A second option widens the results, and every option keeps its own count.'],
                    ['icon' => 'check-circle', 'title' => 'Accessible markup', 'description' => 'Page numbers sit in a labelled navigation with the current page marked. Filters and remove buttons carry screen-reader text.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do I need besides TYPO3?', 'answer' => 'A Solr server with the configsets of Apache Solr for TYPO3, the extension itself and Desiderio for the templates. The lab runs version 14.0.2 of Apache Solr for TYPO3 against the Solr service of DDEV.'],
                    ['question' => 'Which TYPO3 and PHP versions?', 'answer' => 'The lab runs TYPO3 v14.3 on PHP 8.5 with version 14.0.2 of Apache Solr for TYPO3. Numbered page links come from a fork of solr_numbered_pagination with a branch for TYPO3 v14.'],
                    ['question' => 'What does it cost?', 'answer' => 'The software is free: Apache Solr for TYPO3 under GPL-3.0-or-later, Desiderio under GPL-2.0-or-later. You run or rent the Solr server yourself.'],
                    ['question' => 'Where do search queries go?', 'answer' => 'To your own Solr server, not to a third-party search service. Suggestions come from the same index through a JSON page type of your own site.'],
                ],
            ],
            'install' => ['header' => 'Install Apache Solr for TYPO3', 'code' => implode("\n", ['composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer config repositories.solr-numbered-pagination vcs https://github.com/dirnbauer/solr_numbered_pagination.git', 'composer require apache-solr-for-typo3/solr:^14.0 webconsulting/desiderio studiomitte/solr-numbered-pagination:dev-main', 'vendor/bin/typo3 extension:setup', '# In config/sites/<site>/config.yaml: add webconsulting/solr-defaults to dependencies,', '# add the Solr connection (solr_host_read, solr_core_read, ...) and set', '# desiderio.search.targetPageId to your results page. Then fill the index queue.'])],
            // vendor/apache-solr-for-typo3/solr/composer.json
            'credits' => ['names' => ['dkd Internet Service GmbH'], 'project' => 'Apache Solr for TYPO3', 'link' => 'https://github.com/TYPO3-Solr/ext-solr'],
            'cta' => ['header' => 'Make search part of your design', 'description' => 'Install Apache Solr for TYPO3 and Desiderio, add the Solr set to your site and index your pages. Results, filters and page numbers arrive styled.', 'text' => 'Get the templates', 'link' => 'https://github.com/dirnbauer/desiderio'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function powermail(): array
    {
        return [
            'slug' => 'powermail',
            'product' => 'Powermail',
            'badge' => 'Powermail',
            'title' => 'Powermail: forms your editors build themselves',
            'navTitle' => 'Forms with Powermail',
            'description' => 'Powermail forms for TYPO3 v14 in your theme: multi-step wizards, inline validation and Friendly Captcha, built by editors in the backend.',
            'abstract' => 'Powermail lets editors build contact, booking and multi-step forms in the TYPO3 backend. Desiderio styles every field with your theme, and Friendly Captcha stops bots.',
            'hero' => [
                'header' => 'Forms your editors build without a developer',
                'subheadline' => 'Editors set up fields, steps and receivers in the TYPO3 backend. Every field follows your theme, and Friendly Captcha keeps bots out.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/in2code-de/powermail'],
                'secondaryButton' => ['text' => 'Try the forms', 'link' => '{{page:desiderio-powermail-lab}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-powermail-multistep-c566b100.webp', 'A four-step project request with a step indicator', 'Project request form, step one of four, with fields for name, email, phone, company and role.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Forms are where leads get lost', 'content' => '<p>Long forms put people off, and styling every field by hand takes days. Spam fills the inbox, and many captchas make real visitors solve puzzles.</p>'],
            'tour' => [
                'header' => 'Forms editors build and visitors finish',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Validation',
                        'title' => 'Each error shows at its field',
                        'description' => 'Required fields are checked in the <strong>browser</strong> first, and the server checks everything again when the form is sent.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-powermail-validation-6627fca3.webp', 'Each error shows at its field', 'Project request form with empty required fields outlined in red, each with the note \'Please complete this field.\'', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Final step',
                        'title' => 'Consent and spam protection on the last step',
                        'description' => 'The last step collects <strong>consent</strong>. Friendly Captcha protects it, and development sites skip the check.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-powermail-final-step-25b84154.webp', 'Consent and spam protection on the last step', 'Final step of the project request with source question, privacy consent, spam protection and send button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dark mode',
                        'title' => 'The same fields in dark mode',
                        'description' => 'Every field type uses the <strong>theme tokens</strong>, so forms follow the preset in light and dark mode.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-powermail-dark-mode-ae44bd50.webp', 'The same fields in dark mode', 'Powermail contact form in dark mode with name, email, phone, team size, topic and message fields.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Backend',
                        'title' => 'Editors manage every form in the backend',
                        'description' => 'The <strong>form overview</strong> lists each form with the pages that use it, so editors keep track without code.',
                        'image' => ShowcaseBlocks::screenshot('feature-powermail-form-overview-7d67b20d.webp', 'Editors manage every form in the backend', 'TYPO3 backend Powermail form overview listing the demo forms of the Powermail Lab.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Powermail',
                'items' => [
                    ['icon' => 'users', 'title' => 'Editors build the forms', 'description' => 'Pages, fields, validation and receivers are set in the backend. Nobody edits a template to add a field or a step.'],
                    ['icon' => 'arrow-right', 'title' => 'Long forms in short steps', 'description' => 'Split a form into steps with a step indicator. The browser checks each step before the next opens, and the server checks everything again.'],
                    ['icon' => 'shield-check', 'title' => 'Spam protection that respects visitors', 'description' => 'Friendly Captcha is a GDPR-compliant captcha service. On development sites the check is bypassed, so testing stays quick.'],
                    ['icon' => 'sparkles', 'title' => 'Every field in your theme', 'description' => 'Desiderio ships 19 field partials, one per Powermail field type. A new theme preset restyles fields, steps and messages in light and dark mode.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Does Powermail run on TYPO3 v14?', 'answer' => 'Yes. The lab runs in2code\'s TYPO3 v14 releases, Powermail 14.3 and Powermail Conditions 14.0, on TYPO3 14.3 and PHP 8.5. They come from in2code\'s Early Access Packagist, which needs a token from in2code. The lab applies four small patches, kept in its repository under <a href="https://github.com/dirnbauer/webconsulting-typo3-lab/tree/main/patches">patches/</a>: one lets Powermail accept the default-language form of a translated plugin, three add to Powermail Conditions an event for rule operators of other extensions, a site set with the prerender flag, and a frontend that waits for the condition endpoint.'],
                    ['question' => 'Do we need Friendly Captcha keys for testing?', 'answer' => 'Not locally. In the Development context, for example on DDEV, the check is bypassed and a placeholder replaces the widget. In Production the real widget and check always run.'],
                    ['question' => 'What does it cost?', 'answer' => 'Powermail, the forks and the Desiderio templates are free under GPL-2.0-or-later. Friendly Captcha is an external service with its own terms.'],
                    ['question' => 'Where do submissions go?', 'answer' => 'Into your own TYPO3 database. Editors see them in the Powermail backend module and export them as CSV or Excel files.'],
                ],
            ],
            'install' => ['header' => 'Install Powermail', 'code' => implode("\n", ['# Powermail 14 comes from in2code\'s Early Access Packagist: use the URL and the token in2code gives you', 'composer config repositories.in2code composer https://in2code.repo.packagist.com/<your-organisation>/', 'composer config repositories.friendlycaptcha vcs https://github.com/dirnbauer/friendlycaptcha-typo3.git', 'composer require "in2code/powermail:^14.3" "in2code/powermail_cond:^14.0" "studiomitte/friendlycaptcha:~2.3.0.4"', 'vendor/bin/typo3 extension:setup', '# Then add webconsulting/desiderio-powermail to dependencies in config/sites/<site>/config.yaml'])],
            // in2code's Powermail 14 (vendor/in2code/powermail/composer.json, authors at
            // in2code; public repository in2code-de/powermail)
            'credits' => ['names' => ['in2code'], 'project' => 'Powermail', 'link' => 'https://github.com/in2code-de/powermail'],
            'cta' => ['header' => 'Start from six working demo forms', 'description' => 'Contact, newsletter, callback, appointment, support and a four-step project request are ready to try. Each one has spam protection and its own thank-you page.', 'text' => 'Try the forms', 'link' => '{{page:desiderio-powermail-lab}}'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function jev(): array
    {
        return [
            'slug' => 'jev',
            'product' => 'Jev',
            'badge' => 'Jev',
            'title' => 'Jev: forms that understand what people write',
            'navTitle' => 'AI form logic with Jev',
            'description' => 'Jev reads what visitors type into TYPO3 Powermail forms, shows only the fields that apply and routes each message to the right team.',
            'abstract' => 'Jev brings TypeSafe AI’s typed decisions into TYPO3. Powermail forms show fields, hold back empty messages and route mail by what people write.',
            'hero' => [
                'header' => 'Forms that understand what people write',
                'subheadline' => 'Jev reads a message as the visitor fills in the form. Your forms then show the right fields and send mail to the right team.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-webcon-jev'],
                'secondaryButton' => ['text' => 'Try the demo', 'link' => '{{page:desiderio-powermail-jev/support-triage}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-jev-support-triage-c0dd4571.webp', 'A bug report brings up the reproduction field', 'Support form where a described bug revealed the extra field \'How can we reproduce it?\'.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Forms can’t read, so people sort by hand', 'content' => '<p>A form reacts to what someone clicks or types, not to what they mean. Every message lands in one inbox, and a person forwards it to sales, support or accounting. Meanwhile visitors answer questions that don’t apply to them.</p>'],
            'tour' => [
                'header' => 'Forms that read before they route',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Spam gate',
                        'title' => 'Messages with nothing to answer can’t be sent',
                        'description' => 'Noise hides the <strong>send button</strong> and shows a note. Borderline messages go through, because a false alarm costs a lead.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-jev-quality-gate-99e40dbb.webp', 'Messages with nothing to answer can’t be sent', 'Contact form with the message \'asdf\', a note asking for more detail and no send button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Playground',
                        'title' => 'Try a decision before any form uses it',
                        'description' => 'The <strong>playground</strong> runs a decision on sample text and shows each answer, its confidence and the full distribution.',
                        'image' => ShowcaseBlocks::screenshot('feature-jev-playground-2cb22dfe.webp', 'Try a decision before any form uses it', 'Jev playground result: a support message classified as a bug with confidence and severity distribution.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Run log',
                        'title' => 'Every call with its answer, latency and cost',
                        'description' => 'The <strong>run log</strong> records each call, how sure Jev was, how long it took and what it cost.',
                        'image' => ShowcaseBlocks::screenshot('feature-jev-run-log-f94168e6.webp', 'Every call with its answer, latency and cost', 'Jev run log in the TYPO3 backend listing recent calls with answers, latency, tokens and cost.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Routing',
                        'title' => 'Pick a decision, and mail finds its team',
                        'description' => 'The <strong>Jev routing</strong> tab lets a decision choose the receiver. Unsure answers fall back to the form’s own receiver.',
                        'image' => ShowcaseBlocks::screenshot('feature-jev-routing-tab-a497efed.webp', 'Pick a decision, and mail finds its team', 'Powermail form record in TYPO3 with the Jev routing tab: decision and deciding question selected.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Jev',
                'items' => [
                    ['icon' => 'sparkles', 'title' => 'Fields that follow the message', 'description' => 'Six new powermail_cond operators let a rule ask Jev, for example to request reproduction steps only when a message reports a bug.'],
                    ['icon' => 'send', 'title' => 'Mail reaches the right team', 'description' => 'A Jev routing tab on each form picks the receiver from the message. Below the confidence threshold, the form’s own receiver gets it.'],
                    ['icon' => 'shield-check', 'title' => 'A form never breaks', 'description' => 'No token, an outage or an unsure answer: every case falls back to the decision’s default and writes the reason to the run log.'],
                    ['icon' => 'chart', 'title' => 'Every call on record', 'description' => 'The run log lists each call with its answers, latency, tokens and cost, and the module counts fallbacks per decision.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Does form data leave our server?', 'answer' => 'Yes, the values a decision reads go to the Jev API of TypeSafe. Each decision’s state template sets which fields that is. The API token stays on the server in nr-vault and never reaches a browser.'],
                    ['question' => 'What does it cost?', 'answer' => 'The TYPO3 extension is free under GPL-2.0-or-later. Jev is a managed API, so you need a key from TypeSafe. In our lab, 133 calls cost about 0.002 US cents each on average.'],
                    ['question' => 'What happens when Jev is unsure or offline?', 'answer' => 'The form keeps working. Below a decision’s threshold, or when the API is unreachable, the default outcome applies. Fields stay as the editor built them, and mail goes to the form’s own receiver. The run log says why.'],
                    ['question' => 'Which TYPO3 and PHP versions does it need?', 'answer' => 'TYPO3 v14.3 LTS and PHP 8.4 or newer, with netresearch/nr-vault for the token. The Powermail features need Powermail 14 and Powermail Conditions 14 from in2code\'s Early Access Packagist.'],
                ],
            ],
            'install' => ['header' => 'Install Jev', 'code' => implode("\n", ['composer config repositories.webcon-jev vcs https://github.com/dirnbauer/typo3-webcon-jev.git', 'composer require webconsulting/webcon-jev', 'vendor/bin/typo3 extension:setup', '# Put your TypeSafe key into TYPESAFE_API_KEY, then move it into nr-vault:', 'vendor/bin/typo3 webcon-jev:token:import', 'vendor/bin/typo3 webcon-jev:ping'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-vault', 'link' => 'https://github.com/lufox-digital/t3x-nr-vault', 'text' => '<p>Jev keeps its TypeSafe API token in <a href="https://github.com/lufox-digital/t3x-nr-vault">nr-vault</a> by Netresearch DTT GmbH (now Lufox Digital GmbH), so the secret never sits in a configuration file. Thank you very much for building and maintaining it.</p>'],
            'cta' => ['header' => 'Let your forms read before they route', 'description' => 'Install Jev, store a TypeSafe key and try a decision in the playground before any form uses it.', 'text' => 'Try the demo', 'link' => '{{page:desiderio-powermail-jev/support-triage}}'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function workos(): array
    {
        return [
            'slug' => 'workos',
            'product' => 'WorkOS Auth',
            'badge' => 'WorkOS Auth',
            'title' => 'WorkOS Auth: one login for frontend and backend',
            'navTitle' => 'Single sign-on with WorkOS',
            'description' => 'WorkOS sign-in for TYPO3 v14: passwords, email codes, social login and SSO for site and backend, plus self-service accounts and team invites.',
            'abstract' => 'WorkOS Auth adds WorkOS sign-in to the TYPO3 frontend and backend. Customers use their company identity, manage their account and invite their team themselves.',
            'hero' => [
                'header' => 'One login for your site and backend',
                'subheadline' => 'Visitors and editors sign in with a password, an email code or Google, Microsoft, GitHub and Apple. Business customers bring SSO and manage their own teams.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/workos'],
                'secondaryButton' => ['text' => 'Try the login', 'link' => '{{page:extensions/workos/frontend-plugins/login}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-workos-login-c7ee547e.webp', 'A finished sign-in card, styled like your site', 'WorkOS sign-in card on the website with email, password, email code and Google, Microsoft, GitHub, Apple.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every login you build is another project', 'content' => '<p>Customers expect to sign in with the identity their company already uses. Building SSO, MFA, email codes and team invitations yourself takes months. The backend then needs the same work again.</p>'],
            'tour' => [
                'header' => 'Sign-in screens you do not have to build',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Sign up',
                        'title' => 'Self-service registration without extra forms',
                        'description' => 'New customers <strong>create an account</strong> on your site. WorkOS stores the identity, TYPO3 links the user.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-workos-sign-up-957d9c8f.webp', 'Self-service registration without extra forms', 'WorkOS \'Create your account\' form with name, email, password and confirmation fields.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Backend',
                        'title' => 'The TYPO3 backend login with WorkOS options',
                        'description' => 'Editors use the <strong>same identity</strong> in the backend, and the classic username form stays one click away.',
                        'image' => ShowcaseBlocks::screenshot('feature-workos-backend-login-070c6c34.webp', 'The TYPO3 backend login with WorkOS options', 'TYPO3 Lab backend login with a six-digit email code, a password, Google, Microsoft, GitHub, Apple, SSO or a passkey.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Setup',
                        'title' => 'Setup lists every redirect URI to copy',
                        'description' => 'The <strong>Setup Assistant</strong> lists the redirect URIs to register in WorkOS, each with its own copy button.',
                        'image' => ShowcaseBlocks::screenshot('feature-workos-setup-assistant-42474903.webp', 'Setup lists every redirect URI to copy', 'WorkOS Setup Assistant table of redirect URIs for frontend and backend login with copy buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with WorkOS Auth',
                'items' => [
                    ['icon' => 'lock', 'title' => 'One identity, two login screens', 'description' => 'The same WorkOS account signs people in to your website and the TYPO3 backend. TYPO3 still creates its own session.'],
                    ['icon' => 'mail', 'title' => 'Sign-in without passwords', 'description' => 'Email codes and Google, Microsoft, GitHub and Apple sign-in work on both screens, so fewer people need a password reset.'],
                    ['icon' => 'users', 'title' => 'Teams manage themselves', 'description' => 'Organisation admins invite colleagues, resend or revoke invitations and open Admin Portal links for SSO, Directory Sync and audit logs.'],
                    ['icon' => 'shield-check', 'title' => 'Security handled for you', 'description' => 'PKCE with a client secret, single-use state bound to a cookie, same-origin redirects and a write-only API key in the backend.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How long does setup take?', 'answer' => 'Install the package, enter the API key and Client ID in the Setup Assistant, then copy the listed redirect URIs into the WorkOS dashboard. Sign-in methods are switched on in WorkOS, not in TYPO3.'],
                    ['question' => 'Which versions are supported?', 'answer' => 'TYPO3 v14.3.7 or newer and PHP 8.4, with the WorkOS PHP SDK 9.4 installed by Composer. You also need a WorkOS account with AuthKit enabled.'],
                    ['question' => 'What does it cost?', 'answer' => 'The extension is free under GPL-2.0-or-later. WorkOS bills its own service separately, according to its current plans.'],
                    ['question' => 'Where is user data stored?', 'answer' => 'Profiles stay in WorkOS. TYPO3 keeps a table that links each WorkOS identity to a frontend or backend user. It matches by email only when WorkOS has verified the address.'],
                ],
            ],
            'install' => ['header' => 'Install WorkOS Auth', 'code' => implode("\n", ['composer config repositories.workos-auth vcs https://github.com/dirnbauer/workos.git', 'composer require webconsulting/workos-auth', 'vendor/bin/typo3 extension:setup --extension=workos_auth'])],
            'cta' => ['header' => 'Add WorkOS sign-in to TYPO3', 'description' => 'Install the extension, run the Setup Assistant and place the login element on a page. Your backend login gets the same options.', 'text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/workos'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function x402Paywall(): array
    {
        return [
            'slug' => 'x402-paywall',
            'product' => 'x402 Paywall',
            'badge' => 'x402 Paywall',
            'title' => 'x402 Paywall: paid content for people and agents',
            'navTitle' => 'Paid content with x402',
            'description' => 'Sell TYPO3 pages and API routes with HTTP 402. People pay from a browser wallet, AI agents pay in headers, and USDC settles in the same request.',
            'abstract' => 'x402 Paywall sells TYPO3 pages and API routes for small USDC amounts. Browsers get a wallet paywall, AI agents pay through HTTP headers, with no accounts or card forms.',
            'hero' => [
                'header' => 'Get paid for content by people and agents',
                'subheadline' => 'Set a price on a page or an API route. Visitors pay from their wallet, agents pay through HTTP 402 headers, and the content arrives in the same request.',
                'primaryButton' => ['text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-x402-paywall'],
                'secondaryButton' => ['text' => 'See the protocol', 'link' => 'https://www.x402.org'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-x402-paywall-payment-page-7adf8223.webp', 'A paywall page that works with any wallet', 'x402 payment page: \'Payment required\', price 0.01 USDC on Base Sepolia and a Pay button.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Small payments cost more than they earn', 'content' => '<p>Selling one article or one API call means accounts, card forms and fees that eat small amounts. AI agents can’t fill in a checkout at all, so paid content stays out of their reach.</p>'],
            'tour' => [
                'header' => 'From paywall to payment in one flow',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Settings',
                        'title' => 'Price and prompt in the page properties',
                        'description' => 'Editors switch the paywall on <strong>per page</strong>, with an optional price and a prompt text for people and agents.',
                        'image' => ShowcaseBlocks::screenshot('feature-x402-paywall-page-properties-c15e604b.webp', 'Price and prompt in the page properties', 'TYPO3 page properties tab \'x402 Paywall\' with the sell toggle, price and payment prompt fields.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Simulator',
                        'title' => 'Test the payment flow without spending money',
                        'description' => 'The <strong>simulator</strong> plays the client side: it requests a paid page and decodes the HTTP 402 answer.',
                        'image' => ShowcaseBlocks::screenshot('feature-x402-paywall-simulator-ed8c6250.webp', 'Test the payment flow without spending money', 'x402 simulator output showing a 402 response and the decoded payment requirements.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dashboard',
                        'title' => 'Revenue and a configuration check per site',
                        'description' => 'The <strong>dashboard</strong> shows settled revenue by period, settlement states and whether each site is set up correctly.',
                        'image' => ShowcaseBlocks::screenshot('feature-x402-paywall-dashboard-455adf1b.webp', 'Revenue and a configuration check per site', 'x402 Paywall dashboard with revenue cards, a site configuration table and recent settlement attempts.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with x402 Paywall',
                'items' => [
                    ['icon' => 'zap', 'title' => 'Agents can pay, too', 'description' => 'API clients and AI agents get HTTP 402 with the terms, sign a USDC authorisation and retry. No account, session or card form.'],
                    ['icon' => 'lock', 'title' => 'A paywall page for people', 'description' => 'Browsers get a payment page that connects MetaMask, Coinbase Wallet, Rabby or another EIP-1193 wallet, then loads the content.'],
                    ['icon' => 'tag', 'title' => 'A price for each page', 'description' => 'Tick \'Sell this page with x402\' in the page properties and set a price. Route patterns put whole API sections behind the paywall.'],
                    ['icon' => 'chart', 'title' => 'Revenue and a simulator', 'description' => 'The backend module shows settled revenue, settlement states and a configuration check per site. The simulator tests the flow first.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Do we need a payment provider account?', 'answer' => 'No card processor. An x402 facilitator verifies and settles each payment: x402.org for testnets, or a mainnet facilitator such as Coinbase CDP with its API key. The USDC goes to the wallet address you configure.'],
                    ['question' => 'Which networks and tokens work?', 'answer' => 'Base, Base Sepolia, Polygon, Arbitrum, Ethereum or any eip155 chain, with USDC by default. Other tokens work once you set their contract details in the site configuration.'],
                    ['question' => 'Which TYPO3 version does it need?', 'answer' => 'TYPO3 v14.3 LTS or later in Composer mode and PHP 8.4 or newer, with outbound HTTPS to the facilitator. The extension is free under GPL-2.0-or-later.'],
                    ['question' => 'What does it store about payers?', 'answer' => 'Each settlement attempt is logged with page, amount, network, payer wallet, transaction hash, status and user agent. The IP address is stored only as a keyed hash.'],
                ],
            ],
            'install' => ['header' => 'Install x402 Paywall', 'code' => implode("\n", ['composer config repositories.x402-paywall vcs https://github.com/dirnbauer/typo3-x402-paywall.git', 'composer require webconsulting/typo3-x402-paywall', 'vendor/bin/typo3 database:updateschema'])],
            'cta' => ['header' => 'Put your first page behind the paywall', 'description' => 'Add a wallet address to your site configuration, tick one page and run the simulator. Start on Base Sepolia before real money moves.', 'text' => 'Get the code', 'link' => 'https://github.com/dirnbauer/typo3-x402-paywall'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function aiAssistant(): array
    {
        // The lab's backend chat is Netresearch's nr-mcp-agent (since
        // 2026-11-20; it replaced webconsulting/typo3-ai-assistant, which had
        // grown out of it). The slug stays, so links, menus and translations
        // keep working.
        return [
            'slug' => 'ai-assistant',
            'product' => 'AI chat by Netresearch',
            'badge' => 'By Netresearch',
            'title' => 'AI chat by Netresearch: ask TYPO3, approve every change',
            'navTitle' => 'AI chat by Netresearch',
            'description' => 'The backend AI chat of this TYPO3 v14 lab is nr-mcp-agent by Netresearch: ask in plain language, approve every change, see usage and cost in nr-llm.',
            'abstract' => 'This lab’s backend chat is nr-mcp-agent by Netresearch, on their nr-llm. It answers with TYPO3’s own tools and waits for your approval before any change.',
            'hero' => [
                'header' => 'Ask TYPO3. Approve every change.',
                'subheadline' => 'The AI chat in this lab is nr-mcp-agent by Netresearch DTT GmbH (now Lufox Digital GmbH). Ask in plain language: it looks things up with your permissions and stops before every write.',
                'primaryButton' => ['text' => 'Get nr-mcp-agent', 'link' => self::NR_MCP_AGENT_URL],
                'secondaryButton' => ['text' => 'See the Netresearch stack', 'link' => '{{page:ai/netresearch-talk/modular-ai-stack|ai/nr-llm-manual}}'],
                'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-start-3db0b926.webp', 'Ask in plain language', 'AI Chat module by Netresearch in the shadcn/ui look: the chat list, a question about the pages below Features and the answer as a table of page IDs and titles.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Answers hide behind too many clicks', 'content' => '<p>Which pages sit below Features, and what did the last change touch? Finding out means clicking through page trees, lists and logs. Many AI tools that could help want broad access and blind trust.</p>'],
            'tour' => [
                'header' => 'Ask, approve, follow up',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab, in our shadcn/ui skin.',
                'shots' => [
                    [
                        'tab' => 'Approval',
                        'title' => 'Every write waits for your approval',
                        'description' => 'A change stops the run and shows an <strong>approval card</strong> in plain words. Nothing is written until you click; cancel, and nothing changes.',
                        'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-approval-cdd76457.webp', 'Every write waits for your approval', 'Approval card for a new hidden draft page: location, title, page type, language and visibility, with the buttons Create new page as draft and Cancel.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Activity',
                        'title' => 'Activity and changes, step by step',
                        'description' => 'The <strong>activity trace</strong> lists each model call, your approval and the tool that ran. The changes of the assignment link to the record.',
                        'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-activity-9acfcc6a.webp', 'Activity and changes, step by step', 'Conversation after the approval with the activity panel (model calls, Approved by you, the create_page_draft tool) and the changes of this assignment.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Toolbar',
                        'title' => 'The chat follows you through the backend',
                        'description' => 'The toolbar panel keeps conversations open over any module and knows <strong>the page you are on</strong>.',
                        'image' => ShowcaseBlocks::screenshot('feature-ai-assistant-toolbar-733f6769.webp', 'The chat follows you through the backend', 'AI Chat panel over the Layout module of the Desiderio page, with conversation tabs, an answer and the current page as context.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Usage',
                        'title' => 'Usage and cost in nr-llm',
                        'description' => 'Every chat turn runs through <strong>nr-llm</strong>, so its overview shows the requests, tokens and estimated cost.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-overview-0d0bb65d.webp', 'Usage and cost in nr-llm', 'nr-llm overview with cost, request and token tiles, a requests-by-provider chart, daily requests and setup cards.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What the Netresearch chat does in this lab',
                'items' => [
                    ['icon' => 'message-circle', 'title' => 'Ask in natural language', 'description' => 'Questions about pages, content and configuration get answers from nr-llm’s built-in tools, with the permissions of the signed-in user.'],
                    ['icon' => 'shield-check', 'title' => 'Tools with approval cards', 'description' => 'Reading tools run directly. Every writing tool pauses the run and shows an approval card, and nr-llm has no switch to skip it.'],
                    ['icon' => 'history', 'title' => 'Conversations are kept', 'description' => 'Conversations stay in the list after a reload. Pin, archive or export them, and pick up where you left off.'],
                    ['icon' => 'chart-column', 'title' => 'Usage and cost visible', 'description' => 'Each turn is an nr-llm request, so the AI overview shows requests, tokens and estimated cost per configuration.'],
                ],
            ],
            'sections' => [
                ShowcaseBlocks::block('desiderio_benefitcards', [
                    'eyebrow' => 'Our part',
                    'header' => 'What webconsulting adds',
                    'subheadline' => 'The chat is Netresearch’s. We fit it into this lab.',
                    'columns' => '3',
                    'items' => [
                        ['icon' => 'palette', 'title' => 'The shadcn/ui look, by CSS only', 'description' => 'One backend stylesheet maps the chat’s colour tokens to Desiderio’s shadcn/ui theme, in light and dark. No template override, no JavaScript, no fork.', 'link' => ''],
                        ['icon' => 'database', 'title' => 'A configuration seed', 'description' => 'One repeatable command sets the nr-llm configuration and task, the tool switches and the module rights, so local and production match.', 'link' => ''],
                        ['icon' => 'server', 'title' => 'Workers in the container', 'description' => 'The production container keeps the chat’s worker running and removes old conversations when it starts.', 'link' => ''],
                    ],
                ]),
                ShowcaseBlocks::block('desiderio_contenthighlight', [
                    'header' => 'From the Netresearch talk',
                    'content' => '<p>The talk pages walk through Netresearch’s modular AI stack: nr-llm, nr-vault, this chat, Cowriter and more, with what this lab installs and why.</p>',
                    'variant' => 'muted',
                    'alignment' => 'center',
                    'link' => '{{page:ai/netresearch-talk|ai}}',
                    'link_text' => 'Read the talk pages',
                ]),
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Requirements, limits, licence and data.',
                'items' => [
                    ['question' => 'What does it need to run?', 'answer' => 'TYPO3 v13.4 or v14.3 on PHP 8.2 or newer, Netresearch’s nr-llm 0.45 or newer with a model that can call tools, and an nr-llm task for the chat. This lab runs nr-mcp-agent 0.40 on nr-llm 0.55, TYPO3 v14.3 and PHP 8.5.'],
                    ['question' => 'Can it change content without asking?', 'answer' => 'No. Every call of a writing tool waits for an approval card, and this lab switches on only the editorial writing tools. A page it creates starts hidden.'],
                    ['question' => 'What are the limits here?', 'answer' => 'Our skin changes colours, fonts and shadows only: radii, spacing and icons stay Netresearch’s, and a chat popped out into its own window shows TYPO3’s colours. The chat uses nr-llm’s built-in tools, not the tools of our MCP Server. Answers appear when a turn ends, and on a phone the chat list keeps its full width.'],
                    ['question' => 'Where does our data go, and what does it cost?', 'answer' => 'The tools run inside TYPO3 as the signed-in user. Your question and the tool results go to the provider of the nr-llm configuration, and the key stays encrypted in nr-vault. nr-mcp-agent is free under GPL-2.0-or-later; you pay your provider for the tokens.'],
                    ['question' => 'What happened to our own AI Assistant?', 'answer' => 'webconsulting/typo3-ai-assistant grew out of nr-mcp-agent. Netresearch has since taken the original much further, so this lab runs the original and our extension is no longer installed here.'],
                ],
            ],
            'install' => ['header' => 'Install the AI chat', 'code' => implode("\n", ['composer require netresearch/nr-mcp-agent', 'vendor/bin/typo3 extension:setup', '# Needs nr-llm with a tool-capable model and a task for the chat:', '# set the task uid as llmTaskUid in the extension configuration.', '# Then open AI > AI Chat in the backend.'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-mcp-agent, the AI chat', 'link' => self::NR_MCP_AGENT_URL, 'text' => '<p>The chat on this page is <a href="' . self::NR_MCP_AGENT_URL . '">nr-mcp-agent</a> by Netresearch DTT GmbH (now Lufox Digital GmbH), published as open source. It runs on their <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> and nr-vault; our part is the skin, the configuration and the hosting. Thank you very much for building it and for sharing it.</p>'],
            'cta' => ['header' => 'Put Netresearch’s AI chat into your backend', 'description' => 'Install nr-mcp-agent, set up nr-llm and start asking. Every change still waits for your approval.', 'text' => 'Get nr-mcp-agent', 'link' => self::NR_MCP_AGENT_URL],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function nrLlmManual(): array
    {
        return [
            'slug' => 'nr-llm-manual',
            'product' => 'nr-llm',
            'badge' => 'nr-llm',
            'title' => 'nr-llm: one AI setup for every extension',
            'navTitle' => 'AI model setup with nr-llm',
            'description' => 'Set up AI providers, models and named configurations once in TYPO3 with nr-llm. Keys stay encrypted in nr-vault; usage and cost stay visible.',
            'abstract' => 'nr-llm keeps AI providers, models and configurations in one place for every extension. Keys stay encrypted in nr-vault, and each feature uses a named configuration you can test.',
            'hero' => [
                'header' => 'Set up AI once for every TYPO3 extension',
                'subheadline' => 'Connect a provider once, keep the key encrypted and give every AI feature a named configuration you can test and switch.',
                'primaryButton' => ['text' => 'Get nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm'],
                'secondaryButton' => ['text' => 'See the AI chat', 'link' => '{{page:ai/ai-assistant}}'],
                'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-overview-0d0bb65d.webp', 'Usage, cost and setup state at a glance', 'nr-llm overview with cost, request and token tiles, a requests-by-provider chart, daily requests and setup cards.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every AI feature brings its own setup', 'content' => '<p>Each AI extension wants its own provider settings, its own place for the API key and its own bill. Switching models means touching every extension. Nobody can say what AI costs the site in total.</p>'],
            'tour' => [
                'header' => 'Providers, models and settings in one place',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Providers',
                        'title' => 'Keys stay in nr-vault, never on screen',
                        'description' => 'The provider row shows <strong>Configured</strong> instead of the key. The key itself sits encrypted in nr-vault.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-providers-cb3762ff.webp', 'Keys stay in nr-vault, never on screen', 'Provider list with one active OpenAI provider, a green Configured badge in the API key column and 30-day usage.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Models',
                        'title' => 'Models with their capabilities and usage',
                        'description' => 'Each model lists its <strong>capabilities</strong>, context size and 30-day usage. One default model serves calls that name none.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-models-e7876a31.webp', 'Models with their capabilities and usage', 'Model list with GPT-5.6 Terra as default, GPT-5.6 Luna, GPT-5 mini and two image models, with capability badges.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Configurations',
                        'title' => 'Named configurations every feature can use',
                        'description' => '<strong>content-assistant</strong> runs on GPT-5.6 Terra, <strong>backend-assistant</strong> on GPT-5 mini. Change a model here, and every feature using that name follows.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-configurations-0c860476.webp', 'Named configurations every feature can use', 'Configuration list: Content Assistant as default on GPT-5.6 Terra, plus translator, SEO, fast and backend assistant rows.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Test run',
                        'title' => 'Test a configuration before a task uses it',
                        'description' => 'One click sends a <strong>test prompt</strong> through the configuration and shows the answer, so you know it works before you assign it.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-llm-manual-test-3e843393.webp', 'Test a configuration before a task uses it', 'Test Result card below the configuration list with a green success message and the model’s short reply.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with nr-llm',
                'items' => [
                    ['icon' => 'key-round', 'title' => 'Keys never leave the vault', 'description' => 'Provider records hold only an nr-vault identifier. The backend shows \'Configured\', never the key, and nr-vault logs every access.'],
                    ['icon' => 'sliders-horizontal', 'title' => 'Named configurations, not raw models', 'description' => 'Features ask for \'content-assistant\' or \'translator\'. Change the model behind a name, and every feature using it follows.'],
                    ['icon' => 'chart-column', 'title' => 'Usage and cost in one view', 'description' => 'The AI section shows cost, requests and tokens for the last 30 days. Analytics breaks them down by provider and model.'],
                    ['icon' => 'shuffle', 'title' => 'Switch providers without new code', 'description' => 'OpenAI, Anthropic, Gemini, Mistral, Ollama and OpenAI-compatible servers sit behind one interface. A switch needs no code changes.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Which AI providers can we use?', 'answer' => 'OpenAI, Anthropic, Google Gemini, Mistral, Groq, OpenRouter, Azure OpenAI, local Ollama and any OpenAI-compatible server. This lab runs on OpenAI. Switching means a new provider record and model, not new code.'],
                    ['question' => 'Where are the API keys stored?', 'answer' => 'In nr-vault, encrypted with AES-256-GCM envelope encryption. The provider record holds only a vault identifier, and the backend shows \'Configured\' instead of the key. nr-vault logs every access to a secret.'],
                    ['question' => 'Which TYPO3 and PHP versions?', 'answer' => 'nr-llm supports TYPO3 13.4 and 14.3 on PHP 8.2 or newer, and this lab runs version 0.55 on TYPO3 v14.3 with PHP 8.5. Netresearch publishes it under GPL-2.0-or-later.'],
                    ['question' => 'How do we keep AI costs under control?', 'answer' => 'Each configuration can cap requests, tokens and cost per day, and user budgets cap spending per backend user. The overview shows 30 days of requests, tokens and estimated cost per provider.'],
                ],
            ],
            'install' => ['header' => 'Install nr-llm', 'code' => implode("\n", ['composer require netresearch/nr-llm', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 vault:init   # first install only: creates the nr-vault master key', '# Then open AI > Setup > Setup Wizard, add your provider and store its key in nr-vault.'])],
            // vendor/netresearch/nr-llm/composer.json and ext_emconf.php name the company only
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm'],
            'cta' => ['header' => 'Give every AI feature one foundation', 'description' => 'Install nr-llm, run the Setup Wizard and name your configurations. Keys stay encrypted, and costs stay visible.', 'text' => 'Get nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm'],
        ];
    }

    /**
     * The typo3-skills collection: what skills are, the ten superfeatures,
     * the community talks they build on, how to install and call them, the
     * TYPO3 Dev Companion beside them, and the twelve group pages
     * (ShowcaseSkillPages, copy in ShowcaseSkillGroups). Short at the top,
     * the details further down. Every figure comes from the public
     * repository; 20 of the skills are other people's work, and the talks
     * are the speakers' own, so the page thanks them.
     *
     * @return FeatureDefinition
     */
    private static function agenticSkills(): array
    {
        $repo = ShowcaseSkillGroups::REPO_URL;

        return [
            'slug' => 'agentic-skills',
            'product' => 'typo3-skills',
            'badge' => 'typo3-skills',
            'title' => 'Agentic skills: 69 TYPO3 skills for agents',
            'navTitle' => 'Agentic skills',
            'description' => 'Explore 69 open-source TYPO3 skills for Claude Code, Codex, Cursor and Gemini. Browse 12 group pages and eight writing skills.',
            'abstract' => 'Open-source skills that teach coding agents TYPO3 v14: what skills are, how to install them, ten superfeatures and 12 groups of skills.',
            'hero' => [
                'header' => 'Skills that teach your coding agent TYPO3 v14',
                'subheadline' => 'A skill is a folder of instructions, references and scripts that your agent loads when a task matches. 69 open-source skills for Claude Code, Codex, Cursor and Gemini.',
                'primaryButton' => ['text' => 'Find a skill', 'link' => '{{page:' . ShowcaseSkillGroups::SEARCH . '}}'],
                'secondaryButton' => ['text' => 'Install the skills', 'link' => '{{page:' . ShowcaseSkillGroups::HUB . '}}#' . ShowcaseSkillPages::INSTALL_ANCHOR],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-skills-install-bc9b771b.webp', 'One script for every client', 'Terminal running ./install.sh --generate-only: catalogue and instruction files for 69 skills written for each client.', 'Screenshot of the typo3-skills repository, 23 December 2026.'),
            ],
            // The superfeatures follow the hero directly; what skills are,
            // why they help and how to install them come right after.
            'problem' => null,
            'tour' => null,
            'benefits' => null,
            'sections' => ShowcaseSkillPages::hubSections(),
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Clients, licence, testing, limits and how to help.',
                'items' => [
                    ['question' => 'Which clients does it support?', 'answer' => 'Claude Code, Codex, Cursor, Gemini and Windsurf, per user or per project. ChatGPT desktop uses a local plugin that the repository builds for you.'],
                    ['question' => 'Is it free?', 'answer' => 'Yes. The code is MIT and webconsulting’s own content CC BY-SA 4.0. The 20 vendored skills keep their own licences, and the seven TYPO3 Association skills stay under CC BY 4.0.'],
                    ['question' => 'Is every skill tested?', 'answer' => 'The collection has 667 eval cases across 54 skills. A person has reviewed 52 of them, in five skills. The CI gate runs on every push.'],
                    ['question' => 'Does the upgrade skill deploy?', 'answer' => 'No. It works in a local DDEV copy and never touches the live site. A staging deployment needs a person who authorises it.'],
                    ['question' => 'How can I help improve a skill?', 'answer' => 'Open an issue or a pull request on <a href="' . ShowcaseSkillGroups::ISSUES_URL . '">GitHub</a>. An eval helps most: a request where the skill should load, and one where it should not. Vendored skills are improved upstream, by their authors.'],
                    ['question' => 'Where can I read more?', 'answer' => 'In German on webconsulting.at: <a href="https://www.webconsulting.at/blog/agent-skills-faq">30 questions on agent skills</a>, and <a href="https://www.webconsulting.at/blog/saferinternet-typo3-14-update-evolution">how the upgrade skill moved from a loop to a graph</a>.'],
                ],
            ],
            'install' => null,
            'credits' => [
                // The heading thanks Netresearch and the community by name; the text names everyone.
                'names' => ['Netresearch', 'the TYPO3 community'],
                'project' => 'the vendored skills',
                'link' => 'https://github.com/lufox-digital',
                'text' => '<p>20 of the 69 skills are vendored unchanged and pinned. 16 come from <a href="https://github.com/lufox-digital">Netresearch DTT GmbH (now Lufox Digital GmbH)</a>, the others from Anthropic, Supabase, Vercel and ehmo. Cursor shared the code-quality review. Matt Pocock, Philipp Schmid, Lev Selector and Alex Sprogis shaped how the skills are written, tested and drawn.</p>'
                    . '<p>The talks above are the work of Nikita Hovratov, Marcus Schwemer, Garvin Hicking, Lukas Fritze and Chris Müller. Stefan Busemann and Peter Kraume organise <a href="https://www.mtug.de/">MTUG</a>, which you can also follow on <a href="https://www.meetup.com/munich-typo3-user-group">Meetup</a>. Like <a href="https://www.typo3camp-muenchen.de/">TYPO3camp München</a>, it is backed by the non-profit TYPO3 User Group München e.V. Thank you very much.</p>',
            ],
            'cta' => ['header' => 'Give your coding agent our TYPO3 rules', 'description' => 'One clone and one install script give Claude Code, Codex, Cursor and Gemini the same TYPO3 knowledge. Start with the ten superfeatures.', 'text' => 'Get the skills', 'link' => $repo],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function skillflow(): array
    {
        return [
            'slug' => 'skillflow',
            'product' => 'Skillflow',
            'badge' => 'Skillflow',
            'title' => 'Skillflow: agent skills that review your pages',
            'navTitle' => 'Agent skills with Skillflow',
            'description' => 'Run agent skills on TYPO3 pages and workspace stages, keep every report and publish your skill library as a searchable Solr catalogue.',
            'abstract' => 'Skillflow runs agent skills on TYPO3 pages and workspace stages and keeps every report. Your skill library becomes a searchable catalogue with a page per skill.',
            'hero' => [
                'header' => 'Every draft gets the same AI review',
                'subheadline' => 'Assign agent skills to pages, users or workspace stages. Run them in the Skills module, and TYPO3 keeps every report for your team.',
                'primaryButton' => ['text' => 'Get Skillflow', 'link' => 'https://github.com/dirnbauer/skillflow'],
                'secondaryButton' => ['text' => 'Browse the skills', 'link' => 't3://page?uid=1030'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-skillflow-catalogue-0bc661cd.webp', 'Search your skill library with facets', 'Skill catalogue on a TYPO3 page: a search for security with 24 results and facet filters for source, tools and licence.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every reviewer checks something different', 'content' => '<p>Your SEO, accessibility and tone rules live in one person’s head or an old wiki page. Drafts get whatever check the reviewer remembers that day. Prompts pasted into a chat window leave no record of what was checked.</p>'],
            'tour' => [
                'header' => 'From skill catalogue to stored report',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Skill page',
                        'title' => 'A page for every skill',
                        'description' => 'The detail element shows the <strong>skill ID, licence, version and allowed tools</strong>. It also sets the page title and meta description.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-skillflow-skill-detail-e6bc304e.webp', 'A page for every skill', 'Detail page of the security-audit skill with its description, a copyable skill ID, licence, version and allowed tools.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Run report',
                        'title' => 'A stored report for every run',
                        'description' => 'Each run keeps its <strong>status, record, workspace and engine</strong>. The report is rendered from Markdown, with raw HTML escaped.',
                        'image' => ShowcaseBlocks::screenshot('feature-skillflow-run-report-87bdaa2e.webp', 'A stored report for every run', 'Skillflow run report in the TYPO3 backend: a typo3-seo review of a page with status, run details and Markdown findings.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Stage review',
                        'title' => 'Reviews that start with your workflow',
                        'description' => 'Assign skills to a <strong>custom workspace stage</strong> and switch on auto-run. Each record sent to that stage gets reviewed.',
                        'image' => ShowcaseBlocks::screenshot('feature-skillflow-stage-review-35e8369c.webp', 'Reviews that start with your workflow', 'Workspace stage form in TYPO3 with three assigned skills and the switch that runs them on every stage change.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Skillflow',
                'items' => [
                    ['icon' => 'file-code', 'title' => 'Skills from git, reviewed first', 'description' => 'Sync SKILL.md files from a git repository. New skills arrive switched off, and a changed skill is switched off again until someone reviews it.'],
                    ['icon' => 'check-circle', 'title' => 'Reviews on workspace stages', 'description' => 'Assign skills to a custom workspace stage and switch on auto-run. Every record sent to that stage is reviewed, and the report is stored.'],
                    ['icon' => 'file-text', 'title' => 'Reports your team can check', 'description' => 'Each run keeps its status, verdict, engine and Markdown report. Reports are advice, and Skillflow applies nothing by itself.'],
                    ['icon' => 'search', 'title' => 'A catalogue visitors can search', 'description' => 'Publish active skills with Solr search, translated facets and a detail page per skill, with its own page title and meta description.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do I need to run it?', 'answer' => 'TYPO3 v14.3.7 or later with PHP 8.4, nr_llm 0.34, 0.35, 0.41.3 or a later 0.41 release, or 0.51.1 and every later release (tested up to 0.55.2) for skills and models, and EXT:solr 14.0.1 for the catalogue. Install it with Composer, run extension:setup and add a skill source in nr_llm.'],
                    ['question' => 'Does our content leave the server?', 'answer' => 'Only when a skill runs: the page content goes to the model provider you configured. By default, skills run only in a local DDEV installation in Development context. API keys stay in nr_llm’s vault or in environment variables.'],
                    ['question' => 'Can a skill change our pages?', 'answer' => 'Skillflow stores reports and applies nothing itself. With the Claude Code runner, a skill may use only the tools and abilities it declares. Hidden, disabled and orphaned skills never run.'],
                    ['question' => 'How is it licensed?', 'answer' => 'Skillflow is GPL-2.0-or-later, like TYPO3. It is not on Packagist, so add the GitHub repository to Composer first. Imported skills keep their own licences, and the catalogue shows them.'],
                ],
            ],
            'install' => ['header' => 'Install Skillflow', 'code' => implode("\n", ['composer config repositories.skillflow vcs https://github.com/dirnbauer/skillflow.git', 'composer require webconsulting/skillflow:^1.9', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 cache:flush', '# Catalogue: add the site set webconsulting/skillflow-solr to your site'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>Skillflow builds on <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> by Netresearch DTT GmbH (now Lufox Digital GmbH): the skills it runs, the providers and the models all live there. Thank you very much for this solid foundation.</p>'],
            'cta' => ['header' => 'Give every draft the same review', 'description' => 'Install Skillflow, connect a skill repository in nr_llm and assign your first skill to a workspace stage. It runs on TYPO3 v14.3 with PHP 8.4.', 'text' => 'Get Skillflow', 'link' => 'https://github.com/dirnbauer/skillflow'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function skillspector(): array
    {
        return [
            'slug' => 'skillspector',
            'product' => 'Skillspector',
            'badge' => 'Skillspector',
            'title' => 'Skillspector: check skills before agents use them',
            'navTitle' => 'Skill security with Skillspector',
            'description' => 'Check every agent skill for prompt injection, secrets, risky commands and licence problems before your AI follows it, with advisory checks in TYPO3.',
            'abstract' => 'Skillspector reads every agent skill before your AI does. It flags prompt injection, secrets, risky commands and licence problems, and an administrator decides what to hide.',
            'hero' => [
                'header' => 'Spot risky skills before your agent runs them',
                'subheadline' => 'Skillspector checks each skill for prompt injection, secrets, dangerous commands and licence problems. You see the evidence and decide what to hide.',
                'primaryButton' => ['text' => 'Get Skillspector', 'link' => 'https://github.com/dirnbauer/typo3-skillspector'],
                'secondaryButton' => ['text' => 'Read the manual', 'link' => 'https://github.com/dirnbauer/typo3-skillspector/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('feature-skillspector-overview-867fea83.webp', 'Every skill with its review level', 'Skills Inspector module in TYPO3 listing reviewed skills with review-level filters, licence badges and SkillSpector results.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Skills are instructions from strangers', 'content' => '<p>A skill is text your AI agent will follow, often copied from a public repository. One hidden line can leak a key, pipe a script into a shell or skip confirmations. Nobody reads every line before switching it on.</p>'],
            'tour' => [
                'header' => 'Findings you can check',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Findings',
                        'title' => 'Evidence, not just a warning',
                        'description' => 'Each finding shows <strong>severity, location, the matched text</strong> and what to check. Built-in rules and SkillSpector results sit side by side.',
                        'image' => ShowcaseBlocks::screenshot('feature-skillspector-findings-179ea892.webp', 'Evidence, not just a warning', 'Findings for the php-modernization skill: a destructive rm -rf command, an autonomy prompt and three SkillSpector warnings.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'You decide',
                        'title' => 'Hiding a skill is always your call',
                        'description' => 'Checks never change a skill. An administrator hides it after a <strong>confirmation</strong>, and its enabled state in nr_llm stays as it is.',
                        'image' => ShowcaseBlocks::screenshot('feature-skillspector-hide-confirm-78f023f9.webp', 'Hiding a skill is always your call', 'Confirmation dialog in TYPO3 asking whether to hide the php-modernization skill, with Cancel and Hide buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Skillspector',
                'items' => [
                    ['icon' => 'alert-triangle', 'title' => 'Fifteen built-in security rules', 'description' => 'Finds prompt injection, exposed keys, pipe-to-shell, fork bombs, exfiltration endpoints and destructive commands in the skill text and its code examples.'],
                    ['icon' => 'file-text', 'title' => 'Licence check for code', 'description' => 'When a skill ships code, Skillspector compares its declared licence with GPL-2.0-or-later and marks anything that needs a human decision.'],
                    ['icon' => 'search', 'title' => 'Works with NVIDIA SkillSpector', 'description' => 'If the NVIDIA SkillSpector binary is installed, its findings and risk score join the report. Without it, the built-in checks still run.'],
                    ['icon' => 'user', 'title' => 'An administrator decides', 'description' => 'Checks never enable, disable or hide a skill. An administrator reads the evidence and hides a skill only after a confirmation.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do I need?', 'answer' => 'TYPO3 v14.3 with PHP 8.4 and nr_llm 0.34, 0.35, 0.41.3 or a later 0.41 release, or 0.51.1 and every later release (tested up to 0.55.2), which stores the skills. The scheduler and the NVIDIA scanner are optional. Add the GitHub repository to Composer, require the package and run extension:setup.'],
                    ['question' => 'Does skill content leave our server?', 'answer' => 'Not by default. The built-in checks run locally, and a check never fetches or runs referenced scripts. Only the optional semantic analysis sends skill content to nr_llm’s default provider, and it is off by default.'],
                    ['question' => 'Can it run on a schedule?', 'answer' => 'Yes. skillspector:check is a normal console command for cron or a scheduler task. It refreshes every report and can email action messages to the addresses you set.'],
                    ['question' => 'How is it licensed?', 'answer' => 'Skillspector is GPL-2.0-or-later, like TYPO3. NVIDIA SkillSpector is a separate program that you install yourself if you want its results.'],
                ],
            ],
            'install' => ['header' => 'Install Skillspector', 'code' => implode("\n", ['composer config repositories.skillspector vcs https://github.com/dirnbauer/typo3-skillspector.git', 'composer require webconsulting/skillspector:^1.2', 'vendor/bin/typo3 extension:setup --extension=skillspector', '# Optional: the NVIDIA scanner', 'uv tool install git+https://github.com/NVIDIA/skillspector.git'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>Skillspector checks the agent skills that <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> by Netresearch DTT GmbH (now Lufox Digital GmbH) manages, and reviews them with the models configured there. Thank you very much for building and maintaining it.</p>'],
            'cta' => ['header' => 'Check your skills before you trust them', 'description' => 'Install Skillspector next to nr_llm and click Check all skills. Nothing is hidden until an administrator decides.', 'text' => 'Get Skillspector', 'link' => 'https://github.com/dirnbauer/typo3-skillspector'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function mcpServer(): array
    {
        return [
            'slug' => 'mcp-server',
            'product' => 'MCP Server',
            'badge' => 'MCP Server',
            'title' => 'MCP Server: connect your AI assistant to TYPO3',
            'navTitle' => 'AI connections via MCP Server',
            'description' => 'Connect Claude, Cursor or Codex to TYPO3 v14. 52 built-in MCP tools for pages, records and files, with OAuth login, workspace drafts and a CLI.',
            'abstract' => 'Connect Claude, Cursor or Codex to TYPO3. They get structured tools for pages, records and files, and on production every write lands in a workspace.',
            'hero' => [
                'header' => 'Let Claude and Cursor work safely in TYPO3',
                'subheadline' => 'Claude, Cursor and Codex get structured tools for pages, records and files. Writes follow TYPO3 permissions and, on production, land in a workspace first.',
                'primaryButton' => ['text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-mcp-server'],
                'secondaryButton' => ['text' => 'Compare agent paths', 'link' => '{{page:ai/netresearch-talk/agent-paths|ai}}'],
                'image' => ShowcaseBlocks::screenshot('feature-mcp-server-connect-756d6fe9.webp', 'Step-by-step setup for Claude, Cursor and Codex', 'MCP Server module, Connect a client tab: server URL with copy button and numbered steps to add TYPO3 to Claude.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Copy and paste is not an AI workflow', 'content' => '<p>Your team already works in Claude or Cursor, but TYPO3 content reaches them by copy and paste. Direct database access is out of the question. So the assistant guesses, and someone retypes its answer in the backend.</p>'],
            'tour' => [
                'header' => 'Connect, check, then let it work',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Tools',
                        'title' => 'Every tool a client sees and may use',
                        'description' => 'Filter the tool list by name. Badges mark tools that <strong>only read</strong>, change data, need an administrator or run only in development.',
                        'image' => ShowcaseBlocks::screenshot('feature-mcp-server-tools-6e2c532a.webp', 'Every tool a client sees and may use', 'Tools tab filtered by workspace: ListWorkspaces, PublishWorkspace, WorkspaceReview and more with read-only or writes badges.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Checks',
                        'title' => 'Connection checks that say how to fix things',
                        'description' => 'The server checks the /mcp endpoint, OAuth metadata, workspaces and the tools. Every result comes with <strong>what to do</strong> next.',
                        'image' => ShowcaseBlocks::screenshot('feature-mcp-server-check-4dc2eef3.webp', 'Connection checks that say how to fix things', 'Connection check tab with a status summary and a table of checks, each with a status badge, the result and a fix.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Drafts',
                        'title' => 'Agent edits wait in a workspace',
                        'description' => 'A change made through MCP arrives as a <strong>draft</strong> in the Staging workspace. It reaches the live site only when an editor publishes it.',
                        'image' => ShowcaseBlocks::screenshot('feature-mcp-server-draft-00b87879.webp', 'Agent edits wait in a workspace', 'Publish module dialog for the MCP Server page in Staging, with the meta description change as a word-by-word diff.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with MCP Server',
                'items' => [
                    ['icon' => 'plug', 'title' => 'Works with the AI you use', 'description' => 'Claude signs in over OAuth with your backend login. Cursor and Codex start the server locally. The module shows the steps.'],
                    ['icon' => 'git-branch', 'title' => 'Drafts before live content', 'description' => 'On production, every record write lands in a TYPO3 workspace. Editors review and publish, and clients only see stable live IDs.'],
                    ['icon' => 'list-checks', 'title' => 'Switch off what you don’t need', 'description' => 'A YAML manifest lists what each tool may touch. Remove database:write, and every writing tool stops. Outbound HTTP defaults to your own site.'],
                    ['icon' => 'terminal', 'title' => 'The same tools on the CLI', 'description' => 'Every tool also runs as a TYPO3 console command with JSON output, so scripts and CI pipelines use the same logic.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do we install?', 'answer' => 'Add the fork and the Abilities registry as Composer VCS repositories, require hn/typo3-mcp-server ^0.9 and run extension:setup. It needs TYPO3 v14.3 with workspaces and PHP 8.4. There is no TER release.'],
                    ['question' => 'Can the AI change live content?', 'answer' => 'Not on production: record writes land in a draft workspace and go live when someone publishes. On DDEV or in the Development context, writes go live by design for speed. Set localUnsafeMode to off to keep drafts everywhere.'],
                    ['question' => 'Which rights does a connected client get?', 'answer' => 'Exactly those of a TYPO3 backend user. Claude signs in through OAuth with PKCE; other clients use a personal access token. Page permissions, table rights, workspaces and the capability manifest apply to every call.'],
                    ['question' => 'Who maintains it, and under which licence?', 'answer' => 'It is a maintained fork of the TYPO3 MCP Server by Marco Pfeiffer (hauptsacheNet), under GPL-2.0-or-later. The fork adds the backend module, OAuth, the capability manifest and the Abilities bridge.'],
                ],
            ],
            'install' => ['header' => 'Install MCP Server', 'code' => implode("\n", ['composer config repositories.typo3-mcp-server vcs https://github.com/dirnbauer/typo3-mcp-server.git', 'composer config repositories.typo3-abilities vcs https://github.com/dirnbauer/typo3-abilities.git', 'composer require hn/typo3-mcp-server:^0.9', 'vendor/bin/typo3 extension:setup', '# Then open User > MCP Server in the backend.'])],
            // The fork's upstream: vendor/hn/typo3-mcp-server/composer.json (Marco Pfeiffer)
            // and README.md (a fork of hauptsacheNet/typo3-mcp-server, thanks to hauptsacheNet)
            'credits' => ['names' => ['Marco Pfeiffer', 'hauptsacheNet'], 'project' => 'The original TYPO3 MCP Server', 'link' => 'https://github.com/hauptsacheNet/typo3-mcp-server'],
            'cta' => ['header' => 'Connect your AI assistant to TYPO3', 'description' => 'Install the fork, open User > MCP Server and follow the steps for Claude, Cursor or Codex. On production, writes stay in workspaces.', 'text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-mcp-server'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function typo3Abilities(): array
    {
        return [
            'slug' => 'typo3-abilities',
            'product' => 'Abilities Registry',
            'badge' => 'Abilities Registry',
            'title' => 'Abilities Registry: control what agents may do',
            'navTitle' => 'Agent permissions with Abilities Registry',
            'description' => 'One typed registry of what your TYPO3 site can do. MCP, CLI, REST and the backend run each ability under one policy, with scopes and a trace log.',
            'abstract' => 'One list of what your installation can do, with scopes, risk tiers and a site-wide policy. Every surface runs it the same way and logs each attempt.',
            'hero' => [
                'header' => 'Decide what AI agents may do in TYPO3',
                'subheadline' => 'Describe an action once, with its input, scopes and risk. MCP, the CLI, REST and the backend then run it through the same checks and log every attempt.',
                'primaryButton' => ['text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-abilities'],
                'secondaryButton' => ['text' => 'See MCP tools', 'link' => '{{page:ai/mcp-server}}'],
                'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-registry-c4b411e5.webp', 'Every ability with its scopes and risk', 'Abilities registry with 13 abilities, risk badges from low to critical, scopes, side effects, surfaces and Run buttons.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every new protocol opens another door', 'content' => '<p>MCP, REST, webhooks and the CLI each get their own endpoints and their own checks. The rules drift apart, and nobody can say which agent did what. An audit then turns into guesswork.</p>'],
            'tour' => [
                'header' => 'Every ability, its rules and its traces',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Catalogue',
                        'title' => 'One catalogue of everything the site can do',
                        'description' => 'Abilities, MCP tools, skills and console commands in one list. Each entry says <strong>how to call it</strong> on every surface.',
                        'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-catalogue-6541f127.webp', 'One catalogue of everything the site can do', 'Catalogue filtered by publish with abilities, MCP tools, skills and CLI rows; workspace/publish shows five invocations.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Approval',
                        'title' => 'Risky actions need a person’s approval',
                        'description' => 'The site policy marks <strong>high-risk</strong> abilities as review required. Here a person approves; tokens and agents never can.',
                        'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-review-acc94ad6.webp', 'Risky actions need a person’s approval', 'Run tab with the Delete page ability selected, its input form, the Approve review checkbox and the Execute button.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Traces',
                        'title' => 'Every attempt is traced, denials included',
                        'description' => 'Each run records the ability, surface, outcome, duration, backend user id and input. <strong>Denied</strong> attempts stay in the log for audits.',
                        'image' => ShowcaseBlocks::screenshot('feature-typo3-abilities-traces-878eacc5.webp', 'Every attempt is traced, denials included', 'Traces table, newest first, with ok and failed runs from MCP and CLI, durations, backend user ids and JSON inputs.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Abilities Registry',
                'items' => [
                    ['icon' => 'shield-check', 'title' => 'One rulebook for every surface', 'description' => 'MCP, CLI, REST, webhooks and the backend call one executor: policy, input check, scopes, permissions, then an output check.'],
                    ['icon' => 'user-check', 'title' => 'People approve the risky actions', 'description' => 'Mark high-risk abilities as review required. They run only after a person approves, never on a token’s or an agent’s word.'],
                    ['icon' => 'scroll-text', 'title' => 'A trace for every attempt', 'description' => 'Allowed, denied or failed, each run records the ability, surface, input, outcome, duration and backend user.'],
                    ['icon' => 'compass', 'title' => 'One catalogue agents can read', 'description' => 'Agents find abilities, MCP tools, skills, REST endpoints and console commands in one list, with how to call each.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v14.3 on PHP 8.4 or 8.5, installed with Composer from GitHub. Everything else is optional: the MCP Server, EXT:reactions, workspaces and skill extensions each add a surface when present.'],
                    ['question' => 'Can an agent approve its own risky action?', 'answer' => 'No. A review-required ability runs only with a human approval: the --approve-review flag on the CLI or the checkbox in the backend module. REST, MCP and webhook calls cannot approve, and REST answers 409.'],
                    ['question' => 'What do tokens and traces store?', 'answer' => 'Tokens are saved as SHA-256 hashes, and the plaintext is shown once. Traces record the ability, surface, input, outcome, duration and backend user id. They are pruned after 30 days by default.'],
                    ['question' => 'How does it compare with WordPress?', 'answer' => 'It follows the vocabulary and REST layout of the WordPress Abilities API from core 6.9. It adds scopes, risk tiers, side effects and a site-wide policy. The licence is GPL-2.0-or-later.'],
                ],
            ],
            'install' => ['header' => 'Install Abilities Registry', 'code' => implode("\n", ['composer config repositories.typo3-abilities vcs https://github.com/dirnbauer/typo3-abilities.git', 'composer require webconsulting/typo3-abilities:^1.3', 'vendor/bin/typo3 extension:setup --extension=abilities', 'vendor/bin/typo3 abilities:list'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>The ability catalogue also lists the agent skills of <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> by Netresearch DTT GmbH (now Lufox Digital GmbH). Thank you very much for this shared AI foundation for TYPO3.</p>'],
            'cta' => ['header' => 'Give agents rules before you give them access', 'description' => 'Register an ability once, and MCP, the CLI, REST and the backend follow the same policy. Every attempt lands in the trace log.', 'text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-abilities'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function sgApicore(): array
    {
        return [
            'slug' => 'sg-apicore',
            'product' => 'sg_apicore',
            'badge' => 'sg_apicore',
            'title' => 'sg_apicore: a documented REST API for TYPO3',
            'navTitle' => 'REST API with sg_apicore',
            'description' => 'Build REST APIs in TYPO3 with PHP attributes: live Swagger docs, token or user login, scopes, rate limits, Auto-CRUD for tables and MCP tools.',
            'abstract' => 'sg_apicore turns TYPO3 content into a REST API with live Swagger docs, token login, scopes and rate limits. The same endpoints also work as MCP tools.',
            'hero' => [
                'header' => 'Give apps and partners a documented TYPO3 API',
                'subheadline' => 'Add one PHP attribute per endpoint and get routing, token login, rate limits and live OpenAPI docs. Apps and partners read TYPO3 content without scraping.',
                'primaryButton' => ['text' => 'Get sg_apicore', 'link' => 'https://gitlab.sgalinski.de/typo3/sg_apicore'],
                'secondaryButton' => ['text' => 'See live docs', 'link' => '/api/public/v1/docs/ui'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-sg-apicore-swagger-825aba22.webp', 'Live API docs, generated from your code', 'Swagger UI for the public v1 API in the light theme, with pages, System, tt_content, MCP and OpenAPI endpoint groups.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Apps need data, not rendered pages', 'content' => '<p>A mobile app, a partner portal or an AI agent needs clean JSON, not HTML. Every hand-built endpoint needs its own login, limits and documentation. Partners wait for specs that are outdated when they arrive.</p>'],
            'tour' => [
                'header' => 'Documented endpoints you can try',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Try it',
                        'title' => 'Try a request in the browser',
                        'description' => 'A filtered <strong>GET /pages</strong> returns the lab’s feature pages as JSON, with pagination and rate-limit headers.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-sg-apicore-try-it-7cb535e5.webp', 'Try a request in the browser', 'Swagger UI server response: HTTP 200 with a JSON list of five feature pages (uid, title, slug) and the response headers.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'CRUD',
                        'title' => 'Full CRUD for a table, behind a token',
                        'description' => 'One registration exposes <strong>tt_content</strong> for list, read, create, update and delete. Every call needs a partner token with the right scope.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-sg-apicore-crud-a65b3316.webp', 'Full CRUD for a table, behind a token', 'Swagger UI tt_content group of the partner API with GET, POST, PATCH and DELETE operations, each with a lock icon.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Endpoints',
                        'title' => 'Every endpoint with its login and MCP tool',
                        'description' => 'Method, path, API version, login mode and scopes per endpoint, and whether it is <strong>exposed as an MCP tool</strong>.',
                        'image' => ShowcaseBlocks::screenshot('feature-sg-apicore-endpoints-7a010ef7.webp', 'Every endpoint with its login and MCP tool', 'API Core Endpoints table with method badges, paths, API and version badges, auth modes, MCP tool names and scopes.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with sg_apicore',
                'items' => [
                    ['icon' => 'book-open', 'title' => 'Docs that stay in sync', 'description' => 'Swagger UI and OpenAPI 3.0 JSON are generated from your PHP attributes and TCA labels. Partners try calls in the browser.'],
                    ['icon' => 'key-round', 'title' => 'Access by token, login or session', 'description' => 'Public, machine tokens, user login with refresh tokens, or a backend session. Require scopes per endpoint and allow only listed origins.'],
                    ['icon' => 'database', 'title' => 'Table endpoints without controllers', 'description' => 'Register a table to get list, get, create, update and delete. Writes run through DataHandler, so hooks and history still work.'],
                    ['icon' => 'bot', 'title' => 'Endpoints double as AI tools', 'description' => 'Each API serves its endpoints as MCP tools, through the same router and login. This lab exposes 22 of them.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'How much work is the first endpoint?', 'answer' => 'Tag a controller with sg_apicore.router, add #[ApiRoute] to a method and open /api/public/v1/docs/ui. A table becomes a resource with one registerResource() call and no controller.'],
                    ['question' => 'Which TYPO3 and PHP versions?', 'answer' => 'Version 3.2.0 supports TYPO3 12.3 to 14.3 on PHP 8.2 or newer, and this lab runs it on TYPO3 v14.3 with PHP 8.5. It is published by sgalinski under GPL-2.0-or-later.'],
                    ['question' => 'How do we keep the API safe?', 'answer' => 'Pick an auth mode per API or endpoint and require scopes. CORS denies other origins unless you list them. Rate limits answer with HTTP 429, and logs mask tokens, passwords and cookies.'],
                    ['question' => 'Can AI agents use the same endpoints?', 'answer' => 'Yes. Each API serves its endpoints as MCP tools over JSON-RPC at /api/{api}/v{version}/mcp, through the same router and login. A denylist or #[ApiMcp(exclude: true)] keeps an endpoint out.'],
                ],
            ],
            'install' => ['header' => 'Install sg_apicore', 'code' => implode("\n", ['composer require sgalinski/sg-apicore', 'vendor/bin/typo3 extension:setup --extension=sg_apicore', '# Swagger UI of the public API: /api/public/v1/docs/ui'])],
            // vendor/sgalinski/sg-apicore/composer.json and ext_emconf.php
            'credits' => ['names' => ['Stefan Galinski'], 'project' => 'sg_apicore', 'link' => 'https://gitlab.sgalinski.de/typo3/sg_apicore'],
            'cta' => ['header' => 'Open your content to apps and partners', 'description' => 'Install sg_apicore, register an API and share the Swagger link. Scopes, rate limits and request IDs are already in place.', 'text' => 'Get sg_apicore', 'link' => 'https://gitlab.sgalinski.de/typo3/sg_apicore'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function agentNexus(): array
    {
        return [
            'slug' => 'agent-nexus',
            'product' => 'Agent Nexus',
            'badge' => 'Agent Nexus',
            'title' => 'Agent Nexus: six agent protocols on your TYPO3',
            'navTitle' => 'Agent protocols with Agent Nexus',
            'description' => 'Run A2UI, AG-UI, A2A, UCP, AP2 and Poppy on your own TYPO3 site. Public endpoints, animated protocol cards, demo widgets, a traffic log and approval before every write.',
            'abstract' => 'Agent Nexus runs six agent protocols on your TYPO3 site, with animated protocol demos, endpoints and a traffic log. Every write waits for a person, and every payment is simulated.',
            'hero' => [
                'header' => 'Run six agent protocols on your own TYPO3',
                'subheadline' => 'A2UI, AG-UI, A2A, UCP, AP2 and Poppy each get public endpoints, a visual overview and a working demo. Nothing is charged, and every write waits for approval.',
                'primaryButton' => ['text' => 'Get Agent Nexus', 'link' => 'https://github.com/dirnbauer/typo3-agent-nexus'],
                'secondaryButton' => ['text' => 'Try the demos', 'link' => 't3://page?uid=1400'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-agent-nexus-stage-24bfd54e.webp', 'Six agent protocols on one stage', 'Modernised Agent Nexus landing page with a dark 3D orbital animation linking A2UI, AG-UI, A2A, UCP, AP2 and Poppy around TYPO3.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Agent protocols are hard to judge from slides', 'content' => '<p>Clients ask what A2A, AG-UI or UCP would mean for their site. The specifications keep moving, and a slide cannot show a real request or an approval step. You need something that runs on TYPO3 and that you can inspect.</p>'],
            'tour' => [
                'header' => 'Six protocols to inspect in the browser',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Protocol hub',
                        'title' => 'Six protocol cards with live 3D visual loops',
                        'description' => 'Each card previews what the protocol does, lists its <strong>specification version and endpoints</strong>, and links straight to the interactive demo.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-agent-nexus-hub-ed95db24.webp', 'Six protocol cards with live 3D visual loops', 'Agent Nexus protocol cards for A2UI, AG-UI and A2A, each topped with a dark 3D visual loop, endpoint list and live demo link.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'A2UI',
                        'title' => 'The agent builds the form, TYPO3 renders it',
                        'description' => 'One sentence in, a working form out. TYPO3 draws only components from its <strong>trusted catalogue</strong> and drops everything else.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-agent-nexus-a2ui-form-5edb828e.webp', 'The agent builds the form, TYPO3 renders it', 'A2UI widget on a TYPO3 page with the request for a project quote and the form the agent generated from it.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'AG-UI',
                        'title' => 'Watch the agent work, then approve',
                        'description' => 'The run arrives as a <strong>stream of typed events</strong>. Before anything is sent, the assistant stops and waits for your approval.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-agent-nexus-agui-approval-c2465592.webp', 'Watch the agent work, then approve', 'AG-UI assistant recommending the Team plan, with a plan comparison, an approval card and the live list of protocol events.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'UCP',
                        'title' => 'A shopping agent that waits for your OK',
                        'description' => 'The agent reads the shop profile and builds a priced cart from the <strong>real catalogue</strong>. Nothing is ordered until a person approves.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-agent-nexus-ucp-checkout-399edaa8.webp', 'A shopping agent that waits for your OK', 'UCP checkout demo with the shopping agent’s steps, a cart for a Pro licence and an Approve this order box.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Traffic log',
                        'title' => 'Every request, response and event on record',
                        'description' => 'The <strong>traffic log</strong> lists each exchange with caller, status, timing and events. Personal data is masked before it is stored.',
                        'image' => ShowcaseBlocks::screenshot('feature-agent-nexus-traffic-4e27c05e.webp', 'Every request, response and event on record', 'Agent Nexus traffic log in TYPO3, filtered to the frontend widgets, with the latest A2UI, AG-UI and UCP requests, status codes, durations and event counts.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Agent Nexus',
                'items' => [
                    ['icon' => 'globe', 'title' => 'Six protocols, current specs', 'description' => 'A2A 1.0, AG-UI 1.0, A2UI v0.9.1, UCP 2026-08-25, AP2 v0.2.0 and Poppy draft 0.1. Payloads are tested against their official schemas.'],
                    ['icon' => 'shield-check', 'title' => 'A person approves every write', 'description' => 'AG-UI stops for approval, UCP completes a checkout only after the visitor agrees, and AP2 verifies signed mandates. Payments are always simulated.'],
                    ['icon' => 'history', 'title' => 'Every request on record', 'description' => 'The traffic log keeps each request, response and streamed event. Names, email addresses, phone numbers and postal addresses are masked first.'],
                    ['icon' => 'monitor', 'title' => 'Visual demos editors can place', 'description' => 'Each protocol has a live demo widget and a looping 3D visual overview with pause and reduced-motion controls, styled with your theme tokens.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Do we need a language model?', 'answer' => 'No. Without nr_llm, every protocol runs a deterministic script, the same one the tests check. With nr_llm, you switch the model on per protocol and set a daily budget.'],
                    ['question' => 'Is it safe on a public site?', 'answer' => 'The endpoints are public by design, rate-limited per client and validated. Keep the two \'really apply\' switches off, set a storage folder, limit who opens the inspector and schedule the cleanup command.'],
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v14.3.7 or later and PHP 8.4 with ext-openssl, plus fluid_styled_content. Add the GitHub repository to Composer and run extension:setup. One command, agentnexus:seed-site, builds the whole demo site.'],
                    ['question' => 'How is it licensed?', 'answer' => 'Agent Nexus is GPL-2.0-or-later. The official specification schemas used by its tests keep their own licences, Apache-2.0 and MIT, stated next to each set.'],
                ],
            ],
            'install' => ['header' => 'Install Agent Nexus', 'code' => implode("\n", ['composer config repositories.agent-nexus vcs https://github.com/dirnbauer/typo3-agent-nexus.git', 'composer require webconsulting/agent-nexus:^4.0', 'vendor/bin/typo3 extension:setup', 'vendor/bin/typo3 cache:flush', '# Optional: build the demo site', 'vendor/bin/typo3 agentnexus:seed-site --base=https://example.com/'])],
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-llm', 'link' => 'https://github.com/lufox-digital/t3x-nr-llm', 'text' => '<p>When <a href="https://github.com/lufox-digital/t3x-nr-llm">nr-llm</a> by Netresearch DTT GmbH (now Lufox Digital GmbH) is installed, the Agent Nexus widgets answer with a real language model. Thank you very much for this shared AI foundation for TYPO3.</p>'],
            'cta' => ['header' => 'Show your next client a working agent', 'description' => 'Install Agent Nexus, run the seed command and explore all six protocol demos. Every checkout and payment stays simulated.', 'text' => 'Get Agent Nexus', 'link' => 'https://github.com/dirnbauer/typo3-agent-nexus'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function agentation(): array
    {
        return [
            'slug' => 'agentation',
            'product' => 'Agentation',
            'badge' => 'Agentation',
            'title' => 'Agentation: show coding agents what to fix',
            'navTitle' => 'Visual feedback with Agentation',
            'description' => 'Click an element on a TYPO3 page or backend screen and write a note. Your coding agent gets it over MCP with selector, page and computed styles.',
            'abstract' => 'With Agentation, backend users click an element in the TYPO3 frontend or backend and write a note. Claude Code, Cursor or another MCP agent gets it with selector and styles.',
            'hero' => [
                'header' => 'Show your coding agent exactly what to fix',
                'subheadline' => 'Click an element on a TYPO3 page or backend screen and write a note. Your coding agent receives it with the selector, page and computed styles.',
                'primaryButton' => ['text' => 'Get Agentation', 'link' => 'https://github.com/dirnbauer/typo3-agentation'],
                'secondaryButton' => ['text' => 'Read the manual', 'link' => 'https://github.com/dirnbauer/typo3-agentation/tree/main/Documentation'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-agentation-frontend-note-70e2f466.webp', 'Notes pinned to the exact element', 'Agentation feedback draft attached to the current Desiderio homepage headline beside an agency team photo.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Feedback gets lost before it reaches the agent', 'content' => '<p>Clients and editors describe problems in words, like the button on the right or the heading that looks off. Your coding agent has to guess the element and the file. Screenshots in a chat lose the selector and the styles.</p>'],
            'tour' => [
                'header' => 'Point, write, send it to your agent',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Backend',
                        'title' => 'Feedback on backend screens as well',
                        'description' => 'The same toolbar runs inside <strong>backend modules</strong>, so editors can mark up the page module, record forms or your own modules.',
                        'image' => ShowcaseBlocks::screenshot('feature-agentation-backend-note-30e21524.webp', 'Feedback on backend screens as well', 'TYPO3 page module with the updated Desiderio preview and an unsent Agentation feedback note attached to the content.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Setup',
                        'title' => 'Connect your coding agent in one step',
                        'description' => 'Copy the <strong>MCP configuration</strong> or the claude mcp add command, check the status and manage stored notes in one module.',
                        'image' => ShowcaseBlocks::screenshot('feature-agentation-module-e37c0aeb.webp', 'Connect your coding agent in one step', 'System > Agentation module with the MCP server configuration, a Claude Code command and status checks.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Agentation',
                'items' => [
                    ['icon' => 'message-circle', 'title' => 'Point instead of describe', 'description' => 'Click an element or select text and write a note. The toolbar records the selector, the page and the computed styles.'],
                    ['icon' => 'handshake', 'title' => 'Works with your coding agent', 'description' => 'Claude Code, Cursor, Windsurf, Zed, Continue or any other MCP agent. Copy the configuration, the claude mcp add command or the Cursor link.'],
                    ['icon' => 'lock', 'title' => 'Invisible to your visitors', 'description' => 'Only logged-in backend users who switch it on see the toolbar. By default it loads only in the Development context, never in production.'],
                    ['icon' => 'shield', 'title' => 'Keys stay on the server', 'description' => 'Same-origin proxies let HTTPS pages reach a local agentation-mcp server. An Agentation API key is added on the server and never reaches the browser.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Can visitors see the toolbar?', 'answer' => 'No. It needs a backend login, a per-user switch and, on the frontend, the Admin Panel option. Pages that carry the toolbar are never cached, so no visitor receives one.'],
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v14.3 with the Admin Panel and PHP 8.4. The toolbar bundle is built and committed, so your installation needs no Node.js. Add the GitHub repository to Composer and require the package.'],
                    ['question' => 'Where are the notes stored?', 'answer' => 'On an agentation-mcp server that your coding agent starts on your computer, or in the Agentation cloud when you set an API key. System > Agentation lists stored notes and deletes them.'],
                    ['question' => 'How is it licensed?', 'answer' => 'The TYPO3 extension is GPL-2.0-or-later. It bundles the upstream Agentation toolbar, which has its own licence, PolyForm Shield 1.0.0. Check that it fits how you use it.'],
                ],
            ],
            'install' => ['header' => 'Install Agentation', 'code' => implode("\n", ['composer config repositories.agentation vcs https://github.com/dirnbauer/typo3-agentation.git', 'composer require webconsulting/agentation:^1.5', '# Register the MCP server with your coding agent, for example Claude Code:', 'claude mcp add agentation -- npx -y agentation-mcp server'])],
            'cta' => ['header' => 'Turn page feedback into precise tasks', 'description' => 'Install Agentation, register the MCP server with your agent and switch the toolbar on in User Settings. Your next note arrives with its selector.', 'text' => 'Get Agentation', 'link' => 'https://github.com/dirnbauer/typo3-agentation'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function llmsTxt(): array
    {
        return [
            'slug' => 'llms-txt',
            'product' => 'llms.txt',
            'badge' => 'llms.txt',
            'title' => 'llms.txt: your site explained to AI agents',
            'navTitle' => 'AI discovery with llms.txt',
            'description' => 'Serve /llms.txt and /agents.md for every TYPO3 site and language. Both come from your page tree, so AI agents find your content and interfaces.',
            'abstract' => 'Every TYPO3 site and language serves an llms.txt and an agents.md, built from the page tree and site configuration. AI agents learn what the site offers and how to use it.',
            'hero' => [
                'header' => 'Tell AI agents what your site offers',
                'subheadline' => 'Every TYPO3 site and language gets an llms.txt and an agents.md, built from the page tree. Edit a page description, and the next request shows it.',
                'primaryButton' => ['text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-llms-txt'],
                'secondaryButton' => ['text' => 'Open llms.txt', 'link' => '/llms.txt'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-llms-txt-llms-7beba7eb.webp', 'Your site as a map for AI agents', 'The llms.txt of the lab site: site title, summary, a pointer to agents.md and link lists with descriptions per section.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'AI tools guess what your site is about', 'content' => '<p>AI answers and browser agents read your site without a map. They scrape menus, miss key pages and never learn about your API. A hand-written llms.txt goes stale with the next new page.</p>'],
            'tour' => [
                'header' => 'What AI agents read about your site',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'agents.md',
                        'title' => 'An operating guide for agents',
                        'description' => 'agents.md lists the <strong>machine interfaces your installation really has</strong>: MCP server, abilities with risk tiers, sitemap and paid content.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-llms-txt-agents-md-f6b3479a.webp', 'An operating guide for agents', 'The agents.md of the lab site: MCP endpoint, abilities registry with REST and CLI access, and abilities with risk tiers.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Per language',
                        'title' => 'One file for every language',
                        'description' => 'Each language base serves its own llms.txt, with <strong>translated titles, descriptions and URLs</strong> from the site’s router.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-llms-txt-per-language-53a2343f.webp', 'One file for every language', 'German llms.txt of the lab site with a German summary, German section titles and links to /de/ pages.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Page fields',
                        'title' => 'Editors steer it through page properties',
                        'description' => 'The root page’s <strong>description becomes the summary</strong>, and each page’s title and description become its link. No extra fields to fill.',
                        'image' => ShowcaseBlocks::screenshot('feature-llms-txt-source-fields-66debb68.webp', 'Editors steer it through page properties', 'TYPO3 page properties of the root page, SEO tab, with the description that llms.txt prints as its summary.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with llms.txt',
                'items' => [
                    ['icon' => 'file-text', 'title' => 'Two files, no upkeep', 'description' => 'llms.txt lists your content, and agents.md explains your machine interfaces. Both are built on request from the page tree and site configuration.'],
                    ['icon' => 'globe', 'title' => 'One file per site and language', 'description' => 'Every site and language base serves its own files, with URLs from the site’s router. Hidden, timed-out and noindex pages stay out.'],
                    ['icon' => 'settings', 'title' => 'Lists only what you have', 'description' => 'agents.md names the MCP server, the abilities registry, the sitemap and paid content only when those extensions are installed.'],
                    ['icon' => 'search', 'title' => 'Agents find it from any page', 'description' => 'Every page of the site sends a Link header that points to its llms.txt, as the proposal recommends. Both files carry noindex.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Do we have to configure anything?', 'answer' => 'No. After installation, every site serves both files. Two optional site settings switch a site off or add page types, and an optional site set makes them editable in the backend.'],
                    ['question' => 'Which pages appear?', 'answer' => 'Visible first-level pages become sections, with their visible children as links, up to 25 per section. Hidden, timed-out, noindex and nav-hidden pages never appear.'],
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v14.3 with PHP 8.4 and EXT:seo, which adds the SEO title and noindex fields. The MCP server and the abilities registry are optional; agents.md mentions them only when installed.'],
                    ['question' => 'What licence, and what does it store?', 'answer' => 'It is GPL-2.0-or-later, like TYPO3. It adds no database tables and writes nothing to disk, because both files are generated for each request.'],
                ],
            ],
            'install' => ['header' => 'Install llms.txt', 'code' => implode("\n", ['composer config repositories.typo3-llms-txt vcs https://github.com/dirnbauer/typo3-llms-txt.git', 'composer require webconsulting/typo3-llms-txt:^1.2', 'vendor/bin/typo3 extension:setup --extension=llms_txt', '# Preview what a site serves', 'vendor/bin/typo3 llmstxt:dump <site-identifier> llms.txt'])],
            'cta' => ['header' => 'Publish a site guide for AI agents', 'description' => 'Install the extension and open /llms.txt on your site. Your page titles and descriptions do the rest.', 'text' => 'Get the extension', 'link' => 'https://github.com/dirnbauer/typo3-llms-txt'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function innesto(): array
    {
        return [
            'slug' => 'innesto',
            'product' => 'Innesto',
            'badge' => 'Innesto',
            'title' => 'Innesto: shadcn/ui components as TYPO3 elements',
            'navTitle' => 'New elements with Innesto',
            'description' => 'Innesto turns shadcn/ui and Magic UI registry components into TYPO3 content elements in your Desiderio theme. 19 elements ship ready to use.',
            'abstract' => 'Innesto brings shadcn/ui registry components into TYPO3 as content elements that editors fill in. They use Desiderio’s tokens, so every theme preset and dark mode works.',
            'hero' => [
                'header' => 'Registry components as elements editors fill in',
                'subheadline' => 'Innesto ships 19 finished elements, from stats cards to a terminal. One command turns a new registry component into a content element.',
                'primaryButton' => ['text' => 'View on GitHub', 'link' => 'https://github.com/dirnbauer/innesto'],
                'secondaryButton' => ['text' => 'Open the demo', 'link' => '{{page:desiderio/innesto/demo}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-innesto-demo-6956bf69.webp', 'A logo marquee and stats cards from Innesto', 'Innesto demo page with a logo marquee and three stats cards with sparklines for daily event volume.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Good components, written for React', 'content' => '<p>shadcn/ui and Magic UI publish hundreds of polished components. They are written for React, so a TYPO3 project rebuilds each one by hand: markup, styles, fields and a backend preview. Then the copy drifts away from your theme.</p>'],
            'tour' => [
                'header' => 'From the registry to the page',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Stats',
                        'title' => 'Fifteen stats elements from blocks.so',
                        'description' => 'The complete <strong>blocks.so stats family</strong> ships as content elements: progress bars, status cards, usage breakdowns and charts.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-innesto-stats-06b8afe7.webp', 'Fifteen stats elements from blocks.so', 'Innesto stats elements: a segmented bar for 14.2 M of 20 M events and three cards with quarterly goals per region.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Content wizard',
                        'title' => 'Editors pick them from the wizard',
                        'description' => 'Each element arrives with an icon, a description and a <strong>backend preview</strong>, grouped next to Desiderio’s own elements.',
                        'image' => ShowcaseBlocks::screenshot('feature-innesto-wizard-0b523dc9.webp', 'Editors pick them from the wizard', 'TYPO3 content wizard with the Stats group open, listing 15 Innesto stats elements with icons and descriptions.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dark mode',
                        'title' => 'Every theme preset, light and dark',
                        'description' => 'The elements paint only with <strong>Desiderio tokens</strong>, so they follow every theme preset and dark mode.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-innesto-dark-af370a04.webp', 'Every theme preset, light and dark', 'Innesto status cards with quarterly goals and an invoice preview, both in dark mode.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Innesto',
                'items' => [
                    ['icon' => 'component', 'title' => 'Nineteen finished elements', 'description' => 'Marquee, terminal, orbiting circles, case studies and 15 stats elements. Each has fields, a backend preview and demo content.'],
                    ['icon' => 'terminal', 'title' => 'One command per new element', 'description' => 'innesto:add fetches a registry item, converts its CSS to Desiderio tokens and writes fields, template, preview, labels and icon.'],
                    ['icon' => 'sun', 'title' => 'Follows your theme', 'description' => 'The elements use only Desiderio’s semantic tokens. A new theme preset or dark mode restyles them with no extra work.'],
                    ['icon' => 'code', 'title' => 'No React in the frontend', 'description' => 'Templates are Fluid 5, CSS and SVG. Only the area chart needs a small script, and there is no frontend build step.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What do I need?', 'answer' => 'TYPO3 v14.3 with PHP 8.4, Content Blocks 2.4 and Desiderio 4.3 or newer. Add the Innesto site set to a site, and its elements appear in the content wizard.'],
                    ['question' => 'Is an added element finished right away?', 'answer' => 'It writes everything a content element needs and a first template. Turning React state into Fluid and choosing the fields is a finishing pass, by hand or with the --ai option and the Claude CLI.'],
                    ['question' => 'Does the site call the registries?', 'answer' => 'No. Only innesto:add fetches registry data, on the command line. Pages render from local Fluid templates, CSS and SVG.'],
                    ['question' => 'How is it licensed?', 'answer' => 'Innesto is GPL-2.0-or-later. The grafted components come from Magic UI and blocks.so under the MIT licence, and the repository keeps their upstream source.'],
                ],
            ],
            'install' => ['header' => 'Install Innesto', 'code' => implode("\n", ['composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer config repositories.innesto vcs https://github.com/dirnbauer/innesto.git', 'composer require webconsulting/innesto:^2.3', 'vendor/bin/typo3 extension:setup', '# Add webconsulting/innesto to dependencies in config/sites/<site>/config.yaml.', '# Turn a new registry component into a content element:', 'vendor/bin/typo3 innesto:add magicui/marquee --key partner-marquee'])],
            'cta' => ['header' => 'Try the elements on the demo page', 'description' => 'The demo page shows six of the 19 elements with demo content. Switch to dark mode, and they follow.', 'text' => 'Open the demo', 'link' => '{{page:desiderio/innesto/demo}}'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function news(): array
    {
        return [
            'slug' => 'news',
            'product' => 'News',
            'badge' => 'News',
            'title' => 'News: articles and releases in your theme',
            'navTitle' => 'Articles with News',
            'description' => 'Georg Ringer’s News extension for TYPO3 v14 with Desiderio templates: the list, the article and the page numbers follow your theme, light and dark.',
            'abstract' => 'EXT:news keeps articles with dates, categories, tags and content elements. Desiderio’s templates give the list, the article and the page numbers your theme.',
            'hero' => [
                'header' => 'News and releases that look like your site',
                'subheadline' => 'Editors write articles with a teaser, a date and content elements. Desiderio styles the list, the article and the page numbers.',
                'primaryButton' => ['text' => 'Get the templates', 'link' => 'https://github.com/dirnbauer/desiderio'],
                'secondaryButton' => ['text' => 'Read the news', 'link' => '{{page:news}}'],
                'image' => ShowcaseBlocks::screenshot('frontend-feature-news-list-0bd7324f.webp', 'The news list in your theme', 'Desiderio news list with page numbers and six article cards, each with a date, a title, a teaser and a Read more link.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every news list gets styled again', 'content' => '<p>EXT:news is the standard for articles in TYPO3, but its default templates bring their own look. Someone rebuilds the list, the article and the page numbers on every project, and again after each redesign.</p>'],
            'tour' => [
                'header' => 'From the record to the article',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Article',
                        'title' => 'Articles open with date and teaser',
                        'description' => 'The article shows a <strong>featured badge, the date, the title and the teaser</strong>, followed by its content elements.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-news-article-8d8836f7.webp', 'Articles open with date and teaser', 'News article “Desiderio 2.6 adds theme presets per page” with a Featured badge, the date, a teaser and an At a glance box.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Backend',
                        'title' => 'Editors write in a familiar form',
                        'description' => 'Each article is a record with <strong>tabs for content elements, media, categories and relations</strong>. A switch marks top news.',
                        'image' => ShowcaseBlocks::screenshot('feature-news-record-3d1d82cc.webp', 'Editors write in a familiar form', 'TYPO3 form of a news article with tabs for content elements, media, categories and relations, and the Top news switch.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Dark mode',
                        'title' => 'The same list in dark mode',
                        'description' => 'Cards, badges and page numbers use the <strong>theme tokens</strong>, so the list follows every theme preset and dark mode.',
                        'image' => ShowcaseBlocks::screenshot('frontend-feature-news-dark-a3315d18.webp', 'The same list in dark mode', 'The Desiderio news list in dark mode with page numbers and six article cards with dates and Featured badges.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with News',
                'items' => [
                    ['icon' => 'file-text', 'title' => 'Articles with content elements', 'description' => 'An article is more than one text field. Editors add text, images and other content elements, as they do on a page.'],
                    ['icon' => 'tag', 'title' => 'Categories, tags and top news', 'description' => 'Sort articles into categories and tags, and mark important ones as top news. Lists can filter by each of them.'],
                    ['icon' => 'globe', 'title' => 'Readable URLs', 'description' => 'Articles get speaking URLs such as /news/article/<title>/ through a route enhancer, so links stay short and stable.'],
                    ['icon' => 'sparkles', 'title' => 'Styled by your theme', 'description' => 'Desiderio ships templates for the list, the article and the page numbers. A new theme preset restyles them without CSS work.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Which versions does the lab run?', 'answer' => 'News 14.1.3 on TYPO3 v14.3 and PHP 8.5. The extension supports TYPO3 v13.4 and v14.3 on PHP 8.2 to 8.5.'],
                    ['question' => 'How do we add the templates?', 'answer' => 'Install Desiderio and add the webconsulting/desiderio-news site set to your site. The list and detail pages are site settings.'],
                    ['question' => 'What does it cost?', 'answer' => 'Nothing. EXT:news and Desiderio are free and open source under GPL-2.0-or-later.'],
                    ['question' => 'Where are the articles stored?', 'answer' => 'In your TYPO3 database, as records in a storage folder. Editors manage, translate and stage them in workspaces like other records.'],
                ],
            ],
            'install' => ['header' => 'Install News with the templates', 'code' => implode("\n", ['composer config repositories.desiderio vcs https://github.com/dirnbauer/desiderio.git', 'composer config repositories.visual-editor-enhancements vcs https://github.com/dirnbauer/typo3-visual-editor-enhancements.git', 'composer require georgringer/news:^14.1 webconsulting/desiderio', 'vendor/bin/typo3 extension:setup', '# Add webconsulting/desiderio-news to dependencies in config/sites/<site>/config.yaml,', '# then set news.pages.list and news.pages.detail in the site settings.'])],
            // vendor/georgringer/news/composer.json and ext_emconf.php
            'credits' => ['names' => ['Georg Ringer'], 'project' => 'EXT:news', 'link' => 'https://github.com/georgringer/news'],
            'cta' => ['header' => 'See the templates on real articles', 'description' => 'The news page lists 22 demo articles with page numbers. Open one, then switch to dark mode.', 'text' => 'Read the news', 'link' => '{{page:news}}'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function contextEditRecords(): array
    {
        return [
            'slug' => 'context-edit-records',
            'product' => 'Context Edit Records',
            'badge' => 'Context editing',
            'title' => 'Context Edit Records: edit beside the list',
            'navTitle' => 'Quick edits from the list',
            'description' => 'Edit any record in a side panel from the TYPO3 v14 Records module: news, pages or addresses. The list stays open next to the form.',
            'abstract' => 'TYPO3 v14 brought a side panel for editing. Context Edit Records opens it from every record list, so editors keep their place in long lists.',
            'hero' => [
                'header' => 'Edit records without losing your place',
                'subheadline' => 'Click Edit in the Records module, and the form opens in a side panel. Save, close, and the list is where you left it.',
                'primaryButton' => ['text' => 'View on GitHub', 'link' => 'https://github.com/georgringer/context_edit_records'],
                'secondaryButton' => ['text' => 'See record views', 'link' => '{{page:extensions/records-list}}'],
                'image' => ShowcaseBlocks::screenshot('feature-context-edit-records-news-0d9e9c5c.webp', 'A news article open beside the list', 'TYPO3 Records module with the news list on the left and a news article open for editing in a side panel.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'Every edit leaves the list', 'content' => '<p>In the Records module, the Edit button opens the full form and the list disappears. After saving, editors go back, scroll down again and look for the next record. In a folder with 300 addresses, that adds up.</p>'],
            'tour' => [
                'header' => 'One panel for every record type',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Pages',
                        'title' => 'Page properties in the same panel',
                        'description' => 'Pages open their <strong>properties</strong> in the panel, with every tab of the full form.',
                        'image' => ShowcaseBlocks::screenshot('feature-context-edit-records-page-8b05fc32.webp', 'Page properties in the same panel', 'Records module with the subpages of the Desiderio site and the page properties of Product open in a side panel.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Addresses',
                        'title' => 'Works for every table',
                        'description' => 'The panel replaces the Edit action for <strong>all record types</strong>, here an address from a folder with 299 entries.',
                        'image' => ShowcaseBlocks::screenshot('feature-context-edit-records-address-61beaa93.webp', 'Works for every table', 'Records module with a list of 299 addresses and one address open for editing in a side panel.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with Context Edit Records',
                'items' => [
                    ['icon' => 'layout-sidebar-right', 'title' => 'The list stays open', 'description' => 'The form opens next to the list. Close it, and you are back at the same row.'],
                    ['icon' => 'layout-grid', 'title' => 'Every record type', 'description' => 'News, pages, addresses and your own tables use the same panel. There is nothing to configure per table.'],
                    ['icon' => 'settings', 'title' => 'Nothing to set up', 'description' => 'Install it, and the Edit action changes. It adds no tables, no settings and no TSconfig.'],
                    ['icon' => 'component', 'title' => 'Built on the TYPO3 v14 core', 'description' => 'It uses the side panel component that TYPO3 v14 ships. The full form stays one click away.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v14.2 or newer with PHP 8.2 or newer. The side panel it opens is part of the TYPO3 v14 core.'],
                    ['question' => 'Can editors still use the full form?', 'answer' => 'Yes. A button in the panel opens the full form, and the record keeps all its tabs and fields.'],
                    ['question' => 'Does it change permissions?', 'answer' => 'No. The panel loads the normal TYPO3 form, so access rights, field permissions and workspaces apply as before.'],
                    ['question' => 'How is it licensed?', 'answer' => 'It is free and open source under GPL-2.0-or-later, like TYPO3. It stores no data of its own.'],
                ],
            ],
            'install' => ['header' => 'Install Context Edit Records', 'code' => implode("\n", ['composer require georgringer/context-edit-records', 'vendor/bin/typo3 extension:setup'])],
            // vendor/georgringer/context-edit-records/composer.json and ext_emconf.php
            'credits' => ['names' => ['Georg Ringer'], 'project' => 'Context Edit Records', 'link' => 'https://github.com/georgringer/context_edit_records'],
            'cta' => ['header' => 'Give editors a faster Records module', 'description' => 'Install the extension and click Edit on any record. The form opens beside the list.', 'text' => 'View on GitHub', 'link' => 'https://github.com/georgringer/context_edit_records'],
        ];
    }

    /**
     * @return FeatureDefinition
     */
    private static function nrVault(): array
    {
        return [
            'slug' => 'nr-vault',
            'product' => 'nr-vault',
            'badge' => 'nr-vault',
            'title' => 'nr-vault: API keys encrypted inside TYPO3',
            'navTitle' => 'Secrets with nr-vault',
            'description' => 'Keep API keys and passwords encrypted in TYPO3 v14, with access rules per backend group, an audit log and key rotation in the backend.',
            'abstract' => 'nr-vault by Netresearch stores API keys and passwords with envelope encryption. Backend groups decide who reads what, and a tamper-evident audit log records every access.',
            'hero' => [
                'header' => 'Keep API keys encrypted and on record',
                'subheadline' => 'nr-vault encrypts each secret with its own key. Backend groups decide who may read it, and the audit log records every access.',
                'primaryButton' => ['text' => 'View on GitHub', 'link' => 'https://github.com/lufox-digital/t3x-nr-vault'],
                'secondaryButton' => ['text' => 'See nr-llm', 'link' => '{{page:ai/nr-llm-manual}}'],
                'image' => ShowcaseBlocks::screenshot('feature-nr-vault-secrets-3f35dcda.webp', 'Secrets listed without their values', 'nr-vault Secrets module listing three API keys with status, owner, read count and last read, without any value.', 'Live screenshot from the TYPO3 v14 lab.'),
            ],
            'problem' => ['header' => 'API keys sit in plain text', 'content' => '<p>Sites connect to AI providers, payment services and mail servers. Their keys often sit in plain text in configuration files or database fields. If the database leaks, the keys leak, and nobody can say who read them.</p>'],
            'tour' => [
                'header' => 'Secrets you can check and rotate',
                'subheadline' => 'Live screenshots from this TYPO3 v14 lab.',
                'shots' => [
                    [
                        'tab' => 'Readiness',
                        'title' => 'A readiness check that names fixes',
                        'description' => 'The overview confirms that <strong>encryption is active</strong> and lists each failed control with its risk and its fix.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-vault-readiness-7852949a.webp', 'A readiness check that names fixes', 'nr-vault overview: encryption active, a readiness check with 23 of 28 controls passed, and findings with risk and fix.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                    [
                        'tab' => 'Audit log',
                        'title' => 'Every access on record',
                        'description' => 'Reads, API calls and <strong>denied attempts</strong> are chained by hash, so a later change to the log shows.',
                        'image' => ShowcaseBlocks::screenshot('feature-nr-vault-audit-50074854.webp', 'Every access on record', 'nr-vault audit log with 5,012 entries: two denied delete attempts, then reads and API calls of the OpenAI key.', 'Live screenshot from the TYPO3 v14 lab.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What you get with nr-vault',
                'items' => [
                    ['icon' => 'lock', 'title' => 'Envelope encryption', 'description' => 'Each secret has its own data key, encrypted with a master key outside the database. libsodium uses XChaCha20-Poly1305 by default.'],
                    ['icon' => 'users', 'title' => 'Access per backend group', 'description' => 'Owners and backend groups decide who may read, change or rotate a secret. Denied attempts are logged as well.'],
                    ['icon' => 'history', 'title' => 'A tamper-evident audit log', 'description' => 'Every read, change and API call is chained by hash. Export the log for a compliance review.'],
                    ['icon' => 'key-round', 'title' => 'Rotate keys from the backend', 'description' => 'Replace a compromised key in the backend or on the command line, without a deployment. The master key rotates too.'],
                ],
            ],
            'faq' => [
                'header' => 'Questions before you install',
                'subheadline' => 'Setup, requirements, licence and data.',
                'items' => [
                    ['question' => 'Which extensions use it in the lab?', 'answer' => 'nr-llm reads the OpenAI key from it, and Jev keeps its TypeSafe token there. Your own extensions read secrets through the vault service or a vault field in TCA.'],
                    ['question' => 'What does it need?', 'answer' => 'TYPO3 v13.4 or v14.3 and PHP 8.2 or newer with the sodium extension. The master key comes from a file or an environment variable, or is derived.'],
                    ['question' => 'Does a value ever reach the browser?', 'answer' => 'Only when an authorised user reveals it in the module, and that read is logged. Lists show identifiers and metadata, never values.'],
                    ['question' => 'How is it licensed?', 'answer' => 'nr-vault is free and open source under GPL-2.0-or-later. Netresearch maintains it on GitHub.'],
                ],
            ],
            'install' => ['header' => 'Install nr-vault', 'code' => implode("\n", ['composer require netresearch/nr-vault:^1.1', 'vendor/bin/typo3 extension:setup', '# Generate the master key, then store the first secret', 'vendor/bin/typo3 vault:init', 'vendor/bin/typo3 vault:store <identifier>'])],
            // vendor/netresearch/nr-vault/composer.json and ext_emconf.php
            'credits' => ['names' => ['Netresearch DTT GmbH (now Lufox Digital GmbH)'], 'project' => 'nr-vault', 'link' => 'https://github.com/lufox-digital/t3x-nr-vault'],
            'cta' => ['header' => 'Move your API keys into the vault', 'description' => 'Install nr-vault, generate a master key and store your first secret. The audit log starts with the first read.', 'text' => 'View on GitHub', 'link' => 'https://github.com/lufox-digital/t3x-nr-vault'],
        ];
    }
}
