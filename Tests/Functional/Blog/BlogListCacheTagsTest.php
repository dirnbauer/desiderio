<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Blog;

use Psr\Http\Message\ServerRequestInterface;
use T3G\AgencyPack\Blog\Controller\PostController;
use T3G\AgencyPack\Blog\Controller\WidgetController;
use T3G\AgencyPack\Blog\DataTransferObject\PostRepositoryDemand;
use T3G\AgencyPack\Blog\Domain\Model\Author;
use T3G\AgencyPack\Blog\Domain\Model\Category;
use T3G\AgencyPack\Blog\Domain\Model\Tag;
use TYPO3\CMS\Core\Authentication\BackendUserAuthentication;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContext;
use Webconsulting\Desiderio\Cache\BlogCacheTags;
use Webconsulting\Desiderio\EventListener\BlogListCacheTags;
use Webconsulting\Desiderio\ViewHelpers\Blog\CategoryPostCountViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Blog\DemandCacheViewHelper;

final class BlogListCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 't3g/blog'];
    protected array $configurationToUseInTestInstance = [
        'SYS' => ['caching' => ['cacheConfigurations' => ['pages' => ['backend' => Typo3DatabaseBackend::class]]]],
    ];

    private BackendUserAuthentication $user;

    protected function setUp(): void
    {
        parent::setUp();
        $pool = $this->getConnectionPool();
        $pool->getConnectionForTable('be_users')->insert('be_users', ['uid' => 1, 'username' => 'admin', 'admin' => 1]);
        $this->user = $this->setUpBackendUser(1);
        $pages = $pool->getConnectionForTable('pages');
        $pages->insert('pages', ['uid' => 1, 'pid' => 0, 'title' => 'Blog', 'doktype' => 1]);
        $pages->insert('pages', ['uid' => 2, 'pid' => 1, 'title' => 'Post', 'doktype' => 137]);
        $pages->insert('pages', ['uid' => 3, 'pid' => 0, 'title' => 'Second blog', 'doktype' => 1]);
        foreach ([5, 6, 7] as $uid) {
            $pool->getConnectionForTable('sys_category')->insert('sys_category', ['uid' => $uid, 'pid' => 1, 'title' => 'Topic ' . $uid]);
        }
        $pool->getConnectionForTable('tx_blog_domain_model_tag')->insert('tx_blog_domain_model_tag', ['uid' => 8, 'pid' => 3, 'title' => 'Tag']);
        $pool->getConnectionForTable('tx_blog_domain_model_author')->insert('tx_blog_domain_model_author', ['uid' => 9, 'pid' => 1, 'name' => 'Author']);
    }

    public function testChangesInvalidatePreviousAndNewRelationsButKeepUnrelatedListsInSameFolder(): void
    {
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $category = new Category();
        $category->_setProperty('uid', 5);
        $tag = new Tag();
        $tag->_setProperty('uid', 8);
        $author = new Author();
        $author->_setProperty('uid', 9);
        $lists = [
            'category' => $this->tags('listPostsByCategoryAction', [$category, 2]),
            'tag' => $this->tags('listPostsByTagAction', [$tag, 1]),
            'author' => $this->tags('listPostsByAuthorAction', [$author, 1]),
            'demand' => $this->tags('listByDemandAction', [], ['categories' => '5,6', 'tags' => '8']),
            'manual' => $this->tags('listByDemandAction', [], ['posts' => '2', 'categories' => '7']),
            'cloud' => $this->tags('tagsAction', [], [], '3'),
        ];
        self::assertSame(['tx_blog_category_posts_5'], $lists['category']);
        self::assertSame(['tx_blog_tag_posts_8'], $lists['tag']);
        self::assertSame(['tx_blog_author_posts_9'], $lists['author']);
        self::assertSame(['tx_blog_category_posts_5', 'tx_blog_category_posts_6', 'tx_blog_tag_posts_8'], $lists['demand']);
        self::assertSame(['tx_blog_post_2'], $lists['manual']);
        $category->_setProperty('uid', 7);
        $cache->set('other', 'same folder', $this->tags('listPostsByCategoryAction', [$category]));
        $cache->set('directory', 'categories', $this->tags('categoriesAction'));
        $cache->set('otherCloud', 'tags', $this->tags('tagsAction'));

        foreach ([['categories' => '5', 'tags' => '8', 'authors' => '9'], ['categories' => '6', 'tags' => '', 'authors' => '']] as $fields) {
            foreach ($lists as $key => $tags) {
                $cache->set($key, 'cached', $tags);
                self::assertTrue($cache->has($key));
            }
            $cache->set('next', 'empty', ['tx_blog_category_posts_6']);
            $this->save(['pages' => [2 => $fields]]);
            foreach (array_keys($lists) as $key) {
                self::assertFalse($cache->has($key), $key);
            }
            self::assertSame($fields['categories'] === '5', $cache->has('next'));
            self::assertTrue($cache->has('other'));
            self::assertTrue($cache->has('directory'));
            self::assertTrue($cache->has('otherCloud'));
        }
        $cache->set('current', 'one post', ['tx_blog_category_posts_6']);
        $this->save(['pages' => [2 => ['title' => 'Updated']]]);
        self::assertFalse($cache->has('current'));
        self::assertTrue($cache->has('other'));
        $this->save(['sys_category' => [7 => ['title' => 'Renamed']]]);
        self::assertFalse($cache->has('other'));
        self::assertFalse($cache->has('directory'));
    }

    public function testTranslationUsesOriginalPostRelationsAndAuthorEditsRefreshPostCards(): void
    {
        $this->save(['pages' => [2 => ['categories' => '5']]]);
        $this->getConnectionPool()->getConnectionForTable('pages')->insert('pages', [
            'uid' => 10, 'pid' => 1, 'title' => 'Beitrag', 'doktype' => 137, 'sys_language_uid' => 1, 'l10n_parent' => 2,
        ]);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('original', 'count', ['tx_blog_category_posts_5']);
        $cache->set('other', 'count', ['tx_blog_category_posts_6']);
        $this->save(['pages' => [10 => ['hidden' => 1]]]);
        self::assertFalse($cache->has('original'));
        self::assertTrue($cache->has('other'));
        $cache->set('card', 'post', ['tx_blog_post_2']);
        $cache->set('author', 'empty', ['tx_blog_author_posts_9']);
        $this->save(['tx_blog_domain_model_author' => [9 => ['posts' => '2']]]);
        self::assertFalse($cache->has('card'));
        self::assertFalse($cache->has('author'));
        self::assertTrue($cache->has('other'));
    }

    public function testEmptyCountAndUnresolvedDemandStillTrackTheFirstMatchingPost(): void
    {
        $collector = new CacheDataCollector();
        $context = new RenderingContext();
        $context->setAttribute(ServerRequestInterface::class, new ServerRequest()->withAttribute('frontend.cache.collector', $collector));
        $count = new CategoryPostCountViewHelper($this->getConnectionPool());
        $count->setRenderingContext($context);
        $count->setArguments(['category' => 5]);
        self::assertSame(0, $count->render());
        $tags = array_column($collector->getCacheTags(), 'name');
        self::assertSame(['tx_blog_category_posts_5', 'sys_category_5'], $tags);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('count', 'zero', $tags);
        $this->save(['pages' => [2 => ['categories' => '5']]]);
        self::assertFalse($cache->has('count'));
        self::assertSame(1, $count->render());

        $demand = new DemandCacheViewHelper();
        $demand->setRenderingContext($context);
        $demand->setArguments(['demand' => new PostRepositoryDemand()->setPosts([2])]);
        $demand->render();
        self::assertNotContains('tx_blog_posts', array_column($collector->getCacheTags(), 'name'));
        $demand->setArguments(['demand' => new PostRepositoryDemand()]);
        $demand->render();
        self::assertContains('tx_blog_posts', array_column($collector->getCacheTags(), 'name'));
    }

    public function testNewPostRemappingAndChangeOfPageType(): void
    {
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('category', 'empty', ['tx_blog_category_posts_5']);
        $cache->set('all', 'all posts', $this->tags('listByDemandAction'));
        $this->save(['pages' => [1 => ['title' => 'Ordinary page']]]);
        self::assertTrue($cache->has('all'));
        $handler = $this->save(['pages' => ['NEWpost' => ['pid' => 1, 'doktype' => 137, 'title' => 'New post', 'categories' => '5']]]);
        self::assertFalse($cache->has('category'));
        self::assertFalse($cache->has('all'));
        $cache->set('category', 'one post', ['tx_blog_category_posts_5']);
        $this->save(['pages' => [$handler->substNEWwithIDs['NEWpost'] => ['doktype' => 1]]]);
        self::assertFalse($cache->has('category'));
    }

    public function testMoveDeleteAndRestoreExpireAffectedFoldersAndRelations(): void
    {
        $this->save(['pages' => [2 => ['categories' => '5']]]);
        $cache = $this->get(CacheManager::class)->getCache('pages');
        $cache->set('former', 'one post', $this->tags('listRecentPostsAction'));
        $cache->set('other', 'unrelated', $this->tags('listRecentPostsAction', [], [], '4'));
        foreach (['move' => 3, 'delete' => 1, 'undelete' => 1] as $command => $value) {
            $cache->set('destination', 'posts', $this->tags('listRecentPostsAction', [], [], '3'));
            $cache->set('category', 'posts', ['tx_blog_category_posts_5']);
            $handler = $this->get(DataHandler::class);
            $handler->start([], ['pages' => [2 => [$command => $value]]], $this->user);
            $handler->process_cmdmap();
            self::assertSame([], $handler->errorLog);
            self::assertFalse($cache->has('former'));
            self::assertFalse($cache->has('destination'), $command);
            self::assertFalse($cache->has('category'), $command);
            self::assertTrue($cache->has('other'));
        }
    }

    /** @param array<string, mixed> $data */
    private function save(array $data): DataHandler
    {
        $handler = $this->get(DataHandler::class);
        $handler->start($data, [], $this->user);
        $handler->process_datamap();
        self::assertSame([], $handler->errorLog);
        return $handler;
    }

    /**
     * @param list<mixed> $arguments
     * @param array<string, string> $demand
     * @return list<string>
     */
    private function tags(string $action, array $arguments = [], array $demand = [], string $storage = '1'): array
    {
        $configuration = self::createStub(ConfigurationManagerInterface::class);
        $configuration->method('getConfiguration')->willReturn(['persistence' => ['storagePid' => $storage], 'demand' => $demand]);
        $listener = new BlogListCacheTags($configuration, new BlogCacheTags($this->getConnectionPool()));
        $collector = new CacheDataCollector();
        $request = new ServerRequest()->withAttribute('frontend.cache.collector', $collector);
        $controller = str_starts_with($action, 'list') ? PostController::class : WidgetController::class;
        $listener(new BeforeActionCallEvent($controller, $action, $arguments, $request));
        return array_column($collector->getCacheTags(), 'name');
    }
}
