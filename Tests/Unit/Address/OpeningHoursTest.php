<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Address;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Address\OpeningHours;

final class OpeningHoursTest extends TestCase
{
    /** @return iterable<string, array{string, list<string>}> */
    public static function filters(): iterable
    {
        yield 'office hours' => ['Mo-Fr 09:00-17:00', []];
        yield 'one late evening' => ["Mo-We,Fr 08:00-16:00\nTh 10:00-19:00", ['evening']];
        yield 'every day' => ['Mo-Su 07:00-22:00', ['saturday', 'sunday', 'evening']];
        yield 'closed on Sunday' => ["Mo-Fr 09:00-18:30\nSa 09:00-17:00", ['saturday']];
        yield 'nothing' => ['', []];
        yield 'prose is no rule' => ['Open when the flag is out', []];
        yield 'an unknown day is no rule' => ['Xx 09:00-20:00', []];
    }

    /** @param list<string> $expected */
    #[Test]
    #[DataProvider('filters')]
    public function factsAreWhatAVisitorFiltersBy(string $text, array $expected): void
    {
        self::assertSame($expected, OpeningHours::fromText($text)->facts());
    }

    #[Test]
    public function linesNameTheDaysInTheLanguageOfThePage(): void
    {
        $hours = OpeningHours::fromText('Mo-Fr 09:00-12:00,13:00-17:00');
        $line = $hours->lines('de_AT')[0];

        self::assertStringContainsString('Mo', $line['days']);
        self::assertSame('09:00–12:00, 13:00–17:00', $line['times']);
        self::assertNotSame($line['days'], $hours->lines('zh_CN')[0]['days']);
    }

    #[Test]
    public function structuredDataHasOneSpecificationForEverySpan(): void
    {
        $data = OpeningHours::fromText('Sa-Su 10:00-12:00,14:00-18:00')->structuredData();

        self::assertCount(2, $data);
        self::assertSame(['Saturday', 'Sunday'], $data[0]['dayOfWeek']);
        self::assertSame('18:00', $data[1]['closes']);
    }
}
