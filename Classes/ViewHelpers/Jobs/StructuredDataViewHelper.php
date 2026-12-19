<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\Jobs\Employer;
use Webconsulting\Desiderio\Jobs\JobPostingStructuredData;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * JSON-LD JobPosting for the page of one job. The child content is the job's
 * description as the page shows it.
 *
 *     <dv:jobs.structuredData posting="{posting}" employer="{employer}" url="{url}">{description}</dv:jobs.structuredData>
 */
final class StructuredDataViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    protected $escapeChildren = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('posting', 'object', 'Job of EXT:jobapplications', true);
        $this->registerArgument('employer', 'object', 'Result of dv:jobs.employer');
        $this->registerArgument('currency', 'string', 'Currency of amounts that name none', false, 'EUR');
        $this->registerArgument('directApply', 'bool', 'The page leads to an application form', false, false);
        $this->registerArgument('url', 'string', 'Absolute URL of the job', false, '');
    }

    public function render(): string
    {
        $posting = $this->arguments['posting'];
        $employer = $this->arguments['employer'];
        if (!is_object($posting)) {
            return '';
        }
        $datePosted = ObjectAccess::getPropertyPath($posting, 'datePosted');
        $validThrough = ObjectAccess::getPropertyPath($posting, 'endtime');
        $description = $this->renderChildren();
        $requirement = ObjectAccess::getPropertyPath($posting, 'locationrequirements');

        $data = JobPostingStructuredData::build(
            title: self::text($posting, 'title'),
            description: is_scalar($description) ? (string)$description : '',
            datePosted: $datePosted instanceof \DateTimeInterface ? $datePosted : null,
            validThrough: $validThrough instanceof \DateTimeInterface ? $validThrough : null,
            employer: $employer instanceof Employer ? $employer : null,
            employmentTypes: explode(',', self::text($posting, 'employmentType')),
            locations: self::locations($posting),
            remote: (bool)ObjectAccess::getPropertyPath($posting, 'homeoffice'),
            applicantLocation: is_object($requirement)
                ? ['type' => self::text($requirement, 'type'), 'name' => self::text($requirement, 'name')]
                : null,
            salary: SalaryViewHelper::fromPosting($posting, $this->stringArgument('currency', 'EUR')),
            directApply: (bool)$this->arguments['directApply'],
            url: $this->stringArgument('url'),
        );

        return $data === null
            ? ''
            : '<script type="application/ld+json" data-desiderio-structured-data' . $this->nonceAttribute() . '>' . JobPostingStructuredData::encode($data) . '</script>';
    }

    /**
     * @return list<array{street: string, postalCode: string, city: string, region: string, country: string}>
     */
    private static function locations(object $posting): array
    {
        $result = [];
        $locations = ObjectAccess::getPropertyPath($posting, 'locations');
        foreach (is_iterable($locations) ? $locations : [] as $location) {
            if (is_object($location)) {
                $result[] = [
                    'street' => self::text($location, 'addressStreetAndNumber'),
                    'postalCode' => self::text($location, 'addressPostCode'),
                    'city' => self::text($location, 'addressCity'),
                    'region' => self::text($location, 'addressRegion'),
                    'country' => self::text($location, 'addressCountry'),
                ];
            }
        }

        return $result;
    }

    private static function text(object $object, string $property): string
    {
        $value = ObjectAccess::getPropertyPath($object, $property);

        return is_scalar($value) ? trim((string)$value) : '';
    }
}
