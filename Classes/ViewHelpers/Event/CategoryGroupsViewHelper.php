<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Turns the categories of the event list into filter groups: each parent
 * category is a group, its children are the choices. One choice per group;
 * choices of several groups narrow the list together.
 *
 *     {dv:event.categoryGroups(categories: categories, selected: overwriteDemand.category)}
 *
 * Each choice carries the category list for its link (`categories`: the
 * choices of the other groups plus itself) and each group the list without its
 * own choice (`reset`). The template passes the list on as
 * overwriteDemand.category, which EXT:sf_event_mgt reads as it is.
 */
final class CategoryGroupsViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('categories', 'mixed', 'The categories the list plugin offers.', true);
        $this->registerArgument('selected', 'mixed', 'Comma list of the selected category uids.', false, '');
    }

    /**
     * @return list<array{uid: int, title: string, reset: string, active: bool, options: list<array{uid: int, title: string, categories: string, active: bool}>}>
     */
    public function render(): array
    {
        $records = [];
        $categories = $this->arguments['categories'] ?? [];
        foreach (is_iterable($categories) ? $categories : [] as $category) {
            if (!$category instanceof AbstractDomainObject) {
                continue;
            }
            $parent = ObjectAccess::getProperty($category, 'parent');
            $title = ObjectAccess::getProperty($category, 'title');
            $records[] = [
                'uid' => (int)$category->getUid(),
                'title' => is_string($title) ? $title : '',
                'parent' => $parent instanceof AbstractDomainObject ? (int)$parent->getUid() : 0,
            ];
        }
        $selected = $this->arguments['selected'] ?? '';

        return self::groups($records, is_scalar($selected) ? (string)$selected : '');
    }

    /**
     * @param list<array{uid: int, title: string, parent: int}> $categories
     * @return list<array{uid: int, title: string, reset: string, active: bool, options: list<array{uid: int, title: string, categories: string, active: bool}>}>
     *
     * @internal public for the unit test
     */
    public static function groups(array $categories, string $selected): array
    {
        $parentOf = array_column($categories, 'parent', 'uid');
        // The URL is free text: only offered categories count, one per group.
        $active = [];
        foreach (explode(',', $selected) as $uid) {
            $parent = $parentOf[(int)$uid] ?? 0;
            if ($parent !== 0 && isset($parentOf[$parent])) {
                $active[$parent] = (int)$uid;
            }
        }

        $groups = [];
        foreach ($categories as $group) {
            $others = array_diff_key($active, [$group['uid'] => true]);
            $options = [];
            foreach ($categories as $option) {
                if ($option['parent'] !== $group['uid']) {
                    continue;
                }
                $options[] = [
                    'uid' => $option['uid'],
                    'title' => $option['title'],
                    'categories' => self::list([...$others, $option['uid']]),
                    'active' => ($active[$group['uid']] ?? 0) === $option['uid'],
                ];
            }
            if ($options !== []) {
                $groups[] = [
                    'uid' => $group['uid'],
                    'title' => $group['title'],
                    'reset' => self::list($others),
                    'active' => isset($active[$group['uid']]),
                    'options' => $options,
                ];
            }
        }

        return $groups;
    }

    /**
     * Sorted, so the same choice always has the same URL.
     *
     * @param array<int> $uids
     */
    private static function list(array $uids): string
    {
        sort($uids);

        return implode(',', $uids);
    }
}
