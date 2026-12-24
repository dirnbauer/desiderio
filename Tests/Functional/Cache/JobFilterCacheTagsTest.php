<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Cache;

use Composer\InstalledVersions;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Cache\JobFilterCacheTags;

final class JobFilterCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 'itx/jobapplications'];
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['caching' => ['cacheConfigurations' => [
            'pages' => ['backend' => Typo3DatabaseBackend::class],
            JobFilterCacheTags::CACHE => ['backend' => Typo3DatabaseBackend::class],
        ]]],
    ];

    protected function setUp(): void
    {
        if (!InstalledVersions::isInstalled('itx/jobapplications')) {
            self::markTestSkipped('Requires optional EXT:jobapplications.');
        }
        parent::setUp();
    }

    public function testTranslatedLocationAndPostingMoveExpireOnlyLinkedFoldersInBothCaches(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('be_users')->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $user = $this->setUpBackendUser(1);
        foreach ([1, 2, 3] as $pid) {
            $pool->getConnectionForTable('pages')->insert('pages', ['uid' => $pid, 'pid' => 0, 'title' => 'Folder ' . $pid, 'doktype' => 254]);
        }
        $pool->getConnectionForTable(JobFilterCacheTags::POSTING)->insert(JobFilterCacheTags::POSTING, ['uid' => 10, 'pid' => 1, 'title' => 'Job']);
        $locations = $pool->getConnectionForTable(JobFilterCacheTags::LOCATION);
        $locations->insert(JobFilterCacheTags::LOCATION, ['uid' => 11, 'pid' => 3, 'name' => 'Vienna']);
        $locations->insert(JobFilterCacheTags::LOCATION, ['uid' => 12, 'pid' => 3, 'name' => 'Wien', 'sys_language_uid' => 1, 'l10n_parent' => 11]);
        $pool->getConnectionForTable('tx_jobapplications_postings_locations_mm')->insert('tx_jobapplications_postings_locations_mm', ['uid_local' => 10, 'uid_foreign' => 11]);
        $manager = $this->get(CacheManager::class);
        $caches = [$manager->getCache('pages'), $manager->getCache(JobFilterCacheTags::CACHE)];
        foreach ($caches as $cache) {
            foreach ([1, 2, 3] as $pid) {
                $cache->set('folder' . $pid, 'filters', JobFilterCacheTags::forFolders([$pid]));
            }
        }
        $edit = $this->get(DataHandler::class);
        $edit->start([JobFilterCacheTags::LOCATION => [12 => ['name' => 'Wien Zentrum']]], [], $user);
        $edit->process_datamap();
        self::assertSame([], $edit->errorLog);
        foreach ($caches as $cache) {
            self::assertFalse($cache->has('folder1'));
            self::assertTrue($cache->has('folder2'));
            self::assertTrue($cache->has('folder3'));
            $cache->set('folder1', 'filters', JobFilterCacheTags::forFolders([1]));
        }
        $move = $this->get(DataHandler::class);
        $move->start([], [JobFilterCacheTags::POSTING => [10 => ['move' => 2]]], $user);
        $move->process_cmdmap();
        self::assertSame([], $move->errorLog);
        foreach ($caches as $cache) {
            self::assertFalse($cache->has('folder1'));
            self::assertFalse($cache->has('folder2'));
            self::assertTrue($cache->has('folder3'));
        }
    }
}
