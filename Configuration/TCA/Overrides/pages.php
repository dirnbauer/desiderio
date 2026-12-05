<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

// Per-page theme preset override. Empty inherits from the parent page
// (levelfield slide in the body tag cObject) or the site setting.
$presetItems = [
    [
        'label' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.shadcnPreset.inherit',
        'value' => '',
    ],
];

foreach ([
    'b4hb38Fyj' => 'b4hb38Fyj — Olive product system',
    'b0' => 'b0 — Default neutral',
    'b3IWPgRwnI' => 'b3IWPgRwnI — Mist dashboard',
    'b6G5977cw' => 'b6G5977cw — Lyra mono olive',
    'b27GcrRo' => 'b27GcrRo — Rhea modern neutral',
    'aurora' => 'Aurora — violet',
    'marine' => 'Marine — blue',
    'forest' => 'Forest — emerald',
    'ember' => 'Ember — orange',
    'bloom' => 'Bloom — rose',
    'lagoon' => 'Lagoon — teal',
    'gold' => 'Gold — amber',
    'midnight' => 'Midnight — indigo',
    'blossom' => 'Blossom — pink',
    'citrus' => 'Citrus — lime mono',
    'custom' => 'Custom (extend shadcn-theme.css)',
] as $value => $label) {
    $presetItems[] = ['label' => $label, 'value' => $value];
}

$GLOBALS['TCA']['pages']['columns']['tx_desiderio_shadcn_preset'] = [
    'exclude' => true,
    // The theme is the same in every language. Translations follow the
    // default language: TYPO3 copies the value to them when the page is
    // saved or translated, and the field is not offered on a translation.
    // The body tag reads the field through the rootline, which uses the
    // translated page records, so an empty translation would fall back to
    // the site setting (desiderio:theme:sync-translations repairs pages
    // translated before 4.39.0).
    'l10n_mode' => 'exclude',
    'label' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.shadcnPreset',
    'description' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.shadcnPreset.description',
    'config' => [
        'type' => 'select',
        'renderType' => 'selectSingle',
        'items' => $presetItems,
        'default' => '',
    ],
];

ExtensionManagementUtility::addFieldsToPalette(
    'pages',
    'layout',
    'tx_desiderio_shadcn_preset',
    'after:backend_layout_next_level',
);

// Per-page control for the automatic page-title <h1> rendered by the page
// templates (Pages/PageTitle partial). The heading is visible by default;
// enabling this renders it screen-reader-only, for pages whose first content
// element (a hero or header) already shows the title and would otherwise
// duplicate the heading.
$GLOBALS['TCA']['pages']['columns']['tx_desiderio_h1_sronly'] = [
    'exclude' => true,
    // Whether a hero leads the page is the same in every language.
    'l10n_mode' => 'exclude',
    'label' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.h1SrOnly',
    'description' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.h1SrOnly.description',
    'config' => [
        'type' => 'check',
        'renderType' => 'checkboxToggle',
        'default' => 0,
        'items' => [
            ['label' => 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.h1SrOnly.toggle'],
        ],
    ],
];

ExtensionManagementUtility::addFieldsToPalette(
    'pages',
    'title',
    'tx_desiderio_h1_sronly',
    'after:title',
);

// "Frontend layout" (pages.layout) had no meaning in Desiderio. Its first
// layout is now the reading page: text, notes and code keep one measure on one
// left edge, tables and heroes keep the full width, and the elements follow a
// tighter rhythm (body[data-page-layout="1"], 03-article-layout.css). For
// documentation, guides and long how-to pages.
foreach ($GLOBALS['TCA']['pages']['columns']['layout']['config']['items'] ?? [] as $index => $item) {
    if ((string)($item['value'] ?? '') === '1') {
        $GLOBALS['TCA']['pages']['columns']['layout']['config']['items'][$index]['label'] = 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.layout.reading';
    }
}
$GLOBALS['TCA']['pages']['columns']['layout']['description'] = 'LLL:EXT:desiderio/Resources/Private/Language/labels.xlf:pages.layout.description';
