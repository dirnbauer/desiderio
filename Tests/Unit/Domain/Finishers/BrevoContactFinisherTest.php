<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Domain\Finishers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\NullLogger;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Http\Response;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteSettings;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Form\Domain\Finishers\FinisherContext;
use TYPO3\CMS\Form\Domain\Model\FormDefinition;
use TYPO3\CMS\Form\Domain\Model\FormElements\GenericFormElement;
use TYPO3\CMS\Form\Domain\Model\Renderable\RootRenderableInterface;
use TYPO3\CMS\Form\Domain\Runtime\FormRuntime;
use TYPO3\CMS\Form\Domain\Runtime\FormState;
use TYPO3\CMS\Form\Service\TranslationService;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use Webconsulting\Desiderio\Domain\Finishers\BrevoContactFinisher;
use Webconsulting\Desiderio\Domain\Finishers\NewsletterSignup;
use Webconsulting\WebconNewsletter\Contract\SubscriptionServiceInterface;
use Webconsulting\WebconNewsletter\Domain\Dto\SubscriptionRequest;
use Webconsulting\WebconNewsletter\Domain\Dto\SubscriptionResult;
use Webconsulting\WebconNewsletter\Domain\Enum\SignupSource;
use Webconsulting\WebconNewsletter\Domain\Enum\StatusPage;
use Webconsulting\WebconNewsletter\Domain\Enum\SubscriptionOutcome;
use Webconsulting\WebconNewsletter\Domain\ErrorCode;
use Webconsulting\WebconNewsletter\Signup\Page\StatusPageResolver;

/**
 * No test reaches Brevo: the request factory is a double that writes down what it was asked for.
 */
final class BrevoContactFinisherTest extends TestCase
{
    private const string CONTACTS = 'https://api.brevo.com/v3/contacts';
    private const string DOUBLE_OPT_IN = 'https://api.brevo.com/v3/contacts/doubleOptinConfirmation';
    private const string EVENTS = 'https://api.brevo.com/v3/events';

    private const array BREVO_ON = [
        'desiderio' => ['forms' => ['brevo' => [
            'enabled' => true,
            'listIds' => '3,5',
            'trackEvent' => false,
            'doubleOptInTemplateId' => '42',
            'doubleOptInRedirectUrl' => '',
        ]]],
    ];
    private const array NEWSLETTER_SET = ['newsletter' => ['transport' => 'dryrun']];

    /** @var list<array{url: string, json: mixed}> */
    private array $calls = [];

    /** @var list<SubscriptionRequest> */
    private array $signUps = [];

    private mixed $previousConfiguration = null;

    private ?FinisherContext $context = null;

    public static function setUpBeforeClass(): void
    {
        if (!interface_exists(SubscriptionServiceInterface::class)) {
            require_once __DIR__ . '/../../../../Build/PhpStanStubs/WebconNewsletter.php';
        }
    }

    protected function setUp(): void
    {
        $this->previousConfiguration = $GLOBALS['TYPO3_CONF_VARS'] ?? null;
        $GLOBALS['TYPO3_CONF_VARS'] = ['EXTENSIONS' => ['desiderio' => ['brevo' => ['apiKey' => 'not-a-key']]]];
    }

    protected function tearDown(): void
    {
        $GLOBALS['TYPO3_CONF_VARS'] = $this->previousConfiguration;
    }

    public function testWithoutTheNewsletterExtensionTheFinisherAsksBrevoItself(): void
    {
        $this->submit(['doubleOptIn' => true], self::BREVO_ON, service: false);

        self::assertSame([[
            'url' => self::DOUBLE_OPT_IN,
            'json' => ['email' => 'ada@example.org', 'templateId' => 42, 'includeListIds' => [3, 5]],
        ]], $this->calls);
    }

    public function testASiteWithoutTheNewsletterSetKeepsTheDirectWay(): void
    {
        $this->submit(['doubleOptIn' => true], self::BREVO_ON);

        self::assertSame([self::DOUBLE_OPT_IN], array_column($this->calls, 'url'));
        self::assertSame([], $this->signUps);
    }

    public function testAFormWithoutDoubleOptInKeepsTheDirectWay(): void
    {
        $this->submit(['doubleOptIn' => false], [...self::BREVO_ON, ...self::NEWSLETTER_SET]);

        self::assertSame([self::CONTACTS], array_column($this->calls, 'url'));
        self::assertSame([], $this->signUps);
    }

    public function testTheSignUpGoesThroughTheServiceAndEndsOnTheNeutralPage(): void
    {
        $response = $this->submit(
            ['doubleOptIn' => true, 'contactAttributes' => ['FIRSTNAME' => 'name', 'TOPICS' => 'topics']],
            [...self::BREVO_ON, ...self::NEWSLETTER_SET],
            ['email' => ' ada@example.org ', 'name' => 'Ada', 'topics' => ['Law', 'Design']],
            element: ['header' => 'Our newsletter', 'privacy_text' => '<p>One mail a month &amp; no more.</p>', 'bodytext' => 'Not part of it'],
        );

        self::assertInstanceOf(ResponseInterface::class, $response);
        self::assertSame(303, $response->getStatusCode());
        self::assertSame('https://lab.example.org/pending', $response->getHeaderLine('location'));
        self::assertTrue($this->context?->isCancelled());
        self::assertSame([], $this->calls, 'The finisher must not call Brevo itself.');

        self::assertCount(1, $this->signUps);
        $request = $this->signUps[0];
        self::assertSame('ada@example.org', $request->email);
        self::assertSame(SignupSource::Form, $request->source);
        self::assertSame('desiderio-newsletter-12', $request->sourceReference);
        self::assertSame(0, $request->languageId);
        self::assertSame("Our newsletter\nOne mail a month & no more.\n[Subscribe]", $request->consentText);
        self::assertSame(['FIRSTNAME' => 'Ada', 'TOPICS' => 'Law, Design'], $request->attributes);
    }

    /**
     * @return iterable<string, array{0: mixed, 1: list<int>}>
     */
    public static function listOptions(): iterable
    {
        yield 'not set: the default of the site, not the list of Desiderio' => [null, []];
        yield 'empty' => ['', []];
        yield 'one' => [9, [9]];
        yield 'several' => ['9, 11', [9, 11]];
    }

    /**
     * @param list<int> $expected
     */
    #[DataProvider('listOptions')]
    public function testTheListOfTheFormReachesTheService(mixed $option, array $expected): void
    {
        $options = ['doubleOptIn' => true];
        if ($option !== null) {
            $options['listIds'] = $option;
        }
        $this->submit($options, [...self::BREVO_ON, ...self::NEWSLETTER_SET]);

        self::assertCount(1, $this->signUps);
        self::assertSame($expected, $this->signUps[0]->listIds);
    }

    public function testTheServiceNeedsNoBrevoSettingsOfDesiderio(): void
    {
        $GLOBALS['TYPO3_CONF_VARS'] = [];
        $response = $this->submit(['doubleOptIn' => true], self::NEWSLETTER_SET);

        self::assertNotNull($response);
        self::assertCount(1, $this->signUps);
    }

    public function testAFormThatSwitchesTheFinisherOffSignsNobodyUp(): void
    {
        self::assertNull($this->submit(['doubleOptIn' => true, 'enabled' => false], self::NEWSLETTER_SET));
        self::assertSame([], $this->signUps);
    }

    public function testTheFormEventIsStillSent(): void
    {
        $settings = [...self::BREVO_ON, ...self::NEWSLETTER_SET];
        $settings['desiderio']['forms']['brevo']['trackEvent'] = true;
        $response = $this->submit(['doubleOptIn' => true], $settings);

        self::assertNotNull($response);
        self::assertSame([self::EVENTS], array_column($this->calls, 'url'));
    }

    public function testATickedBoxIsTheConsent(): void
    {
        $this->submit(
            ['doubleOptIn' => true, 'consentField' => 'consent'],
            self::NEWSLETTER_SET,
            ['email' => 'ada@example.org', 'consent' => '1'],
        );

        self::assertCount(1, $this->signUps);
        self::assertSame('Yes, send me the newsletter.', $this->signUps[0]->consentText);
    }

    public function testAnEmptyBoxSignsNobodyUpAndTheFormGoesOn(): void
    {
        $response = $this->submit(
            ['doubleOptIn' => true, 'consentField' => 'consent'],
            [...self::NEWSLETTER_SET, 'desiderio' => ['forms' => ['brevo' => ['enabled' => true, 'trackEvent' => false]]]],
            ['email' => 'ada@example.org', 'consent' => '0'],
        );

        self::assertNull($response);
        self::assertSame([], $this->signUps);
        self::assertSame([], $this->calls, 'Without consent the address must not reach Brevo on the direct way either.');
        self::assertFalse($this->context?->isCancelled());
    }

    public function testAMissingConsentFieldIsAnErrorAndNotAConsent(): void
    {
        self::assertNull($this->submit(['doubleOptIn' => true, 'consentField' => 'missing'], self::NEWSLETTER_SET));
        self::assertSame([], $this->signUps);
        self::assertTrue($this->context?->isCancelled());
    }

    public function testARefusedAddressShowsTheReason(): void
    {
        $output = '';
        $response = $this->submit(
            ['doubleOptIn' => true],
            self::NEWSLETTER_SET,
            result: new SubscriptionResult(SubscriptionOutcome::InvalidInput, null, ErrorCode::AddressRefused),
            output: $output,
        );

        self::assertNull($response);
        self::assertSame(ErrorCode::AddressRefused->visitorLabel() . ' (translated)', $output);
        self::assertTrue($this->context?->isCancelled());
    }

    /**
     * @param array<string, mixed> $options
     * @param array<string, mixed> $settings
     * @param array<string, mixed> $values
     * @param array<string, string> $element
     */
    private function submit(
        array $options,
        array $settings,
        array $values = ['email' => 'ada@example.org'],
        bool $service = true,
        array $element = [],
        ?SubscriptionResult $result = null,
        ?string & $output = null,
    ): ?ResponseInterface {
        $site = new Site('lab', 1, [
            'base' => 'https://lab.example.org/',
            'languages' => [['languageId' => 0, 'locale' => 'en_US.UTF-8', 'base' => '/', 'title' => 'English']],
        ], SiteSettings::createFromSettingsTree($settings));
        $content = self::createStub(ContentObjectRenderer::class);
        $content->data = $element;
        $request = new Request(
            (new ServerRequest('https://lab.example.org/newsletter', 'POST'))
                ->withAttribute('site', $site)
                ->withAttribute('language', $site->getDefaultLanguage())
                ->withAttribute('currentContentObject', $content)
                ->withAttribute('extbase', new ExtbaseRequestParameters())
        );

        $definition = self::createStub(FormDefinition::class);
        $consent = new GenericFormElement('consent', 'Checkbox');
        $consent->setLabel('Yes, send me the newsletter.');
        $definition->method('getElementByIdentifier')->willReturnCallback(static fn(string $identifier): ?GenericFormElement => $identifier === 'consent' ? $consent : null);
        $runtime = self::createStub(FormRuntime::class);
        $runtime->method('getIdentifier')->willReturn('desiderio-newsletter-12');
        $runtime->method('getRenderingOptions')->willReturn([]);
        $runtime->method('getFormDefinition')->willReturn($definition);
        $runtime->method('getElementValue')->willReturnCallback(static fn(string $identifier): mixed => $values[$identifier] ?? null);

        $state = new FormState();
        foreach ($values as $identifier => $value) {
            $state->setFormValue($identifier, $value);
        }
        $runtime->method('getFormState')->willReturn($state);
        $context = new FinisherContext($runtime, $request);
        $this->context = $context;

        $http = self::createStub(RequestFactory::class);
        $http->method('request')->willReturnCallback(function (string $url, string $method, array $requestOptions): ResponseInterface {
            $this->calls[] = ['url' => $url, 'json' => $requestOptions['json'] ?? null];

            return new Response(null, 201);
        });
        $translations = self::createStub(TranslationService::class);
        $translations->method('translateFinisherOption')->willReturnArgument(3);
        $translations->method('translateFormElementValue')->willReturnCallback(
            static fn(RootRenderableInterface $element): string => $element instanceof GenericFormElement ? $element->getLabel() : 'Subscribe'
        );

        $finisher = new BrevoContactFinisher($http, newsletterSignup: $this->newsletterSignup($translations, $service, $result));
        $finisher->setLogger(new NullLogger());
        $finisher->injectTranslationService($translations);
        $finisher->injectViewFactory($this->errorView());
        $finisher->setFinisherIdentifier('BrevoContact');
        $finisher->setOptions($options);

        try {
            $output = $finisher->execute($context);
        } catch (PropagateResponseException $exception) {
            return $exception->getResponse();
        }

        return null;
    }

    private function newsletterSignup(TranslationService $translations, bool $service, ?SubscriptionResult $result): NewsletterSignup
    {
        $languageService = self::createStub(LanguageService::class);
        $languageService->method('sL')->willReturnCallback(static fn(string $label): string => $label . ' (translated)');
        $languages = self::createStub(LanguageServiceFactory::class);
        $languages->method('createFromSiteLanguage')->willReturn($languageService);
        if (!$service) {
            return new NewsletterSignup($translations, $languages);
        }

        $subscriptions = self::createStub(SubscriptionServiceInterface::class);
        $subscriptions->method('request')->willReturnCallback(function (SubscriptionRequest $request) use ($result): SubscriptionResult {
            $this->signUps[] = $request;

            return $result ?? new SubscriptionResult(SubscriptionOutcome::Accepted, StatusPage::Pending);
        });
        $pages = self::createStub(StatusPageResolver::class);
        $pages->method('uri')->willReturnCallback(static fn(Site $site, int $languageId, StatusPage $page): Uri => new Uri('https://lab.example.org/' . $page->value));

        return new NewsletterSignup($translations, $languages, $subscriptions, $pages);
    }

    private function errorView(): ViewFactoryInterface
    {
        $message = '';
        $view = self::createStub(ViewInterface::class);
        $view->method('assign')->willReturnCallback(static function (string $key, mixed $value) use (&$message, $view): ViewInterface {
            $message = is_string($value) ? $value : '';

            return $view;
        });
        $view->method('render')->willReturnCallback(static function () use (&$message): string {
            return $message;
        });
        $factory = self::createStub(ViewFactoryInterface::class);
        $factory->method('create')->willReturn($view);

        return $factory;
    }
}
