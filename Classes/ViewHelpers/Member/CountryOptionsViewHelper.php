<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Member;

use TYPO3\CMS\Core\Country\CountryProvider;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The countries of the world for a select field, as ISO 3166-1 alpha-3 code
 * => name. femanager stores the code. The names come from PHP's intl data in
 * the language of the page, so they are translated without a language pack.
 *
 * Usage:
 *   <f:variable name="countries" value="{di:member.countryOptions()}" />
 *   {countries.{user.country}}
 */
final class CountryOptionsViewHelper extends AbstractRequestAwareViewHelper
{
    public function __construct(
        private readonly CountryProvider $countries,
    ) {}

    /**
     * @return array<string, string>
     */
    public function render(): array
    {
        $language = $this->request()?->getAttribute('language');

        return $this->names($language instanceof SiteLanguage ? $language->getLocale()->getLanguageCode() : 'en');
    }

    /**
     * @return array<string, string>
     */
    public function names(string $locale): array
    {
        $names = [];
        foreach ($this->countries->getAll() as $country) {
            $name = \Locale::getDisplayRegion('-' . $country->getAlpha2IsoCode(), $locale);
            $names[$country->getAlpha3IsoCode()] = is_string($name) && $name !== '' ? $name : $country->getName();
        }
        (new \Collator($locale))->asort($names);

        return $names;
    }
}
