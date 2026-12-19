<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Address;

/**
 * An address as schema.org data. The type follows the record (AddressProfile):
 * a person works for the organisation, a place with opening hours is a
 * LocalBusiness, everything else an Organization. https://schema.org/LocalBusiness
 */
final readonly class AddressStructuredData
{
    /**
     * @param array<string, string> $values name, jobTitle, description, url, telephone, email, sameAs, image, streetAddress, postalCode, addressLocality, addressRegion
     * @return array<string, mixed>
     */
    public static function build(AddressProfile $profile, array $values): array
    {
        $postalAddress = self::filled([
            '@type' => 'PostalAddress',
            'streetAddress' => $values['streetAddress'] ?? '',
            'postalCode' => $values['postalCode'] ?? '',
            'addressLocality' => $values['addressLocality'] ?? '',
            'addressRegion' => $values['addressRegion'] ?? '',
            'addressCountry' => $profile->countryCode !== '' ? $profile->countryCode : $profile->country,
        ]);
        $contact = [
            'url' => $values['url'] ?? '',
            'telephone' => $values['telephone'] ?? '',
            'email' => $values['email'] ?? '',
        ];
        $hasHours = !$profile->openingHours->isEmpty();
        $place = [
            'address' => count($postalAddress) > 1 ? $postalAddress : [],
            'geo' => $hasHours && $profile->mapUrl !== '' ? [
                '@type' => 'GeoCoordinates',
                'latitude' => $profile->latitude,
                'longitude' => $profile->longitude,
            ] : [],
            'openingHoursSpecification' => $profile->openingHours->structuredData(),
            'knowsLanguage' => $profile->languageCodes,
        ];

        if ($profile->kind === AddressProfile::PERSON) {
            return self::filled([
                '@context' => 'https://schema.org',
                '@type' => 'Person',
                'name' => $values['name'] ?? '',
                'jobTitle' => $values['jobTitle'] ?? '',
                'description' => $values['description'] ?? '',
                'image' => $values['image'] ?? '',
            ] + $contact + [
                'knowsLanguage' => $profile->languageCodes,
                'worksFor' => $profile->organization !== '' ? self::filled([
                    '@type' => $hasHours ? 'LocalBusiness' : 'Organization',
                    'name' => $profile->organization,
                ] + array_diff_key($place, ['knowsLanguage' => 1])) : [],
                'address' => $profile->organization === '' ? $place['address'] : [],
            ]);
        }

        return self::filled([
            '@context' => 'https://schema.org',
            '@type' => $profile->kind === AddressProfile::BUSINESS ? 'LocalBusiness' : 'Organization',
            'name' => $values['name'] ?? '',
            'description' => $values['description'] ?? '',
            'image' => $values['image'] ?? '',
        ] + $contact + $place);
    }

    /**
     * JSON that cannot close the script element it stands in.
     *
     * @param array<array-key, mixed> $data
     */
    public static function json(array $data): string
    {
        return json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function filled(array $data): array
    {
        return array_filter($data, static fn(mixed $value): bool => $value !== '' && $value !== [] && $value !== null);
    }
}
