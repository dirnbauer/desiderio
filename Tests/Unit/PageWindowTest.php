<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\PageWindowViewHelper;

final class PageWindowTest extends TestCase
{
    /** @return iterable<string, array{int, int, string, string}> */
    public static function windows(): iterable
    {
        yield 'first of many' => [1, 25, '1 2 3 … 25', '1 2 3 4 5 … 25'];
        yield 'near the start' => [3, 25, '1 2 3 … 25', '1 2 3 4 5 … 25'];
        yield 'middle' => [13, 25, '1 … 13 … 25', '1 … 11 12 13 14 15 … 25'];
        yield 'last of many' => [25, 25, '1 … 23 24 25', '1 … 21 22 23 24 25'];
        yield 'few pages' => [2, 3, '1 2 3', '1 2 3'];
        yield 'no gap for a single page' => [3, 5, '1 2 3 4 5', '1 2 3 4 5'];
        yield 'one page' => [1, 1, '1', '1'];
        yield 'number out of range' => [99, 4, '1 2 3 4', '1 2 3 4'];
        yield 'nothing' => [1, 0, '', ''];
    }

    #[Test]
    #[DataProvider('windows')]
    public function aPagerShowsTheEndsAndThePagesAroundTheCurrentOne(int $current, int $total, string $narrow, string $wide): void
    {
        $items = PageWindowViewHelper::window($current, $total);
        foreach (['narrow' => $narrow, 'wide' => $wide] as $screen => $expected) {
            $visible = array_filter($items, static fn(array $item): bool => in_array($item['screen'], ['all', $screen], true));
            self::assertSame($expected, implode(' ', array_map(static fn(array $item): string => $item['page'] === 0 ? '…' : (string)$item['page'], $visible)), $screen);
        }
    }

    #[Test]
    public function aPhoneNeverGetsMoreThanFiveEntries(): void
    {
        foreach (range(1, 40) as $total) {
            foreach (range(1, $total) as $current) {
                $narrow = array_filter(PageWindowViewHelper::window($current, $total), static fn(array $item): bool => $item['screen'] !== 'wide');
                self::assertLessThanOrEqual(5, count($narrow), $current . ' of ' . $total);
            }
        }
    }
}
