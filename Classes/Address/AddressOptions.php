<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Country\CountryProvider;
use TYPO3\CMS\Core\Localization\LanguageService;

/**
 * The fixed vocabularies of an address and their names in a language.
 *
 * Country and language names come from ICU (ext-intl, which TYPO3 requires):
 * it knows them in every language, so no label file has to list them.
 */
#[Autoconfigure(public: true)]
final readonly class AddressOptions
{
    /** Keys of the field "company size", smallest first (the EU size classes). */
    public const array COMPANY_SIZES = ['micro', 'small', 'medium', 'large'];

    /** ISO 639-1 codes the field "languages spoken" offers. */
    public const array LANGUAGES = [
        'ar', 'bg', 'cs', 'da', 'de', 'el', 'en', 'es', 'et', 'fi', 'fr', 'ga', 'hi', 'hr', 'hu', 'it', 'ja', 'ko',
        'lt', 'lv', 'mt', 'nl', 'no', 'pl', 'pt', 'ro', 'ru', 'sk', 'sl', 'sr', 'sv', 'tr', 'uk', 'vi', 'zh',
    ];

    public function __construct(private CountryProvider $countries) {}

    /**
     * itemsProcFunc: the languages by name, in the language of the backend user.
     *
     * @param array{items: list<array{label: string, value: string}>} $parameters
     */
    public function languageItems(array &$parameters): void
    {
        $languageService = $GLOBALS['LANG'] ?? null;
        $locale = $languageService instanceof LanguageService ? (string)$languageService->getLocale() : 'en';
        $items = [];
        foreach (self::LANGUAGES as $code) {
            $items[] = ['label' => self::languageName($code, $locale), 'value' => $code];
        }
        usort($items, static fn(array $a, array $b): int => strcoll($a['label'], $b['label']));
        $parameters['items'] = $items;
    }

    public static function languageName(string $code, string $locale): string
    {
        $name = \Locale::getDisplayLanguage($code, $locale !== '' ? $locale : 'en');

        return is_string($name) && $name !== '' ? $name : $code;
    }

    /**
     * The ISO 3166-1 alpha-2 code behind a country field: a code of two or
     * three letters, the English name or the name in the given language. ''
     * when it names no country.
     */
    public function countryCode(string $value, string $locale = 'en'): string
    {
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        if (preg_match('/^[A-Za-z]{2,3}$/', $value) === 1) {
            return $this->countries->getByIsoCode(strtoupper($value))?->getAlpha2IsoCode() ?? '';
        }

        $country = $this->countries->getByEnglishName($value);
        if ($country !== null) {
            return $country->getAlpha2IsoCode();
        }
        foreach ($this->countries->getAll() as $candidate) {
            if (\Locale::getDisplayRegion('-' . $candidate->getAlpha2IsoCode(), $locale) === $value) {
                return $candidate->getAlpha2IsoCode();
            }
        }

        return '';
    }

    /** The country in the given language; a value that names no country stays as it is. */
    public function countryName(string $value, string $locale): string
    {
        $code = $this->countryCode($value, $locale !== '' ? $locale : 'en');
        if ($code === '') {
            return trim($value);
        }
        $name = \Locale::getDisplayRegion('-' . $code, $locale !== '' ? $locale : 'en');

        return is_string($name) && $name !== '' ? $name : $code;
    }
}
