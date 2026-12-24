<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Jobs;

use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use Webconsulting\Desiderio\Jobs\LocationRepository;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The locations to filter by: the list of the extension, or, where that is
 * empty (every translated page), the places of work of the jobs in the
 * plugin's record folders.
 *
 *     <f:variable name="locations" value="{dv:jobs.locations(locations: filterOptions.locations)}"/>
 */
final class LocationsViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function __construct(private readonly LocationRepository $locations) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('locations', 'array', 'Locations the extension found', false, []);
    }

    /**
     * @return array<mixed>
     */
    public function render(): array
    {
        $found = $this->arguments['locations'];
        if (is_array($found) && $found !== []) {
            return $found;
        }
        $language = $this->request()?->getAttribute('language');
        $content = $this->request()?->getAttribute('currentContentObject');
        $folders = $content instanceof ContentObjectRenderer ? ($content->data['pages'] ?? '') : '';
        $folders = GeneralUtility::intExplode(',', is_scalar($folders) ? (string)$folders : '', true);

        if (!$language instanceof SiteLanguage || $folders === []) {
            return [];
        }

        // Only our fallback queries postings and locations directly. Even an
        // empty result can change when a posting gains its first location.
        $this->addPageCacheTags('tx_jobapplications_domain_model_posting', 'tx_jobapplications_domain_model_location');
        return $this->locations->findUsed($folders, LanguageAspectFactory::createFromSiteLanguage($language), $language->getLocale()->getName());
    }
}
