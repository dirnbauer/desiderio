<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Glossary;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\Glossary\LetterGroupsViewHelper;

final class LetterGroupsViewHelperTest extends TestCase
{
    /**
     * @param list<string> $names
     * @return array<string, list<string>> letter => names, without empty letters
     */
    private static function letters(array $names, string $locale): array
    {
        $letters = [];
        foreach (LetterGroupsViewHelper::group(array_map(static fn(string $name): array => ['name' => $name], $names), 'name', $locale) as $group) {
            foreach ($group['items'] as $item) {
                self::assertIsArray($item);
                self::assertIsString($item['name']);
                $letters[$group['letter']][] = $item['name'];
            }
        }

        return $letters;
    }

    #[Test]
    public function everyLetterIsThereAlsoWithoutTerms(): void
    {
        $groups = LetterGroupsViewHelper::group([['name' => 'Cache']], 'name', 'en');

        self::assertSame(range('A', 'Z'), array_column($groups, 'letter'));
        self::assertSame([], $groups[0]['items']);
        self::assertSame('glossary-c', $groups[2]['anchor']);
    }

    #[Test]
    public function accentedLettersStandUnderTheirBaseLetter(): void
    {
        self::assertSame(['U' => ['Übersetzung', 'Untertitel']], self::letters(['Untertitel', 'Übersetzung'], 'de-AT'));
        self::assertSame(['A' => ['Ábra', 'Alternatív szöveg']], self::letters(['Alternatív szöveg', 'Ábra'], 'hu-HU'));
    }

    #[Test]
    public function chineseNamesAreSortedByPinyin(): void
    {
        self::assertSame(
            ['H' => ['后台', '缓存'], 'W' => ['微调', '温度']],
            self::letters(['缓存', '温度', '后台', '微调'], 'zh-CN'),
        );
    }

    #[Test]
    public function digitsComeFirst(): void
    {
        self::assertSame(['0–9' => ['3D model'], 'A' => ['Agent']], self::letters(['Agent', '3D model'], 'en'));
    }

    #[Test]
    public function groupedItemsAreAccepted(): void
    {
        $groups = LetterGroupsViewHelper::group(['_' => [['name' => '后台']], 'F' => [['name' => 'Fluid']]], 'name', 'zh-CN');

        self::assertSame(2, array_sum(array_map(static fn(array $group): int => count($group['items']), $groups)));
    }
}
