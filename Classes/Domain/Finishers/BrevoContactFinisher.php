<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Domain\Finishers;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Form\Domain\Finishers\AbstractFinisher;
use TYPO3\CMS\Form\Domain\Finishers\Exception\FinisherException;
use Webconsulting\Desiderio\Utility\DesiderioFormIdentifier;

/**
 * @phpstan-type BrevoConfiguration array{enabled: bool, apiKey: string, listIds: list<int>, strict: bool, trackEvent: bool, eventName: string, doubleOptInTemplateId: int, doubleOptInRedirectUrl: string}
 */
final class BrevoContactFinisher extends AbstractFinisher
{
    private const string CONTACT_ENDPOINT = 'https://api.brevo.com/v3/contacts';
    private const string DOUBLE_OPT_IN_ENDPOINT = 'https://api.brevo.com/v3/contacts/doubleOptinConfirmation';
    private const string EVENT_ENDPOINT = 'https://api.brevo.com/v3/events';
    private const array SKIPPED_FIELDS = [
        'friendlycaptcha' => true,
    ];

    public function __construct(
        private readonly RequestFactory $requestFactory,
        private readonly BrevoConfigurationResolver $configurationResolver = new BrevoConfigurationResolver(),
        private readonly ?NewsletterSignup $newsletterSignup = null,
    ) {
        $this->defaultOptions = [
            'emailField' => 'email',
            'contactAttributes' => [],
            'eventName' => 'desiderio_form_submit',
            'trackEvent' => true,
            'updateEnabled' => true,
            'doubleOptIn' => false,
            'consentField' => '',
        ];
    }

    protected function executeInternal(): ?string
    {
        $formIdentifier = $this->finisherContext->getFormRuntime()->getIdentifier();
        if (!DesiderioFormIdentifier::matches($formIdentifier)) {
            return null;
        }

        if ($this->isNewsletterSignup()) {
            return $this->signUp($formIdentifier);
        }

        $configuration = $this->resolveConfiguration();
        if (!$configuration['enabled']) {
            return null;
        }
        if ($configuration['apiKey'] === '') {
            $this->logDebug('Brevo form sync skipped because no API key is configured.', ['formIdentifier' => $formIdentifier]);
            return null;
        }

        $values = $this->normalizeFormValues($this->finisherContext->getFormValues());
        $email = $this->extractEmail($values, $this->getEmailField());
        $contactAttributes = $this->buildContactAttributes($values);

        if ($email === '' && !isset($contactAttributes['SMS'])) {
            $this->logDebug('Brevo form sync skipped because no email or SMS identifier was submitted.', ['formIdentifier' => $formIdentifier]);
            return null;
        }

        $this->syncContact($configuration, $email, $contactAttributes, $formIdentifier);

        if ($configuration['trackEvent'] && $email !== '') {
            $this->trackEvent($configuration, $email, $values, $formIdentifier);
        }

        return null;
    }

    /**
     * webcon_newsletter runs the double opt-in of its sites, so it needs neither the API key nor the
     * switch "desiderio.forms.brevo.enabled". The option "enabled: false" of one form still counts.
     */
    private function isNewsletterSignup(): bool
    {
        return $this->newsletterSignup?->isAvailableFor($this->getCurrentSite()) === true
            && $this->getBooleanOption('doubleOptIn', false)
            && $this->configurationResolver->resolveBoolean($this->getRawOption('enabled'), true)
            && $this->extractEmail($this->normalizeFormValues($this->finisherContext->getFormValues()), $this->getEmailField()) !== '';
    }

    /**
     * Ends with a redirect as the finisher "Redirect" does: finishers after this one do not run.
     */
    private function signUp(string $formIdentifier): null
    {
        $site = $this->getCurrentSite();
        $request = $this->getCurrentRequest();
        if ($this->newsletterSignup === null || $site === null || $request === null) {
            return null;
        }

        $values = $this->normalizeFormValues($this->finisherContext->getFormValues());
        $email = $this->extractEmail($values, $this->getEmailField());
        try {
            $response = $this->newsletterSignup->request(
                $this->finisherContext->getFormRuntime(),
                $request,
                $site,
                $email,
                $this->getStringOption('consentField'),
                $this->configurationResolver->parseListIds($this->getRawOption('listIds')),
                $this->buildContactAttributes($values)
            );
        } catch (NewsletterSignupRefused $refused) {
            $this->setOption('errorMessage', $refused->getMessage());
            throw new FinisherException('The newsletter sign-up was refused.', 1762361005, $refused);
        }

        $configuration = $this->resolveConfiguration();
        if ($configuration['enabled'] && $configuration['apiKey'] !== '' && $configuration['trackEvent']) {
            $this->trackEvent($configuration, $email, $values, $formIdentifier);
        }
        if ($response !== null) {
            $this->finisherContext->cancel();
            throw new PropagateResponseException($response, 1762361006);
        }

        return null;
    }

    /**
     * @return BrevoConfiguration
     */
    private function resolveConfiguration(): array
    {
        return $this->configurationResolver->resolve($this->options, $this->getCurrentSite());
    }

    /**
     * @param BrevoConfiguration $configuration
     * @param array<string, string|int|float|bool|list<string>> $contactAttributes
     */
    private function syncContact(array $configuration, string $email, array $contactAttributes, string $formIdentifier): void
    {
        if ($this->shouldUseDoubleOptIn($configuration, $email, $formIdentifier)) {
            $this->createDoubleOptInContact($configuration, $email, $contactAttributes, $formIdentifier);

            return;
        }

        $payload = [
            'updateEnabled' => $this->getBooleanOption('updateEnabled', true),
        ];
        if ($email !== '') {
            $payload['email'] = $email;
        }
        if ($contactAttributes !== []) {
            $payload['attributes'] = $contactAttributes;
        }
        if ($configuration['listIds'] !== []) {
            $payload['listIds'] = $configuration['listIds'];
        }

        $this->post(
            self::CONTACT_ENDPOINT,
            $payload,
            $configuration,
            $formIdentifier,
            'contact',
            'Brevo contact sync returned a non-success response.',
            1762361001
        );
    }

    /**
     * Brevo double opt-in requires an email, a DOI email template, and at least
     * one target list. When any of these is missing the finisher falls back to
     * the plain contact sync so submissions are never lost.
     *
     * @param BrevoConfiguration $configuration
     */
    private function shouldUseDoubleOptIn(array $configuration, string $email, string $formIdentifier): bool
    {
        if (!$this->getBooleanOption('doubleOptIn', false)) {
            return false;
        }
        if ($email === '') {
            return false;
        }
        if ($configuration['doubleOptInTemplateId'] <= 0) {
            $this->logDebug(
                'Brevo double opt-in requested but no DOI template id is configured; falling back to direct contact sync.',
                ['formIdentifier' => $formIdentifier]
            );

            return false;
        }
        if ($configuration['listIds'] === []) {
            $this->logDebug(
                'Brevo double opt-in requested but no list ids are configured; falling back to direct contact sync.',
                ['formIdentifier' => $formIdentifier]
            );

            return false;
        }

        return true;
    }

    /**
     * @param BrevoConfiguration $configuration
     * @param array<string, string|int|float|bool|list<string>> $contactAttributes
     */
    private function createDoubleOptInContact(array $configuration, string $email, array $contactAttributes, string $formIdentifier): void
    {
        $payload = [
            'email' => $email,
            'templateId' => $configuration['doubleOptInTemplateId'],
            'includeListIds' => $configuration['listIds'],
        ];
        if ($contactAttributes !== []) {
            $payload['attributes'] = $contactAttributes;
        }
        if ($configuration['doubleOptInRedirectUrl'] !== '') {
            $payload['redirectionUrl'] = $configuration['doubleOptInRedirectUrl'];
        }

        $this->post(
            self::DOUBLE_OPT_IN_ENDPOINT,
            $payload,
            $configuration,
            $formIdentifier,
            'double-opt-in',
            'Brevo double opt-in returned a non-success response.',
            1762361004
        );
    }

    /**
     * @param BrevoConfiguration $configuration
     * @param array<string, mixed> $values
     */
    private function trackEvent(array $configuration, string $email, array $values, string $formIdentifier): void
    {
        $payload = [
            'event_name' => $configuration['eventName'],
            'identifiers' => [
                'email_id' => $email,
            ],
            'event_properties' => $this->buildEventProperties($values, $formIdentifier),
        ];

        $this->post(
            self::EVENT_ENDPOINT,
            $payload,
            $configuration,
            $formIdentifier,
            'event',
            'Brevo event tracking returned a non-success response.',
            1762361002
        );
    }

    /**
     * POST one payload to Brevo and report anything but a 2xx.
     *
     * Every Brevo call has the same failure modes — the request throws, or it
     * answers with a non-success status — and the same handling: fail the form
     * in strict mode, log otherwise. Only the message and the error code differ.
     *
     * @param array<string, mixed> $payload
     * @param BrevoConfiguration $configuration
     */
    private function post(
        string $endpoint,
        array $payload,
        array $configuration,
        string $formIdentifier,
        string $operation,
        string $failureMessage,
        int $failureCode
    ): void {
        try {
            $response = $this->requestFactory->request(
                $endpoint,
                'POST',
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'api-key' => $configuration['apiKey'],
                        'content-type' => 'application/json',
                    ],
                    'http_errors' => false,
                    'json' => $payload,
                    'timeout' => 5,
                ],
                'desiderio-brevo'
            );
        } catch (\Throwable $exception) {
            $this->failOrLog(
                'Brevo request failed.',
                ['formIdentifier' => $formIdentifier, 'operation' => $operation, 'exceptionClass' => $exception::class],
                $configuration['strict'],
                1762361003,
                $exception
            );

            return;
        }

        $statusCode = $response->getStatusCode();
        if ($statusCode < 200 || $statusCode >= 300) {
            $this->failOrLog(
                $failureMessage,
                ['formIdentifier' => $formIdentifier, 'statusCode' => $statusCode],
                $configuration['strict'],
                $failureCode
            );
        }
    }

    /**
     * @param array<mixed> $values
     * @return array<string, mixed>
     */
    private function normalizeFormValues(array $values): array
    {
        $normalizedValues = [];
        foreach ($values as $key => $value) {
            if (is_string($key)) {
                $normalizedValues[$key] = $value;
            }
        }

        return $normalizedValues;
    }

    /**
     * @param array<string, mixed> $values
     * @return array<string, string|int|float|bool|list<string>>
     */
    private function buildContactAttributes(array $values): array
    {
        $mappings = $this->getRawOption('contactAttributes');
        if (!is_array($mappings)) {
            return [];
        }

        $attributes = [];
        foreach ($mappings as $attributeName => $fieldName) {
            if (!is_string($attributeName) || !is_string($fieldName)) {
                continue;
            }

            $attributeName = strtoupper(trim($attributeName));
            if ($attributeName === '' || preg_match('/^[A-Z0-9_]+$/', $attributeName) !== 1) {
                continue;
            }

            $value = $this->normalizeBrevoValue($this->getValueByPath($values, $fieldName));
            if ($value !== null) {
                $attributes[$attributeName] = $value;
            }
        }

        return $attributes;
    }

    /**
     * @param array<string, mixed> $values
     * @return array<string, string|int|float|bool|list<string>>
     */
    private function buildEventProperties(array $values, string $formIdentifier): array
    {
        $properties = [
            'form_identifier' => $formIdentifier,
            'source_url' => $this->getCurrentUri(),
            'submitted_at' => date(DATE_ATOM),
        ];

        foreach ($values as $fieldName => $value) {
            if (!is_string($fieldName) || isset(self::SKIPPED_FIELDS[$fieldName])) {
                continue;
            }

            $propertyName = $this->sanitizeEventPropertyName($fieldName);
            if ($propertyName === '') {
                continue;
            }

            $normalizedValue = $this->normalizeBrevoValue($value);
            if ($normalizedValue !== null) {
                $properties[$propertyName] = $normalizedValue;
            }
        }

        return $properties;
    }

    /**
     * @param array<string, mixed> $values
     */
    private function extractEmail(array $values, string $fieldName): string
    {
        $value = $this->normalizeBrevoValue($this->getValueByPath($values, $fieldName));
        if (!is_string($value)) {
            return '';
        }

        $email = trim($value);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false ? $email : '';
    }

    /**
     * @param array<string, mixed> $values
     */
    private function getValueByPath(array $values, string $path): mixed
    {
        $segments = explode('.', $path);
        $currentValue = $values;

        foreach ($segments as $segment) {
            if (!is_array($currentValue) || !array_key_exists($segment, $currentValue)) {
                return null;
            }

            $currentValue = $currentValue[$segment];
        }

        return $currentValue;
    }

    /**
     * @return string|int|float|bool|list<string>|null
     */
    private function normalizeBrevoValue(mixed $value): string|int|float|bool|array|null
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_bool($value) || is_int($value) || is_float($value)) {
            return $value;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format(DATE_ATOM);
        }
        if (is_array($value)) {
            $normalizedItems = [];
            foreach ($value as $item) {
                $normalizedItem = $this->normalizeBrevoValue($item);
                if ($normalizedItem === null) {
                    continue;
                }
                if (is_array($normalizedItem)) {
                    foreach ($normalizedItem as $nestedItem) {
                        $normalizedItems[] = (string)$nestedItem;
                    }
                    continue;
                }
                $normalizedItems[] = (string)$normalizedItem;
            }

            return $normalizedItems !== [] ? $normalizedItems : null;
        }
        if (is_string($value)) {
            $stringValue = trim($value);
        } elseif ($value instanceof \Stringable) {
            $stringValue = trim($value->__toString());
        } else {
            return null;
        }
        if ($stringValue === '') {
            return null;
        }

        return mb_substr($stringValue, 0, 4000);
    }

    private function sanitizeEventPropertyName(string $fieldName): string
    {
        $propertyName = preg_replace('/[^A-Za-z0-9_-]+/', '_', trim($fieldName)) ?? '';
        $propertyName = trim($propertyName, '_-');

        return mb_substr($propertyName, 0, 255);
    }

    private function getEmailField(): string
    {
        $emailField = $this->getStringOption('emailField');

        return $emailField !== '' ? $emailField : 'email';
    }

    private function getStringOption(string $optionName): string
    {
        $value = $this->parseOption($optionName);

        return is_string($value) ? trim($value) : '';
    }

    private function getBooleanOption(string $optionName, bool $default): bool
    {
        return $this->configurationResolver->resolveBoolean($this->parseOption($optionName), $default);
    }

    private function getRawOption(string $optionName): mixed
    {
        return $this->options[$optionName] ?? null;
    }

    private function getCurrentSite(): ?Site
    {
        $site = $this->getCurrentRequest()?->getAttribute('site');

        return $site instanceof Site ? $site : null;
    }

    private function getCurrentUri(): string
    {
        return (string)($this->getCurrentRequest()?->getUri() ?? '');
    }

    private function getCurrentRequest(): ?ServerRequestInterface
    {
        $request = $this->finisherContext->getRequest();
        if ($request instanceof ServerRequestInterface) {
            return $request;
        }

        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;

        return $request instanceof ServerRequestInterface ? $request : null;
    }

    /**
     * @param array<string, mixed> $context
     */
    private function failOrLog(
        string $message,
        array $context,
        bool $strict,
        int $code,
        ?\Throwable $previous = null
    ): void {
        if ($strict) {
            throw new FinisherException($message, $code, $previous);
        }

        $this->logger?->warning($message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    private function logDebug(string $message, array $context): void
    {
        $this->logger?->debug($message, $context);
    }
}
