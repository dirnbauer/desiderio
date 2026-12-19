<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\Jobs\Salary;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The salary of a job with its amounts written as the page's language writes
 * them. An empty array without a salary.
 *
 *     <f:variable name="salary" value="{dv:jobs.salary(posting: posting, currency: settings.googleJobs.currency)}"/>
 */
final class SalaryViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('posting', 'object', 'Job of EXT:jobapplications', true);
        $this->registerArgument('currency', 'string', 'Currency of amounts that name none', false, 'EUR');
    }

    /**
     * @return array{}|array{isAmount: bool, minimum: string, maximum: string, unit: string, text: string}
     */
    public function render(): array
    {
        $posting = $this->arguments['posting'];
        $salary = is_object($posting) ? self::fromPosting($posting, $this->stringArgument('currency', 'EUR')) : null;
        if ($salary === null || $salary->isEmpty()) {
            return [];
        }
        $language = $this->request()?->getAttribute('language');
        $locale = $language instanceof SiteLanguage ? (string)$language->getLocale() : 'en';

        return [
            'isAmount' => $salary->isAmount(),
            'minimum' => $salary->format($salary->minimum, $locale),
            'maximum' => $salary->format($salary->maximum, $locale),
            'unit' => $salary->unit,
            'text' => $salary->text,
        ];
    }

    public static function fromPosting(object $posting, string $currency): Salary
    {
        $values = [];
        foreach (['baseSalary', 'baseSalaryMaxValue', 'salaryUnit'] as $property) {
            $value = ObjectAccess::getPropertyPath($posting, $property);
            $values[] = is_scalar($value) ? (string)$value : '';
        }

        return Salary::fromText($values[0], $values[1], $values[2], $currency);
    }
}
