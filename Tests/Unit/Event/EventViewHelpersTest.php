<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Event;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\Event\CacheUntilViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Event\CategoryGroupsViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Event\PriceViewHelper;
use Webconsulting\Desiderio\ViewHelpers\Event\StructuredDataViewHelper;

final class EventViewHelpersTest extends TestCase
{
    private const array CATEGORIES = [
        ['uid' => 1, 'title' => 'Region', 'parent' => 0],
        ['uid' => 2, 'title' => 'Europe', 'parent' => 1],
        ['uid' => 3, 'title' => 'China', 'parent' => 1],
        ['uid' => 4, 'title' => 'Format', 'parent' => 0],
        ['uid' => 5, 'title' => 'Workshop', 'parent' => 4],
        ['uid' => 6, 'title' => 'Without choices', 'parent' => 0],
    ];

    /**
     * @return iterable<string, array{float, string, string, string}>
     */
    public static function prices(): iterable
    {
        yield 'whole amount with two decimals' => [1190.0, 'USD', 'en-US', '$1,190.00'];
        yield 'cents' => [12.5, 'USD', 'en-US', '$12.50'];
        yield 'German: the currency follows the number' => [1620.0, 'USD', 'de-DE', "1.620,00\u{00A0}$"];
        yield 'Austrian German like German' => [1620.0, 'USD', 'de-AT', "1.620,00\u{00A0}$"];
        yield 'Swiss German keeps its own notation' => [620.0, 'CHF', 'de-CH', "CHF\u{00A0}620.00"];
        yield 'Chinese' => [620.0, 'CNY', 'zh-CN', '¥620.00'];
        yield 'Hungarian' => [60.0, 'USD', 'hu-HU', "60,00\u{00A0}USD"];
        yield 'currency as typed by the editor' => [890.0, 'Euro', 'en-US', "890.00\u{00A0}Euro"];
        yield 'no currency' => [890.0, '', 'en-US', '890.00'];
    }

    #[Test]
    #[DataProvider('prices')]
    public function aPriceFollowsCurrencyAndLanguage(float $amount, string $currency, string $locale, string $expected): void
    {
        self::assertSame($expected, PriceViewHelper::format($amount, $currency, $locale));
    }

    #[Test]
    public function aChoiceKeepsTheChoicesOfTheOtherGroups(): void
    {
        $groups = CategoryGroupsViewHelper::groups(self::CATEGORIES, '2,5');

        self::assertSame(['Region', 'Format'], array_column($groups, 'title'));
        self::assertSame(['2,5', '3,5'], array_column($groups[0]['options'], 'categories'));
        self::assertSame([true, false], array_column($groups[0]['options'], 'active'));
        self::assertSame('5', $groups[0]['reset']);
        self::assertSame('2', $groups[1]['reset']);
    }

    #[Test]
    public function unknownCategoriesInTheAddressAreIgnored(): void
    {
        $groups = CategoryGroupsViewHelper::groups(self::CATEGORIES, '99,1,abc');

        self::assertSame([false, false], array_column($groups, 'active'));
        self::assertSame(['2', '3'], array_column($groups[0]['options'], 'categories'));
    }

    #[Test]
    public function aPriceIsValidUntilTheEndOfItsLastDay(): void
    {
        $lastDay = new \DateTime('2027-01-31 00:00:00');

        self::assertSame(3600, CacheUntilViewHelper::secondsLeft($lastDay, new \DateTimeImmutable('2027-01-31 23:00:00')));
        self::assertLessThanOrEqual(0, CacheUntilViewHelper::secondsLeft($lastDay, new \DateTimeImmutable('2027-02-01 00:00:00')));
    }

    #[Test]
    public function structuredDataNamesPlaceOffersAndAttendance(): void
    {
        $data = StructuredDataViewHelper::data(self::event(), 'https://example.org/event', 'https://example.org/register', false, 'mixed');

        self::assertSame('2027-03-08T09:00', $data['startDate'] ?? null);
        self::assertSame('https://schema.org/EventScheduled', $data['eventStatus'] ?? null);
        self::assertSame('https://schema.org/MixedEventAttendanceMode', $data['eventAttendanceMode'] ?? null);
        self::assertSame([[
            '@type' => 'Offer',
            'price' => '390.00',
            'priceCurrency' => 'EUR',
            'availability' => 'https://schema.org/InStock',
            'url' => 'https://example.org/register',
        ]], $data['offers'] ?? null);
        self::assertSame(['@type' => 'Place', 'name' => 'Sample hall', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Vienna']], $data['location'] ?? null);
        self::assertArrayNotHasKey('organizer', $data);
        self::assertArrayNotHasKey('image', $data);
    }

    #[Test]
    public function structuredDataNamesImagesAndTheAddressOfTheOrganiser(): void
    {
        $event = self::event();
        $event->organisator = new \stdClass();
        $event->organisator->name = 'Sample organiser';
        $event->images = [
            self::image('/fileadmin/hall.jpg'),
            self::image('fileadmin/stage.jpg'),
            self::image('https://cdn.example.org/city.jpg'),
            self::image('/fileadmin/hall.jpg'),
            self::image(null),
        ];

        $data = StructuredDataViewHelper::data($event, 'https://example.org/event?id=1', '', false, 'offline', 'https://organiser.example.org/');

        self::assertSame([
            'https://example.org/fileadmin/hall.jpg',
            'https://example.org/fileadmin/stage.jpg',
            'https://cdn.example.org/city.jpg',
        ], $data['image'] ?? null);
        self::assertSame(['@type' => 'Organization', 'name' => 'Sample organiser', 'url' => 'https://organiser.example.org/'], $data['organizer'] ?? null);
    }

    #[Test]
    public function anOrganiserLinkThatIsNoWebAddressStaysOut(): void
    {
        $event = self::event();
        $event->organisator = new \stdClass();
        $event->organisator->name = 'Sample organiser';

        $data = StructuredDataViewHelper::data($event, 'https://example.org/event', '', false, 'offline', 'mailto:office@example.org');

        self::assertSame(['@type' => 'Organization', 'name' => 'Sample organiser'], $data['organizer'] ?? null);
    }

    #[Test]
    public function aCancelledEventOffersNothing(): void
    {
        $data = StructuredDataViewHelper::data(self::event(), 'https://example.org/event', '', true, 'offline');

        self::assertSame('https://schema.org/EventCancelled', $data['eventStatus'] ?? null);
        self::assertArrayNotHasKey('offers', $data);
    }

    private static function image(?string $publicUrl): object
    {
        $image = new \stdClass();
        $image->originalResource = new \stdClass();
        $image->originalResource->publicUrl = $publicUrl;

        return $image;
    }

    private static function event(): \stdClass
    {
        $event = new \stdClass();
        $event->title = 'Sample event';
        $event->startdate = new \DateTime('2027-03-08 09:00:00');
        $event->price = 390.0;
        $event->currencyIso = 'EUR';
        $event->enableRegistration = true;
        $event->registrationPossible = true;
        $event->location = new \stdClass();
        $event->location->title = 'Sample hall';
        $event->location->city = 'Vienna';

        return $event;
    }
}
