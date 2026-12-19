<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Jobs;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Jobs\Salary;

final class SalaryTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string, ?float, ?float, string}>
     */
    public static function amounts(): iterable
    {
        yield 'plain numbers' => ['3900', '4500', 3900.0, 4500.0, 'EUR'];
        yield 'only a minimum' => ['3900', '', 3900.0, null, 'EUR'];
        yield 'only a maximum' => ['', '4500', null, 4500.0, 'EUR'];
        yield 'German notation' => ['3.900,50', '', 3900.5, null, 'EUR'];
        yield 'English notation' => ['3,900.50', '', 3900.5, null, 'EUR'];
        yield 'Swiss notation' => ["CHF 104'000", "CHF 122'000", 104000.0, 122000.0, 'CHF'];
        yield 'non-breaking space' => ["1\u{a0}050\u{a0}000 HUF", '', 1050000.0, null, 'HUF'];
        yield 'two digits after the point are no thousands' => ['24.50', '', 24.5, null, 'EUR'];
        yield 'three digits after the point are thousands' => ['24.500', '', 24500.0, null, 'EUR'];
        yield 'millions' => ['1.050.000', '', 1050000.0, null, 'EUR'];
    }

    #[Test]
    #[DataProvider('amounts')]
    public function anAmountIsRead(string $minimum, string $maximum, ?float $from, ?float $to, string $currency): void
    {
        $salary = Salary::fromText($minimum, $maximum, 'MONTH', 'EUR');

        self::assertTrue($salary->isAmount());
        self::assertSame([$from, $to, $currency], [$salary->minimum, $salary->maximum, $salary->currency]);
    }

    /**
     * @return iterable<string, array{string, string, string}>
     */
    public static function texts(): iterable
    {
        yield 'words' => ['by agreement', '', 'by agreement'];
        yield 'one of two is words' => ['3900', 'negotiable', '3900 – negotiable'];
        yield 'nothing' => ['', '', ''];
    }

    #[Test]
    #[DataProvider('texts')]
    public function textStaysTextAndIsNoStructuredData(string $minimum, string $maximum, string $text): void
    {
        $salary = Salary::fromText($minimum, $maximum, 'YEAR', 'EUR');

        self::assertFalse($salary->isAmount());
        self::assertSame($text, $salary->text);
        self::assertSame($text === '', $salary->isEmpty());
        self::assertNull($salary->toStructuredData());
    }

    #[Test]
    public function theAmountIsWrittenAsTheLanguageWritesIt(): void
    {
        $salary = Salary::fromText('CHF 104000', '', 'YEAR', 'EUR');

        self::assertSame("CHF\u{a0}104,000", $salary->format($salary->minimum, 'en-US'));
        self::assertSame("104.000\u{a0}CHF", $salary->format($salary->minimum, 'de-DE'));
        self::assertSame('', $salary->format($salary->maximum, 'en-US'));
    }

    #[Test]
    public function structuredDataNamesOnlyWhatIsThere(): void
    {
        self::assertSame(
            ['@type' => 'MonetaryAmount', 'currency' => 'EUR', 'value' => ['@type' => 'QuantitativeValue', 'minValue' => 3900.0, 'unitText' => 'MONTH']],
            Salary::fromText('3900', '', 'MONTH', '')->toStructuredData(),
        );
    }
}
