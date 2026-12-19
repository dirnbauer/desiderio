<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The name of a country in the page's language. The country field of a location
 * is free text: "AT" becomes "Austria", any other text stays as it is.
 *
 *     {dv:jobs.country(code: location.addressCountry)}
 */
final class CountryViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('code', 'string', 'Country code or name', true);
    }

    public function render(): string
    {
        $code = trim($this->stringArgument('code'));
        if (preg_match('/^[A-Z]{2}$/', $code) !== 1) {
            return $code;
        }
        $language = $this->request()?->getAttribute('language');
        $name = \Locale::getDisplayRegion('-' . $code, $language instanceof SiteLanguage ? (string)$language->getLocale() : 'en');

        return is_string($name) && $name !== '' ? $name : $code;
    }
}
