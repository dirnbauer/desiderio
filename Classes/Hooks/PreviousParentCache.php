<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Hooks;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\DataHandling\DataHandler;

/**
 * DataHandler calculates page siblings after a command. A deleted page is
 * already invisible then, and a moved record points to its new parent.
 * Retain the former parent for directory menus, post lists and reading times.
 */
#[Autoconfigure(public: true, shared: false)]
final class PreviousParentCache
{
    /** @var array<string, true> */
    private array $tags = [];

    public function __construct(private readonly CacheManager $caches) {}

    public function processCmdmap_preProcess(string $command, string $table, int|string $id, mixed $value, DataHandler $handler): void
    {
        if ($handler->BE_USER->workspace !== 0 || !in_array($table, ['pages', 'tt_content'], true)
            || !in_array($command, ['delete', 'move'], true)
        ) {
            return;
        }
        $record = BackendUtility::getRecord($table, (int)$id, 'pid');
        $pid = is_numeric($record['pid'] ?? null) ? (int)$record['pid'] : 0;
        if ($pid > 0) {
            $this->tags['pageId_' . $pid] = true;
        }
    }

    public function processCmdmap_afterFinish(DataHandler $handler): void
    {
        if ($this->tags !== []) {
            $this->caches->flushCachesInGroupByTags('pages', array_keys($this->tags));
            $this->tags = [];
        }
    }
}
