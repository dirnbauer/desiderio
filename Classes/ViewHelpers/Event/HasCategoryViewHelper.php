<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\Utility\PageCacheTags;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractConditionViewHelper;

/**
 * True when the event is in the category with this slug.
 *
 *     <dv:event.hasCategory event="{event}" slug="cancelled">…</dv:event.hasCategory>
 *
 * EXT:sf_event_mgt has no field for "cancelled", "hybrid" or "online". A
 * category carries that fact; its slug names it in every language and on every
 * installation, which a uid or a title would not do. The slugs are the site
 * settings desiderio.events.categories.*.
 */
final class HasCategoryViewHelper extends AbstractConditionViewHelper
{
    /** @var array<string, list<int>> */
    private static array $uidsBySlug = [];

    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('event', 'object', 'The event.', true);
        $this->registerArgument('slug', 'string', 'Slug of the category.', true);
    }

    /**
     * @param array<string, mixed> $arguments
     */
    public static function verdict(array $arguments, RenderingContextInterface $renderingContext): bool
    {
        $event = $arguments['event'] ?? null;
        $slug = is_string($arguments['slug'] ?? null) ? trim($arguments['slug']) : '';

        if (!is_object($event) || $slug === '') {
            return false;
        }
        $uids = self::categoryUids($event);
        $request = $renderingContext->hasAttribute(ServerRequestInterface::class)
            ? $renderingContext->getAttribute(ServerRequestInterface::class) : null;
        $collector = $request instanceof ServerRequestInterface ? $request->getAttribute('frontend.cache.collector') : null;
        if ($collector instanceof CacheDataCollectorInterface) {
            // A linked category can be renamed to match a previously missing slug.
            PageCacheTags::addMissing($collector, ...array_map(static fn(int $uid): string => 'sys_category_' . $uid, $uids));
        }

        return $uids !== [] && array_intersect($uids, self::uidsOfSlug($slug)) !== [];
    }

    /**
     * @return list<int>
     */
    private static function categoryUids(object $event): array
    {
        $categories = ObjectAccess::getProperty($event, 'categories');
        $uids = [];
        foreach (is_iterable($categories) ? $categories : [] as $category) {
            if ($category instanceof AbstractDomainObject) {
                $uids[] = (int)$category->getUid();
            }
        }

        return $uids;
    }

    /**
     * @return list<int>
     */
    private static function uidsOfSlug(string $slug): array
    {
        if (isset(self::$uidsBySlug[$slug])) {
            return self::$uidsBySlug[$slug];
        }
        $query = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable('sys_category');
        $rows = $query->select('uid')->from('sys_category')
            ->where(
                $query->expr()->eq('slug', $query->createNamedParameter($slug)),
                $query->expr()->in('sys_language_uid', [0, -1]),
            )
            ->executeQuery()->fetchFirstColumn();

        return self::$uidsBySlug[$slug] = array_map(static fn(mixed $uid): int => is_numeric($uid) ? (int)$uid : 0, $rows);
    }
}
