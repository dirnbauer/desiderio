<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data\Showcase\Software;

use Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks;

/**
 * /software/civilization-atlas: the European Civilization Atlas (Beta), 29
 * interactive maps of Europe drawn from official open data in the style of a
 * strategy game, on atlas.webconsulting.at.
 *
 * Facts as read on 19 December 2026: the portal and its portal-manifest.json
 * (28 country atlases plus the EU-27 atlas, all live, 24 languages, 1,165
 * NUTS 3 regions, 451.3 million people), the Austrian atlas and its data
 * dossier DATA.md (2,114 municipalities and Vienna districts, 2,635 hexes,
 * 19 lenses, 239 resource sites in 15 types, 46 sources with 156 files), and
 * the beta announcement on webconsulting.at of 9 December 2026.
 *
 * Only the Austrian atlas and pages without EU map geometry are shown: the
 * EU boundaries (EuroGeographics through GISCO) are licensed for
 * non-commercial use only. The Austrian layers are openly licensed and
 * credited in the credits callout, word for word as the sources ask
 * (Build/Data/feature-screenshots.software-civilization-atlas.json).
 *
 * @phpstan-import-type FeatureDefinition from \Webconsulting\Desiderio\Data\Showcase\ShowcaseFeatureDefinitions
 * @phpstan-import-type ShowcaseBlock from \Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks
 * @phpstan-import-type ShowcaseMedia from \Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks
 */
final class CivilizationAtlas
{
    public const string URL = 'https://atlas.webconsulting.at/';
    private const string ANNOUNCEMENT = 'https://www.webconsulting.at/blog/european-civilization-atlas-beta';
    private const string SOURCE = 'Screenshot of atlas.webconsulting.at, 19 December 2026. Sources and licences under “Data and picture credits”.';

    /**
     * @return FeatureDefinition
     */
    public static function definition(): array
    {
        return [
            'slug' => 'civilization-atlas',
            'product' => 'European Civilization Atlas',
            'badge' => 'Beta · Open data',
            'title' => 'Civilization Atlas: Europe as a strategy map',
            'navTitle' => 'Civilization Atlas (Beta)',
            'description' => 'The European Civilization Atlas draws the EU-27, its 27 member states and Switzerland as strategy maps from official open data. In beta.',
            'abstract' => '29 maps of Europe from official open data, drawn like a strategy game: lenses, city views, ten advisors, wonders and PNG export. In beta.',
            'hero' => [
                'header' => 'Europe’s open data as a strategy map',
                'subheadline' => 'The EU-27, all 27 member states and Switzerland as 29 hex maps, each figure with its source and year. No login, no cookies, no trackers.',
                'primaryButton' => ['text' => 'Open the Atlas', 'link' => self::URL],
                'secondaryButton' => ['text' => 'Read the announcement', 'link' => self::ANNOUNCEMENT],
                'image' => self::shot('frontend-feature-civatlas-city-view-e836730e.webp', 'Graz, tile by tile', 'City view of Graz: four highlighted hexes on the hex map, and a panel with 306,971 residents and the regional GDP.'),
            ],
            'problem' => [
                'header' => 'Open data that hardly anyone opens',
                'content' => '<p>Eurostat, Statistik Austria and other statistics offices publish regional figures for free. They sit in tables and databases, and few people explore them for fun.</p>',
            ],
            'tour' => [
                'header' => 'From the portal to a single city',
                'subheadline' => 'Screenshots of atlas.webconsulting.at from 19 December 2026, from the start page and the Austrian atlas. The interface is in English.',
                'shots' => [
                    [
                        'tab' => 'Portal',
                        'title' => 'Compare 28 countries, then open one',
                        'description' => 'The start page compares population, GDP and GDP per person of each country. Filter by group, then open an atlas or its data dossier.',
                        'image' => self::shot('frontend-feature-civatlas-portal-5ff135e2.webp', 'Compare 28 countries, then open one', 'Country atlases table: Austria to France with flags, languages, population, GDP, GDP per person and a Live badge.'),
                    ],
                    [
                        'tab' => 'Lenses',
                        'title' => 'One figure per hex, with a histogram',
                        'description' => 'The unemployment lens colours Austria by municipality on 31 October 2024. Drag over the histogram to keep only that range on the map.',
                        'image' => self::shot('frontend-feature-civatlas-lens-f80b0ea4.webp', 'One figure per hex, with a histogram', 'Hex map of Austria shaded by unemployment rate, with city labels and a legend histogram from 1.7 % to 11 %.'),
                    ],
                    [
                        'tab' => 'City view',
                        'title' => 'A city, tile by tile',
                        'description' => 'Click a city: its hexes light up, and the panel shows residents, the GDP of its NUTS 3 region and the workforce by industry.',
                        'image' => self::shot('frontend-feature-civatlas-city-view-e836730e.webp', 'A city, tile by tile', 'City view of Graz: four highlighted hexes with buildings and railways beside a panel of population, GDP and workforce.'),
                    ],
                    [
                        'tab' => 'Advisors',
                        'title' => 'Ten advisors beside the map',
                        'description' => 'Economy, prosperity and housing, commerce, energy, people, knowledge, culture, land, military and a free explorer. Hover a chart to find it on the map.',
                        'image' => self::shot('frontend-feature-civatlas-advisors-46fd6410.webp', 'Ten advisors beside the map', 'Advisors panel beside the map of Austria: Economy, Prosperity & Housing, Commerce, Energy, People, Knowledge, Culture.'),
                    ],
                    [
                        'tab' => 'Economy',
                        'title' => 'GDP by industry',
                        'description' => 'The economy advisor splits Austria’s 2023 GDP of €478 billion into seven industry groups. Click one to rank the cities that lead it.',
                        'image' => self::shot('frontend-feature-civatlas-economy-c10144e5.webp', 'GDP by industry', 'Economy advisor: GDP 2023 of €478 billion, €52,300 per person, and bars for seven industry groups beside the map of Austria.'),
                    ],
                    [
                        'tab' => 'Wonders',
                        'title' => 'World Heritage, parks and universities',
                        'description' => 'The culture advisor lists Austria’s 48 wonders, each chosen by a published rule. World Heritage sites appear in order of inscription.',
                        'image' => self::shot('frontend-feature-civatlas-wonders-3e5d5e18.webp', 'World Heritage, parks and universities', 'Culture advisor: 48 wonders, 2,377 km² of national parks and the World Heritage list from Salzburg Old Town to Wachau.'),
                    ],
                    [
                        'tab' => 'Explorer',
                        'title' => 'Ask your own question',
                        'description' => 'Choose states, cities or municipalities, filter them, pick columns, sort the table and plot any two columns against each other.',
                        'image' => self::shot('frontend-feature-civatlas-explorer-a2bc4ee3.webp', 'Ask your own question', 'Explorer advisor with filters and a table of Austria’s 133 cities by residents, growth, GDP per person and pay.'),
                    ],
                    [
                        'tab' => 'Search',
                        'title' => 'Find a place in a keystroke',
                        'description' => 'Press / or Ctrl+K and type a name. The map flies to the city, municipality or region you pick.',
                        'image' => self::shot('frontend-feature-civatlas-search-f56ceb3d.webp', 'Find a place in a keystroke', 'Search field with “Hallstatt” and two results, Hallstatt and Bad Goisern am Hallstättersee, above the map of Austria.'),
                    ],
                    [
                        'tab' => 'Share',
                        'title' => 'A link or a PNG of the view',
                        'description' => 'Copy a link that keeps the camera, lens, city or advisor. Or download the view as a labelled PNG of 1600 × 900 pixels.',
                        'image' => self::shot('frontend-feature-civatlas-share-35c3058f.webp', 'A link or a PNG of the view', 'Share menu open over the map of Austria: Copy link and Download image, 1600 × 900 PNG.'),
                    ],
                    [
                        'tab' => 'Dossier',
                        'title' => 'Every figure with its source',
                        'description' => 'Each atlas has a data dossier: every figure, region, city, lens and source. Austria’s lists 46 sources with 156 files.',
                        'image' => self::shot('frontend-feature-civatlas-dossier-26b863c6.webp', 'Every figure with its source', 'Data dossier of the Austrian atlas: the country and build table with projection, grid, vintages, cities and lenses.'),
                    ],
                ],
            ],
            'benefits' => [
                'header' => 'What the Atlas shows',
                'items' => [
                    ['icon' => 'map-pin', 'title' => 'Regions you can compare', 'description' => '1,165 NUTS 3 regions in the EU atlas, and down to 2,114 municipalities and Vienna districts in the Austrian atlas.'],
                    ['icon' => 'chart', 'title' => 'Five yields from real figures', 'description' => 'Gold is GDP, food is agriculture, production is industry and construction, science is research and IT, culture is arts and culture.'],
                    ['icon' => 'database', 'title' => 'A source for every figure', 'description' => 'Eurostat, the national statistics offices, CORINE Land Cover, Copernicus and OpenStreetMap. Each figure names its source and year.'],
                    ['icon' => 'globe', 'title' => '24 languages', 'description' => 'The portal is in English and German. Each country atlas adds its own languages, from Greek and Polish to Maltese.'],
                ],
            ],
            'sections' => [...self::figuresSection(), self::austriaSection(), ...self::betaSection()],
            'faq' => [
                'header' => 'Questions about the Atlas',
                'subheadline' => 'Data, beta, privacy and controls.',
                'items' => [
                    ['question' => 'Is this a game?', 'answer' => 'No. It looks like one: hexes, yields and wonders as in the strategy game Civilization. Every figure comes from official statistics or open geodata.'],
                    ['question' => 'Where does the data come from?', 'answer' => 'From Eurostat, the national statistics offices such as Statistik Austria, CORINE Land Cover, Copernicus, OpenStreetMap and the JRC. Each atlas has a data dossier with every source, its year and its licence.'],
                    ['question' => 'Why is it in beta?', 'answer' => 'The data of all 29 atlases is still being cross-checked. Single values or assignments may still change. If you find an error, please tell us.'],
                    ['question' => 'Does the Atlas track me?', 'answer' => 'No. It is a static site that runs in your browser. There is no login, no cookie and no tracker.'],
                    ['question' => 'How do I move around?', 'answer' => 'With the mouse, by touch or with the keyboard: WASD or the arrow keys move the map, L switches lenses, R shows resources, ? opens the help. The minimap jumps to any part of the country.'],
                    ['question' => 'May I use the pictures?', 'answer' => 'Each view downloads as a labelled PNG. Credit the sources the Atlas names. The boundaries of the EU map are licensed for non-commercial use only.'],
                ],
            ],
            'install' => null,
            'credits' => [
                'names' => ['Andrej Karpathy'],
                'project' => 'usaciv',
                'link' => 'https://karpathy.ai/usaciv/',
                'text' => '<p>The map, the artwork and the way the Atlas works come from <a href="https://karpathy.ai/usaciv/">usaciv</a> by Andrej Karpathy, published under the MIT licence. The data, the texts and the translations are new. Thank you very much for building and sharing it.</p>',
            ],
            'cta' => [
                'header' => 'Open the Atlas and pick a country',
                'description' => 'All 29 atlases run in your browser, free and without sign-up. Tell us what you would like to see on the map next.',
                'text' => 'Open the Atlas',
                'link' => self::URL,
            ],
        ];
    }

    /**
     * The portal's own figures: the member states' sums of
     * portal-manifest.json (population on 1 January 2025, GDP 2024).
     *
     * @return list<ShowcaseBlock>
     */
    private static function figuresSection(): array
    {
        return [
            ShowcaseBlocks::block('desiderio_statscounter', [
                'eyebrow' => '19 December 2026',
                'header' => 'The Atlas in figures',
                'columns' => '4',
                'counters' => [
                    ['counter_target' => '29', 'suffix' => '', 'label' => 'Atlases', 'description' => '<p>The EU-27, its 27 member states and Switzerland, all live.</p>'],
                    ['counter_target' => '24', 'suffix' => '', 'label' => 'Languages', 'description' => '<p>Across the country atlases; the portal is in English and German.</p>'],
                    ['counter_target' => '183', 'suffix' => '', 'label' => 'Cities in the EU atlas', 'description' => '<p>In 1,165 NUTS 3 regions, on 2,742 land hexes.</p>'],
                    ['counter_target' => '451', 'suffix' => '', 'label' => 'Million people', 'description' => '<p>In the member states on 1 January 2025, with €18 trillion GDP in 2024 (Eurostat).</p>'],
                ],
            ]),
            ShowcaseBlocks::block('desiderio_featurecards', [
                'eyebrow' => 'Yields',
                'header' => 'Five yields, five real figures',
                'subheadline' => 'As in Civilization, every country, region and city shows five yields. Each one stands for a published figure.',
                'items' => [
                    ['title' => 'Gold', 'description' => 'Gross domestic product, from the regional accounts.'],
                    ['title' => 'Food', 'description' => 'Agriculture, forestry and fishing.'],
                    ['title' => 'Production', 'description' => 'Industry and construction.'],
                    ['title' => 'Science', 'description' => 'Science, research and IT.'],
                    ['title' => 'Culture', 'description' => 'Arts and culture.'],
                ],
            ]),
        ];
    }

    /**
     * The Austrian atlas (ATCIV) as the worked example, from its data dossier.
     *
     * @return ShowcaseBlock
     */
    private static function austriaSection(): array
    {
        return ShowcaseBlocks::block('desiderio_featurecards', [
            'eyebrow' => 'Example: Austria',
            'header' => 'How deep one country atlas goes',
            'subheadline' => 'The Austrian atlas, ATCIV, from its data dossier.',
            'items' => [
                ['title' => '2,635 hexes, 7 km across', 'description' => 'Nine states, 35 NUTS 3 regions and 2,114 municipalities and Vienna districts. A hex belongs to the municipality that covers most of it.'],
                ['title' => '19 lenses', 'description' => 'Population, pay, unemployment, degrees, flat prices, apprenticeships, commuters, social housing, tourism, faith and natural hazards, among others.'],
                ['title' => '239 resource sites', 'description' => 'Hydro and pumped storage, gas, wind and solar parks, batteries, and deposits such as iron ore, tungsten, magnesite, salt, graphite, oil and gas.'],
                ['title' => '48 wonders', 'description' => 'World Heritage sites, national parks, universities and landmarks, from Salzburg Old Town and Schönbrunn to the Hohe Tauern.'],
                ['title' => 'Roads, rail, ports and airports', 'description' => 'Motorways and railways from GIP.at, four Danube ports, six airports and the largest road freight flows.'],
                ['title' => '46 sources, 156 files', 'description' => 'Most of them from Statistik Austria. The dossier gives each file’s address, retrieval date and checksum.'],
            ],
        ]);
    }

    /**
     * The beta note and the credits of the pictures. The credit lines follow
     * the wording the sources ask for; Statistik Austria's stays German.
     *
     * @return list<ShowcaseBlock>
     */
    private static function betaSection(): array
    {
        return [
            ShowcaseBlocks::block('desiderio_callout', [
                'header' => 'Why the Atlas is in beta',
                'content' => '<p>The data of all 29 atlases is still being cross-checked. Sources and vintages are documented for every country, but single values or assignments may still change.</p>'
                    . '<p>If you find an error or a strange figure, you have found the reason for the beta label. Please tell us.</p>',
                'variant' => 'info',
            ]),
            ShowcaseBlocks::block('desiderio_callout', [
                'header' => 'Data and picture credits',
                'content' => '<p>Screenshots of <a href="' . self::URL . '">atlas.webconsulting.at</a> from 19 December 2026: the start page, the Austrian atlas and its data dossier.</p>'
                    . '<ul>'
                    . '<li>Datenquelle: Statistik Austria – data.statistik.gv.at, <a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>. Changed: the Atlas aggregates the municipalities to hexagons.</li>'
                    . '<li>Land cover: CORINE Land Cover 2018, Umweltbundesamt for the Copernicus Land Monitoring Service, CC BY 4.0.</li>'
                    . '<li>Relief produced using Copernicus WorldDEM™-90 © DLR e.V. 2010–2014 and © Airbus Defence and Space GmbH 2014–2018 provided under COPERNICUS by the European Union and ESA; all rights reserved. The organisations in charge of the Copernicus programme by law or by delegation do not incur any liability for any use of the Copernicus WorldDEM™-90.</li>'
                    . '<li>Rivers: BMLUK – data.gv.at, CC BY 4.0. Roads and railways: GIP.at, ÖVDAT, CC BY 4.0.</li>'
                    . '<li>Resource sites: © OpenStreetMap contributors, <a href="https://www.openstreetmap.org/copyright">ODbL 1.0</a>. Lakes and neighbouring land: Natural Earth, public domain.</li>'
                    . '<li>Country figures on the start page: Eurostat, reused with acknowledgement.</li>'
                    . '<li>Map artwork and interface: usaciv © 2026 Andrej Karpathy, MIT licence.</li>'
                    . '</ul>',
                'variant' => 'note',
            ]),
        ];
    }

    /**
     * @return ShowcaseMedia
     */
    private static function shot(string $filename, string $title, string $alternative): array
    {
        return ShowcaseBlocks::screenshot($filename, $title, $alternative, self::SOURCE);
    }
}
