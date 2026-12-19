<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Seeding;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Creates or updates live records through the DataHandler, together with
 * their translations. A record is found again by the columns that identify
 * it, so a seeder can run as often as needed.
 */
final readonly class DataHandlerRecordWriter
{
    public function __construct(
        private ConnectionPool $connectionPool,
    ) {}

    /**
     * @param array<string, int|string> $identity The columns that find the record again
     * @param array<string, mixed> $fields
     */
    public function upsert(string $table, array $identity, array $fields): int
    {
        $uid = $this->find($table, $identity);
        $id = $uid === null ? 'NEW' . bin2hex(random_bytes(8)) : (string)$uid;
        $dataHandler = $this->process([$table => [$id => [...$identity, ...$fields]]]);
        if ($uid !== null) {
            return $uid;
        }
        $created = $dataHandler->substNEWwithIDs[$id] ?? null;
        if (!is_numeric($created)) {
            throw new \RuntimeException(sprintf('No %s record was created.', $table), 1797681001);
        }

        return (int)$created;
    }

    /**
     * Writes the translation of a record. Pages and content elements name
     * their original in different columns, the TCA knows which.
     *
     * @param array<string, mixed> $fields
     */
    public function translate(string $table, int $uid, int $pid, int $languageId, array $fields): int
    {
        $parentField = $this->translationParentField($table);

        return $this->upsert($table, [
            $parentField => $uid,
            'sys_language_uid' => $languageId,
        ], ['pid' => $pid, ...$fields]);
    }

    /**
     * Puts records into the given order below one page.
     *
     * @param list<int> $uids
     */
    public function sort(string $table, int $pid, array $uids): void
    {
        foreach ($uids as $position => $uid) {
            $this->move($table, $uid, $position === 0 ? $pid : -$uids[$position - 1]);
        }
    }

    /**
     * Puts a record directly behind another one of the same table.
     */
    public function moveBehind(string $table, int $uid, int $previousUid): void
    {
        $this->move($table, $uid, -$previousUid);
    }

    /**
     * @param array<string, int|string> $identity
     */
    public function find(string $table, array $identity): ?int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->getRestrictions()->removeAll();
        $queryBuilder->select('uid')->from($table)->orderBy('uid')->setMaxResults(1);
        foreach ([...$identity, ...$this->liveConstraints($table)] as $column => $value) {
            $queryBuilder->andWhere($queryBuilder->expr()->eq($column, $queryBuilder->createNamedParameter($value)));
        }
        $uid = $queryBuilder->executeQuery()->fetchOne();

        return is_numeric($uid) ? (int)$uid : null;
    }

    /**
     * @return array<string, int>
     */
    private function liveConstraints(string $table): array
    {
        $constraints = ['deleted' => 0];
        $columns = $this->connectionPool->getConnectionForTable($table)->getSchemaInformation()->listTableColumnNames($table);
        if (in_array('t3ver_wsid', $columns, true)) {
            $constraints['t3ver_wsid'] = 0;
        }

        return $constraints;
    }

    private function translationParentField(string $table): string
    {
        $tca = $GLOBALS['TCA'] ?? null;
        $field = is_array($tca) ? ($tca[$table]['ctrl']['transOrigPointerField'] ?? null) : null;
        if (!is_string($field)) {
            throw new \RuntimeException(sprintf('The table %s cannot be translated.', $table), 1797681002);
        }

        return $field;
    }

    /**
     * @param array<string, array<string, array<string, mixed>>> $data
     */
    private function process(array $data): DataHandler
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start($data, []);
        $dataHandler->process_datamap();
        $this->throwOnErrors($dataHandler);

        return $dataHandler;
    }

    private function move(string $table, int $uid, int $target): void
    {
        $dataHandler = GeneralUtility::makeInstance(DataHandler::class);
        $dataHandler->start([], [$table => [$uid => ['move' => $target]]]);
        $dataHandler->process_cmdmap();
        $this->throwOnErrors($dataHandler);
    }

    private function throwOnErrors(DataHandler $dataHandler): void
    {
        if ($dataHandler->errorLog === []) {
            return;
        }
        $messages = [];
        foreach ($dataHandler->errorLog as $message) {
            $messages[] = is_scalar($message) ? (string)$message : 'unknown error';
        }
        throw new \RuntimeException(implode("\n", $messages), 1797681003);
    }
}
