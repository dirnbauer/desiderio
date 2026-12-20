<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

/**
 * Opening hours in the schema.org notation, one rule per line:
 *
 *     Mo-Fr 09:00-12:00,13:00-17:00
 *     Sa 10:00-14:00
 *
 * A line that does not follow the notation is ignored here; the backend field
 * explains it. https://schema.org/openingHours
 */
final readonly class OpeningHours
{
    private const array DAYS = ['Mo' => 'Monday', 'Tu' => 'Tuesday', 'We' => 'Wednesday', 'Th' => 'Thursday', 'Fr' => 'Friday', 'Sa' => 'Saturday', 'Su' => 'Sunday'];

    /** A place that closes at this time or later is open in the evening. */
    private const string EVENING = '19:00';

    /** @param list<array{days: list<int>, spans: list<array{opens: string, closes: string}>}> $rules days: 0 is Monday */
    private function __construct(public array $rules) {}

    public static function fromText(string $text): self
    {
        $rules = [];
        $lines = preg_split('/\R/', $text);
        foreach ($lines === false ? [] : $lines as $line) {
            if (preg_match('/^([A-Za-z,\-]+)\s+([\d:,\-]+)$/', trim($line), $match) !== 1) {
                continue;
            }
            $days = self::days($match[1]);
            $spans = self::spans($match[2]);
            if ($days !== [] && $spans !== []) {
                $rules[] = ['days' => $days, 'spans' => $spans];
            }
        }

        return new self($rules);
    }

    public function isEmpty(): bool
    {
        return $this->rules === [];
    }

    /**
     * Day names in the given language with the times of the rule.
     *
     * @return list<array{days: string, times: string}>
     */
    public function lines(string $locale): array
    {
        return array_map(static fn(array $rule): array => [
            'days' => self::dayLabel($rule['days'], $locale),
            'times' => implode(', ', array_map(static fn(array $span): string => $span['opens'] . '–' . $span['closes'], $rule['spans'])),
        ], $this->rules);
    }

    /**
     * What a visitor filters by.
     *
     * @return list<string> saturday, sunday, evening
     */
    public function facts(): array
    {
        $facts = [];
        foreach ($this->rules as $rule) {
            $facts[] = in_array(5, $rule['days'], true) ? 'saturday' : '';
            $facts[] = in_array(6, $rule['days'], true) ? 'sunday' : '';
            foreach ($rule['spans'] as $span) {
                $facts[] = $span['closes'] >= self::EVENING ? 'evening' : '';
            }
        }

        return array_values(array_intersect(['saturday', 'sunday', 'evening'], $facts));
    }

    /** @return list<array<string, mixed>> schema.org OpeningHoursSpecification */
    public function structuredData(): array
    {
        $names = array_values(self::DAYS);
        $result = [];
        foreach ($this->rules as $rule) {
            foreach ($rule['spans'] as $span) {
                $result[] = [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => array_map(static fn(int $day): string => $names[$day], $rule['days']),
                    'opens' => $span['opens'],
                    'closes' => $span['closes'],
                ];
            }
        }

        return $result;
    }

    /** @return list<int> */
    private static function days(string $value): array
    {
        $keys = array_keys(self::DAYS);
        $days = [];
        foreach (explode(',', $value) as $part) {
            $range = explode('-', $part);
            $from = array_search(ucfirst(strtolower($range[0])), $keys, true);
            $to = array_search(ucfirst(strtolower($range[1] ?? $range[0])), $keys, true);
            if (count($range) > 2 || $from === false || $to === false || $to < $from) {
                return [];
            }
            array_push($days, ...range($from, $to));
        }
        $days = array_values(array_unique($days));
        sort($days);

        return $days;
    }

    /** @return list<array{opens: string, closes: string}> */
    private static function spans(string $value): array
    {
        $spans = [];
        foreach (explode(',', $value) as $part) {
            if (preg_match('/^((?:[01]\d|2[0-3]):[0-5]\d)-((?:[01]\d|2[0-4]):[0-5]\d)$/', $part, $match) !== 1 || $match[2] <= $match[1]) {
                return [];
            }
            $spans[] = ['opens' => $match[1], 'closes' => $match[2]];
        }

        return $spans;
    }

    /** @param list<int> $days */
    private static function dayLabel(array $days, string $locale): string
    {
        $formatter = new \IntlDateFormatter($locale !== '' ? $locale : 'en', \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', null, 'cccc');
        // 2024-01-01 was a Monday.
        $name = static fn(int $day): string => (string)$formatter->format((int)gmmktime(12, 0, 0, 1, 1 + $day, 2024));
        $labels = [];
        $start = $days[0];
        foreach ($days as $index => $day) {
            if (($days[$index + 1] ?? null) === $day + 1) {
                continue;
            }
            $labels[] = match (true) {
                $start === $day => $name($day),
                $start + 1 === $day => $name($start) . ', ' . $name($day),
                default => $name($start) . '–' . $name($day),
            };
            $start = $days[$index + 1] ?? $day;
        }

        return implode(', ', $labels);
    }
}
