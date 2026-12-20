<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

/**
 * A salary of EXT:jobapplications, whose amounts are free text. An amount may
 * name its currency with three letters: "CHF 92000". Without one the currency
 * of the extension's settings counts. Text that is no amount ("by agreement")
 * stays as it is and is left out of the structured data.
 */
final readonly class Salary
{
    public const array UNITS = ['YEAR', 'MONTH', 'WEEK', 'DAY', 'HOUR'];

    private function __construct(
        public ?float $minimum,
        public ?float $maximum,
        public string $currency,
        public string $unit,
        public string $text,
    ) {}

    public static function fromText(string $minimum, string $maximum, string $unit, string $currency): self
    {
        $from = self::parse($minimum);
        $to = self::parse($maximum);
        $text = trim($minimum . ' – ' . $maximum, " \n\r\t\v\0–");
        $isAmount = ($from !== null || $to !== null)
            && ($from !== null || trim($minimum) === '')
            && ($to !== null || trim($maximum) === '');

        return new self(
            $isAmount ? ($from['amount'] ?? null) : null,
            $isAmount ? ($to['amount'] ?? null) : null,
            self::firstCurrency($from['currency'] ?? '', $to['currency'] ?? '', strtoupper(trim($currency))),
            in_array($unit, self::UNITS, true) ? $unit : '',
            $text,
        );
    }

    private static function firstCurrency(string ...$candidates): string
    {
        foreach ($candidates as $candidate) {
            if ($candidate !== '') {
                return $candidate;
            }
        }

        return 'EUR';
    }

    public function isAmount(): bool
    {
        return $this->minimum !== null || $this->maximum !== null;
    }

    public function isEmpty(): bool
    {
        return $this->text === '';
    }

    public function format(?float $amount, string $locale): string
    {
        if ($amount === null) {
            return '';
        }
        $formatter = new \NumberFormatter($locale, \NumberFormatter::CURRENCY);
        $formatter->setAttribute(\NumberFormatter::FRACTION_DIGITS, fmod($amount, 1.0) === 0.0 ? 0 : 2);

        return (string)$formatter->formatCurrency($amount, $this->currency);
    }

    /**
     * @return array<string, mixed>|null schema.org MonetaryAmount
     */
    public function toStructuredData(): ?array
    {
        if (!$this->isAmount()) {
            return null;
        }
        $value = array_filter([
            '@type' => 'QuantitativeValue',
            'minValue' => $this->minimum,
            'maxValue' => $this->maximum,
            'unitText' => $this->unit,
        ], static fn(mixed $entry): bool => $entry !== null && $entry !== '');

        return ['@type' => 'MonetaryAmount', 'currency' => $this->currency, 'value' => $value];
    }

    /**
     * @return array{amount: float, currency: string}|null
     */
    private static function parse(string $text): ?array
    {
        $text = trim((string)preg_replace('/[\s\x{00a0}\x{202f}]+/u', ' ', $text));
        if (preg_match('/^(?<before>[A-Z]{3} ?)?(?<number>\d[\d.,\' ]*)(?<after> ?[A-Z]{3})?$/', $text, $matches) !== 1) {
            return null;
        }
        $number = str_replace(["'", ' '], '', $matches['number']);
        if (preg_match('/^\d{1,3}(?:([.,])\d{3})(?:\1\d{3})*(?:[.,]\d{1,2})?$/', $number) === 1) {
            $decimals = preg_match('/[.,](\d{1,2})$/', $number, $tail) === 1 ? $tail[1] : '';
            $whole = $decimals === '' ? $number : substr($number, 0, -strlen($decimals) - 1);
            $number = str_replace(['.', ','], '', $whole) . ($decimals === '' ? '' : '.' . $decimals);
        } else {
            $number = str_replace(',', '.', $number);
        }

        return is_numeric($number)
            ? ['amount' => (float)$number, 'currency' => trim($matches['before'] . ($matches['after'] ?? ''))]
            : null;
    }
}
