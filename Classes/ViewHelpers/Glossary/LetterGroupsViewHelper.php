<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Glossary;

use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * Sorts entries by name and groups them for an A to Z list, in the order and
 * with the letters of the page's language: "Überschrift" stands under U,
 * "Ügynök" too, and a Chinese name under the first letter of its pinyin, as in
 * a Chinese dictionary. Names that start with a digit or a sign come first,
 * under "0–9".
 *
 * Every letter from A to Z is returned, also the empty ones, so the template
 * can show them as disabled.
 *
 * Usage:
 *   <f:variable name="groups" value="{dv:glossary.letterGroups(items: terms)}"/>
 *   <f:for each="{groups}" as="group">{group.letter} {group.anchor} {group.items}</f:for>
 */
final class LetterGroupsViewHelper extends AbstractRequestAwareViewHelper
{
    private const DIGITS = '0–9';

    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('items', 'mixed', 'Objects or arrays, also already grouped ones', true);
        $this->registerArgument('property', 'string', 'Property that holds the name', false, 'name');
        $this->registerArgument('locale', 'string', 'Locale for the order; the language of the page by default', false, '');
    }

    /**
     * @return list<array{letter: string, anchor: string, items: list<mixed>}>
     */
    public function render(): array
    {
        $items = $this->arguments['items'] ?? null;

        return self::group(
            is_iterable($items) ? $items : [],
            $this->stringArgument('property', 'name'),
            $this->locale(),
        );
    }

    /**
     * @param iterable<mixed> $items
     * @return list<array{letter: string, anchor: string, items: list<mixed>}>
     */
    public static function group(iterable $items, string $property, string $locale): array
    {
        $entries = [];
        foreach (self::flatten($items, $property) as $item) {
            $entries[] = ['name' => self::name($item, $property), 'item' => $item];
        }
        $collator = new \Collator($locale);
        usort($entries, static fn(array $a, array $b): int => (int)$collator->compare($a['name'], $b['name']));

        $groups = array_fill_keys([self::DIGITS, ...range('A', 'Z')], []);
        foreach ($entries as $entry) {
            $groups[self::letter($entry['name'])][] = $entry['item'];
        }
        if ($groups[self::DIGITS] === []) {
            unset($groups[self::DIGITS]);
        }

        $result = [];
        foreach ($groups as $letter => $members) {
            $result[] = [
                'letter' => (string)$letter,
                'anchor' => 'glossary-' . ($letter === self::DIGITS ? '0-9' : strtolower((string)$letter)),
                'items' => $members,
            ];
        }

        return $result;
    }

    private static function letter(string $name): string
    {
        $latin = transliterator_transliterate('Any-Latin; Latin-ASCII; Upper', mb_substr($name, 0, 1));
        $letter = substr(is_string($latin) ? $latin : '', 0, 1);

        return $letter >= 'A' && $letter <= 'Z' ? $letter : self::DIGITS;
    }

    /**
     * The glossary hands its "character" list over in groups of its own.
     *
     * @param iterable<mixed> $items
     * @return \Generator<mixed>
     */
    private static function flatten(iterable $items, string $property): \Generator
    {
        foreach ($items as $item) {
            if (is_array($item) && !array_key_exists($property, $item)) {
                yield from self::flatten($item, $property);
            } elseif (is_object($item) || is_array($item)) {
                yield $item;
            }
        }
    }

    private static function name(mixed $item, string $property): string
    {
        $name = is_object($item) || is_array($item) ? ObjectAccess::getPropertyPath($item, $property) : '';

        return is_scalar($name) ? trim((string)$name) : '';
    }

    private function locale(): string
    {
        $locale = $this->stringArgument('locale');
        if ($locale !== '') {
            return $locale;
        }
        $language = $this->request()?->getAttribute('language');

        return $language instanceof SiteLanguage ? $language->getLocale()->getName() : 'en';
    }
}
