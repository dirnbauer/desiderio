<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use ITX\Jobapplications\Event\BeforeApplicationProcessedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Error\Error;
use TYPO3\CMS\Extbase\Error\Result;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use Webconsulting\Desiderio\Jobs\ApplicationValidator;

/**
 * Sends an incomplete application back to its form, with a message at every
 * field and the entered values kept, before EXT:jobapplications stores it.
 */
final readonly class ValidateJobApplication
{
    private const string LABELS = 'LLL:EXT:desiderio/Resources/Private/Language/jobs.xlf:';

    public function __construct(
        private ConfigurationManagerInterface $configurationManager,
        private LanguageServiceFactory $languageServiceFactory,
    ) {}

    #[AsEventListener('desiderio/validate-job-application', event: BeforeApplicationProcessedEvent::class)]
    public function __invoke(BeforeApplicationProcessedEvent $event): void
    {
        if ($event->getResponse() !== null) {
            return;
        }
        $application = $event->getApplication();
        $values = [];
        foreach (['firstName', 'lastName', 'email', 'phone', 'salaryExpectation', 'message'] as $property) {
            $value = ObjectAccess::getPropertyPath($application, $property);
            $values[$property] = is_scalar($value) ? (string)$value : '';
        }
        $settings = $this->configurationManager->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS);
        $limit = $settings['messageMaxLength'] ?? 0;
        $messageLimit = is_numeric($limit) ? (int)$limit : 0;

        $errors = ApplicationValidator::validate(
            $values,
            (bool)ObjectAccess::getPropertyPath($application, 'privacyAgreement'),
            $messageLimit,
        );
        if ($errors === []) {
            return;
        }

        $language = $event->getRequest()->getAttribute('language');
        $languageService = $language instanceof SiteLanguage
            ? $this->languageServiceFactory->createFromSiteLanguage($language)
            : $this->languageServiceFactory->create('en');
        $result = new Result();
        foreach ($errors as $property => $error) {
            $message = $languageService->sL(self::LABELS . 'form.error.' . $error);
            $result->forProperty('newApplication')->forProperty($property)->addError(new Error($message, 1797800001));
        }

        $posting = $event->getPosting()?->getUid();
        $event->setResponse(
            (new ForwardResponse('new'))
                ->withArguments($posting === null ? [] : ['posting' => $posting])
                ->withArgumentsValidationResult($result),
        );
    }
}
