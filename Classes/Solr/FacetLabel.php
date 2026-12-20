<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Solr;

use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use Webconsulting\Desiderio\Address\AddressOptions;

/**
 * Names of facet options in the language of the page, for values the index
 * holds as a code: rendering instructions of EXT:solr facets.
 */
#[Autoconfigure(public: true, shared: false)]
final class FacetLabel
{
    private ?ContentObjectRenderer $contentObject = null;

    public function __construct(private readonly AddressOptions $options) {}

    public function setContentObjectRenderer(ContentObjectRenderer $contentObject): void
    {
        $this->contentObject = $contentObject;
    }

    /** @param array<array-key, mixed> $configuration */
    #[AsAllowedCallable]
    public function country(string $content, array $configuration, ServerRequestInterface $request): string
    {
        return $this->options->countryName($this->value(), self::locale($request));
    }

    /** @param array<array-key, mixed> $configuration */
    #[AsAllowedCallable]
    public function language(string $content, array $configuration, ServerRequestInterface $request): string
    {
        return AddressOptions::languageName($this->value(), self::locale($request));
    }

    /**
     * "2027-03" as March 2027, März 2027, 2027年3月, 2027. március.
     *
     * @param array<array-key, mixed> $configuration
     */
    #[AsAllowedCallable]
    public function month(string $content, array $configuration, ServerRequestInterface $request): string
    {
        return self::monthName($this->value(), self::locale($request));
    }

    public static function monthName(string $value, string $locale): string
    {
        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $value, $match) !== 1) {
            return $value;
        }
        $pattern = (new \IntlDatePatternGenerator($locale))->getBestPattern('yMMMM');
        $formatter = new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, 'UTC', null, $pattern === false ? 'LLLL y' : $pattern);

        $name = $formatter->format((int)gmmktime(12, 0, 0, (int)$match[2], 1, (int)$match[1]));

        return $name === false ? $value : $name;
    }

    private function value(): string
    {
        $value = $this->contentObject->data['optionValue'] ?? '';

        return is_scalar($value) ? (string)$value : '';
    }

    private static function locale(ServerRequestInterface $request): string
    {
        $language = $request->getAttribute('language');

        return $language instanceof SiteLanguage ? (string)$language->getLocale() : 'en';
    }
}
