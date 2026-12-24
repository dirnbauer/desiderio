<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use T3G\AgencyPack\Blog\Controller\CommentController;
use T3G\AgencyPack\Blog\Controller\PostController;
use T3G\AgencyPack\Blog\Controller\WidgetController;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Page\PageInformation;
use Webconsulting\Desiderio\Cache\BlogCacheTags;

final readonly class BlogListCacheTags
{
    public function __construct(
        private ConfigurationManagerInterface $configuration,
        private BlogCacheTags $relations,
    ) {}

    #[AsEventListener('desiderio/blog-list-cache-tags')]
    public function __invoke(BeforeActionCallEvent $event): void
    {
        $controller = $event->getControllerClassName();
        $collector = $event->getRequest()->getAttribute('frontend.cache.collector');
        if (!$collector instanceof CacheDataCollectorInterface) {
            return;
        }
        $action = $event->getActionMethodName();
        $page = $event->getRequest()->getAttribute('frontend.page.information');
        $tags = match ($controller) {
            PostController::class => $this->postList($event),
            WidgetController::class => match ($action) {
                'categoriesAction' => $this->folders(BlogCacheTags::CATEGORIES),
                'tagsAction' => $this->folders(BlogCacheTags::USAGE),
                'recentPostsAction', 'archiveAction' => $this->folders(BlogCacheTags::POSTS),
                'commentsAction' => ['tx_blog_domain_model_comment'],
                default => [],
            },
            CommentController::class => $action === 'commentsAction' && $page instanceof PageInformation
                ? ['tx_blog_comments_post_' . $page->getId()]
                : [],
            default => [],
        };
        foreach ($tags as $tag) {
            $collector->addCacheTags(new CacheTag($tag));
        }
    }

    /** @return list<string> */
    private function postList(BeforeActionCallEvent $event): array
    {
        $action = $event->getActionMethodName();
        $filter = $event->getPreparedArguments()[0] ?? null;
        $uid = $filter instanceof AbstractDomainObject ? (int)$filter->getUid() : 0;
        if ($action === 'listPostsByCategoryAction') {
            if ($uid > 0) {
                return [BlogCacheTags::CATEGORY . $uid];
            }
            // EXT:blog can resolve a category from the plugin after this event.
            $content = $event->getRequest()->getAttribute('currentContentObject');
            if ($content instanceof ContentObjectRenderer && !empty($content->data['uid'])) {
                $tags = $this->relations->categories('tt_content', (int)$content->data['uid']);
                if ($tags !== []) {
                    return $tags;
                }
            }
            return $this->folders(BlogCacheTags::CATEGORIES);
        }
        if ($action === 'relatedPostsAction') {
            $page = $event->getRequest()->getAttribute('frontend.page.information');
            if ($page instanceof PageInformation) {
                return ['tx_blog_post_' . $page->getId(), ...$this->relations->post($page->getId(), relatedOnly: true)];
            }
            return $this->folders(BlogCacheTags::POSTS);
        }

        return match ($action) {
            'listPostsByAuthorAction' => $uid > 0 ? [BlogCacheTags::AUTHOR . $uid] : $this->folders(BlogCacheTags::AUTHORS),
            'listPostsByTagAction' => $uid > 0 ? [BlogCacheTags::TAG . $uid] : $this->folders(BlogCacheTags::TAGS),
            'listByDemandAction' => $this->demand(),
            'listLatestPostsAction', 'listRecentPostsAction', 'listPostsByDateAction' => $this->folders(BlogCacheTags::POSTS),
            default => [],
        };
    }

    /** @return list<string> */
    private function demand(): array
    {
        $settings = $this->configuration->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS);
        $demand = $settings['demand'] ?? [];
        $tags = [];
        foreach (['posts' => 'tx_blog_post_', 'categories' => BlogCacheTags::CATEGORY, 'tags' => BlogCacheTags::TAG] as $field => $prefix) {
            foreach (GeneralUtility::intExplode(',', (string)($demand[$field] ?? ''), true) as $uid) {
                if ($uid > 0) {
                    $tags[] = $prefix . $uid;
                }
            }
            // Manual selection overrides both filters in PostRepository.
            if ($field === 'posts' && $tags !== []) {
                return $tags;
            }
        }
        // Unlike other lists, an unfiltered demand has no storage PID constraint.
        return $tags ?: [BlogCacheTags::POSTS];
    }

    /** @return list<string> */
    private function folders(string $scope): array
    {
        $framework = $this->configuration->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK, 'blog');
        $storage = $framework['persistence']['storagePid'] ?? '';
        $tags = [];
        foreach (GeneralUtility::intExplode(',', is_scalar($storage) ? (string)$storage : '', true) as $pid) {
            if ($pid > 0) {
                $tags[] = $scope . '_pid_' . $pid;
            }
        }
        return $tags ?: [$scope];
    }
}
