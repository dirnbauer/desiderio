<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Seeding;

use Doctrine\DBAL\ArrayParameterType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Expression\CompositeExpression;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;

/**
 * Soft-deletes previously seeded Desiderio content elements on a page and
 * removes their file references and collection child rows. Only live
 * workspace rows are touched.
 *
 * An element another seeder owns stays, with its files and collection rows:
 * such a seeder marks its elements in `rowDescription` as "Seeded by
 * <command> (<key>). A reseed replaces it." (sitepackage:films:seed puts a film
 * and its transcript on 61 styleguide pages this way). Before, every styleguide
 * seed deleted them and only a films:seed run afterwards put them back: two
 * seeders undoing each other (found on 2026-12-06).
 */
final class DesiderioContentCleaner
{
    /**
     * Where the kept elements of other seeders stood: per page, each one's uid
     * and how many of the seeded elements came before it.
     *
     * @var array<int, list<array{uid: int, after: int}>>
     */
    private array $foreignPositions = [];

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly LiveWorkspaceQueryHelper $liveWorkspaceQueryHelper,
        private readonly CollectionCleanupService $collectionCleanupService,
        private readonly ContentBlockCollectionMap $contentBlockCollectionMap,
    ) {}

    /**
     * @param list<string> $additionalCTypes Core CTypes that should be replaced as well
     */
    public function softDeleteSeededContent(
        int $pageUid,
        int $now,
        array $additionalCTypes = [],
        bool $cleanupPageCollections = false,
    ): void {
        $existingContentUids = $this->findSeededContentUids($pageUid, $additionalCTypes);
        $foreignUids = $this->findElementsOfOtherSeeders($pageUid);
        $existingContentUids = array_values(array_diff($existingContentUids, $foreignUids));
        if ($foreignUids !== [] && !isset($this->foreignPositions[$pageUid])) {
            $this->foreignPositions[$pageUid] = self::positionsAmong($this->defaultLanguageOrder($pageUid), $foreignUids);
        }
        if ($existingContentUids !== []) {
            $this->collectionCleanupService->deleteFileReferencesForRecords('tt_content', $existingContentUids);
            $this->collectionCleanupService->deleteCollectionRowsForParentUids(
                $existingContentUids,
                'tt_content',
                $this->contentBlockCollectionMap->getCollectionsByParentTable(),
            );
        }
        if ($cleanupPageCollections) {
            $this->collectionCleanupService->deleteCollectionRowsForPage(
                $pageUid,
                $this->contentBlockCollectionMap->getCollectionTableNames(),
                $this->collectionCleanupService->findCollectionRowUidsForParentUids(
                    $foreignUids,
                    'tt_content',
                    $this->contentBlockCollectionMap->getCollectionsByParentTable(),
                ),
            );
        }

        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder
            ->update('tt_content')
            ->set('deleted', (string)1)
            ->set('tstamp', (string)$now)
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pageUid)),
                ...$this->buildCTypeConstraints($queryBuilder, $additionalCTypes),
                ...$this->liveWorkspaceQueryHelper->buildLiveWorkspaceConstraints($queryBuilder, 'tt_content'),
                ...($foreignUids === [] ? [] : [$queryBuilder->expr()->notIn('uid', $queryBuilder->createNamedParameter($foreignUids, ArrayParameterType::INTEGER))])
            )
            ->executeStatement();
    }

    /**
     * Puts every kept element back where it stood among the seeded elements
     * (after as many of them as before the reseed), with its translations.
     * Call it once the pages are seeded again.
     */
    public function restoreForeignElementPositions(): int
    {
        $moved = 0;
        $connection = $this->connectionPool->getConnectionForTable('tt_content');
        foreach ($this->foreignPositions as $pageUid => $positions) {
            $order = $this->defaultLanguageOrder($pageUid);
            $foreign = array_column($positions, 'uid');
            $own = array_values(array_filter($order, static fn(array $row): bool => !in_array($row['uid'], $foreign, true)));
            foreach (self::sortingsFor($own, $positions) as $uid => $sorting) {
                $connection->update('tt_content', ['sorting' => $sorting], ['uid' => $uid]);
                $connection->update('tt_content', ['sorting' => $sorting], ['l18n_parent' => $uid, 'deleted' => 0]);
                $moved++;
            }
        }
        $this->foreignPositions = [];

        return $moved;
    }

    /**
     * @param list<array{uid: int, sorting: int}> $order the page's elements, in order
     * @param list<int> $foreignUids
     * @return list<array{uid: int, after: int}>
     */
    public static function positionsAmong(array $order, array $foreignUids): array
    {
        $positions = [];
        $own = 0;
        foreach ($order as $row) {
            if (in_array($row['uid'], $foreignUids, true)) {
                $positions[] = ['uid' => $row['uid'], 'after' => $own];
            } else {
                $own++;
            }
        }

        return $positions;
    }

    /**
     * The sortings that put each kept element after the same number of seeded
     * elements as before; several in one gap keep their order.
     *
     * @param list<array{uid: int, sorting: int}> $own the seeded elements, in order
     * @param list<array{uid: int, after: int}> $positions
     * @return array<int, int> sorting per kept uid
     */
    public static function sortingsFor(array $own, array $positions): array
    {
        $groups = [];
        foreach ($positions as $position) {
            $groups[min($position['after'], count($own))][] = $position['uid'];
        }
        $sortings = [];
        foreach ($groups as $after => $uids) {
            $previous = $after === 0 ? (($own[0]['sorting'] ?? 256) - 256) : ($own[$after - 1]['sorting'] ?? 0);
            $next = $own[$after]['sorting'] ?? $previous + 256;
            $step = max(1, intdiv($next - $previous, count($uids) + 1));
            foreach ($uids as $index => $uid) {
                $sortings[$uid] = $previous + $step * ($index + 1);
            }
        }

        return $sortings;
    }

    /**
     * @return list<array{uid: int, sorting: int}>
     */
    private function defaultLanguageOrder(int $pageUid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()->removeAll();
        $rows = $queryBuilder
            ->select('uid', 'sorting')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pageUid)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0)),
                $queryBuilder->expr()->eq('sys_language_uid', $queryBuilder->createNamedParameter(0)),
                ...$this->liveWorkspaceQueryHelper->buildLiveWorkspaceConstraints($queryBuilder, 'tt_content')
            )
            ->orderBy('sorting')
            ->addOrderBy('uid')
            ->executeQuery()
            ->fetchAllAssociative();

        $order = [];
        foreach ($rows as $row) {
            if (is_numeric($row['uid'] ?? null) && is_numeric($row['sorting'] ?? null)) {
                $order[] = ['uid' => (int)$row['uid'], 'sorting' => (int)$row['sorting']];
            }
        }

        return $order;
    }

    /**
     * Whether a rowDescription marks an element another seeder owns:
     * "Seeded by <command> (…)", where the command is not one of Desiderio's.
     */
    public static function isOwnedByAnotherSeeder(string $rowDescription): bool
    {
        return preg_match('/^Seeded by ([a-z0-9-]+):[a-z0-9:_-]+[ .(]/i', trim($rowDescription), $match) === 1
            && strtolower($match[1]) !== 'desiderio';
    }

    /**
     * @return list<int>
     */
    private function findElementsOfOtherSeeders(int $pageUid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()->removeAll();
        $rows = $queryBuilder
            ->select('uid', 'rowDescription')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pageUid)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0)),
                $queryBuilder->expr()->like('rowDescription', $queryBuilder->createNamedParameter('Seeded by %')),
                ...$this->liveWorkspaceQueryHelper->buildLiveWorkspaceConstraints($queryBuilder, 'tt_content')
            )
            ->executeQuery()
            ->fetchAllAssociative();

        $uids = [];
        foreach ($rows as $row) {
            if (is_numeric($row['uid'] ?? null) && self::isOwnedByAnotherSeeder((string)($row['rowDescription'] ?? ''))) {
                $uids[] = (int)$row['uid'];
            }
        }

        return $uids;
    }

    /**
     * @param list<string> $additionalCTypes
     * @return list<int>
     */
    private function findSeededContentUids(int $pageUid, array $additionalCTypes): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_content');
        $queryBuilder->getRestrictions()->removeAll();

        $uids = $queryBuilder
            ->select('uid')
            ->from('tt_content')
            ->where(
                $queryBuilder->expr()->eq('pid', $queryBuilder->createNamedParameter($pageUid)),
                ...$this->buildCTypeConstraints($queryBuilder, $additionalCTypes),
                ...$this->liveWorkspaceQueryHelper->buildLiveWorkspaceConstraints($queryBuilder, 'tt_content')
            )
            ->executeQuery()
            ->fetchFirstColumn();

        $integers = [];
        foreach ($uids as $uid) {
            if (is_numeric($uid)) {
                $integers[] = (int)$uid;
            }
        }

        return $integers;
    }

    /**
     * @param list<string> $additionalCTypes
     * @return list<string|CompositeExpression>
     */
    private function buildCTypeConstraints(QueryBuilder $queryBuilder, array $additionalCTypes): array
    {
        $desiderioConstraint = $queryBuilder->expr()->like(
            'CType',
            $queryBuilder->createNamedParameter('desiderio_%')
        );
        if ($additionalCTypes === []) {
            return [$desiderioConstraint];
        }

        return [
            $queryBuilder->expr()->or(
                $desiderioConstraint,
                $queryBuilder->expr()->in(
                    'CType',
                    $queryBuilder->createNamedParameter($additionalCTypes, ArrayParameterType::STRING)
                )
            ),
        ];
    }
}
