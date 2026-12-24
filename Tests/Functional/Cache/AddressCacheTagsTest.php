<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Cache;

use Composer\InstalledVersions;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Address\AddressProfileFactory;

final class AddressCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces', 'install'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 'friendsoftypo3/tt-address'];
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['caching' => ['cacheConfigurations' => ['pages' => ['backend' => Typo3DatabaseBackend::class]]]],
    ];

    protected function setUp(): void
    {
        if (!InstalledVersions::isInstalled('friendsoftypo3/tt-address')) {
            self::markTestSkipped('Requires optional EXT:tt_address.');
        }
        parent::setUp();
    }

    public function testProfileDependsOnItsIndustryAndServicesIncludingTranslations(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('be_users')->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $user = $this->setUpBackendUser(1);
        $pool->getConnectionForTable('pages')->insert('pages', ['uid' => 1, 'pid' => 0, 'title' => 'Directory', 'doktype' => 254]);
        $pool->getConnectionForTable('tt_address')->insert('tt_address', ['uid' => 2, 'pid' => 1, 'tx_desiderio_industry' => 3]);
        $categories = $pool->getConnectionForTable('sys_category');
        $categories->insert('sys_category', ['uid' => 3, 'pid' => 1, 'title' => 'Industry']);
        $categories->insert('sys_category', ['uid' => 4, 'pid' => 1, 'title' => 'Service']);
        $categories->insert('sys_category', ['uid' => 5, 'pid' => 1, 'title' => 'Dienst', 'sys_language_uid' => 1, 'l10n_parent' => 4]);
        $pool->getConnectionForTable('sys_category_record_mm')->insert('sys_category_record_mm', [
            'uid_local' => 4, 'uid_foreign' => 2, 'tablenames' => 'tt_address', 'fieldname' => 'tx_desiderio_services',
        ]);
        $collector = new CacheDataCollector();
        $profile = $this->get(AddressProfileFactory::class)->create(2, 'en', new LanguageAspect(), $collector);
        self::assertSame('Industry', $profile?->industry);
        self::assertSame(['Service'], $profile->services);
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['sys_category_3', 'sys_category_4'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('original', 'original', $tags);
        $translated = new CacheDataCollector();
        $profile = $this->get(AddressProfileFactory::class)->create(2, 'de', new LanguageAspect(1), $translated);
        self::assertSame(['Dienst'], $profile?->services);
        $translatedTags = array_column($translated->getCacheTags(), 'name');
        self::assertContains('sys_category_5', $translatedTags);
        self::assertContains('pageId_1', $translatedTags);
        $cache->set('profile', 'profile', $translatedTags);
        $edit = $this->get(DataHandler::class);
        $edit->start(['sys_category' => [5 => ['title' => 'Leistung']]], [], $user);
        $edit->process_datamap();
        self::assertSame([], $edit->errorLog);
        self::assertFalse($cache->has('profile'));
        self::assertTrue($cache->has('original'));
    }
}
