<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\DataProcessing;

use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\DataProcessing\MenuGroupsProcessor;

final class MenuGroupsProcessorTest extends TestCase
{
    public function testSeparatorsBecomeGroupHeadings(): void
    {
        $menu = MenuGroupsProcessor::group([self::page('Extensions', [
            self::page('Overview'),
            self::separator('Edit content'),
            self::page('Visual editor', [self::separator('Deep'), self::page('Inline')]),
            self::page('Quick edit'),
            self::separator('Publish'),
            self::page('Blog'),
        ])]);

        $groups = $menu[0]['groups'] ?? null;
        self::assertIsArray($groups);
        self::assertSame(['', 'Edit content', 'Publish'], array_column($groups, 'title'));
        self::assertSame([['Overview'], ['Visual editor', 'Quick edit'], ['Blog']], array_map(
            static fn(array $group): array => array_column($group['items'], 'title'),
            $groups,
        ));
        self::assertSame(['Overview', 'Visual editor', 'Quick edit', 'Blog'], self::titles($menu[0]['children'] ?? null));
        self::assertSame(['Inline'], self::titles($groups[1]['items'][0]['children'] ?? null), 'Separators below the second level disappear.');
    }

    public function testAMenuWithoutSeparatorsKeepsItsPlainDropdown(): void
    {
        $menu = MenuGroupsProcessor::group([self::page('Pricing', [self::page('Packages')])]);

        self::assertArrayNotHasKey('groups', $menu[0]);
        self::assertSame(['Packages'], self::titles($menu[0]['children'] ?? null));
    }

    public function testFirstLevelSeparatorsAndEmptyGroupsAreLeftOut(): void
    {
        $menu = MenuGroupsProcessor::group([
            self::separator('---'),
            self::page('AI', [self::separator('Empty'), self::separator('---'), self::page('Chat')]),
        ]);

        self::assertSame(['AI'], array_column($menu, 'title'));
        self::assertSame([''], array_column((array)($menu[0]['groups'] ?? []), 'title'));
    }

    /**
     * @param list<array<string, mixed>> $children
     * @return array<string, mixed>
     */
    private static function page(string $title, array $children = []): array
    {
        return ['title' => $title, 'link' => '/' . strtolower($title), 'spacer' => 0] + ($children === [] ? [] : ['children' => $children]);
    }

    /** @return array<string, mixed> */
    private static function separator(string $title): array
    {
        return ['title' => $title, 'link' => '', 'spacer' => 1];
    }

    /** @return list<string> */
    private static function titles(mixed $items): array
    {
        self::assertIsArray($items);

        return array_values(array_map(strval(...), array_column($items, 'title')));
    }
}
