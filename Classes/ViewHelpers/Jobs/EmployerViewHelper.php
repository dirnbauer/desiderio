<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use Webconsulting\Desiderio\Jobs\Employer;
use Webconsulting\Desiderio\Jobs\EmployerRepository;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The employer of a job: the field Desiderio adds to the job, else the company
 * of the extension's settings. Null when neither is filled.
 *
 *     <f:variable name="employer" value="{dv:jobs.employer(posting: posting, company: settings.googleJobs)}"/>
 *     {employer.name} {employer.website}
 */
final class EmployerViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function __construct(private readonly EmployerRepository $employers) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('posting', 'object', 'Job of EXT:jobapplications', true);
        $this->registerArgument('company', 'array', 'settings.googleJobs of the extension', false, []);
    }

    public function render(): ?Employer
    {
        $posting = $this->arguments['posting'];
        $company = $this->arguments['company'];

        if (!$posting instanceof AbstractDomainObject) {
            return null;
        }
        $this->addPageCacheTags('tx_jobapplications_domain_model_posting_' . (int)$posting->getUid());

        return $this->employers->findByPosting($posting, is_array($company) ? $company : []);
    }
}
