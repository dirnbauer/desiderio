<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Cache;

use TYPO3\CMS\Core\Cache\Frontend\VariableFrontend;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;

final class JobFilterCacheTags
{
    public const string CACHE = 'jobapplications_cache';
    public const string FILTERS = 'tx_jobapplications_filters';
    public const string POSTING = 'tx_jobapplications_domain_model_posting';
    public const string LOCATION = 'tx_jobapplications_domain_model_location';

    /**
     * EXT:jobapplications runs its list uncached but caches filterOptions per
     * page. Use the same resolved storage PIDs as Extbase's QueryFactory.
     *
     * @param array{entryIdentifier: string, tags: list<string>} $parameters
     */
    public function onSet(array &$parameters, VariableFrontend $cache): void
    {
        if ($cache->getIdentifier() !== self::CACHE || !str_starts_with($parameters['entryIdentifier'], 'filterOptions-')) {
            return;
        }
        $framework = GeneralUtility::makeInstance(ConfigurationManagerInterface::class)
            ->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK);
        $storage = $framework['persistence']['storagePid'] ?? '';
        $folders = GeneralUtility::intExplode(',', is_scalar($storage) ? (string)$storage : '', true);
        array_push($parameters['tags'], ...self::forFolders($folders));
    }

    /**
     * @param list<int> $folders
     * @return list<string>
     */
    public static function forFolders(array $folders): array
    {
        $tags = [];
        foreach ($folders as $pid) {
            if ($pid > 0) {
                $tags[] = self::FILTERS . '_pid_' . $pid;
            }
        }
        return $tags ?: [self::FILTERS];
    }
}
