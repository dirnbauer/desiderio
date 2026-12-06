<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Core\Bootstrap;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Gives page translations the theme of their default-language page.
 *
 * Desiderio's page theme fields (the preset override, the screen-reader-only
 * page title) are the same in every language (`l10n_mode` exclude): TYPO3
 * copies them to the translations whenever the default page is saved or
 * translated. Translations made before a field became `exclude` (the preset
 * did in 4.39.0) still hold their own, usually empty, value, and the body
 * tag reads the translated records: such a page rendered the site's default
 * preset in every language but the default one.
 *
 * This hands each affected default page to the DataHandler, which copies the
 * fields to its translations the same way a save in the backend does. Only
 * live records of pages whose translations differ are touched; a second run
 * finds nothing to do.
 */
#[AsCommand(
    name: 'desiderio:theme:sync-translations',
    description: 'Copy each page\'s theme fields (preset, screen-reader-only title) to its translations',
)]
final class SyncThemeTranslationsCommand extends Command
{
    public function __construct(
        private readonly ConnectionPool $connectionPool,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('dry-run', null, InputOption::VALUE_NONE, 'List the translations that differ, change nothing');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $dryRun = $input->getOption('dry-run') === true;
        $fields = self::themeFields();
        if ($fields === []) {
            $io->error('No page theme field is configured as "l10n_mode" exclude.');
            return Command::FAILURE;
        }

        $differences = $this->findDifferences($fields);
        if ($differences === []) {
            $io->success(sprintf('%sAll page translations follow their default page (%s).', $dryRun ? '[dry-run] ' : '', implode(', ', $fields)));
            return Command::SUCCESS;
        }

        $rows = [];
        $pages = [];
        foreach ($differences as $difference) {
            $pages[$difference['page']] = $difference['field'];
            $rows[] = [
                $difference['page'],
                $difference['slug'],
                $difference['translation'],
                $difference['language'],
                $difference['field'],
                self::show($difference['from']) . ' → ' . self::show($difference['to']),
            ];
        }
        $io->table(['Page', 'Slug', 'Translation', 'Language', 'Field', 'Value'], $rows);

        if ($dryRun) {
            $io->success(sprintf('[dry-run] %d value(s) on %d page(s) would follow the default language.', count($differences), count($pages)));
            return Command::SUCCESS;
        }

        $dataMap = [];
        foreach ($pages as $page => $field) {
            // Any synchronised field of the default page in the data map
            // makes the DataHandler copy all of them to every translation.
            $value = $this->defaultValue($page, $field);
            $dataMap['pages'][$page][$field] = $value;
        }
        $this->backendUser();
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start($dataMap, []);
        $dataHandler->process_datamap();
        if ($dataHandler->errorLog !== []) {
            $io->error(array_map(static fn(mixed $entry): string => is_scalar($entry) ? (string)$entry : '', $dataHandler->errorLog));
            return Command::FAILURE;
        }

        $left = $this->findDifferences($fields);
        if ($left !== []) {
            $io->error(sprintf('%d value(s) still differ after the update.', count($left)));
            return Command::FAILURE;
        }
        $io->success(sprintf('%d value(s) on %d page(s) now follow the default language. Flush the page cache.', count($differences), count($pages)));
        return Command::SUCCESS;
    }

    /**
     * The Desiderio page fields that are the same in every language.
     *
     * @return list<string>
     */
    public static function themeFields(): array
    {
        $columns = $GLOBALS['TCA']['pages']['columns'] ?? [];
        if (!is_array($columns)) {
            return [];
        }
        $fields = [];
        foreach ($columns as $name => $column) {
            if (is_string($name) && str_starts_with($name, 'tx_desiderio_')
                && is_array($column) && ($column['l10n_mode'] ?? '') === 'exclude'
            ) {
                $fields[] = $name;
            }
        }
        sort($fields);
        return $fields;
    }

    /**
     * Live, not deleted translations whose value differs from their
     * default-language page.
     *
     * @param list<string> $fields
     * @return list<array{page: int, slug: string, translation: int, language: int, field: string, from: string, to: string}>
     */
    private function findDifferences(array $fields): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        // Hidden and time-restricted pages are translations too.
        $queryBuilder->getRestrictions()->removeAll();
        $select = ['p.uid AS page', 'p.slug AS slug', 't.uid AS translation', 't.sys_language_uid AS language'];
        foreach ($fields as $index => $field) {
            $select[] = 'p.' . $field . ' AS d' . $index;
            $select[] = 't.' . $field . ' AS t' . $index;
        }
        $rows = $queryBuilder
            ->select(...$select)
            ->from('pages', 't')
            ->join('t', 'pages', 'p', $queryBuilder->expr()->eq('p.uid', $queryBuilder->quoteIdentifier('t.l10n_parent')))
            ->where(
                $queryBuilder->expr()->gt('t.sys_language_uid', 0),
                $queryBuilder->expr()->eq('t.deleted', 0),
                $queryBuilder->expr()->eq('t.t3ver_wsid', 0),
                $queryBuilder->expr()->eq('p.deleted', 0),
                $queryBuilder->expr()->eq('p.t3ver_wsid', 0),
                $queryBuilder->expr()->eq('p.sys_language_uid', 0),
            )
            ->orderBy('p.uid')
            ->addOrderBy('t.sys_language_uid')
            ->executeQuery()
            ->fetchAllAssociative();

        $differences = [];
        foreach ($rows as $row) {
            foreach ($fields as $index => $field) {
                $default = self::string($row['d' . $index] ?? '');
                $translated = self::string($row['t' . $index] ?? '');
                if ($default === $translated) {
                    continue;
                }
                $differences[] = [
                    'page' => self::int($row['page'] ?? 0),
                    'slug' => self::string($row['slug'] ?? ''),
                    'translation' => self::int($row['translation'] ?? 0),
                    'language' => self::int($row['language'] ?? 0),
                    'field' => $field,
                    'from' => $translated,
                    'to' => $default,
                ];
            }
        }
        return $differences;
    }

    private function defaultValue(int $page, string $field): string
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        $value = $queryBuilder
            ->select($field)
            ->from('pages')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($page, Connection::PARAM_INT)))
            ->executeQuery()
            ->fetchOne();
        return self::string($value);
    }

    private function backendUser(): void
    {
        $backendUser = $GLOBALS['BE_USER'] ?? null;
        if (!$backendUser instanceof BackendUserAuthentication || !is_array($backendUser->user)) {
            // The command line user, logged in.
            Bootstrap::initializeBackendAuthentication();
            $backendUser = $GLOBALS['BE_USER'] ?? null;
        }
        if ($backendUser instanceof BackendUserAuthentication) {
            // Live records only: a workspace the user last worked in must not
            // turn the update into workspace versions.
            // In this process only: setWorkspace() would also store it on the shared command-line user, which every other command-line process starts in.
            $backendUser->setTemporaryWorkspace(0);
        }
    }

    private static function show(string $value): string
    {
        return $value === '' ? '(empty)' : $value;
    }

    private static function string(mixed $value): string
    {
        return is_scalar($value) ? (string)$value : '';
    }

    private static function int(mixed $value): int
    {
        return is_numeric($value) ? (int)$value : 0;
    }
}
