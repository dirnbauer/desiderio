<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Cache;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\ServerRequest;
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
    }

    public function testFirstPostInCategoryInvalidatesOurEmptyCount(): void
    {
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('sys_category')->insert('sys_category', ['uid' => 5, 'pid' => 1, 'title' => 'Topic']);
        $collector = new CacheDataCollector();
        $count = new CategoryPostCountViewHelper($pool);
        $count->setRenderingContext($this->context($collector));
        $count->setArguments(['category' => 5]);
        self::assertSame(0, $count->render());
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['pages', 'sys_category_5'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('count', 'zero', $tags);
        $edit = $this->get(DataHandler::class);
        $edit->start(['pages' => [2 => ['categories' => '5']]], [], $this->setUpBackendUser(1));
        $edit->process_datamap();
        self::assertSame([], $edit->errorLog);
        self::assertFalse($cache->has('count'));
        self::assertSame(1, $count->render());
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

    private function context(CacheDataCollector $collector): RenderingContext
    {
        $context = new RenderingContext();
        $context->setAttribute(ServerRequestInterface::class, new ServerRequest()->withAttribute('frontend.cache.collector', $collector));
        return $context;
    }
}
