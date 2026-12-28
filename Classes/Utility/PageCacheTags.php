<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Utility;

use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Cache\CacheTag;

/** Fill gaps in automatic tagging without replacing a record's calculated lifetime. */
final class PageCacheTags
{
    public static function addMissing(?CacheDataCollectorInterface $collector, string ...$names): void
    {
        if ($collector === null || $names === []) {
            return;
        }

        $existing = array_column($collector->getCacheTags(), 'name');
        foreach (array_diff(array_unique($names), $existing) as $name) {
            $collector->addCacheTags(new CacheTag($name));
        }
    }
}
