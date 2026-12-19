<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

/** The extra values of one address, in the language of the page. */
final readonly class AddressProfile
{
    /** A record with a first or last name. */
    public const string PERSON = 'person';

    /** A record without a person that has opening hours. */
    public const string BUSINESS = 'business';

    /** A record without a person and without opening hours. */
    public const string ORGANIZATION = 'organization';

    /**
     * @param list<string> $services
     * @param list<string> $languages
     * @param list<string> $languageCodes
     * @param list<array{days: string, times: string}> $openingHoursLines
     */
    public function __construct(
        public string $kind,
        public string $organization,
        public string $industry,
        public array $services,
        public array $languages,
        public array $languageCodes,
        public string $companySize,
        public string $country,
        public string $countryCode,
        public OpeningHours $openingHours,
        public array $openingHoursLines,
        public string $mapUrl,
        public ?float $latitude,
        public ?float $longitude,
    ) {}
}
