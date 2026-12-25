<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\DataProcessing;

use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Turns "Menu separator" pages into group headings of the main menu.
 *
 * An editor puts a separator page above the pages that belong together. The
 * header then shows the whole second level at once, sorted into groups, in
 * place of a long list. A first-level page without separators keeps its plain
 * dropdown. Needs `includeSpacer = 1` in the menu processor before it.
 *
 * Adds `groups` (title, items) to each first-level item that has separators
 * and removes the separators from every `children` list.
 */
final class MenuGroupsProcessor implements DataProcessorInterface
{
    /**
     * @param array<array-key, mixed> $contentObjectConfiguration
     * @param array<array-key, mixed> $processorConfiguration
     * @param array<array-key, mixed> $processedData
     * @return array<array-key, mixed>
     */
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData,
    ): array {
        $menu = $processorConfiguration['menu'] ?? null;
        $menu = is_string($menu) && $menu !== '' ? $menu : 'mainMenu';
        if (is_array($processedData[$menu] ?? null)) {
            $processedData[$menu] = self::group($processedData[$menu]);
        }

        return $processedData;
    }

    /**
     * @param array<array-key, mixed> $items
     * @return list<array<array-key, mixed>>
     */
    public static function group(array $items): array
    {
        $result = [];
        foreach (self::withoutSeparators($items) as $item) {
            $groups = self::groups(is_array($item['children'] ?? null) ? $item['children'] : []);
            if ($groups !== []) {
                $item['groups'] = $groups;
            }
            if (isset($item['children'])) {
                $item['children'] = self::clean($item['children']);
            }
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @param array<array-key, mixed> $children
     * @return list<array{title: string, items: list<array<array-key, mixed>>}> Empty without a separator
     */
    private static function groups(array $children): array
    {
        $groups = [];
        $title = '';
        $items = [];
        $separators = 0;
        foreach ($children as $child) {
            if (!is_array($child)) {
                continue;
            }
            if (self::isSeparator($child)) {
                if ($items !== []) {
                    $groups[] = ['title' => $title, 'items' => $items];
                    $items = [];
                }
                $separators++;
                $title = is_string($child['title'] ?? null) ? trim($child['title']) : '';
                // A separator named "---" draws a line in the page tree and has no text to show.
                $title = trim($title, '-–— ') === '' ? '' : $title;
                continue;
            }
            $child['children'] = self::clean($child['children'] ?? []);
            $items[] = $child;
        }
        if ($items !== []) {
            $groups[] = ['title' => $title, 'items' => $items];
        }

        return $separators === 0 ? [] : $groups;
    }

    /** @return list<array<array-key, mixed>> */
    private static function clean(mixed $items): array
    {
        $result = [];
        foreach (self::withoutSeparators(is_array($items) ? $items : []) as $item) {
            if (isset($item['children'])) {
                $item['children'] = self::clean($item['children']);
            }
            $result[] = $item;
        }

        return $result;
    }

    /**
     * @param array<array-key, mixed> $items
     * @return list<array<array-key, mixed>>
     */
    private static function withoutSeparators(array $items): array
    {
        $result = [];
        foreach ($items as $item) {
            if (is_array($item) && !self::isSeparator($item)) {
                $result[] = $item;
            }
        }

        return $result;
    }

    /** @param array<array-key, mixed> $item */
    private static function isSeparator(array $item): bool
    {
        return (bool)($item['spacer'] ?? false);
    }
}
