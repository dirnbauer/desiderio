<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Utility;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\Entity\SiteInterface;
use TYPO3\CMS\Core\Site\SiteFinder;

/**
 * A page named in a site setting, either by its uid or by its path.
 *
 * A path ("/team/addresses") holds in every copy of a site, while uids differ
 * between a development database and production.
 */
#[Autoconfigure(public: true)]
final class PageReference
{
    /** @var array<string, int> */
    private array $resolved = [];

    public function __construct(
        private readonly ConnectionPool $connectionPool,
        private readonly SiteFinder $siteFinder,
    ) {}

    /** The uid of the page in the default language, 0 when the site has no such page. */
    public function uid(string $reference, SiteInterface $site): int
    {
        $reference = trim($reference);
        if ($reference === '' || ctype_digit($reference)) {
            return (int)$reference;
        }

        return $this->resolved[$site->getIdentifier() . ' ' . $reference] ??= $this->findByPath($reference, $site);
    }

    private function findByPath(string $path, SiteInterface $site): int
    {
        // The default restrictions leave out deleted, hidden and expired pages.
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('pages');
        $uids = $queryBuilder->select('uid')->from('pages')
            ->where(
                $queryBuilder->expr()->eq('slug', $queryBuilder->createNamedParameter('/' . trim($path, '/'))),
                $queryBuilder->expr()->eq('sys_language_uid', 0),
            )
            ->executeQuery()->fetchFirstColumn();
        foreach ($uids as $uid) {
            $uid = is_numeric($uid) ? (int)$uid : 0;
            try {
                if ($this->siteFinder->getSiteByPageId($uid)->getIdentifier() === $site->getIdentifier()) {
                    return $uid;
                }
            } catch (SiteNotFoundException) {
                // A page outside every site is not the one meant.
            }
        }

        return 0;
    }
}
