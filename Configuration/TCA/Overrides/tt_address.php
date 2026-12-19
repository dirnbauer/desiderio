<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use Webconsulting\Desiderio\Address\AddressOptions;

defined('TYPO3') or die();

/*
 * Five more fields for EXT:tt_address, all of them language-independent and
 * all of them filters of the address search (Documentation/Configuration/
 * Addresses.rst). Nothing happens when tt_address is not installed.
 *
 * Industry and services are categories: an editor extends and translates them
 * as records, without a deployment. Languages, size and opening hours have a
 * fixed notation (ISO 639-1, the EU size classes, schema.org openingHours), so
 * the label of a value follows the visitor's language by itself.
 */
(static function (): void {
    if (!isset($GLOBALS['TCA']['tt_address'])) {
        return;
    }

    $labels = 'LLL:EXT:desiderio/Resources/Private/Language/addresses.xlf:';
    $exclude = ['exclude' => true, 'l10n_mode' => 'exclude', 'l10n_display' => 'defaultAsReadonly'];

    ExtensionManagementUtility::addTCAcolumns('tt_address', [
        'tx_desiderio_industry' => $exclude + [
            'label' => $labels . 'field.industry',
            'description' => $labels . 'field.industry.description',
            'config' => [
                'type' => 'category',
                'relationship' => 'oneToOne',
                'size' => 10,
            ],
        ],
        'tx_desiderio_services' => $exclude + [
            'label' => $labels . 'field.services',
            'description' => $labels . 'field.services.description',
            'config' => [
                'type' => 'category',
                'size' => 10,
            ],
        ],
        'tx_desiderio_languages' => $exclude + [
            'label' => $labels . 'field.languages',
            'description' => $labels . 'field.languages.description',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectMultipleSideBySide',
                'items' => [],
                'itemsProcFunc' => AddressOptions::class . '->languageItems',
                'size' => 8,
                'maxitems' => 20,
                'default' => '',
            ],
        ],
        'tx_desiderio_company_size' => $exclude + [
            'label' => $labels . 'field.companySize',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => $labels . 'companySize.none', 'value' => ''],
                    ['label' => $labels . 'companySize.micro', 'value' => 'micro'],
                    ['label' => $labels . 'companySize.small', 'value' => 'small'],
                    ['label' => $labels . 'companySize.medium', 'value' => 'medium'],
                    ['label' => $labels . 'companySize.large', 'value' => 'large'],
                ],
                'default' => '',
            ],
        ],
        'tx_desiderio_opening_hours' => $exclude + [
            'label' => $labels . 'field.openingHours',
            'description' => $labels . 'field.openingHours.description',
            'config' => [
                'type' => 'text',
                'cols' => 30,
                'rows' => 4,
                'eval' => 'trim',
                'placeholder' => "Mo-Fr 09:00-17:00\nSa 10:00-14:00",
            ],
        ],
    ]);

    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_address',
        '--div--;' . $labels . 'tab.profile,
            tx_desiderio_industry, tx_desiderio_services, tx_desiderio_languages,
            tx_desiderio_company_size, tx_desiderio_opening_hours',
        '',
        'after:--palette--;LLL:EXT:tt_address/Resources/Private/Language/locallang_db.xlf:tt_address_palette.social;social',
    );
})();
