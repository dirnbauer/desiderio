<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Jobs;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Jobs\Employer;
use Webconsulting\Desiderio\Jobs\JobPostingStructuredData;
use Webconsulting\Desiderio\Jobs\Salary;

final class JobPostingStructuredDataTest extends TestCase
{
    private const array VIENNA = ['street' => '', 'postalCode' => '1020', 'city' => 'Vienna', 'region' => '', 'country' => 'AT'];
    private const array REMOTE = ['street' => '', 'postalCode' => '', 'city' => '', 'region' => '', 'country' => ''];

    #[Test]
    public function aJobWithAPlaceOfWork(): void
    {
        $data = JobPostingStructuredData::build(
            title: 'Cook',
            description: "<p class=\"lead\">You cook.</p>\n  <p>Every day.</p>",
            datePosted: new \DateTimeImmutable('2026-12-01'),
            validThrough: new \DateTimeImmutable('2027-10-31 23:59:00+01:00'),
            employer: new Employer('Example Ltd', 'https://www.example.org'),
            employmentTypes: ['fulltime'],
            locations: [self::VIENNA],
            salary: Salary::fromText('3900', '4500', 'MONTH', 'EUR'),
            directApply: true,
            url: 'https://example.org/jobs/cook',
        );

        self::assertIsArray($data);
        self::assertSame('<p>You cook.</p> <p>Every day.</p>', $data['description']);
        self::assertSame('2026-12-01', $data['datePosted']);
        self::assertSame('2027-10-31T23:59:00+01:00', $data['validThrough']);
        self::assertSame('FULL_TIME', $data['employmentType']);
        self::assertSame(['@type' => 'Organization', 'name' => 'Example Ltd', 'sameAs' => 'https://www.example.org'], $data['hiringOrganization']);
        self::assertSame(
            ['@type' => 'Place', 'address' => ['@type' => 'PostalAddress', 'postalCode' => '1020', 'addressLocality' => 'Vienna', 'addressCountry' => 'AT']],
            $data['jobLocation'],
        );
        self::assertArrayNotHasKey('jobLocationType', $data);
        self::assertTrue($data['directApply']);
    }

    #[Test]
    public function aRemoteJobNamesWhereApplicantsMayLive(): void
    {
        $data = JobPostingStructuredData::build(
            title: 'Tester',
            description: '<p>You test.</p>',
            datePosted: new \DateTimeImmutable('2026-12-01'),
            validThrough: null,
            employer: new Employer('Example Ltd'),
            employmentTypes: ['fulltime', 'contractor', 'nonsense'],
            locations: [self::REMOTE],
            remote: true,
            applicantLocation: ['type' => 'Country', 'name' => 'Austria'],
        );

        self::assertIsArray($data);
        self::assertSame(['FULL_TIME', 'CONTRACTOR'], $data['employmentType']);
        self::assertSame('TELECOMMUTE', $data['jobLocationType']);
        self::assertSame(['@type' => 'Country', 'name' => 'Austria'], $data['applicantLocationRequirements']);
        self::assertArrayNotHasKey('jobLocation', $data);
        self::assertArrayNotHasKey('validThrough', $data);
        self::assertArrayNotHasKey('baseSalary', $data);
    }

    #[Test]
    public function nothingIsPrintedWithoutAnEmployerOrADate(): void
    {
        $date = new \DateTimeImmutable('2026-12-01');

        self::assertNull(JobPostingStructuredData::build('Cook', 'Text', $date, null, null));
        self::assertNull(JobPostingStructuredData::build('Cook', 'Text', null, null, new Employer('Example Ltd')));
        self::assertNull(JobPostingStructuredData::build(' ', 'Text', $date, null, new Employer('Example Ltd')));
    }

    #[Test]
    public function aTitleCannotEndTheScriptElement(): void
    {
        $title = 'Cook</script><script>alert("1")</script> & baker';
        $json = JobPostingStructuredData::encode(['title' => $title]);

        self::assertDoesNotMatchRegularExpression('/[<>&]/', $json);
        self::assertSame(['title' => $title], json_decode($json, true));
    }
}
