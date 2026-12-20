<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3\CMS\Core\Pagination\PaginatorInterface;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;

/**
 * Lets visitors choose how many entries of a plugin list one page shows.
 *
 *     <f:variable name="paging" value="{di:pageSize(paginator: paginator, default: 20, sizes: '20,50,100,500')}"/>
 *
 * The plugin argument `itemsPerPage` holds the choice; only the sizes of the
 * list count, anything else shows the default. Works with every Extbase list,
 * because the extension's own paginator is only set to the new size.
 *
 * The result has `paginator` and `pagination` for the list and its pager,
 * `linkArguments` for the page links and `options` for the menu. `options` is
 * empty when the smallest size already shows everything.
 */
final class PageSizeViewHelper extends AbstractRequestAwareViewHelper
{
    public const string ARGUMENT = 'itemsPerPage';

    public function initializeArguments(): void
    {
        $this->registerArgument('paginator', 'object', 'Paginator of the list.', true);
        $this->registerArgument('total', 'int', 'Number of all entries.', true);
        $this->registerArgument('default', 'int', 'Entries per page without a choice.', true);
        $this->registerArgument('sizes', 'string', 'Comma list of the sizes to choose from. Empty: no choice.', false, '');
        $this->registerArgument('pageArgument', 'string', 'Plugin argument with the number of the page.', false, 'currentPage');
    }

    /**
     * @return array{paginator: PaginatorInterface, pagination: SimplePagination, linkArguments: array<string, int>, size: int, options: list<array{size: int, active: bool, linkArguments: array<string, int>}>}
     */
    public function render(): array
    {
        $paginator = $this->arguments['paginator'];
        if (!$paginator instanceof PaginatorInterface) {
            throw new \InvalidArgumentException('di:pageSize needs a paginator.', 1797760801);
        }
        $default = $this->intArgument('default', 0);
        $default = $default > 0 ? $default : 10;
        $sizes = self::sizes($this->stringArgument('sizes'), $default);
        $size = self::choose($this->pluginArgument(self::ARGUMENT), $sizes, $default);
        $page = $this->pluginArgument($this->stringArgument('pageArgument', 'currentPage'));

        $paginator = $paginator->withItemsPerPage($size)->withCurrentPageNumber(is_numeric($page) ? max(1, (int)$page) : 1);

        return [
            'paginator' => $paginator,
            'pagination' => new SimplePagination($paginator),
            'linkArguments' => self::linkArguments($size, $default),
            'size' => $size,
            'options' => count($sizes) > 1 && $this->intArgument('total', 0) > $sizes[0]
                ? array_map(static fn(int $option): array => [
                    'size' => $option,
                    'active' => $option === $size,
                    'linkArguments' => self::linkArguments($option, $default),
                ], $sizes)
                : [],
        ];
    }

    /**
     * The sizes in ascending order. The default is always among them.
     *
     * @return non-empty-list<int>
     */
    public static function sizes(string $list, int $default): array
    {
        $sizes = [$default];
        foreach (explode(',', $list) as $size) {
            if (ctype_digit(trim($size)) && (int)$size > 0) {
                $sizes[] = (int)$size;
            }
        }
        $sizes = array_unique($sizes);
        sort($sizes);

        return $sizes;
    }

    /** @param list<int> $sizes */
    public static function choose(mixed $wanted, array $sizes, int $default): int
    {
        return is_scalar($wanted) && ctype_digit((string)$wanted) && in_array((int)$wanted, $sizes, true) ? (int)$wanted : $default;
    }

    /**
     * The default needs no argument, so a list keeps one address for it.
     *
     * @return array<string, int>
     */
    private static function linkArguments(int $size, int $default): array
    {
        return $size === $default ? [] : [self::ARGUMENT => $size];
    }

    private function pluginArgument(string $name): mixed
    {
        $request = $this->request();

        return $request instanceof RequestInterface && $request->hasArgument($name) ? $request->getArgument($name) : null;
    }
}
