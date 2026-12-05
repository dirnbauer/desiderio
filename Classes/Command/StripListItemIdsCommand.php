<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Configuration\Richtext;
use TYPO3\CMS\Core\Core\Bootstrap;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Html\RteHtmlParser;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Removes CKEditor's data-list-item-id from stored rich text.
 *
 * CKEditor's list plugin marks every list item with a data-list-item-id while
 * editing; TYPO3 asked for the data without it only since Desiderio's
 * stored-markup plugin (Resources/Public/JavaScript/Rte/stored-markup-plugin.js),
 * so records saved before carry it. Left in place, the next save of such a
 * record removes it, a change the editor did not make.
 *
 * Every rich-text field of every table is searched (TCA enableRichtext, also in
 * a type's columnsOverrides). A value is written only when removing the
 * attribute is its only change: the result is run through the RTE's own
 * processing for the database first (what DataHandler does on save), and a
 * value that would come out different in any other way is reported and left
 * alone. Writes go through DataHandler. Dry run by default.
 */
#[AsCommand(
    name: 'desiderio:rte:strip-list-item-ids',
    description: 'Remove CKEditor\'s data-list-item-id from stored rich text (dry-run by default, use --apply to write)',
)]
final class StripListItemIdsCommand extends Command
{
    private const string PATTERN = '/\s+data-list-item-id="[^"]*"/';

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly Richtext $richtext,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('apply', null, InputOption::VALUE_NONE, 'Write the changes (without this flag only reports)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $apply = (bool)$input->getOption('apply');
        Bootstrap::initializeBackendAuthentication();

        $data = [];
        $found = 0;
        $skipped = [];
        foreach (self::richtextFields() as $table => $columns) {
            foreach ($columns as $column) {
                $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
                $queryBuilder->getRestrictions()->removeAll()->add(GeneralUtility::makeInstance(DeletedRestriction::class));
                $rows = $queryBuilder
                    ->select('*')
                    ->from($table)
                    ->where($queryBuilder->expr()->like($column, $queryBuilder->createNamedParameter('%data-list-item-id=%')))
                    ->executeQuery()
                    ->fetchAllAssociative();
                foreach ($rows as $row) {
                    $value = $row[$column] ?? null;
                    $uid = is_scalar($row['uid'] ?? null) ? (int)$row['uid'] : 0;
                    if (!is_string($value) || $uid === 0) {
                        continue;
                    }
                    $found++;
                    $cleaned = (string)preg_replace(self::PATTERN, '', $value);
                    if ($this->persisted($table, $column, $row, $cleaned) !== $cleaned) {
                        $skipped[] = sprintf('%s.%s uid=%d', $table, $column, $uid);
                        continue;
                    }
                    $data[$table][$uid][$column] = $cleaned;
                    if ($output->isVerbose()) {
                        $io->writeln(sprintf('  clean %s.%s uid=%d', $table, $column, $uid));
                    }
                }
            }
        }

        $records = array_sum(array_map(count(...), $data));
        if ($apply && $data !== []) {
            $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
            $dataHandler->start($data, []);
            $dataHandler->process_datamap();
            if ($dataHandler->errorLog !== []) {
                $io->error($dataHandler->errorLog);
                return Command::FAILURE;
            }
        }

        foreach ($skipped as $record) {
            $io->writeln('  left alone (processing would change more than the attribute): ' . $record);
        }
        $io->success(sprintf(
            '%s%d value(s) carry data-list-item-id; %d cleaned, %d left alone.',
            $apply ? '' : '[dry-run] ',
            $found,
            $records,
            count($skipped),
        ));

        return Command::SUCCESS;
    }

    /**
     * The value as DataHandler would store it: the RTE's processing for the
     * database, with the preset of the record's type.
     *
     * @param array<string, mixed> $row
     */
    private function persisted(string $table, string $column, array $row, string $value): string
    {
        $recordType = (string)BackendUtility::getTCAtypeValue($table, $row);
        $fieldConfig = self::fieldConfig($table, $column, $recordType);
        $pid = is_scalar($row['pid'] ?? null) ? (int)$row['pid'] : 0;
        $configuration = $this->richtext->getConfiguration($table, $column, $pid, $recordType, $fieldConfig);
        $processing = is_array($configuration['proc.'] ?? null) ? $configuration['proc.'] : [];

        return GeneralUtility::makeInstance(RteHtmlParser::class)->transformTextForPersistence($value, $processing);
    }

    /**
     * @return array<string, mixed>
     */
    private static function fieldConfig(string $table, string $column, string $recordType): array
    {
        $tca = $GLOBALS['TCA'][$table] ?? [];
        $config = is_array($tca['columns'][$column]['config'] ?? null) ? $tca['columns'][$column]['config'] : [];
        $override = $tca['types'][$recordType]['columnsOverrides'][$column]['config'] ?? null;

        return is_array($override) ? array_replace_recursive($config, $override) : $config;
    }

    /**
     * Tables and their columns that are rich text in at least one type.
     *
     * @return array<string, list<string>>
     */
    private static function richtextFields(): array
    {
        $fields = [];
        foreach ($GLOBALS['TCA'] ?? [] as $table => $tca) {
            if (!is_string($table) || !is_array($tca)) {
                continue;
            }
            foreach ($tca['columns'] ?? [] as $column => $definition) {
                if (!is_string($column) || !is_array($definition)) {
                    continue;
                }
                $richtext = (bool)($definition['config']['enableRichtext'] ?? false);
                foreach ($tca['types'] ?? [] as $type) {
                    $richtext = $richtext || (bool)($type['columnsOverrides'][$column]['config']['enableRichtext'] ?? false);
                }
                if ($richtext && ($definition['config']['type'] ?? '') === 'text') {
                    $fields[$table][] = $column;
                }
            }
        }

        return $fields;
    }
}
