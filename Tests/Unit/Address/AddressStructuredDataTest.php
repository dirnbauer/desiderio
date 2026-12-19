<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Address;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Address\AddressProfile;
use Webconsulting\Desiderio\Address\AddressStructuredData;
use Webconsulting\Desiderio\Address\OpeningHours;

final class AddressStructuredDataTest extends TestCase
{
    #[Test]
    public function theTypeFollowsTheRecord(): void
    {
        $values = ['name' => 'Alvar', 'addressLocality' => 'Graz'];

        $person = AddressStructuredData::build($this->profile(AddressProfile::PERSON, 'Mo-Fr 09:00-17:00'), $values);
        self::assertSame('Person', $person['@type']);
        self::assertIsArray($person['worksFor']);
        self::assertSame('LocalBusiness', $person['worksFor']['@type']);
        self::assertArrayNotHasKey('address', $person, 'The address is that of the company');

        $business = AddressStructuredData::build($this->profile(AddressProfile::BUSINESS, 'Mo-Fr 09:00-17:00'), $values);
        self::assertSame('LocalBusiness', $business['@type']);
        self::assertArrayHasKey('openingHoursSpecification', $business);
        self::assertArrayHasKey('geo', $business);

        $organization = AddressStructuredData::build($this->profile(AddressProfile::ORGANIZATION, ''), $values);
        self::assertSame('Organization', $organization['@type']);
        self::assertArrayNotHasKey('openingHoursSpecification', $organization);
    }

    #[Test]
    public function jsonCannotCloseItsScriptElement(): void
    {
        self::assertStringNotContainsString('</script>', AddressStructuredData::json(['name' => '</script><script>alert(1)']));
    }

    private function profile(string $kind, string $hours): AddressProfile
    {
        $openingHours = OpeningHours::fromText($hours);

        return new AddressProfile($kind, 'Alvar GmbH', 'Design', ['Printing'], ['German'], ['de'], 'small', 'Austria', 'AT', $openingHours, $openingHours->lines('en'), 'https://www.openstreetmap.org/', 47.0707, 15.4395);
    }
}
