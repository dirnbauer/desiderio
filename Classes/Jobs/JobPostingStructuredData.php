<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

/**
 * schema.org JobPosting of one job. Only facts the job's page shows, and
 * nothing at all without an employer or a date, which a JobPosting needs.
 */
final class JobPostingStructuredData
{
    private const array EMPLOYMENT_TYPES = [
        'fulltime' => 'FULL_TIME',
        'parttime' => 'PART_TIME',
        'contractor' => 'CONTRACTOR',
        'temporary' => 'TEMPORARY',
        'intern' => 'INTERN',
        'volunteer' => 'VOLUNTEER',
        'perdiem' => 'PER_DIEM',
        'other' => 'OTHER',
    ];

    private const array AREA_TYPES = ['Country', 'State', 'City', 'AdministrativeArea'];

    /**
     * @param list<string> $employmentTypes
     * @param list<array{street: string, postalCode: string, city: string, region: string, country: string}> $locations
     * @param array{type: string, name: string}|null $applicantLocation
     * @return array<string, mixed>|null
     */
    public static function build(
        string $title,
        string $description,
        ?\DateTimeInterface $datePosted,
        ?\DateTimeInterface $validThrough,
        ?Employer $employer,
        array $employmentTypes = [],
        array $locations = [],
        bool $remote = false,
        ?array $applicantLocation = null,
        ?Salary $salary = null,
        bool $directApply = false,
        string $url = '',
    ): ?array {
        if (trim($title) === '' || $datePosted === null || $employer === null) {
            return null;
        }

        $places = [];
        foreach ($locations as $location) {
            $address = array_filter([
                'streetAddress' => $location['street'],
                'postalCode' => $location['postalCode'],
                'addressLocality' => $location['city'],
                'addressRegion' => $location['region'],
                'addressCountry' => $location['country'],
            ], static fn(string $part): bool => $part !== '');
            if (isset($address['addressLocality']) || isset($address['postalCode'])) {
                $places[] = ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress'] + $address];
            }
        }
        $types = array_values(array_intersect_key(self::EMPLOYMENT_TYPES, array_flip($employmentTypes)));

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'JobPosting',
            'title' => trim($title),
            'description' => self::plainMarkup($description),
            'datePosted' => $datePosted->format('Y-m-d'),
            'validThrough' => $validThrough?->format('c'),
            'employmentType' => count($types) === 1 ? $types[0] : $types,
            'hiringOrganization' => array_filter([
                '@type' => 'Organization',
                'name' => $employer->name,
                'sameAs' => $employer->website,
                'logo' => $employer->logo,
            ], static fn(string $part): bool => $part !== ''),
            'jobLocation' => count($places) === 1 ? $places[0] : $places,
            'jobLocationType' => $remote ? 'TELECOMMUTE' : '',
            'applicantLocationRequirements' => $remote && $applicantLocation !== null && $applicantLocation['name'] !== ''
                ? [
                    '@type' => in_array($applicantLocation['type'], self::AREA_TYPES, true) ? $applicantLocation['type'] : 'AdministrativeArea',
                    'name' => $applicantLocation['name'],
                ]
                : null,
            'baseSalary' => $salary?->toStructuredData(),
            'directApply' => $directApply,
            'url' => $url,
        ];

        return array_filter($data, static fn(mixed $value): bool => $value !== null && $value !== '' && $value !== []);
    }

    /**
     * The JSON for a <script> element: no character in it can end the element.
     *
     * @param array<string, mixed> $data
     */
    public static function encode(array $data): string
    {
        return json_encode(
            $data,
            JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
        );
    }

    /**
     * Tags stay, attributes and runs of white space go: search engines read the
     * structure, the page's classes are of no use to them.
     */
    private static function plainMarkup(string $html): string
    {
        $html = (string)preg_replace('/<([a-z][a-z0-9]*)\s[^<>]*>/i', '<$1>', $html);

        return trim((string)preg_replace('/\s+/u', ' ', $html));
    }
}
