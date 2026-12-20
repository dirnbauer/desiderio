<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class SearchFactsViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('entries', 'array', 'Multi-value search field facts_stringM', true);
    }

    /** @return list<array{kind: string, value: string}> */
    public function render(): array
    {
        $entries = $this->arguments['entries'];

        return self::decode(is_array($entries) ? $entries : []);
    }

    /**
     * Keep untyped values intact. A venue, city and country share one pin.
     *
     * @param array<array-key, mixed> $entries
     * @return list<array{kind: string, value: string}>
     */
    public static function decode(array $entries): array
    {
        $facts = [];
        foreach ($entries as $entry) {
            if (!is_string($entry) || trim($entry) === '') {
                continue;
            }
            $parts = explode('|', $entry, 2);
            if (!isset($parts[1], RecordFactViewHelper::ICONS[$parts[0]])) {
                $facts[] = ['kind' => 'other', 'value' => $entry];
                continue;
            }
            [$kind, $value] = $parts;
            if (trim($value) === '') {
                continue;
            }
            $previous = $facts === [] ? null : $facts[array_key_last($facts)];
            if ($kind === 'place' && $previous !== null && $previous['kind'] === 'place') {
                array_pop($facts);
                $value = $previous['value'] . ', ' . $value;
            }
            $facts[] = ['kind' => $kind, 'value' => $value];
        }

        return $facts;
    }
}
