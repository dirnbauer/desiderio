<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Blog;

use T3G\AgencyPack\Blog\Controller\PostController;
use T3G\AgencyPack\Blog\Controller\WidgetController;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\EventListener\BlogListCacheTags;

final class BlogListCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 't3g/blog'];
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['caching' => ['cacheConfigurations' => ['pages' => ['backend' => Typo3DatabaseBackend::class]]]],
    ];

    public function testPostRelationsMovesAndDeletionInvalidateOnlyAffectedLists(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('be_users')->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $user = $this->setUpBackendUser(1);
        $pages = $pool->getConnectionForTable('pages');
        $pages->insert('pages', ['uid' => 1, 'pid' => 0, 'title' => 'Blog', 'doktype' => 1]);
        $pages->insert('pages', ['uid' => 2, 'pid' => 1, 'title' => 'Post', 'doktype' => 137]);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $configuration = self::createStub(ConfigurationManagerInterface::class);
        $configuration->method('getConfiguration')->willReturn(['persistence' => ['storagePid' => '1,3']]);
        $listener = new BlogListCacheTags($configuration);
        $keys = [];
        foreach ([
            PostController::class => ['listPostsByCategoryAction', 'listPostsByAuthorAction', 'listPostsByTagAction', 'listByDemandAction'],
            WidgetController::class => ['categoriesAction', 'tagsAction'],
        ] as $controller => $actions) {
            foreach ($actions as $action) {
                $collector = new CacheDataCollector();
                $request = new ServerRequest()->withAttribute('frontend.cache.collector', $collector);
                $listener(new BeforeActionCallEvent($controller, $action, [], $request));
                $tags = array_column($collector->getCacheTags(), 'name');
                self::assertSame(['pageId_1', 'pageId_3'], $tags);
                $keys[] = $action;
                $cache->set($action, 'empty', $tags);
                self::assertTrue($cache->has($action));
            }
        }
        $cache->set('other', 'unrelated', ['pageId_4']);
        $pool->getConnectionForTable('sys_category')->insert('sys_category', ['uid' => 5, 'pid' => 1, 'title' => 'Topic']);
        $handler = $this->get(DataHandler::class);
        $handler->start(['pages' => [2 => ['categories' => '5']]], [], $user);
        $handler->process_datamap();
        self::assertSame([], $handler->errorLog);
        $relations = $pool->getConnectionForTable('sys_category_record_mm');
        self::assertSame(1, (int)$relations->count('*', 'sys_category_record_mm', ['uid_local' => 5, 'uid_foreign' => 2]));
        foreach ($keys as $key) {
            self::assertFalse($cache->has($key), $key);
        }
        $cache->set('category', 'one post', ['pageId_1']);
        $remove = $this->get(DataHandler::class);
        $remove->start(['pages' => [2 => ['categories' => '']]], [], $user);
        $remove->process_datamap();
        self::assertSame([], $remove->errorLog);
        self::assertSame(0, (int)$relations->count('*', 'sys_category_record_mm', ['uid_local' => 5, 'uid_foreign' => 2]));
        self::assertFalse($cache->has('category'));

        $pages->insert('pages', ['uid' => 3, 'pid' => 0, 'title' => 'Second blog', 'doktype' => 1]);
        $cache->set('former', 'one post', ['pageId_1']);
        $cache->set('destination', 'empty', ['pageId_3']);
        $move = $this->get(DataHandler::class);
        $move->start([], ['pages' => [2 => ['move' => 3]]], $user);
        $move->process_cmdmap();
        self::assertSame([], $move->errorLog);
        self::assertFalse($cache->has('former'));
        self::assertFalse($cache->has('destination'));

        $cache->set('remaining', 'one post', ['pageId_3']);
        $delete = $this->get(DataHandler::class);
        $delete->start([], ['pages' => [2 => ['delete' => 1]]], $user);
        $delete->process_cmdmap();
        self::assertSame([], $delete->errorLog);
        self::assertFalse($cache->has('remaining'));
        self::assertTrue($cache->has('other'));
    }
}
