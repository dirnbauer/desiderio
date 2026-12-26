<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Frontend\Page\PageInformation;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;
use TYPO3Fluid\Fluid\Core\ViewHelper\ViewHelperResolver;
use TYPO3Fluid\Fluid\View\TemplatePaths;
use TYPO3Fluid\Fluid\View\TemplateView;
use Webconsulting\Desiderio\EventListener\PreparePowermailMailView;

final class PowermailMailTemplateTest extends TestCase
{
    public function testMailTemplatesAndPartialsExistWithFluidArguments(): void
    {
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/';
        $files = [
            'Layouts/Mail.html',
            'Layouts/PowermailAll.html',
            'Templates/Mail/SenderMail.html',
            'Templates/Mail/ReceiverMail.html',
            'Templates/Mail/OptinMail.html',
            'Templates/Mail/DisclaimedNotificationMail.html',
            'Templates/Form/PowermailAll.html',
            'Partials/PowermailAll/Mail.html',
            'Partials/Mail/DisclaimerLink.html',
            'Partials/Misc/MarketingInformation.html',
        ];

        foreach ($files as $file) {
            self::assertFileExists($root . $file);
            $source = (string)file_get_contents($root . $file);
            self::assertStringContainsString('<f:argument', $source, $file . ' must declare typed Fluid arguments');
        }

        self::assertFileExists(__DIR__ . '/../../Resources/Public/Images/webconsulting-mail-logo.png');

        $layout = (string)file_get_contents($root . 'Layouts/Mail.html');
        self::assertStringContainsString('<!--[if mso]>', $layout);
        self::assertStringContainsString('max-width:620px', $layout);
        self::assertStringContainsString('border-top:5px solid', $layout);
        self::assertStringContainsString('color-scheme', $layout);

        $entryRow = (string)file_get_contents($root . 'Partials/PowermailAll/Mail.html');
        self::assertStringContainsString('vh:string.escapeLabels', $entryRow);
        self::assertStringContainsString('vh:misc.manipulateValueWithTypoScript', $entryRow);
        self::assertStringContainsString('border-top:1px solid', $entryRow);
        self::assertStringContainsString('mailto:{answer.value}', $entryRow);
    }

    public function testRteBodyAnalysisNeverDuplicatesEntriesAndIncludesThemInSenderMails(): void
    {
        self::assertSame(
            ['hasRteIntro' => false, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => true],
            PreparePowermailMailView::analyzeRteBody('{powermail_all}', 'receiver'),
        );
        self::assertSame(
            ['hasRteIntro' => false, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => true],
            PreparePowermailMailView::analyzeRteBody("<p>&nbsp;</p>\n<p>{powermail_all}</p>", 'receiver'),
        );
        self::assertSame(
            ['hasRteIntro' => false, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => true],
            PreparePowermailMailView::analyzeRteBody('', 'sender'),
        );
        self::assertSame(
            ['hasRteIntro' => true, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => true],
            PreparePowermailMailView::analyzeRteBody('<p>Danke, wir haben Ihre Anfrage erhalten.</p>', 'sender', true),
        );
        self::assertSame(
            ['hasRteIntro' => true, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => false],
            PreparePowermailMailView::analyzeRteBody('<p>Danke, wir haben Ihre Anfrage erhalten.</p>', 'sender', false),
        );
        self::assertSame(
            ['hasRteIntro' => true, 'hasEmbeddedPowermailAll' => true, 'showEntriesSection' => false],
            PreparePowermailMailView::analyzeRteBody('<p>Vielen Dank:</p><p>{powermail_all}</p>', 'sender', true),
        );
        self::assertSame(
            ['hasRteIntro' => true, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => false],
            PreparePowermailMailView::analyzeRteBody('<p>Kontakt: {firstname} {email}</p>', 'receiver'),
        );
        self::assertSame(
            ['hasRteIntro' => true, 'hasEmbeddedPowermailAll' => false, 'showEntriesSection' => true],
            PreparePowermailMailView::analyzeRteBody('<p>Neue Anfrage eingegangen.</p>', 'receiver'),
        );
    }

    public function testBuildMetaUsesWebconsultingPaletteAndStripsPowermailQueryParameters(): void
    {
        $site = new Site('desiderio', 505, [
            'base' => 'https://typo3-lab.webconsulting.at/',
            'websiteTitle' => 'Desiderio',
            'languages' => [
                [
                    'languageId' => 0,
                    'title' => 'German',
                    'base' => '/de/',
                    'locale' => 'de_AT.UTF-8',
                    'iso-639-1' => 'de',
                ],
            ],
        ]);
        $pageInfo = new PageInformation();
        $pageInfo->setPageRecord(['uid' => 712, 'title' => 'Kontakt']);
        $request = (new ServerRequest(
            new Uri('https://typo3-lab.webconsulting.at/de/kontakt/create/?tx_powermail_pi1%5Baction%5D=create&cHash=abc123&topic=update'),
        ))
            ->withAttribute('site', $site)
            ->withAttribute('language', $site->getDefaultLanguage())
            ->withAttribute('frontend.page.information', $pageInfo);

        $meta = PreparePowermailMailView::buildMeta(
            email: [
                'subject' => 'Vielen Dank für Ihre Anfrage',
                'rteBody' => 'Danke, wir haben Ihre Anfrage erhalten.',
            ],
            type: 'sender',
            settings: [],
            formTitle: 'Kontaktformular',
            request: $request,
            resourceUrlResolver: static fn(string $asset): string => '/_assets/desiderio/Images/webconsulting-mail-logo.png',
        );

        self::assertSame('de', $meta['lang']);
        self::assertSame('sender', $meta['type']);
        self::assertSame('Kontaktformular', $meta['formTitle']);
        self::assertSame('Vielen Dank für Ihre Anfrage', $meta['title']);
        self::assertSame('webconsulting', $meta['brandName']);
        self::assertSame('https://typo3-lab.webconsulting.at/_assets/desiderio/Images/webconsulting-mail-logo.png', $meta['logoUrl']);
        self::assertSame('https://typo3-lab.webconsulting.at/de/kontakt?topic=update', $meta['sourcePageUrl']);
        self::assertSame('Kontakt', $meta['sourcePageTitle']);
        self::assertTrue($meta['hasRteIntro']);
        self::assertTrue($meta['showEntriesSection']);
        self::assertSame('#103846', $meta['palette']['headerBg']);
        self::assertSame('#66c4e1', $meta['palette']['headerAccent']);
        self::assertSame('#f0f7fa', $meta['palette']['canvas']);
        self::assertSame('#15637b', $meta['palette']['sectionHeading']);
        self::assertStringNotContainsString("'", $meta['font']);
    }

    public function testBuildMetaSwitchesToWordmarkForCustomBrandAndRejectsUnsafePaletteValues(): void
    {
        $site = new Site('northwind', 1, [
            'base' => 'https://northwind.example/',
            'websiteTitle' => 'Northwind',
            'settings' => [
                'desiderio' => [
                    'brand' => ['wordmark' => 'Northwind GmbH'],
                ],
            ],
            'languages' => [
                [
                    'languageId' => 0,
                    'title' => 'English',
                    'base' => '/',
                    'locale' => 'en_US.UTF-8',
                    'iso-639-1' => 'en',
                ],
            ],
        ]);
        $request = (new ServerRequest(new Uri('https://northwind.example/contact')))
            ->withAttribute('site', $site)
            ->withAttribute('language', $site->getDefaultLanguage());

        $meta = PreparePowermailMailView::buildMeta(
            email: ['subject' => 'Contact inquiry', 'rteBody' => '{powermail_all}'],
            type: 'receiver',
            settings: [
                'desiderio' => [
                    'mail' => [
                        'footerLines' => "Musterstraße 1\n1010 Wien",
                        'palette' => [
                            'headerBg' => '#1e293b',
                            'headerAccent' => 'red;background:url(javascript:alert(1))',
                        ],
                    ],
                ],
            ],
            formTitle: 'Contact',
            request: $request,
        );

        self::assertSame('Northwind GmbH', $meta['brandName']);
        self::assertSame('', $meta['logoUrl']);
        self::assertSame(['Musterstraße 1', '1010 Wien'], $meta['footerLines']);
        self::assertSame('#1e293b', $meta['palette']['headerBg']);
        self::assertSame('#66c4e1', $meta['palette']['headerAccent'], 'Invalid non-hex color overrides must be ignored');
        self::assertFalse($meta['hasRteIntro']);
        self::assertTrue($meta['showEntriesSection']);
    }

    public function testPowermailMailTemplatesRenderBrandedHtmlAndEscapeEnteredData(): void
    {
        $root = __DIR__ . '/../../Resources/Private/Extensions/Powermail/';
        $answers = [
            $this->makeAnswer('Unternehmen', 'Muster <GmbH> & Co', 'input'),
            $this->makeAnswer('E-Mail', 'max@example.org', 'input', senderEmail: true),
            $this->makeAnswer('Themen', ['TYPO3-Update', 'Schulung'], 'check'),
            $this->makeAnswer('Nachricht', "Erste Zeile\nZweite Zeile", 'textarea'),
        ];
        $mail = new class ($answers) {
            /** @param list<object> $answers */
            public function __construct(private readonly array $answers) {}

            /** @return list<object> */
            public function getAnswers(): array
            {
                return $this->answers;
            }

            public function getForm(): object
            {
                return new class {
                    public function getTitle(): string
                    {
                        return 'Unverbindliche Anfrage';
                    }
                };
            }

            public function getUid(): int
            {
                return 0;
            }
        };

        $allView = $this->createStandaloneView($root);
        $allView->getRenderingContext()->getTemplatePaths()->setTemplatePathAndFilename($root . 'Templates/Form/PowermailAll.html');
        $allView->assignMultiple([
            'mail' => $mail,
            'section' => 'mail',
            'type' => 'sender',
            'settings' => ['misc' => ['showOnlyFilledValues' => true]],
        ]);
        $entriesHtml = trim((string)$allView->render());

        self::assertStringContainsString('<table role="presentation" class="powermail_all"', $entriesHtml);
        self::assertStringContainsString('Muster &lt;GmbH&gt; &amp; Co', $entriesHtml);
        self::assertStringContainsString('href="mailto:max@example.org"', $entriesHtml);
        self::assertStringContainsString('TYPO3-Update, Schulung', $entriesHtml);
        self::assertStringContainsString('Erste Zeile<br />', $entriesHtml);
        self::assertStringNotContainsString('&#039;', $entriesHtml);

        $meta = PreparePowermailMailView::buildMeta(
            email: [
                'subject' => 'Vielen Dank für Ihre Anfrage',
                'rteBody' => 'Danke, wir haben Ihre Anfrage erhalten.',
            ],
            type: 'sender',
            settings: [],
            formTitle: 'Unverbindliche Anfrage',
            resourceUrlResolver: static fn(): string => 'https://www.webconsulting.at/newsletter/2026-12/webconsulting.png',
        );

        $mailView = $this->createStandaloneView($root);
        $mailView->getRenderingContext()->getTemplatePaths()->setTemplatePathAndFilename($root . 'Templates/Mail/SenderMail.html');
        $mailView->assignMultiple([
            'mail' => $mail,
            'email' => ['subject' => 'Vielen Dank für Ihre Anfrage'],
            'settings' => ['sender' => ['addDisclaimerLink' => false]],
            'powermail_rte' => 'Danke, wir haben Ihre Anfrage erhalten.',
            'powermail_all' => $entriesHtml,
            'mailMeta' => $meta,
        ]);
        $rendered = (string)$mailView->render();

        self::assertStringContainsString('<!doctype html>', $rendered);
        self::assertStringContainsString('bgcolor="#103846"', $rendered);
        self::assertStringContainsString('border-top:5px solid #66c4e1', $rendered);
        self::assertStringContainsString('bgcolor="#f0f7fa"', $rendered);
        self::assertStringContainsString('webconsulting.png', $rendered);
        self::assertStringContainsString('Unverbindliche Anfrage', $rendered);
        self::assertStringContainsString('Vielen Dank für Ihre Anfrage', $rendered);
        self::assertStringContainsString('Danke, wir haben Ihre Anfrage erhalten.', $rendered);
        self::assertStringContainsString('Muster &lt;GmbH&gt; &amp; Co', $rendered);
        self::assertStringContainsString('TYPO3-Update, Schulung', $rendered);
        self::assertStringContainsString('@media only screen and (max-width: 560px)', $rendered);
        self::assertStringNotContainsString('&#039;', $rendered);
    }

    /**
     * @param string|list<string> $value
     */
    private function makeAnswer(string $title, string|array $value, string $type, bool $senderEmail = false): object
    {
        $field = new class ($title, $type, $senderEmail) {
            public function __construct(
                private readonly string $title,
                private readonly string $type,
                private readonly bool $senderEmail,
            ) {}

            public function getTitle(): string
            {
                return $this->title;
            }

            public function getType(): string
            {
                return $this->type;
            }

            public function isSenderEmail(): bool
            {
                return $this->senderEmail;
            }
        };

        return new class ($field, $value) {
            /** @param string|list<string> $value */
            public function __construct(
                private readonly object $field,
                private readonly string|array $value,
            ) {}

            public function getField(): object
            {
                return $this->field;
            }

            /** @return string|list<string> */
            public function getValue(): string|array
            {
                return $this->value;
            }
        };
    }

    /**
     * Minimal Fluid TemplateView with stubbed Powermail and TYPO3 ViewHelpers so
     * the mail templates can be rendered in unit tests without a TYPO3 bootstrap.
     */
    private function createStandaloneView(string $root): TemplateView
    {
        $view = new TemplateView();
        $paths = new TemplatePaths();
        $paths->setTemplateRootPaths([$root . 'Templates/']);
        $paths->setPartialRootPaths([$root . 'Partials/']);
        $paths->setLayoutRootPaths([$root . 'Layouts/']);
        $view->getRenderingContext()->setTemplatePaths($paths);

        $resolver = $view->getRenderingContext()->getViewHelperResolver();
        $resolver->addNamespace('vh', ['In2code\\Powermail\\ViewHelpers']);

        $stubNamespace = new class extends ViewHelperResolver {
            /** @var array<string, class-string<AbstractViewHelper>> */
            private array $stubs;

            public function __construct()
            {
                $this->stubs = [
                    'f:translate' => PowermailMailStubTranslateViewHelper::class,
                    'f:format.html' => PowermailMailStubPassthroughViewHelper::class,
                    'f:format.nl2br' => PowermailMailStubNl2brViewHelper::class,
                    'f:format.trim' => PowermailMailStubTrimViewHelper::class,
                    'vh:misc.variables' => PowermailMailStubPassthroughViewHelper::class,
                    'vh:misc.manipulateValueWithTypoScript' => PowermailMailStubPassthroughViewHelper::class,
                    'vh:string.escapeLabels' => PowermailMailStubPassthroughViewHelper::class,
                    'vh:condition.isArray' => PowermailMailStubIsArrayViewHelper::class,
                    'vh:condition.isNotEmpty' => PowermailMailStubIsNotEmptyViewHelper::class,
                    'vh:condition.isNotExcludedFromPowermailAll' => PowermailMailStubAlwaysTrueViewHelper::class,
                ];
            }

            public function resolveViewHelperClassName(string $namespaceIdentifier, string $methodIdentifier): string
            {
                $key = $namespaceIdentifier . ':' . $methodIdentifier;
                if (isset($this->stubs[$key])) {
                    return $this->stubs[$key];
                }

                return parent::resolveViewHelperClassName($namespaceIdentifier, $methodIdentifier);
            }
        };
        $stubNamespace->addNamespace('vh', ['In2code\\Powermail\\ViewHelpers']);
        $view->getRenderingContext()->setViewHelperResolver($stubNamespace);

        return $view;
    }
}

/** @internal */
final class PowermailMailStubTranslateViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('key', 'string', '', false, '');
        $this->registerArgument('extensionName', 'string', '', false, '');
        $this->registerArgument('arguments', 'array', '', false, []);
        $this->registerArgument('default', 'string', '', false, '');
    }

    public function render(): string
    {
        $key = (string)$this->arguments['key'];
        if (str_contains($key, ':')) {
            $parts = explode(':', $key);
            return (string)end($parts);
        }

        return $key !== '' ? $key : (string)$this->arguments['default'];
    }
}

/** @internal */
final class PowermailMailStubPassthroughViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('mail', 'mixed', '', false);
        $this->registerArgument('type', 'string', '', false);
        $this->registerArgument('function', 'string', '', false);
        $this->registerArgument('parseFuncTSPath', 'string', '', false);
        $this->registerArgument('answer', 'mixed', '', false);
    }

    public function render(): string
    {
        return (string)$this->renderChildren();
    }
}

/** @internal */
final class PowermailMailStubNl2brViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function render(): string
    {
        return nl2br((string)$this->renderChildren());
    }
}

/** @internal */
final class PowermailMailStubTrimViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function render(): string
    {
        return trim((string)$this->renderChildren());
    }
}

/** @internal */
final class PowermailMailStubIsArrayViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('val', 'mixed', '', false);
    }

    public function render(): bool
    {
        return is_array($this->arguments['val']);
    }
}

/** @internal */
final class PowermailMailStubIsNotEmptyViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('val', 'mixed', '', false);
    }

    public function render(): bool
    {
        $val = $this->arguments['val'];
        return is_array($val) ? $val !== [] : trim((string)$val) !== '';
    }
}

/** @internal */
final class PowermailMailStubAlwaysTrueViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('answer', 'mixed', '', false);
        $this->registerArgument('type', 'string', '', false);
        $this->registerArgument('settings', 'array', '', false);
    }

    public function render(): bool
    {
        return true;
    }
}
