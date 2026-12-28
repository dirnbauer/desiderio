<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Cache;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContext;
use Webconsulting\Desiderio\ViewHelpers\Blog\CategoryPostCountViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Blog\ReadingTimeViewHelper;

final class BlogViewHelperCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 't3g/blog'];
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['caching' => ['cacheConfigurations' => ['pages' => ['backend' => Typo3DatabaseBackend::class]]]],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('be_users')->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $pages = $pool->getConnectionForTable('pages');
        $pages->insert('pages', ['uid' => 1, 'pid' => 0, 'title' => 'Blog', 'doktype' => 1]);
        $pages->insert('pages', ['uid' => 2, 'pid' => 1, 'title' => 'Post', 'doktype' => 137]);
        $pages->insert('pages', ['uid' => 3, 'pid' => 1, 'title' => 'Other post', 'doktype' => 137]);
        $pages->insert('pages', ['uid' => 4, 'pid' => 0, 'title' => 'Other blog', 'doktype' => 1]);
        $pages->insert('pages', ['uid' => 6, 'pid' => 4, 'title' => 'Unrelated post', 'doktype' => 137]);
        $pool->getConnectionForTable('sys_category')->insert('sys_category', ['uid' => 5, 'pid' => 1, 'title' => 'Topic']);
    }

    public function testFirstPostInCategoryInvalidatesOurEmptyCount(): void
    {
        $pool = $this->getConnectionPool();
        $collector = new CacheDataCollector();
        $count = new CategoryPostCountViewHelper($pool);
        $count->setRenderingContext($this->context($collector));
        $count->setArguments(['category' => 5, 'storagePid' => '1']);
        self::assertSame(0, $count->render());
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['sys_category_5', 'pageId_1'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('count', 'zero', $tags);
        $user = $this->setUpBackendUser(1);
        $unrelated = $this->get(DataHandler::class);
        $unrelated->start(['pages' => [6 => ['categories' => '5']]], [], $user);
        $unrelated->process_datamap();
        self::assertSame([], $unrelated->errorLog);
        self::assertTrue($cache->has('count'));
        self::assertSame(0, $count->render());

        $edit = $this->get(DataHandler::class);
        $edit->start(['pages' => [2 => ['categories' => '5']]], [], $user);
        $edit->process_datamap();
        self::assertSame([], $edit->errorLog);
        self::assertFalse($cache->has('count'));
        self::assertSame(1, $count->render());
    }

    public function testMultipleFoldersAndUnrestrictedFallback(): void
    {
        $this->assignCategory(2);
        $this->assignCategory(6);
        $count = new CategoryPostCountViewHelper($this->getConnectionPool());
        foreach ([
            ['1, 0, 4', ['sys_category_5', 'pageId_1', 'pageId_4', 'pages_2', 'pages_6']],
            ['0', ['sys_category_5', 'pages']],
            ['', ['sys_category_5', 'pages']],
        ] as [$folders, $expected]) {
            $collector = new CacheDataCollector();
            $count->setRenderingContext($this->context($collector));
            $count->setArguments(['category' => 5, 'storagePid' => $folders]);
            self::assertSame(2, $count->render());
            self::assertEqualsCanonicalizing($expected, array_column($collector->getCacheTags(), 'name'));
        }
    }

    public function testCountPreservesTheAutomaticCategoryAndPostLifetimes(): void
    {
        $this->assignCategory(2);
        $collector = new CacheDataCollector();
        $category = new CacheTag('sys_category_5', 90);
        $post = new CacheTag('pages_2', 30);
        $collector->addCacheTags($category, $post);
        $count = new CategoryPostCountViewHelper($this->getConnectionPool());
        $count->setRenderingContext($this->context($collector));
        $count->setArguments(['category' => 5, 'storagePid' => '1']);
        self::assertSame(1, $count->render());
        self::assertSame(30, $collector->resolveLifetime());
        self::assertEquals([$category, $post, new CacheTag('pageId_1')], $collector->getCacheTags());
    }

    public function testMovingAPostInvalidatesBothFolders(): void
    {
        $this->assignCategory(2);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $count = new CategoryPostCountViewHelper($this->getConnectionPool());
        foreach ([1, 4] as $folder) {
            $collector = new CacheDataCollector();
            $count->setRenderingContext($this->context($collector));
            $count->setArguments(['category' => 5, 'storagePid' => (string)$folder]);
            self::assertSame($folder === 1 ? 1 : 0, $count->render());
            $cache->set('folder' . $folder, 'count', array_column($collector->getCacheTags(), 'name'));
        }
        $move = $this->get(DataHandler::class);
        $move->start([], ['pages' => [2 => ['move' => 4]]], $this->setUpBackendUser(1));
        $move->process_cmdmap();
        self::assertSame([], $move->errorLog);
        self::assertFalse($cache->has('folder1'));
        self::assertFalse($cache->has('folder4'));
        self::assertSame(1, $count->render());
    }

    public function testDeletingATranslationInvalidatesItsCount(): void
    {
        $this->assignCategory(2);
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('pages')->insert('pages', [
            'uid' => 7, 'pid' => 1, 'title' => 'Beitrag', 'doktype' => 137, 'sys_language_uid' => 1, 'l10n_parent' => 2,
        ]);
        $collector = new CacheDataCollector();
        $count = new CategoryPostCountViewHelper($pool);
        $count->setRenderingContext($this->context($collector, new SiteLanguage(1, 'de_DE', new Uri('/de/'), [])));
        $count->setArguments(['category' => 5, 'storagePid' => '1']);
        self::assertSame(1, $count->render());
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['sys_category_5', 'pageId_1', 'pages_2', 'pages_7'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('translation', 'one', $tags);
        $delete = $this->get(DataHandler::class);
        $delete->start([], ['pages' => [7 => ['delete' => 1]]], $this->setUpBackendUser(1));
        $delete->process_cmdmap();
        self::assertSame([], $delete->errorLog);
        self::assertFalse($cache->has('translation'));
        self::assertSame(0, $count->render());
    }

    private function assignCategory(int $uid): void
    {
        $this->getConnectionPool()->getConnectionForTable('sys_category_record_mm')->insert('sys_category_record_mm', [
            'uid_local' => 5, 'uid_foreign' => $uid, 'tablenames' => 'pages', 'fieldname' => 'categories',
        ]);
    }

    public function testEmptyContentNeedsOnlyThePageTagUntilTextIsAdded(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('tt_content')->insert('tt_content', ['uid' => 10, 'pid' => 2, 'CType' => 'text']);
        $collector = new CacheDataCollector();
        $helper = new ReadingTimeViewHelper($pool);
        $helper->setRenderingContext($this->context($collector));
        $helper->setArguments(['page' => 2]);
        self::assertSame(1, $helper->render());
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['pageId_2'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('minutes', 'one', $tags);
        $edit = $this->get(DataHandler::class);
        $edit->start(['tt_content' => [10 => ['bodytext' => str_repeat('word ', 250)]]], [], $this->setUpBackendUser(1));
        $edit->process_datamap();
        self::assertSame([], $edit->errorLog);
        self::assertFalse($cache->has('minutes'));
        self::assertSame(2, $helper->render());
        self::assertSame(['pageId_2', 'tt_content_10'], array_column($collector->getCacheTags(), 'name'));
    }

    public function testMovingTextInvalidatesTheOriginalAndDestinationReadingTimes(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('tt_content')->insert('tt_content', [
            'uid' => 10, 'pid' => 2, 'CType' => 'text', 'bodytext' => str_repeat('word ', 250),
        ]);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $helper = new ReadingTimeViewHelper($pool);
        foreach ([2, 3] as $page) {
            $collector = new CacheDataCollector();
            $helper->setRenderingContext($this->context($collector));
            $helper->setArguments(['page' => $page]);
            self::assertSame($page === 2 ? 2 : 1, $helper->render());
            $tags = array_column($collector->getCacheTags(), 'name');
            self::assertSame($page === 2 ? ['pageId_2', 'tt_content_10'] : ['pageId_3'], $tags);
            $cache->set('readingTime' . $page, 'minutes', $tags);
        }
        $cache->set('other', 'unrelated', ['pageId_4']);
        $move = $this->get(DataHandler::class);
        $move->start([], ['tt_content' => [10 => ['move' => 3]]], $this->setUpBackendUser(1));
        $move->process_cmdmap();
        self::assertSame([], $move->errorLog);
        self::assertFalse($cache->has('readingTime2'));
        self::assertFalse($cache->has('readingTime3'));
        self::assertTrue($cache->has('other'));
    }

    private function context(CacheDataCollector $collector, ?SiteLanguage $language = null): RenderingContext
    {
        $context = new RenderingContext();
        $context->setAttribute(ServerRequestInterface::class, new ServerRequest()->withAttribute('frontend.cache.collector', $collector)->withAttribute('language', $language));
        return $context;
    }
}
