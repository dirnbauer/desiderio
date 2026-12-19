<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use In2code\Femanager\Event\BeforeMailSendEvent;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Mail\FluidEmail;
use TYPO3\CMS\Core\Routing\PageArguments;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

/**
 * femanager builds the links of the registration mail for the default
 * language of the site. The member registered on a translated page, so the
 * link has to lead to the form in that language.
 */
final readonly class MemberMailLanguage
{
    /** The links a member gets. The mails to an administrator keep theirs. */
    private const array LINKS = ['confirmByUserUrl', 'refuseByUserUrl'];

    #[AsEventListener('desiderio/member-mail-language')]
    public function __invoke(BeforeMailSendEvent $event): void
    {
        $email = $event->getEmail();
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if (!$email instanceof FluidEmail || !$request instanceof ServerRequestInterface) {
            return;
        }
        $site = $request->getAttribute('site');
        $language = $request->getAttribute('language');
        $page = $request->getAttribute('routing');
        if (!$site instanceof Site || !$language instanceof SiteLanguage || !$page instanceof PageArguments || $language->getLanguageId() === 0) {
            return;
        }
        $variables = $event->getVariables();
        foreach (self::LINKS as $name) {
            $link = $variables[$name] ?? null;
            $arguments = is_string($link) ? self::pluginArguments($link) : [];
            if ($arguments !== []) {
                $email->assign($name, (string)$site->getRouter()->generateUri(
                    $page->getPageId(),
                    [...$arguments, '_language' => $language],
                ));
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function pluginArguments(string $link): array
    {
        parse_str((new Uri($link))->getQuery(), $arguments);

        return array_filter(
            $arguments,
            static fn(int|string $key): bool => is_string($key) && str_starts_with($key, 'tx_femanager_'),
            ARRAY_FILTER_USE_KEY,
        );
    }
}
