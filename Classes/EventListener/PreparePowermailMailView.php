<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use In2code\Powermail\Events\SendMailServiceCreateEmailBodyEvent;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\SystemResource\Publishing\SystemResourcePublisherInterface;
use TYPO3\CMS\Core\SystemResource\Publishing\UriGenerationOptions;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;
use TYPO3\CMS\Frontend\Page\PageInformation;

/**
 * Enriches Powermail's email Fluid view with layout metadata (palette, logo,
 * language, source page, and whether the entered form values should render in
 * their own section) so the branded Powermail mail templates work out of the
 * box for sender, receiver, double opt-in and disclaimer notifications.
 */
final readonly class PreparePowermailMailView
{
    public const string DEFAULT_FONT = 'Hanken Grotesk, Helvetica Neue, Arial, sans-serif';
    public const string DEFAULT_LOGO_RESOURCE = 'EXT:desiderio/Resources/Public/Images/webconsulting-mail-logo.png';
    public const int DEFAULT_LOGO_WIDTH = 222;
    public const int DEFAULT_LOGO_HEIGHT = 30;

    /**
     * Branded slate-teal palette matching the webconsulting transactional mail
     * layout. Sites may override individual hex values under
     * plugin.tx_powermail.settings.setup.desiderio.mail.palette.*.
     *
     * @var array<string, string>
     */
    public const array DEFAULT_PALETTE = [
        'canvas' => '#f0f7fa',
        'surface' => '#ffffff',
        'highlight' => '#e8f4f8',
        'border' => '#c9dde4',
        'headerBg' => '#103846',
        'headerAccent' => '#66c4e1',
        'headerKicker' => '#c5e8f2',
        'headerText' => '#ffffff',
        'sectionHeading' => '#15637b',
        'bodyText' => '#2d4149',
        'labelText' => '#48616a',
        'valueText' => '#103846',
        'link' => '#116780',
        'buttonBg' => '#155d73',
        'buttonText' => '#ffffff',
        'footerBg' => '#103846',
        'footerText' => '#daeaf0',
        'footerLink' => '#a4def2',
        'noticeBg' => '#fef3c7',
        'noticeText' => '#78350f',
    ];

    public function __construct(
        private SystemResourceFactory $systemResourceFactory,
        private SystemResourcePublisherInterface $resourcePublisher,
    ) {}

    #[AsEventListener('desiderio/prepare-powermail-mail-view')]
    public function __invoke(SendMailServiceCreateEmailBodyEvent $event): void
    {
        $service = $event->getSendMailService();
        $request = $event->getRequest();
        if (!$request instanceof ServerRequestInterface) {
            $globalRequest = $GLOBALS['TYPO3_REQUEST'] ?? null;
            $request = $globalRequest instanceof ServerRequestInterface ? $globalRequest : null;
        }

        $mail = $service->getMail();
        $formTitle = self::extractFormTitle($mail);
        $meta = self::buildMeta(
            email: $event->getEmail(),
            type: $service->getType(),
            settings: $service->getSettings(),
            formTitle: $formTitle,
            request: $request,
            resourceUrlResolver: fn(string $asset): string => $this->publishPublicResource($asset, $request),
        );

        $event->getStandaloneView()->assign('mailMeta', $meta);
    }

    /**
     * @param array<string, mixed> $email
     * @param array<string, mixed> $settings
     * @return array{
     *     lang: string,
     *     type: string,
     *     subject: string,
     *     formTitle: string,
     *     title: string,
     *     brandName: string,
     *     siteName: string,
     *     logoUrl: string,
     *     logoWidth: int,
     *     logoHeight: int,
     *     siteUrl: string,
     *     siteHost: string,
     *     sourcePageTitle: string,
     *     sourcePageUrl: string,
     *     footerName: string,
     *     footerLines: list<string>,
     *     year: string,
     *     hasRteIntro: bool,
     *     hasEmbeddedPowermailAll: bool,
     *     showEntriesSection: bool,
     *     font: string,
     *     palette: array<string, string>,
     * }
     */
    public static function buildMeta(
        array $email,
        string $type,
        array $settings,
        string $formTitle = '',
        ?ServerRequestInterface $request = null,
        ?callable $resourceUrlResolver = null,
    ): array {
        $mailConfig = self::extractMailConfig($settings);
        $site = $request?->getAttribute('site');
        $site = $site instanceof Site ? $site : null;
        $language = $request?->getAttribute('language');
        $language = $language instanceof SiteLanguage ? $language : null;

        $lang = $language !== null ? trim($language->getLocale()->getLanguageCode()) : '';
        if ($lang === '') {
            $lang = 'en';
        }

        $normalizedType = in_array($type, ['receiver', 'sender', 'optin', 'disclaimer'], true) ? $type : 'receiver';
        $subject = self::stringValue($email['subject'] ?? '');
        $trimmedFormTitle = trim($formTitle);
        $title = $subject !== '' ? $subject : $trimmedFormTitle;

        $configuredBrand = self::stringValue($mailConfig['brandName'] ?? '');
        $siteWordmark = $site !== null ? self::siteSettingString($site, 'desiderio.brand.wordmark') : '';
        $websiteTitle = $site !== null ? self::siteWebsiteTitle($site) : '';
        $siteName = $websiteTitle !== '' ? $websiteTitle : ($siteWordmark !== '' ? $siteWordmark : 'webconsulting');

        $siteUrl = self::resolveSiteUrl($site, $request);
        $siteOrigin = self::extractOrigin($siteUrl);
        $siteHost = self::extractHost($siteUrl);

        $configuredLogo = self::stringValue($mailConfig['logoUrl'] ?? '');
        $customNonWebconsultingBrand = self::isCustomBrand($configuredBrand) || self::isCustomBrand($siteWordmark);
        $logoUrl = '';
        if (strtolower($configuredLogo) !== 'none') {
            if ($configuredLogo !== '') {
                $logoUrl = self::resolveAssetUrl($configuredLogo, $siteOrigin, $resourceUrlResolver);
            } elseif (!$customNonWebconsultingBrand) {
                $logoUrl = self::resolveAssetUrl(self::DEFAULT_LOGO_RESOURCE, $siteOrigin, $resourceUrlResolver);
            }
        }

        $brandName = match (true) {
            $configuredBrand !== '' => $configuredBrand,
            $siteWordmark !== '' => $siteWordmark,
            $logoUrl !== '' && !$customNonWebconsultingBrand => 'webconsulting',
            default => $siteName,
        };

        $logoWidth = self::positiveInt($mailConfig['logoWidth'] ?? null, self::DEFAULT_LOGO_WIDTH);
        $logoHeight = self::positiveInt($mailConfig['logoHeight'] ?? null, self::DEFAULT_LOGO_HEIGHT);

        $configuredFooterName = self::stringValue($mailConfig['footerName'] ?? '');
        $footerName = $configuredFooterName !== '' ? $configuredFooterName : $brandName;
        $footerLines = self::splitLines(self::stringValue($mailConfig['footerLines'] ?? ''));

        $rteBody = self::stringValue($email['rteBody'] ?? '');
        $bodyAnalysis = self::analyzeRteBody(
            rteBody: $rteBody,
            type: $normalizedType,
            includeEntriesInSenderMail: self::boolValue($mailConfig['includeEntriesInSenderMail'] ?? true, true),
        );

        $paletteOverrides = is_array($mailConfig['palette'] ?? null) ? $mailConfig['palette'] : [];
        $palette = self::mergePalette($paletteOverrides);
        $font = str_replace(['"', "'"], '', self::stringValue($mailConfig['font'] ?? ''));
        if ($font === '') {
            $font = self::DEFAULT_FONT;
        }

        return [
            'lang' => $lang,
            'type' => $normalizedType,
            'subject' => $subject,
            'formTitle' => $trimmedFormTitle,
            'title' => $title,
            'brandName' => $brandName,
            'siteName' => $siteName,
            'logoUrl' => $logoUrl,
            'logoWidth' => $logoWidth,
            'logoHeight' => $logoHeight,
            'siteUrl' => $siteUrl,
            'siteHost' => $siteHost,
            'sourcePageTitle' => self::extractSourcePageTitle($request),
            'sourcePageUrl' => self::extractSourcePageUrl($site, $language, $request),
            'footerName' => $footerName,
            'footerLines' => $footerLines,
            'year' => date('Y'),
            'hasRteIntro' => $bodyAnalysis['hasRteIntro'],
            'hasEmbeddedPowermailAll' => $bodyAnalysis['hasEmbeddedPowermailAll'],
            'showEntriesSection' => $bodyAnalysis['showEntriesSection'],
            'font' => $font,
            'palette' => $palette,
        ];
    }

    /**
     * Determines whether the editor's RTE body carries prose beyond a bare
     * {powermail_all} marker and whether the template should render a dedicated
     * "submitted entries" section below it without ever duplicating entries.
     *
     * @return array{hasRteIntro: bool, hasEmbeddedPowermailAll: bool, showEntriesSection: bool}
     */
    public static function analyzeRteBody(string $rteBody, string $type, bool $includeEntriesInSenderMail = true): array
    {
        $containsPowermailAll = str_contains($rteBody, '{powermail_all}');
        $plainAll = trim(html_entity_decode(strip_tags($rteBody), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $plainWithoutMarker = trim(html_entity_decode(
            strip_tags(str_replace('{powermail_all}', '', $rteBody)),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8',
        ));
        // Normalize non-breaking spaces emitted by CKEditor for empty paragraphs.
        $plainAll = trim(str_replace("\u{00A0}", ' ', $plainAll));
        $plainWithoutMarker = trim(str_replace("\u{00A0}", ' ', $plainWithoutMarker));

        $isEmptyRte = $plainAll === '';
        $isOnlyPowermailAll = $containsPowermailAll && $plainWithoutMarker === '';
        $hasRteIntro = !$isEmptyRte && !$isOnlyPowermailAll;
        $hasEmbeddedPowermailAll = $hasRteIntro && $containsPowermailAll;

        $showEntriesSection = match (true) {
            $hasEmbeddedPowermailAll => false,
            $isEmptyRte || $isOnlyPowermailAll => true,
            $type === 'sender' => $includeEntriesInSenderMail,
            $type === 'receiver' => preg_match('/\{[a-zA-Z0-9_.]+\}/', $rteBody) !== 1,
            default => true,
        };

        return [
            'hasRteIntro' => $hasRteIntro,
            'hasEmbeddedPowermailAll' => $hasEmbeddedPowermailAll,
            'showEntriesSection' => $showEntriesSection,
        ];
    }

    private static function extractFormTitle(object $mail): string
    {
        if (!method_exists($mail, 'getForm')) {
            return '';
        }
        $form = $mail->getForm();
        if (!is_object($form)) {
            return '';
        }
        if (method_exists($form, '_loadRealInstance')) {
            $form = $form->_loadRealInstance();
        }
        if (!is_object($form) || !method_exists($form, 'getTitle')) {
            return '';
        }
        $title = $form->getTitle();

        return is_string($title) ? trim($title) : '';
    }

    /**
     * @param array<string, mixed> $settings
     * @return array<string, mixed>
     */
    private static function extractMailConfig(array $settings): array
    {
        $desiderio = $settings['desiderio'] ?? null;
        if (!is_array($desiderio)) {
            return [];
        }
        $mail = $desiderio['mail'] ?? null;

        return is_array($mail) ? $mail : [];
    }

    private static function siteSettingString(Site $site, string $identifier): string
    {
        if ($site->getSettings()->isEmpty()) {
            return '';
        }
        $value = $site->getSettings()->get($identifier, '');

        return is_string($value) ? trim($value) : '';
    }

    private static function siteWebsiteTitle(Site $site): string
    {
        $configuration = $site->getConfiguration();
        $title = $configuration['websiteTitle'] ?? '';

        return is_string($title) ? trim($title) : '';
    }

    private static function resolveSiteUrl(?Site $site, ?ServerRequestInterface $request): string
    {
        if ($site !== null) {
            $base = trim((string)$site->getBase());
            if ($base !== '' && str_starts_with($base, 'http')) {
                return rtrim($base, '/');
            }
        }
        if ($request !== null) {
            $uri = $request->getUri();
            $scheme = $uri->getScheme();
            $host = $uri->getHost();
            if ($scheme !== '' && $host !== '') {
                $port = $uri->getPort();
                $origin = $scheme . '://' . $host . ($port !== null ? ':' . $port : '');
                return rtrim($origin, '/');
            }
        }

        return '';
    }

    private static function extractOrigin(string $url): string
    {
        if ($url === '') {
            return '';
        }
        $parts = parse_url($url);
        if (!is_array($parts) || !isset($parts['scheme'], $parts['host'])) {
            return '';
        }
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';

        return $parts['scheme'] . '://' . $parts['host'] . $port;
    }

    private static function extractHost(string $url): string
    {
        if ($url === '') {
            return '';
        }
        $host = parse_url($url, PHP_URL_HOST);

        return is_string($host) ? $host : '';
    }

    private function publishPublicResource(string $resourceIdentifier, ?ServerRequestInterface $request): string
    {
        try {
            return (string)$this->resourcePublisher->generateUri(
                $this->systemResourceFactory->createPublicResource($resourceIdentifier),
                $request,
                new UriGenerationOptions(absoluteUri: true, cacheBusting: false),
            );
        } catch (\Throwable) {
            return '';
        }
    }

    private static function resolveAssetUrl(string $asset, string $origin, ?callable $resolver = null): string
    {
        if (
            str_starts_with($asset, 'https://')
            || str_starts_with($asset, 'http://')
            || str_starts_with($asset, 'data:')
            || str_starts_with($asset, 'cid:')
        ) {
            return $asset;
        }

        $webPath = $asset;
        if (str_starts_with($asset, 'EXT:')) {
            if ($resolver !== null) {
                $resolved = $resolver($asset);
                $webPath = is_string($resolved) ? $resolved : '';
            } else {
                $webPath = '';
            }
        }
        if ($webPath === '') {
            return '';
        }
        if (str_starts_with($webPath, 'https://') || str_starts_with($webPath, 'http://')) {
            return $webPath;
        }
        if ($origin === '') {
            return '';
        }

        return rtrim($origin, '/') . '/' . ltrim($webPath, '/');
    }

    private static function extractSourcePageTitle(?ServerRequestInterface $request): string
    {
        if ($request === null) {
            return '';
        }
        $pageInformation = $request->getAttribute('frontend.page.information');
        if (!$pageInformation instanceof PageInformation) {
            return '';
        }
        $record = $pageInformation->getPageRecord();
        $title = $record['title'] ?? $record['nav_title'] ?? '';

        return is_string($title) ? trim($title) : '';
    }

    private static function extractSourcePageUrl(?Site $site, ?SiteLanguage $language, ?ServerRequestInterface $request): string
    {
        if ($request === null) {
            return '';
        }
        $pageInformation = $request->getAttribute('frontend.page.information');
        if ($site !== null && $pageInformation instanceof PageInformation) {
            $pageRecord = $pageInformation->getPageRecord();
            $pageUid = is_numeric($pageRecord['uid'] ?? null) ? (int)$pageRecord['uid'] : 0;
            if ($pageUid > 0) {
                try {
                    $params = $language !== null ? ['_language' => $language] : [];
                    $generated = trim((string)$site->getRouter()->generateUri($pageUid, $params));
                    if ($generated !== '' && str_starts_with($generated, 'http')) {
                        return $generated;
                    }
                } catch (\Throwable) {
                    // Fall back to cleaning the request URI below.
                }
            }
        }
        $uri = $request->getUri();
        if ($uri->getScheme() === '' || $uri->getHost() === '') {
            return '';
        }
        $path = (string)preg_replace('#/(?:create|confirmation|optin-confirm)/?$#', '', $uri->getPath());
        parse_str($uri->getQuery(), $query);
        unset($query['tx_powermail_pi1'], $query['cHash'], $query['no_cache']);

        return (string)$uri->withPath($path)->withQuery(http_build_query($query));
    }

    private static function isCustomBrand(string $name): bool
    {
        return $name !== '' && !in_array(strtolower($name), ['webconsulting', 'desiderio'], true);
    }

    /**
     * @param array<mixed> $overrides
     * @return array<string, string>
     */
    private static function mergePalette(array $overrides): array
    {
        $palette = self::DEFAULT_PALETTE;
        foreach ($palette as $key => $default) {
            $candidate = $overrides[$key] ?? null;
            if (is_string($candidate) && preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($candidate)) === 1) {
                $palette[$key] = trim($candidate);
            }
        }

        return $palette;
    }

    /**
     * @return list<string>
     */
    private static function splitLines(string $value): array
    {
        if ($value === '') {
            return [];
        }
        $lines = preg_split('/\r\n?|\n/', $value);
        if (!is_array($lines)) {
            return [];
        }

        return array_values(array_filter(
            array_map(static fn(string $line): string => trim($line), $lines),
            static fn(string $line): bool => $line !== '',
        ));
    }

    private static function stringValue(mixed $value): string
    {
        return is_string($value) || is_int($value) || is_float($value) ? trim((string)$value) : '';
    }

    private static function positiveInt(mixed $value, int $default): int
    {
        if (is_int($value) || (is_string($value) && ctype_digit(trim($value)))) {
            $int = (int)$value;
            if ($int > 0) {
                return $int;
            }
        }

        return $default;
    }

    private static function boolValue(mixed $value, bool $default): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value)) {
            return $value !== 0;
        }
        if (is_string($value)) {
            $normalized = strtolower(trim($value));
            if (in_array($normalized, ['1', 'true', 'yes', 'on'], true)) {
                return true;
            }
            if (in_array($normalized, ['0', 'false', 'no', 'off'], true)) {
                return false;
            }
        }

        return $default;
    }
}
