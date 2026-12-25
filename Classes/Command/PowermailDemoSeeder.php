<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Command;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\ParameterType;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Core\Configuration\FlexForm\FlexFormTools;
use TYPO3\CMS\Core\Database\ConnectionPool;
use Webconsulting\Desiderio\Data\PowermailDemoFormDefinitions;
use Webconsulting\Desiderio\Seeding\DatabaseSchemaHelper;

/**
 * Seeds optional powermail demo records for the existing Desiderio styleguide command.
 *
 * This class intentionally avoids hard references to powermail PHP classes so
 * Desiderio remains installable without in2code/powermail.
 *
 * @phpstan-type DemoOption array{0: string, 1: string, 2: string}
 * @phpstan-type DemoField array{type: string, marker: string, titleEn: string, titleDe: string, mandatory: bool, validation: int, validationConfiguration: string, sender_email: bool, sender_name: bool, placeholderEn: string, placeholderDe: string, prefill: string, options: list<DemoOption>, textEn: string, textDe: string, autocompleteToken: string, autocompleteSection: string, autocompleteType: string, autocompletePurpose: string}
 * @phpstan-type DemoPage array{titleEn: string, titleDe: string, fields: list<DemoField>}
 * @phpstan-type DemoForm array{slug: string, titleEn: string, titleDe: string, pageTitleEn: string, pageTitleDe: string, introEn: string, introDe: string, thankTitleEn: string, thankTitleDe: string, thankBodyEn: string, thankBodyDe: string, moresteps: bool, pages: list<DemoPage>}
 */
final readonly class PowermailDemoSeeder
{
    private const array REQUIRED_TABLES = [
        'pages',
        'tt_content',
        'tx_powermail_domain_model_form',
        'tx_powermail_domain_model_page',
        'tx_powermail_domain_model_field',
    ];

    public function __construct(
        private ConnectionPool $connectionPool,
        private DatabaseSchemaHelper $databaseSchema,
        private FlexFormTools $flexFormTools,
    ) {}

    public function canSeed(): bool
    {
        return array_all(self::REQUIRED_TABLES, fn($table) => $this->tableExists($table));
    }

    /**
     * @return array{pages: int, forms: int, skipped: bool}
     */
    public function seed(
        int $parentPid,
        int $storagePid,
        int $germanLanguageUid,
        int $now,
        SymfonyStyle $io,
    ): array {
        if (!$this->canSeed()) {
            $io->note('Skipping Desiderio powermail demo pages because powermail tables are not available.');
            return ['pages' => 0, 'forms' => 0, 'skipped' => true];
        }

        $forms = $this->getDemoForms();
        $pageColumns = $this->databaseSchema->getColumnNames('pages');
        $contentColumns = $this->databaseSchema->getColumnNames('tt_content');

        // The menu shows the nav title; the abstract is the page summary.
        $rootUid = $this->upsertPage(
            $parentPid,
            'Powermail Lab',
            '/extensions/powermail/forms',
            8192,
            $now,
            $pageColumns,
            attributes: [
                'nav_title' => 'Demo forms',
                'abstract' => 'Powermail forms to try, one per page: contact, newsletter, callback, appointment, support and project requests.',
            ]
        );
        $rootTranslationUid = $this->upsertPage(
            $parentPid,
            'Powermail Labor',
            '/extensions/powermail/forms',
            8193,
            $now,
            $pageColumns,
            $germanLanguageUid,
            $rootUid,
            attributes: [
                'nav_title' => 'Demo-Formulare',
                'abstract' => 'Powermail-Formulare zum Ausprobieren, eines pro Seite: Kontakt, Newsletter, Rückruf, Termin, Support und Projektanfrage.',
            ]
        );
        $storagePid = $storagePid > 0 ? $storagePid : $rootUid;

        $replacedForms = $this->softDeleteOwnedPowermailRecords($now);
        $createdForms = [];
        $ownedPageUids = $this->findOwnedChildPageUids();
        if ($ownedPageUids !== []) {
            $this->softDeleteContentOnPages($ownedPageUids, $now);
            // Only the English and German pages this seeder writes are hidden until it
            // writes them again. Translations into other languages belong to whoever made
            // them; hiding them here would leave them hidden after every reseed.
            $this->hidePages($this->findOwnedChildPageUids([0, $germanLanguageUid]), $now, $pageColumns);
        }
        $this->softDeleteContentOnPages([$rootUid, $rootTranslationUid], $now);

        // Translated content sits on the default-language page ($rootUid), not on its translation
        // record ($rootTranslationUid): TYPO3 never shows content attached to the latter.
        $patternsUid = $this->insertTextContent(
            $rootUid,
            'Powermail form patterns',
            'Each page below holds one Powermail form for a common website task. Open a page to try the form and see what happens after sending.',
            256,
            $now,
            $contentColumns
        );
        $this->insertTextContent(
            $rootUid,
            'Powermail-Formularmuster',
            'Jede Seite unten enthält ein Powermail-Formular für eine typische Aufgabe auf Websites. Öffnen Sie eine Seite, um das Formular zu testen und zu sehen, was nach dem Absenden passiert.',
            256,
            $now,
            $contentColumns,
            $germanLanguageUid,
            $patternsUid
        );

        $createdPages = 2;
        $overviewEntries = [];
        foreach ($forms as $index => $form) {
            $sorting = ($index + 1) * 512;
            $formUids = $this->insertPowermailForm($storagePid, $form, $germanLanguageUid, $now);
            $createdForms[$form['slug'] . ':default'] = $formUids['default'];
            $createdForms[$form['slug'] . ':german'] = $formUids['german'];

            $formPageUid = $this->upsertPage(
                $rootUid,
                $form['pageTitleEn'],
                '/extensions/powermail/forms/' . $form['slug'],
                $sorting,
                $now,
                $pageColumns,
                attributes: ['abstract' => $form['introEn']]
            );
            $this->upsertPage(
                $rootUid,
                $form['pageTitleDe'],
                '/extensions/powermail/forms/' . $form['slug'] . '-de',
                $sorting + 1,
                $now,
                $pageColumns,
                $germanLanguageUid,
                $formPageUid,
                attributes: ['abstract' => $form['introDe']]
            );
            $createdPages += 2;

            $thankUid = $this->upsertPage(
                $formPageUid,
                $form['thankTitleEn'],
                '/extensions/powermail/forms/' . $form['slug'] . '/thank-you',
                $sorting + 128,
                $now,
                $pageColumns,
                navHide: true,
                // A thank-you page is reached after sending a form; it is not a
                // page for search engines (found by a crawl of the showcase on 2026-12-05: 24 pages indexable).
                attributes: ['no_index' => 1]
            );
            $this->upsertPage(
                $formPageUid,
                $form['thankTitleDe'],
                '/extensions/powermail/forms/' . $form['slug'] . '/danke',
                $sorting + 129,
                $now,
                $pageColumns,
                $germanLanguageUid,
                $thankUid,
                true,
                ['no_index' => 1]
            );
            $createdPages += 2;

            $pluginUid = $this->insertPowermailPluginContent(
                $formPageUid,
                $form['pageTitleEn'],
                $formUids['default'],
                $storagePid,
                $thankUid,
                (bool)$form['moresteps'],
                512,
                $now,
                $contentColumns
            );
            // German elements are translations on the English pages, like the overview: content
            // attached to a page's translation record never renders. The thank-you target is the
            // English page too; TYPO3 links to its German translation.
            $this->insertPowermailPluginContent(
                $formPageUid,
                $form['pageTitleDe'],
                $formUids['german'],
                $storagePid,
                $thankUid,
                (bool)$form['moresteps'],
                512,
                $now,
                $contentColumns,
                $germanLanguageUid,
                $pluginUid
            );

            $thankContentUid = $this->insertTextContent(
                $thankUid,
                $form['thankTitleEn'],
                $form['thankBodyEn'],
                256,
                $now,
                $contentColumns,
                hideHeader: true,
            );
            $this->insertTextContent(
                $thankUid,
                $form['thankTitleDe'],
                $form['thankBodyDe'],
                256,
                $now,
                $contentColumns,
                $germanLanguageUid,
                $thankContentUid,
                hideHeader: true,
            );

            $overviewEntries[] = [
                'pageUid' => $formPageUid,
                'titleEn' => (string)$form['pageTitleEn'],
                'titleDe' => (string)$form['pageTitleDe'],
                'introEn' => (string)$form['introEn'],
                'introDe' => (string)$form['introDe'],
            ];
        }

        // Overview on the lab root page: one linked entry per shadcn-styled
        // powermail template, so the lab page doubles as a template index.
        $overviewUid = $this->insertTextContent(
            $rootUid,
            'Powermail templates from Desiderio',
            $this->buildOverviewBody($overviewEntries, false),
            384,
            $now,
            $contentColumns
        );
        $this->insertTextContent(
            $rootUid,
            'Powermail-Vorlagen von Desiderio',
            $this->buildOverviewBody($overviewEntries, true),
            384,
            $now,
            $contentColumns,
            $germanLanguageUid,
            $overviewUid
        );

        $this->repointFormReferences($replacedForms, $createdForms, $now);

        return ['pages' => $createdPages, 'forms' => intdiv(count($createdForms), 2), 'skipped' => false];
    }

    /**
     * Content outside the lab pages that uses a demo form (the element
     * library's Powermail preview, a page an editor built from one) still
     * names a uid this run has just deleted, and Powermail would answer it
     * with "choose a form". Point it at the form that replaced it.
     *
     * @param array<int, string> $replaced deleted form uid => "slug:default" | "slug:german"
     * @param array<string, int> $created "slug:default" | "slug:german" => new form uid
     */
    private function repointFormReferences(array $replaced, array $created, int $now): void
    {
        if ($replaced === [] || $created === []) {
            return;
        }
        $connection = $this->connectionPool->getConnectionForTable('tt_content');
        $rows = $connection->executeQuery(
            'SELECT uid, pi_flexform FROM tt_content WHERE CType = :ctype AND deleted = 0 AND pi_flexform LIKE :field',
            ['ctype' => 'powermail_pi1', 'field' => '%settings.flexform.main.form%'],
            ['ctype' => ParameterType::STRING, 'field' => ParameterType::STRING]
        )->fetchAllAssociative();
        foreach ($rows as $row) {
            $flexform = (string)$row['pi_flexform'];
            $updated = self::repointFlexform($flexform, $replaced, $created);
            if ($updated !== $flexform) {
                $connection->update('tt_content', ['pi_flexform' => $updated, 'tstamp' => $now], ['uid' => (int)$row['uid']]);
            }
        }
    }

    /**
     * The plugin flexform with its form uid swapped for the form that replaced
     * it; unchanged when it names a form this run did not replace.
     *
     * @param array<int, string> $replaced deleted form uid => "slug:default" | "slug:german"
     * @param array<string, int> $created "slug:default" | "slug:german" => new form uid
     */
    public static function repointFlexform(string $flexform, array $replaced, array $created): string
    {
        return preg_replace_callback(
            '#(<field index="settings\.flexform\.main\.form">\s*<value index="vDEF">)(\d+)(</value>)#',
            static function (array $match) use ($replaced, $created): string {
                $key = $replaced[(int)$match[2]] ?? null;

                return $key !== null && isset($created[$key]) ? $match[1] . $created[$key] . $match[3] : $match[0];
            },
            $flexform
        ) ?? $flexform;
    }

    /**
     * @param list<array{pageUid: int, titleEn: string, titleDe: string, introEn: string, introDe: string}> $entries
     */
    private function buildOverviewBody(array $entries, bool $german): string
    {
        $items = '';
        foreach ($entries as $entry) {
            $items .= sprintf(
                '<li><p><strong><a href="t3://page?uid=%d">%s</a></strong><br>%s</p></li>',
                $entry['pageUid'],
                htmlspecialchars($german ? $entry['titleDe'] : $entry['titleEn']),
                htmlspecialchars($german ? $entry['introDe'] : $entry['introEn'])
            );
        }

        $note = $german
            ? '<p>Jede Vorlage nutzt die shadcn-Feldpartials von Desiderio und Friendly Captcha. Nach dem Absenden öffnet sie ihre eigene Danke-Seite.</p>'
            : '<p>Every template uses Desiderio\'s shadcn field partials and Friendly Captcha. After sending, it opens its own thank-you page.</p>';

        return $note . '<ul>' . $items . '</ul>';
    }

    /**
     * @return list<DemoForm>
     */
    /**
     * @return list<DemoForm>
     */
    public function getDemoForms(): array
    {
        return PowermailDemoFormDefinitions::demoForms();
    }

    /**
     * @param array<string, mixed> $form one entry of PowermailDemoFormDefinitions::demoForms()
     * @return array{default: int, german: int} uids of the created form and its translation
     */
    private function insertPowermailForm(int $storagePid, array $form, int $germanLanguageUid, int $now): array
    {
        $formColumns = $this->databaseSchema->getColumnNames('tx_powermail_domain_model_form');
        $pageColumns = $this->databaseSchema->getColumnNames('tx_powermail_domain_model_page');
        $fieldColumns = $this->databaseSchema->getColumnNames('tx_powermail_domain_model_field');

        $formUid = $this->insertRow('tx_powermail_domain_model_form', [
            'pid' => $storagePid,
            'title' => $form['titleEn'],
            'css' => 'desiderio-powermail-demo desiderio-powermail-' . $form['slug'],
            'pages' => count($form['pages']),
            'autocomplete_token' => 'on',
            'sys_language_uid' => 0,
            'crdate' => $now,
            'tstamp' => $now,
        ], $formColumns);

        $formTranslationUid = $this->insertRow('tx_powermail_domain_model_form', [
            'pid' => $storagePid,
            'title' => $form['titleDe'],
            'css' => 'desiderio-powermail-demo desiderio-powermail-' . $form['slug'],
            'pages' => count($form['pages']),
            'autocomplete_token' => 'on',
            'sys_language_uid' => $germanLanguageUid,
            'l10n_parent' => $formUid,
            'l10n_source' => $formUid,
            'crdate' => $now,
            'tstamp' => $now,
        ], $formColumns);

        foreach ($form['pages'] as $pageIndex => $page) {
            $pageUid = $this->insertPowermailPage($storagePid, $formUid, $page, false, $pageIndex, $now, $pageColumns);
            $translatedPageUid = $this->insertPowermailPage($storagePid, $formTranslationUid, $page, true, $pageIndex, $now, $pageColumns, $germanLanguageUid, $pageUid);
            foreach ($page['fields'] as $fieldIndex => $field) {
                $fieldUid = $this->insertPowermailField($storagePid, $pageUid, $field, false, $fieldIndex, $now, $fieldColumns);
                $this->insertPowermailField($storagePid, $translatedPageUid, $field, true, $fieldIndex, $now, $fieldColumns, $germanLanguageUid, $fieldUid);
            }
        }

        return ['default' => $formUid, 'german' => $formTranslationUid];
    }

    /**
     * @param DemoPage $page
     * @param array<string, true> $columns
     */
    private function insertPowermailPage(
        int $storagePid,
        int $formUid,
        array $page,
        bool $translated,
        int $index,
        int $now,
        array $columns,
        int $languageUid = 0,
        int $l10nParent = 0,
    ): int {
        return $this->insertRow('tx_powermail_domain_model_page', [
            'pid' => $storagePid,
            'form' => $formUid,
            'title' => $translated ? $page['titleDe'] : $page['titleEn'],
            'css' => '',
            'fields' => count($page['fields']),
            'sorting' => ($index + 1) * 256,
            'sys_language_uid' => $languageUid,
            'l10n_parent' => $l10nParent,
            'l10n_source' => $l10nParent,
            'crdate' => $now,
            'tstamp' => $now,
        ], $columns);
    }

    /**
     * @param DemoField $field
     * @param array<string, true> $columns
     */
    private function insertPowermailField(
        int $storagePid,
        int $pageUid,
        array $field,
        bool $translated,
        int $index,
        int $now,
        array $columns,
        int $languageUid = 0,
        int $l10nParent = 0,
    ): int {
        return $this->insertRow('tx_powermail_domain_model_field', [
            'pid' => $storagePid,
            'page' => $pageUid,
            'title' => $translated ? $field['titleDe'] : $field['titleEn'],
            'type' => $field['type'],
            'marker' => $field['marker'],
            'own_marker_select' => 1,
            'mandatory' => (int)(bool)$field['mandatory'],
            'mandatory_text' => $field['mandatory'] ? ($translated ? 'Bitte füllen Sie dieses Feld aus.' : 'Please complete this field.') : '',
            'validation' => $field['validation'],
            'validation_configuration' => $field['validationConfiguration'],
            'sender_email' => (int)(bool)$field['sender_email'],
            'sender_name' => (int)(bool)$field['sender_name'],
            'placeholder' => $translated ? $field['placeholderDe'] : $field['placeholderEn'],
            'prefill_value' => $field['prefill'],
            'autocomplete_token' => $field['autocompleteToken'],
            'autocomplete_section' => $field['autocompleteSection'],
            'autocomplete_type' => $field['autocompleteType'],
            'autocomplete_purpose' => $field['autocompletePurpose'],
            'settings' => $this->buildOptionSettings($field['options'], $translated),
            'text' => $translated ? $field['textDe'] : $field['textEn'],
            'css' => '',
            'sorting' => ($index + 1) * 256,
            'sys_language_uid' => $languageUid,
            'l10n_parent' => $l10nParent,
            'l10n_source' => $l10nParent,
            'crdate' => $now,
            'tstamp' => $now,
        ], $columns);
    }

    /**
     * @param list<array{0: string, 1: string, 2: string}> $options
     */
    private function buildOptionSettings(array $options, bool $translated): string
    {
        $lines = [];
        foreach ($options as $option) {
            $label = $translated ? $option[1] : $option[0];
            $lines[] = $label . '|' . $option[2];
        }

        return implode("\n", $lines);
    }

    /**
     * @param array<string, true> $columns
     */
    private function insertTextContent(
        int $pid,
        string $header,
        string $body,
        int $sorting,
        int $now,
        array $columns,
        int $languageUid = 0,
        int $translationParentUid = 0,
        bool $hideHeader = false,
    ): int {
        return $this->insertRow('tt_content', [
            'pid' => $pid,
            'CType' => 'text',
            'header' => $header,
            // Confirmation pages already show this heading as their page title.
            'header_layout' => $hideHeader ? 100 : 0,
            'bodytext' => $body,
            'colPos' => 0,
            'sorting' => $sorting,
            'hidden' => 0,
            'sys_language_uid' => $languageUid,
            'l18n_parent' => $translationParentUid,
            'l10n_parent' => $translationParentUid,
            'l10n_source' => $translationParentUid,
            'crdate' => $now,
            'tstamp' => $now,
        ], $columns);
    }

    /**
     * @param array<string, true> $columns
     */
    private function insertPowermailPluginContent(
        int $pid,
        string $header,
        int $formUid,
        int $storagePid,
        int $thankPid,
        bool $moresteps,
        int $sorting,
        int $now,
        array $columns,
        int $languageUid = 0,
        int $translationParentUid = 0,
    ): int {
        return $this->insertRow('tt_content', [
            'pid' => $pid,
            'CType' => 'powermail_pi1',
            'header' => $header,
            'header_layout' => 100,
            'pi_flexform' => $this->buildPowermailFlexform($formUid, $storagePid, $thankPid, $moresteps, $languageUid !== 0),
            'colPos' => 0,
            'sorting' => $sorting,
            'hidden' => 0,
            'sys_language_uid' => $languageUid,
            'l18n_parent' => $translationParentUid,
            'l10n_parent' => $translationParentUid,
            'l10n_source' => $translationParentUid,
            'crdate' => $now,
            'tstamp' => $now,
        ], $columns);
    }

    /**
     * The plugin's FlexForm as DataHandler stores it when an editor saves the plugin.
     *
     * Written by hand, each value sat on its field's line. TYPO3 reads that the same way, but
     * Powermail's form overview looked for the backend's layout as text and listed no page under
     * "Used on Page" for any plugin this seeder had made.
     */
    private function buildPowermailFlexform(int $formUid, int $storagePid, int $thankPid, bool $moresteps, bool $german = false): string
    {
        // The German plugin mails its sender in German (as webcon_jev's examples
        // do); a crawl of the showcase on 2026-12-05 found the English text on German pages.
        // Chinese and Hungarian come from the site's translation memory.
        $values = [
            'main' => [
                'settings.flexform.main.form' => (string)$formUid,
                'settings.flexform.main.confirmation' => '0',
                'settings.flexform.main.optin' => '0',
                'settings.flexform.main.moresteps' => $moresteps ? '1' : '0',
                'settings.flexform.main.pid' => (string)$storagePid,
            ],
            'receiver' => [
                'settings.flexform.receiver.name' => 'Webconsulting',
                'settings.flexform.receiver.email' => 'office@webconsulting.at',
                'settings.flexform.receiver.subject' => 'Powermail form submission',
                'settings.flexform.receiver.body' => '{powermail_all}',
            ],
            'sender' => [
                'settings.flexform.sender.name' => 'Webconsulting',
                'settings.flexform.sender.email' => 'office@webconsulting.at',
                'settings.flexform.sender.subject' => $german ? 'Vielen Dank für Ihre Anfrage' : 'Thank you for your request',
                'settings.flexform.sender.body' => $german ? 'Danke, wir haben Ihre Anfrage erhalten.' : 'Thank you. We received your request.',
            ],
            'thx' => [
                'settings.flexform.thx.body' => $german ? 'Vielen Dank für Ihre Nachricht.' : 'Thank you for your submission.',
                'settings.flexform.thx.redirect' => (string)$thankPid,
            ],
        ];

        $data = [];
        foreach ($values as $sheet => $fields) {
            foreach ($fields as $field => $value) {
                $data[$sheet]['lDEF'][$field]['vDEF'] = $value;
            }
        }

        return $this->flexFormTools->flexArray2Xml(['data' => $data]);
    }

    /**
     * @param array<string, true> $columns
     * @param array<string, string|int> $attributes Further page columns, such as nav_title and abstract
     */
    private function upsertPage(
        int $pid,
        string $title,
        string $slug,
        int $sorting,
        int $now,
        array $columns,
        int $languageUid = 0,
        int $l10nParent = 0,
        bool $navHide = false,
        array $attributes = [],
    ): int {
        $existingUid = $this->findExistingPageUid($pid, $slug, $languageUid, $l10nParent, $columns);
        $row = $this->databaseSchema->filterRow([
            ...$attributes,
            'pid' => $pid,
            'title' => $title,
            'doktype' => 1,
            'slug' => $slug,
            'hidden' => 0,
            'nav_hide' => (int)$navHide,
            'sorting' => $sorting,
            'sys_language_uid' => $languageUid,
            'l10n_parent' => $l10nParent,
            'l10n_source' => $l10nParent,
            'crdate' => $now,
            'tstamp' => $now,
        ], $columns);

        $connection = $this->connectionPool->getConnectionForTable('pages');
        if ($existingUid !== null) {
            unset($row['pid'], $row['crdate']);
            $connection->update('pages', $row, ['uid' => $existingUid]);
            return $existingUid;
        }

        $connection->insert('pages', $row);
        return $this->normalizeInteger($connection->lastInsertId());
    }

    /**
     * @param array<string, true> $columns
     */
    private function findExistingPageUid(int $pid, string $slug, int $languageUid, int $l10nParent, array $columns): ?int
    {
        // Directly below $pid, or one level deeper: the site menu may move the
        // lab below a hub page (Desiderio), and the pages keep their slugs.
        $where = [
            '(pid = :pid OR pid IN (SELECT hub.uid FROM pages hub WHERE hub.pid = :pid AND hub.deleted = 0 AND hub.sys_language_uid = 0))',
            'deleted = 0',
            'slug = :slug',
        ];
        $parameters = ['pid' => $pid, 'slug' => $slug];
        $types = ['pid' => ParameterType::INTEGER, 'slug' => ParameterType::STRING];

        if (isset($columns['sys_language_uid'])) {
            $where[] = 'sys_language_uid = :languageUid';
            $parameters['languageUid'] = $languageUid;
            $types['languageUid'] = ParameterType::INTEGER;
        }
        if ($l10nParent > 0 && isset($columns['l10n_parent'])) {
            $where[] = 'l10n_parent = :l10nParent';
            $parameters['l10nParent'] = $l10nParent;
            $types['l10nParent'] = ParameterType::INTEGER;
        }

        $uid = $this->connectionPool
            ->getConnectionForTable('pages')
            ->executeQuery('SELECT uid FROM pages WHERE ' . implode(' AND ', $where) . ' ORDER BY uid DESC LIMIT 1', $parameters, $types)
            ->fetchOne();

        return $uid === false ? null : $this->normalizeInteger($uid);
    }

    /**
     * @param list<int>|null $languageUids only pages in these languages (null: every language)
     * @return list<int>
     */
    private function findOwnedChildPageUids(?array $languageUids = null): array
    {
        // Jev manages its own pages below /extensions/powermail/forms/jev/.
        $where = ['deleted = 0', 'slug LIKE :slug', 'slug NOT LIKE :jev'];
        $parameters = ['slug' => '/extensions/powermail/forms/%', 'jev' => '/extensions/powermail/forms/jev/%'];
        $types = ['slug' => ParameterType::STRING, 'jev' => ParameterType::STRING];
        if ($languageUids !== null) {
            $where[] = 'sys_language_uid IN (' . implode(',', $languageUids) . ')';
        }

        $uids = $this->connectionPool
            ->getConnectionForTable('pages')
            ->executeQuery('SELECT uid FROM pages WHERE ' . implode(' AND ', $where), $parameters, $types)
            ->fetchFirstColumn();

        return $this->normalizeIntegerList($uids);
    }

    /**
     * @param list<int> $pageUids
     * @param array<string, true> $columns
     */
    private function hidePages(array $pageUids, int $now, array $columns): void
    {
        if ($pageUids === []) {
            return;
        }

        $row = [];
        if (isset($columns['hidden'])) {
            $row['hidden'] = 1;
        }
        if (isset($columns['nav_hide'])) {
            $row['nav_hide'] = 1;
        }
        if (isset($columns['tstamp'])) {
            $row['tstamp'] = $now;
        }
        if ($row === []) {
            return;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder
            ->update('pages')
            ->where(
                $queryBuilder->expr()->in(
                    'uid',
                    $queryBuilder->createNamedParameter($pageUids, ArrayParameterType::INTEGER)
                )
            );
        foreach ($row as $column => $value) {
            $queryBuilder->set($column, (string)$value);
        }
        $queryBuilder->executeStatement();
    }

    /**
     * @return array<int, string> soft-deleted form uid => "slug:default" | "slug:german"
     */
    private function softDeleteOwnedPowermailRecords(int $now): array
    {
        $forms = $this->connectionPool
            ->getConnectionForTable('tx_powermail_domain_model_form')
            ->executeQuery(
                'SELECT uid, css, sys_language_uid FROM tx_powermail_domain_model_form WHERE deleted = 0 AND css LIKE :css',
                ['css' => 'desiderio-powermail-demo%'],
                ['css' => ParameterType::STRING]
            )
            ->fetchAllAssociative();
        $replaced = [];
        foreach ($forms as $form) {
            if (preg_match('/(?:^|\s)desiderio-powermail-(?!demo(?:\s|$))([a-z0-9-]+)/', (string)$form['css'], $slug) === 1) {
                $replaced[(int)$form['uid']] = $slug[1] . ':' . ((int)$form['sys_language_uid'] === 0 ? 'default' : 'german');
            }
        }
        $formUids = $this->normalizeIntegerList(array_column($forms, 'uid'));
        if ($formUids === []) {
            return [];
        }

        $pageUids = $this->connectionPool
            ->getConnectionForTable('tx_powermail_domain_model_page')
            ->executeQuery(
                'SELECT uid FROM tx_powermail_domain_model_page WHERE form IN (:forms)',
                ['forms' => $formUids],
                ['forms' => ArrayParameterType::INTEGER]
            )
            ->fetchFirstColumn();
        $pageUids = $this->normalizeIntegerList($pageUids);

        if ($pageUids !== []) {
            $this->softDeleteRows('tx_powermail_domain_model_field', 'page', $pageUids, $now);
            $this->softDeleteRows('tx_powermail_domain_model_page', 'uid', $pageUids, $now);
        }
        $this->softDeleteRows('tx_powermail_domain_model_form', 'uid', $formUids, $now);

        return $replaced;
    }

    /**
     * @param list<int> $pageUids
     */
    private function softDeleteContentOnPages(array $pageUids, int $now): void
    {
        if ($pageUids === []) {
            return;
        }

        $this->softDeleteRows('tt_content', 'pid', $pageUids, $now);
    }

    /**
     * @param list<int> $values
     */
    private function softDeleteRows(string $table, string $field, array $values, int $now): void
    {
        if ($values === [] || !$this->databaseSchema->tableHasColumn($table, 'deleted')) {
            return;
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder
            ->update($table)
            ->set('deleted', '1')
            ->set('tstamp', (string)$now)
            ->where(
                $queryBuilder->expr()->in(
                    $field,
                    $queryBuilder->createNamedParameter($values, ArrayParameterType::INTEGER)
                )
            )
            ->executeStatement();
    }

    /**
     * @param array<string, mixed> $row
     * @param array<string, true> $columns
     */
    private function insertRow(string $table, array $row, array $columns): int
    {
        $connection = $this->connectionPool->getConnectionForTable($table);
        $connection->insert($table, $this->databaseSchema->filterRow($row, $columns));

        return $this->normalizeInteger($connection->lastInsertId());
    }

    private function normalizeInteger(mixed $value): int
    {
        if (is_int($value)) {
            return $value;
        }
        if (is_string($value) && is_numeric($value)) {
            return (int)$value;
        }

        return 0;
    }

    /**
     * @param list<mixed> $values
     * @return list<int>
     */
    private function normalizeIntegerList(array $values): array
    {
        $integers = [];
        foreach ($values as $value) {
            if (is_int($value)) {
                $integers[] = $value;
                continue;
            }
            if (is_string($value) && is_numeric($value)) {
                $integers[] = (int)$value;
            }
        }

        return $integers;
    }

    private function tableExists(string $table): bool
    {
        try {
            $this->connectionPool->getConnectionForTable($table)->createSchemaManager()->listTableColumns($table);
            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
