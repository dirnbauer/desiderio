<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * schema.org Event as JSON-LD for the detail page of EXT:sf_event_mgt, with
 * Place, Organization, Person, the images of the event and one Offer per price.
 *
 *     <dv:event.structuredData event="{event}" url="{url}" registrationUrl="{registrationUrl}" organizerUrl="{organizerUrl}" cancelled="{cancelled}"/>
 *
 * The extension stores local time without a time zone. The dates therefore go
 * out without an offset, which schema.org reads as local time at the place.
 */
final class StructuredDataViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('event', 'object', 'The event.', true);
        $this->registerArgument('url', 'string', 'Absolute URL of the detail page.', true);
        $this->registerArgument('registrationUrl', 'string', 'Absolute URL of the registration form.', false, '');
        $this->registerArgument('organizerUrl', 'string', 'Absolute URL of the organiser. Only http and https addresses go out.', false, '');
        $this->registerArgument('cancelled', 'bool', 'The event does not take place.', false, false);
        $this->registerArgument('attendance', 'string', 'offline, online or mixed.', false, 'offline');
    }

    public function render(): string
    {
        $event = $this->arguments['event'] ?? null;
        if (!is_object($event)) {
            return '';
        }
        $data = self::data(
            $event,
            $this->stringArgument('url'),
            $this->stringArgument('registrationUrl'),
            (bool)($this->arguments['cancelled'] ?? false),
            $this->stringArgument('attendance', 'offline'),
            $this->stringArgument('organizerUrl'),
        );
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_PRESERVE_ZERO_FRACTION);

        return $json === false
            ? ''
            : '<script type="application/ld+json" data-desiderio-structured-data' . $this->nonceAttribute() . '>' . $json . '</script>';
    }

    /**
     * @return array<string, mixed>
     *
     * @internal public for the unit test
     */
    public static function data(object $event, string $url, string $registrationUrl, bool $cancelled, string $attendance, string $organizerUrl = ''): array
    {
        $places = self::value($event, 'maxParticipants');
        $places = is_numeric($places) ? (int)$places : 0;

        return self::filled([
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => self::text($event, 'title'),
            'description' => self::text($event, 'teaser'),
            'url' => $url,
            'image' => self::images($event, $url),
            'startDate' => self::date($event, 'startdate'),
            'endDate' => self::date($event, 'enddate'),
            'eventStatus' => 'https://schema.org/' . ($cancelled ? 'EventCancelled' : 'EventScheduled'),
            'eventAttendanceMode' => 'https://schema.org/' . match ($attendance) {
                'online' => 'OnlineEventAttendanceMode',
                'mixed' => 'MixedEventAttendanceMode',
                default => 'OfflineEventAttendanceMode',
            },
            'maximumAttendeeCapacity' => $places > 0 ? $places : null,
            'location' => self::place($event),
            'organizer' => self::organization($event, $organizerUrl),
            'performer' => self::people($event),
            'offers' => $cancelled ? [] : self::offers($event, $registrationUrl !== '' ? $registrationUrl : $url),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private static function place(object $event): array
    {
        $location = self::value($event, 'location');
        if (!is_object($location) || self::text($location, 'title') === '') {
            return [];
        }
        $latitude = self::value($location, 'latitude');
        $longitude = self::value($location, 'longitude');
        $hasCoordinates = is_numeric($latitude) && is_numeric($longitude) && ((float)$latitude !== 0.0 || (float)$longitude !== 0.0);

        return self::filled([
            '@type' => 'Place',
            'name' => self::text($location, 'title'),
            'address' => self::filled([
                '@type' => 'PostalAddress',
                'streetAddress' => self::text($location, 'address'),
                'postalCode' => self::text($location, 'zip'),
                'addressLocality' => self::text($location, 'city'),
                'addressCountry' => self::text($location, 'country'),
            ]),
            'geo' => $hasCoordinates ? [
                '@type' => 'GeoCoordinates',
                'latitude' => (float)$latitude,
                'longitude' => (float)$longitude,
            ] : [],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private static function organization(object $event, string $url): array
    {
        $organisator = self::value($event, 'organisator');
        $name = is_object($organisator) ? self::text($organisator, 'name') : '';

        return $name === '' ? [] : self::filled([
            '@type' => 'Organization',
            'name' => $name,
            'url' => self::isWebAddress($url) ? $url : '',
        ]);
    }

    /**
     * The images of the event as absolute addresses. TYPO3 returns the path of
     * a local file without a host, so it takes the host of the detail page.
     *
     * @return list<string>
     */
    private static function images(object $event, string $pageUrl): array
    {
        $host = preg_match('~^https?://[^/?#]+~i', $pageUrl, $match) === 1 ? $match[0] : '';
        $images = self::value($event, 'images');
        $urls = [];
        foreach (is_iterable($images) ? $images : [] as $image) {
            $file = is_object($image) ? self::value($image, 'originalResource') : null;
            $url = is_object($file) ? self::value($file, 'publicUrl') : null;
            if (!is_string($url) || $url === '') {
                continue;
            }
            if (self::isWebAddress($url)) {
                $urls[] = $url;
            } elseif ($host !== '') {
                $urls[] = $host . '/' . ltrim($url, '/');
            }
        }

        return array_values(array_unique($urls));
    }

    private static function isWebAddress(string $url): bool
    {
        return preg_match('~^https?://~i', $url) === 1;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private static function people(object $event): array
    {
        $people = [];
        $speakers = self::value($event, 'speaker');
        foreach (is_iterable($speakers) ? $speakers : [] as $speaker) {
            if (is_object($speaker) && self::text($speaker, 'name') !== '') {
                $people[] = self::filled([
                    '@type' => 'Person',
                    'name' => self::text($speaker, 'name'),
                    'jobTitle' => self::text($speaker, 'jobTitle'),
                ]);
            }
        }

        return $people;
    }

    /**
     * One Offer per valid price option, or one for the price of the event. An
     * event without registration and without a price has nothing to offer.
     *
     * @return list<array<string, mixed>>
     */
    private static function offers(object $event, string $url): array
    {
        $registration = self::value($event, 'enableRegistration') === true;
        $currency = self::text($event, 'currencyIso');
        $currency = $currency !== '' ? $currency : self::text($event, 'currency');
        $availability = 'https://schema.org/' . (self::value($event, 'registrationPossible') === true ? 'InStock' : 'SoldOut');
        $offer = static fn(string $name, mixed $price, string $validThrough): array => self::filled([
            '@type' => 'Offer',
            'name' => $name,
            'price' => number_format(is_numeric($price) ? (float)$price : 0.0, 2, '.', ''),
            'priceCurrency' => $currency,
            'validThrough' => $validThrough,
            'availability' => $registration ? $availability : '',
            'url' => $url,
        ]);

        $offers = [];
        $options = self::value($event, 'activePriceOptions');
        foreach (is_iterable($options) ? $options : [] as $option) {
            if (is_object($option)) {
                $validUntil = self::value($option, 'validUntil');
                $offers[] = $offer(
                    self::text($option, 'title'),
                    self::value($option, 'price'),
                    $validUntil instanceof \DateTimeInterface ? $validUntil->format('Y-m-d') : '',
                );
            }
        }
        $price = self::value($event, 'price');
        if ($offers === [] && ($registration || (is_numeric($price) && (float)$price > 0))) {
            $offers[] = $offer('', $price, '');
        }

        return $offers;
    }

    private static function date(object $object, string $property): string
    {
        $date = self::value($object, $property);

        return $date instanceof \DateTimeInterface ? $date->format('Y-m-d\TH:i') : '';
    }

    private static function text(object $object, string $property): string
    {
        $value = self::value($object, $property);

        return is_scalar($value) ? trim((string)preg_replace('/\s+/u', ' ', strip_tags((string)$value))) : '';
    }

    private static function value(object $object, string $property): mixed
    {
        return ObjectAccess::isPropertyGettable($object, $property) ? ObjectAccess::getProperty($object, $property) : null;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function filled(array $data): array
    {
        return array_filter($data, static fn(mixed $value): bool => $value !== '' && $value !== null && $value !== []);
    }
}
