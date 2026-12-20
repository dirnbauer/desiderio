<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Domain\Finishers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\RedirectResponse;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Form\Domain\Finishers\Exception\FinisherException;
use TYPO3\CMS\Form\Domain\Model\FormElements\FormElementInterface;
use TYPO3\CMS\Form\Domain\Model\Renderable\RootRenderableInterface;
use TYPO3\CMS\Form\Domain\Runtime\FormRuntime;
use TYPO3\CMS\Form\Service\TranslationService;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Page\PageInformation;
use Webconsulting\WebconNewsletter\Contract\SubscriptionServiceInterface;
use Webconsulting\WebconNewsletter\Domain\Dto\SubscriptionRequest;
use Webconsulting\WebconNewsletter\Domain\Enum\SignupSource;
use Webconsulting\WebconNewsletter\Domain\ErrorCode;
use Webconsulting\WebconNewsletter\Signup\Page\StatusPageResolver;

/**
 * The way to the optional extension webcon_newsletter. It owns the double opt-in of a site that
 * uses its site set: consent record, list and the page the visitor ends on. Without the extension
 * both services are null, and this class is never asked for more than isAvailableFor().
 */
final readonly class NewsletterSignup
{
    /** Defined by the site set of webcon_newsletter. */
    private const string SITE_SETTING = 'newsletter.transport';

    /** What the newsletter elements say beside the form. */
    private const array ELEMENT_TEXTS = ['header', 'subheadline', 'description_text', 'privacy_text'];

    public function __construct(
        private TranslationService $translationService,
        private LanguageServiceFactory $languageServiceFactory,
        private ?SubscriptionServiceInterface $subscriptionService = null,
        private ?StatusPageResolver $statusPageResolver = null,
    ) {}

    public function isAvailableFor(?Site $site): bool
    {
        return $this->subscriptionService !== null
            && $this->statusPageResolver !== null
            && $site?->getSettings()->has(self::SITE_SETTING) === true;
    }

    /**
     * @param string $consentField identifier of a checkbox, empty when sending the form is the consent
     * @param list<int> $listIds empty means the site's default list
     * @param array<string, string|int|float|bool|list<string>> $attributes
     *
     * @return ResponseInterface|null the redirect to the neutral answer, null without consent
     * @throws NewsletterSignupRefused when the visitor has to correct something
     */
    public function request(
        FormRuntime $formRuntime,
        ServerRequestInterface $request,
        Site $site,
        #[\SensitiveParameter]
        string $email,
        string $consentField,
        array $listIds,
        array $attributes,
    ): ?ResponseInterface {
        if ($this->subscriptionService === null || $this->statusPageResolver === null) {
            return null;
        }
        $consentText = $this->consentText($formRuntime, $request, $consentField);
        if ($consentText === null) {
            return null;
        }

        $language = $request->getAttribute('language');
        $language = $language instanceof SiteLanguage ? $language : $site->getDefaultLanguage();
        $page = $request->getAttribute('frontend.page.information');
        $params = $request->getAttribute('normalizedParams');
        $result = $this->subscriptionService->request(new SubscriptionRequest(
            site: $site,
            email: $email,
            source: SignupSource::Form,
            sourceReference: $formRuntime->getIdentifier(),
            pageUid: $page instanceof PageInformation ? $page->getId() : 0,
            languageId: $language->getLanguageId(),
            consentText: $consentText,
            listIds: $listIds,
            attributes: array_map(static fn(mixed $value): string|int|float|bool => is_array($value) ? implode(', ', $value) : $value, $attributes),
            clientAddress: $params instanceof NormalizedParams ? $params->getRemoteAddress() : '',
        ));
        if ($result->statusPage === null) {
            throw new NewsletterSignupRefused(
                $this->languageServiceFactory->createFromSiteLanguage($language)->sL(($result->errorCode ?? ErrorCode::AddressRefused)->visitorLabel())
            );
        }

        return new RedirectResponse($this->statusPageResolver->uri($site, $language->getLanguageId(), $result->statusPage), 303);
    }

    /**
     * The words the visitor saw, for the consent record. Null: the box was not ticked.
     */
    private function consentText(FormRuntime $formRuntime, ServerRequestInterface $request, string $consentField): ?string
    {
        if ($consentField !== '') {
            $element = $formRuntime->getFormDefinition()->getElementByIdentifier($consentField);
            if (!$element instanceof FormElementInterface) {
                throw new FinisherException('The finisher option "consentField" names the field "' . $consentField . '", which this form does not have.', 1766220001);
            }
            if (!(bool)$formRuntime->getElementValue($consentField)) {
                return null;
            }

            return $this->translated($element, 'label', $formRuntime);
        }

        $content = $request->getAttribute('currentContentObject');
        $data = $content instanceof ContentObjectRenderer ? $content->data : [];
        $texts = [];
        foreach (self::ELEMENT_TEXTS as $field) {
            $text = $data[$field] ?? null;
            $texts[] = is_string($text) ? trim(html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5)) : '';
        }
        $texts[] = '[' . $this->translated($formRuntime, 'submitButtonLabel', $formRuntime) . ']';

        return implode("\n", array_filter($texts, static fn(string $text): bool => $text !== ''));
    }

    private function translated(RootRenderableInterface $element, string $property, FormRuntime $formRuntime): string
    {
        $text = $this->translationService->translateFormElementValue($element, [$property], $formRuntime);

        return is_string($text) ? trim(strip_tags($text)) : '';
    }
}
