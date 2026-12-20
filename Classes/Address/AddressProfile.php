<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

use Webconsulting\Desiderio\Utility\MapLocation;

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

    /**
     * The OpenStreetMap embed for the map box of the detail view, or '' for
     * a record without coordinates: {profile.mapEmbedUrl}
     */
    public function getMapEmbedUrl(): string
    {
        $location = $this->location();
        return $location !== null ? MapLocation::openStreetMapEmbedUrl($location) : '';
    }

    /**
     * "47.80950° N · 13.05500° E", or '' without coordinates: {profile.mapCoordinates}
     */
    public function getMapCoordinates(): string
    {
        $location = $this->location();
        return $location !== null ? MapLocation::label($location['lat'], $location['lng']) : '';
    }

    /**
     * Only where the record has a map link: 0,0 is an empty field, not a place.
     *
     * @return array{lat: float, lng: float, zoom: int, exact: bool}|null
     */
    private function location(): ?array
    {
        if ($this->mapUrl === '' || $this->latitude === null || $this->longitude === null) {
            return null;
        }
        return ['lat' => $this->latitude, 'lng' => $this->longitude, 'zoom' => 16, 'exact' => true];
    }
}
