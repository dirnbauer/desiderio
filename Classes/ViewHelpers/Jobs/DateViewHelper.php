<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Core\Localization\DateFormatter;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * A date written out in the page's language: "1 March 2027", "1. März 2027",
 * "2027年3月1日". Empty without a date.
 *
 *     {dv:jobs.date(date: posting.datePosted)}
 */
final class DateViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('date', 'mixed', 'A DateTimeInterface or null');
    }

    public function render(): string
    {
        $date = $this->arguments['date'] ?? null;
        $language = $this->request()?->getAttribute('language');

        return $date instanceof \DateTimeInterface
            ? (new DateFormatter())->format($date, 'LONGDATE', $language instanceof SiteLanguage ? $language->getLocale() : 'en')
            : '';
    }
}
