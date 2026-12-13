<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Returns the alternative when the value is null or a blank string.
 *
 * `f:or` only replaces null. TYPO3 hands empty text fields and an unset
 * `FileReference::getAlternative()` to Fluid as '' instead, so
 * `{data.header -> f:or(alternative: 'Footer')}` printed aria-label="" and
 * `{fileReference.alternative -> f:or(alternative: item.name)}` turned every
 * image without alternative text in its metadata into a decorative one.
 * Zero (0, '0') is a real value and stays.
 *
 * Usage:
 *   {data.header -> dv:fallback(alternative: '{f:translate(key: …)}')}
 */
final class FallbackViewHelper extends AbstractViewHelper
{
    // Escaping stays at the Fluid defaults, exactly as with f:or.

    public function initializeArguments(): void
    {
        $this->registerArgument('value', 'mixed', 'The value to check; defaults to the tag content.');
        $this->registerArgument('alternative', 'mixed', 'Returned when the value is null or blank.');
    }

    public function render(): mixed
    {
        $value = $this->renderChildren();

        return self::isBlank($value) ? $this->arguments['alternative'] : $value;
    }

    public function getContentArgumentName(): string
    {
        return 'value';
    }

    public static function isBlank(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }
        if (is_string($value) || $value instanceof \Stringable) {
            return trim((string)$value) === '';
        }

        return false;
    }
}
