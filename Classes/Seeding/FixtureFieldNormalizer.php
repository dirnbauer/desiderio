<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Seeding;

use TYPO3\CMS\Core\EventDispatcher\NoopEventDispatcher;
use TYPO3\CMS\Core\LinkHandling\TypoLinkCodecService;
use Webconsulting\Desiderio\Data\ContentBlockDefinitionRegistry;

/**
 * Shared Content Blocks fixture field normalization for seed commands.
 */
final class FixtureFieldNormalizer
{
    /**
     * @param array<string, mixed> $fieldConfig
     */
    public function isFileField(array $fieldConfig): bool
    {
        return ($fieldConfig['type'] ?? '') === 'File';
    }

    public function isEmptySeedValue(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }

    public function stringFromMixed(mixed $value): string
    {
        return is_scalar($value) ? trim((string)$value) : '';
    }

    public function normalizeScalarValue(mixed $value): int|string
    {
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        if (is_int($value)) {
            return $value;
        }
        if (is_float($value)) {
            return (string)$value;
        }
        if ($value === null) {
            return '';
        }
        if (is_string($value)) {
            return $value;
        }

        return '';
    }

    public function normalizeBooleanValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value)) {
            return $value !== 0;
        }
        if (is_string($value)) {
            return !in_array(strtolower(trim($value)), ['', '0', 'false', 'no'], true);
        }

        return false;
    }

    /**
     * @param array<string, mixed> $fieldConfig
     */
    public function normalizeStarterFieldValue(mixed $value, array $fieldConfig): int|string
    {
        $type = is_string($fieldConfig['type'] ?? null) ? $fieldConfig['type'] : '';
        if ($type === 'Checkbox') {
            return $this->normalizeBooleanValue($value) ? 1 : 0;
        }
        if (in_array($type, ['Date', 'DateTime'], true)) {
            if ($value instanceof \DateTimeInterface) {
                return $value->getTimestamp();
            }
            if (is_scalar($value)) {
                $timestamp = strtotime((string)$value);
                return $timestamp === false ? (string)$value : $timestamp;
            }
        }

        return $this->normalizeScalarValue($value);
    }

    public function normalizeDateTimeFieldValue(mixed $value): int|string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->getTimestamp();
        }

        if (is_int($value)) {
            return $value;
        }

        if (is_float($value)) {
            return (int)$value;
        }

        if (is_string($value)) {
            $trimmedValue = trim($value);
            if ($trimmedValue === '') {
                return '';
            }

            if (preg_match('/^-?\d+$/', $trimmedValue) === 1) {
                return (int)$trimmedValue;
            }

            $timestamp = strtotime($trimmedValue);
            if ($timestamp !== false) {
                return $timestamp;
            }
        }

        return '';
    }

    /**
     * A fixture value given as an object for one database column. A Link
     * field's object ({"url": …, "title": …, "target": …}) becomes a typolink
     * string with its parts encoded as TYPO3 does: joined with line breaks, as
     * any other list is, the link "#lea-fischer" with the title "View Lea
     * Fischer's profile" turned into the parameter "#lea-fischer\nView" and
     * the target "Lea" (found by a crawl of the showcase on 2026-12-05).
     *
     * @param array<int|string, mixed> $value
     * @param array<string, mixed> $fieldConfig
     */
    public function normalizeStarterArrayForField(array $value, array $fieldConfig): string
    {
        if (($fieldConfig['type'] ?? '') === 'Link') {
            $url = $value['url'] ?? $value['link'] ?? $value['href'] ?? null;
            if (is_scalar($url)) {
                return $this->encodeTypoLink(
                    trim((string)$url),
                    $this->stringFromMixed($value['target'] ?? ''),
                    $this->stringFromMixed($value['class'] ?? ''),
                    $this->stringFromMixed($value['title'] ?? ''),
                );
            }
        }

        return $this->normalizeStarterArrayForScalarField($value);
    }

    public function encodeTypoLink(string $url, string $target = '', string $class = '', string $title = ''): string
    {
        if ($url === '') {
            return '';
        }

        return (new TypoLinkCodecService(new NoopEventDispatcher()))->encode([
            'url' => $url,
            'target' => $target,
            'class' => $class,
            'title' => $title,
            'additionalParams' => '',
        ]);
    }

    /**
     * @param array<int|string, mixed> $value
     */
    public function normalizeStarterArrayForScalarField(array $value): string
    {
        if ($value === []) {
            return '';
        }

        $scalars = [];
        foreach ($value as $item) {
            if (is_scalar($item)) {
                $scalars[] = trim((string)$item);
            }
        }

        return implode("\n", array_filter($scalars, static fn(string $item): bool => $item !== ''));
    }

    /**
     * @param array<int, mixed> $values
     */
    public function formatFlatScalarList(array $values, string $separator): string
    {
        $items = [];
        foreach ($values as $value) {
            $normalized = $this->normalizeScalarValue($value);
            $items[] = trim((string)$normalized);
        }

        return implode($separator, array_filter($items, static fn(string $item): bool => $item !== ''));
    }

    /**
     * @param array<int, mixed> $values
     */
    public function containsNestedArray(array $values): bool
    {
        return array_any($values, fn($value) => is_array($value));
    }

    /**
     * A title for a file whose fixture gives none, read from its name.
     *
     * Library assets are named `lib-<role>-<subject>-<8 hex content hash>`
     * (`lib-scene-week-planner-083f6674`). Only the subject means anything to
     * a visitor, and this string ends up as the image's hover text, so the
     * role prefix and the hash are dropped: "Week Planner", not
     * "Lib Scene Week Planner 083f6674".
     */
    public function buildReadableFileTitle(string $value, string $emptyFallback = 'Asset'): string
    {
        $subject = preg_replace(['/^lib-[a-z0-9]+-/i', '/-[0-9a-f]{8}$/i'], '', $value) ?? $value;
        if (trim($subject, '-_ ') !== '') {
            $value = $subject;
        }
        $value = preg_replace('/[^a-zA-Z0-9]+/', ' ', $value) ?? $value;
        $value = trim($value);

        return $value !== '' ? ucwords(strtolower($value)) : $emptyFallback;
    }

    /**
     * @param array<string, mixed> $fieldConfig
     * @return list<array{file: string, title: string, alternative: string, description: string, source: string, autoplay?: bool}>
     */
    public function buildFileReferenceFixturesFromFixtureValue(
        mixed $value,
        array $fieldConfig = [],
        string $titleFallback = 'Asset',
    ): array {
        if ($this->isEmptySeedValue($value)) {
            return [];
        }

        $items = [];

        if (is_string($value)) {
            $items[] = ['file' => $value];
        } elseif (is_array($value) && isset($value['file'])) {
            $items[] = ContentBlockDefinitionRegistry::normalizeStringKeyedArray($value);
        } elseif (is_array($value)) {
            foreach ($value as $item) {
                if (is_string($item)) {
                    $items[] = ['file' => $item];
                    continue;
                }
                if (is_array($item) && isset($item['file'])) {
                    $items[] = ContentBlockDefinitionRegistry::normalizeStringKeyedArray($item);
                }
            }
        }

        if ($fieldConfig !== []) {
            $maxItems = ContentBlockDefinitionRegistry::getConfiguredInteger($fieldConfig, 'maxitems')
                ?? ContentBlockDefinitionRegistry::getConfiguredInteger($fieldConfig, 'maxItems')
                ?? 1;
            $items = array_slice($items, 0, max(1, $maxItems));
        }

        $references = [];
        foreach ($items as $item) {
            $file = $this->stringFromMixed($item['file'] ?? '');
            if ($file === '') {
                continue;
            }
            // Our own fixtures address assets relative to EXT:desiderio, with or
            // without the prefix. Any other EXT:<key>/… reference belongs to a
            // provider extension and is passed through for the FAL seeder to
            // resolve against that extension.
            if (str_starts_with($file, 'EXT:desiderio/')) {
                $file = substr($file, strlen('EXT:desiderio/'));
            }

            $fallbackTitle = $this->buildReadableFileTitle(pathinfo($file, PATHINFO_FILENAME), $titleFallback);
            $title = $this->stringFromMixed($item['title'] ?? '');
            if ($title === '') {
                $title = $fallbackTitle;
            }
            $source = $this->stringFromMixed($item['source'] ?? $item['link'] ?? '');

            $reference = [
                'file' => $file,
                'title' => $title,
                'alternative' => $this->stringFromMixed($item['alternative'] ?? $item['alt'] ?? $title),
                'description' => $this->stringFromMixed($item['description'] ?? $item['credit'] ?? $source),
                'source' => $source,
            ];
            // A video that plays by itself while it is on screen.
            if (filter_var($item['autoplay'] ?? false, FILTER_VALIDATE_BOOL)) {
                $reference['autoplay'] = true;
            }
            $references[] = $reference;
        }

        return $references;
    }
}
