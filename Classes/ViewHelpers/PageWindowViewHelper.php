<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * The page numbers a pager shows: first, last and the pages around the
 * current one, with a gap (page 0) between them.
 *
 *     <f:for each="{di:pageWindow(current: currentPage, total: totalPages)}" as="item">
 *
 * A phone has room for five numbers beside the two arrows, a wider screen for
 * more. `screen` says where an entry shows: all, narrow or wide.
 */
final class PageWindowViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('current', 'int', 'Number of the current page.', true);
        $this->registerArgument('total', 'int', 'Number of pages.', true);
    }

    /**
     * @return list<array{page: int, screen: string}>
     */
    public function render(): array
    {
        $current = $this->arguments['current'];
        $total = $this->arguments['total'];

        return self::window(is_numeric($current) ? (int)$current : 1, is_numeric($total) ? (int)$total : 0);
    }

    /**
     * @return list<array{page: int, screen: string}>
     */
    public static function window(int $current, int $total): array
    {
        if ($total < 1) {
            return [];
        }
        $current = max(1, min($current, $total));
        $atAnEnd = $current <= 2 || $current >= $total - 1;
        $narrow = self::pages($current, $total, $atAnEnd ? 3 : 1);
        $wide = self::pages($current, $total, 5);

        $items = [];
        $pages = array_unique([...$narrow, ...$wide]);
        sort($pages);
        foreach ($pages as $page) {
            $gap = self::screen(self::followsGap($page, $narrow), self::followsGap($page, $wide));
            if ($gap !== '') {
                $items[] = ['page' => 0, 'screen' => $gap];
            }
            $items[] = ['page' => $page, 'screen' => self::screen(in_array($page, $narrow, true), in_array($page, $wide, true))];
        }

        return $items;
    }

    /**
     * First and last page and `$size` pages around the current one. A gap that
     * would hide a single page shows that page instead.
     *
     * @return list<int>
     */
    private static function pages(int $current, int $total, int $size): array
    {
        $start = max(1, min($current - intdiv($size, 2), $total - $size + 1));
        $end = min($total, $start + $size - 1);
        $pages = [1, ...range($start, $end), $total];
        if ($start === 3) {
            $pages[] = 2;
        }
        if ($end === $total - 2) {
            $pages[] = $total - 1;
        }
        $pages = array_values(array_unique($pages));
        sort($pages);

        return $pages;
    }

    /** @param list<int> $pages */
    private static function followsGap(int $page, array $pages): bool
    {
        return $page > 1 && in_array($page, $pages, true) && !in_array($page - 1, $pages, true);
    }

    private static function screen(bool $narrow, bool $wide): string
    {
        return match (true) {
            $narrow && $wide => 'all',
            $narrow => 'narrow',
            $wide => 'wide',
            default => '',
        };
    }
}
