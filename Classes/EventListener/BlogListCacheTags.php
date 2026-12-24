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
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;

/**
 * An empty or paginated result cannot depend on just the records it displays.
 * DataHandler clears the parent page when a post is saved, including changes
 * to its category, tag and author relations. Use the same folders as EXT:blog.
 */
final readonly class BlogListCacheTags
{
    public function __construct(private ConfigurationManagerInterface $configuration) {}

    #[AsEventListener('desiderio/blog-list-cache-tags')]
    public function __invoke(BeforeActionCallEvent $event): void
    {
        $controller = $event->getControllerClassName();
        $action = $event->getActionMethodName();
        $collector = $event->getRequest()->getAttribute('frontend.cache.collector');
        if (!$collector instanceof CacheDataCollectorInterface) {
            return;
        }
        if ($action === 'commentsAction' && in_array($controller, [CommentController::class, WidgetController::class], true)) {
            $collector->addCacheTags(new CacheTag('tx_blog_domain_model_comment'));
            return;
        }
        $posts = match ($controller) {
            PostController::class => str_starts_with($action, 'list') || $action === 'relatedPostsAction',
            WidgetController::class => in_array($action, ['categoriesAction', 'tagsAction', 'recentPostsAction', 'archiveAction'], true),
            default => false,
        };
        if (!$posts) {
            return;
        }

        $framework = $this->configuration->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK, 'blog');
        $storage = $framework['persistence']['storagePid'] ?? '';
        $folders = array_filter(GeneralUtility::intExplode(',', is_scalar($storage) ? (string)$storage : '', true), static fn(int $pid): bool => $pid > 0);
        if ($folders === []) {
            // With no storage configured, blog derives its scope from the root line.
            $collector->addCacheTags(new CacheTag('pages'));
        }
        foreach ($folders as $pid) {
            $collector->addCacheTags(new CacheTag('pageId_' . $pid));
        }
    }
}
