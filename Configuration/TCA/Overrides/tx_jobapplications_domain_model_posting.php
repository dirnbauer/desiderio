<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

/*
 * The employer of a job, for a job board with more than one company. EXT:
 * jobapplications knows one company name for the whole site (its setting
 * "companyName"); that name counts when this field is empty. The name is the
 * same in every language (Documentation/Configuration/Jobs.rst).
 */
(static function (): void {
    $table = 'tx_jobapplications_domain_model_posting';
    if (!isset($GLOBALS['TCA'][$table])) {
        return;
    }

    $labels = 'LLL:EXT:desiderio/Resources/Private/Language/jobs.xlf:';
    $exclude = ['exclude' => true, 'l10n_mode' => 'exclude', 'l10n_display' => 'defaultAsReadonly'];

    ExtensionManagementUtility::addTCAcolumns($table, [
        'tx_desiderio_employer' => $exclude + [
            'label' => $labels . 'field.employer',
            'description' => $labels . 'field.employer.description',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'max' => 255,
                'eval' => 'trim',
                'default' => '',
            ],
        ],
        'tx_desiderio_employer_website' => $exclude + [
            'label' => $labels . 'field.employerWebsite',
            'description' => $labels . 'field.employerWebsite.description',
            'config' => [
                'type' => 'link',
                'size' => 30,
                'allowedTypes' => ['url'],
            ],
        ],
    ]);

    $GLOBALS['TCA'][$table]['palettes']['tx_desiderio_employer'] = [
        'showitem' => 'tx_desiderio_employer, tx_desiderio_employer_website',
    ];
    ExtensionManagementUtility::addToAllTCAtypes(
        $table,
        '--palette--;;tx_desiderio_employer',
        '',
        'after:--palette--;;mainInfo',
    );
    $searchFields = (string)($GLOBALS['TCA'][$table]['ctrl']['searchFields'] ?? '');
    $GLOBALS['TCA'][$table]['ctrl']['searchFields'] = ltrim($searchFields . ',tx_desiderio_employer', ',');
})();
