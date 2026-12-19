<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Restriction\FrontendRestrictionContainer;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * The places of work of the published jobs in the language of the page, for the
 * filter of the job list. EXT:jobapplications looks for translated locations
 * under the uids of the original ones and finds none.
 */
final readonly class LocationRepository
{
    private const string POSTINGS = 'tx_jobapplications_domain_model_posting';
    private const string LOCATIONS = 'tx_jobapplications_domain_model_location';

    public function __construct(
        private ConnectionPool $connectionPool,
        private PageRepository $pageRepository,
    ) {}

    /**
     * @param list<int> $folders
     * @return list<array{uid: int, name: string}> uid of the original location, name in the language
     */
    public function findUsed(array $folders, LanguageAspect $language, string $locale = 'en'): array
    {
        $query = $this->connectionPool->getQueryBuilderForTable(self::LOCATIONS);
        $query->setRestrictions(GeneralUtility::makeInstance(FrontendRestrictionContainer::class));
        $result = $query
            ->select('location.*')
            ->distinct()
            ->from(self::LOCATIONS, 'location')
            ->join('location', 'tx_jobapplications_postings_locations_mm', 'mm', 'mm.uid_foreign = location.uid')
            ->join('mm', self::POSTINGS, 'posting', 'posting.uid = mm.uid_local')
            ->where(
                $query->expr()->in('posting.pid', $query->createNamedParameter($folders, Connection::PARAM_INT_ARRAY)),
                $query->expr()->eq('posting.sys_language_uid', $query->createNamedParameter(0, Connection::PARAM_INT)),
            )
            ->executeQuery();

        $names = [];
        while ($row = $result->fetchAssociative()) {
            $overlay = $this->pageRepository->getLanguageOverlay(self::LOCATIONS, $row, $language) ?? $row;
            $uid = $row['uid'] ?? null;
            $name = $overlay['name'] ?? null;
            if (is_numeric($uid) && is_scalar($name) && trim((string)$name) !== '') {
                $names[(int)$uid] = trim((string)$name);
            }
        }
        (new \Collator($locale))->asort($names);

        return array_map(
            static fn(int $uid, string $name): array => ['uid' => $uid, 'name' => $name],
            array_keys($names),
            array_values($names),
        );
    }
}
