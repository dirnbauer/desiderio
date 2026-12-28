<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use Webconsulting\Desiderio\Utility\MapLocation;
use Webconsulting\Desiderio\Utility\PageCacheTags;

/**
 * What Desiderio adds to an address of EXT:tt_address, ready to print: the
 * model of the extension stays as it is (its documentation extends it with a
 * further extension), the template asks for the extra values instead.
 */
#[Autoconfigure(public: true)]
final readonly class AddressProfileFactory
{
    public function __construct(
        private ConnectionPool $connectionPool,
        private PageRepository $pageRepository,
        private AddressOptions $options,
    ) {}

    /** @param int $uid the uid of the record in the language shown */
    public function create(int $uid, string $locale, LanguageAspect $language, ?CacheDataCollectorInterface $collector = null): ?AddressProfile
    {
        // The default restrictions leave out deleted, hidden and expired records.
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('tt_address');
        $row = $queryBuilder->select('*')->from('tt_address')
            ->where($queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)))
            ->executeQuery()->fetchAssociative();
        if ($row === false) {
            return null;
        }
        $text = static fn(string $field): string => is_scalar($row[$field] ?? null) ? trim((string)$row[$field]) : '';

        $languageCodes = array_values(array_filter(
            explode(',', $text('tx_desiderio_languages')),
            static fn(string $code): bool => $code !== '',
        ));
        $industry = $this->categories([(int)$text('tx_desiderio_industry')], $language, $collector);
        $hours = OpeningHours::fromText($text('tx_desiderio_opening_hours'));
        $isPerson = $text('first_name') !== '' || $text('last_name') !== '';
        $latitude = $text('latitude');
        $longitude = $text('longitude');

        return new AddressProfile(
            kind: $isPerson ? AddressProfile::PERSON : ($hours->isEmpty() ? AddressProfile::ORGANIZATION : AddressProfile::BUSINESS),
            organization: $text('company') !== '' ? $text('company') : ($isPerson ? '' : $text('name')),
            industry: $industry[0] ?? '',
            services: $this->categories($this->serviceUids($uid), $language, $collector),
            languages: array_map(
                static fn(string $code): string => AddressOptions::languageName($code, $locale),
                $languageCodes,
            ),
            languageCodes: $languageCodes,
            companySize: in_array($text('tx_desiderio_company_size'), AddressOptions::COMPANY_SIZES, true) ? $text('tx_desiderio_company_size') : '',
            country: $this->options->countryName($text('country'), $locale),
            countryCode: $this->options->countryCode($text('country'), $locale),
            openingHours: $hours,
            openingHoursLines: $hours->lines($locale),
            mapUrl: is_numeric($latitude) && is_numeric($longitude) && ((float)$latitude !== 0.0 || (float)$longitude !== 0.0)
                ? MapLocation::openStreetMapUrl(['lat' => (float)$latitude, 'lng' => (float)$longitude, 'zoom' => 16, 'exact' => true])
                : '',
            latitude: is_numeric($latitude) ? (float)$latitude : null,
            longitude: is_numeric($longitude) ? (float)$longitude : null,
        );
    }

    /** @return list<int> */
    private function serviceUids(int $uid): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_category_record_mm');
        $uids = $queryBuilder->select('uid_local')->from('sys_category_record_mm')
            ->where(
                $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter('tt_address')),
                $queryBuilder->expr()->eq('fieldname', $queryBuilder->createNamedParameter('tx_desiderio_services')),
                $queryBuilder->expr()->eq('uid_foreign', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)),
            )
            ->orderBy('sorting_foreign')
            ->executeQuery()->fetchFirstColumn();

        return array_map(static fn(mixed $value): int => is_numeric($value) ? (int)$value : 0, $uids);
    }

    /**
     * The titles of the categories, in the order given.
     *
     * @param list<int> $uids
     * @return list<string>
     */
    private function categories(array $uids, LanguageAspect $language, ?CacheDataCollectorInterface $collector): array
    {
        $uids = array_values(array_filter($uids, static fn(int $uid): bool => $uid > 0));
        if ($uids === []) {
            return [];
        }
        // Hidden categories can become visible without an address edit.
        $tags = array_map(static fn(int $uid): string => 'sys_category_' . $uid, $uids);
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_category');
        $rows = $queryBuilder->select('*')->from('sys_category')
            ->where($queryBuilder->expr()->in('uid', $queryBuilder->createNamedParameter($uids, Connection::PARAM_INT_ARRAY)))
            ->executeQuery()->fetchAllAssociativeIndexed();
        $titles = [];
        foreach ($rows as $uid => $row) {
            $overlay = $this->pageRepository->getLanguageOverlay('sys_category', ['uid' => $uid] + $row, $language) ?? $row;
            if ($language->doOverlays()) {
                // A translation has its own record tag. When it is missing,
                // watch the category folder for the first translation.
                $translation = (int)($overlay['_LOCALIZED_UID'] ?? 0);
                $pid = (int)($row['pid'] ?? 0);
                $tags[] = $translation > 0
                    ? 'sys_category_' . $translation
                    : ($pid > 0 ? 'pageId_' . $pid : 'sys_category');
            }
            $titles[$uid] = is_string($overlay['title'] ?? null) ? $overlay['title'] : '';
        }

        PageCacheTags::addMissing($collector, ...$tags);
        return array_values(array_filter(
            array_map(static fn(int $uid): string => $titles[$uid] ?? '', $uids),
            static fn(string $title): bool => $title !== '',
        ));
    }
}
