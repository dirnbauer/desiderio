<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Http\HtmlResponse;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;
use TYPO3\CMS\Frontend\Authentication\FrontendUserAuthentication;

/**
 * Check the deliberate confirmation before femanager calls deleteAction()
 * or notifies subscribers. Its own identity and token checks still apply.
 */
final readonly class ConfirmMemberDeletion
{
    public function __construct(private ConfigurationManagerInterface $configuration) {}

    #[AsEventListener('desiderio/confirm-member-deletion')]
    public function __invoke(BeforeActionCallEvent $event): void
    {
        if ($event->getActionMethodName() !== 'deleteAction') {
            return;
        }
        $request = $event->getRequest();
        if (!$request instanceof RequestInterface || $request->getControllerExtensionName() !== 'Femanager'
            || $request->getControllerName() !== 'Edit') {
            return;
        }
        $settings = $this->configuration->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS);
        if (!(bool)($settings['edit']['requireDeleteConfirmation'] ?? false)) {
            return;
        }

        // Compare with the login, never a username supplied in the submitted user object.
        $member = $request->getAttribute('frontend.user');
        $username = $member instanceof FrontendUserAuthentication ? $member->getUserName() : null;
        $body = $request->getParsedBody();
        $confirmation = is_array($body) ? ($body['tx_femanager_edit']['deleteConfirmation'] ?? null) : null;
        if ($request->getMethod() === 'POST' && $username !== null && $username !== '' && $confirmation === $username) {
            return;
        }

        $message = $request->getAttribute('language') instanceof SiteLanguage
            ? LocalizationUtility::translate('LLL:EXT:desiderio/Resources/Private/Language/members.xlf:profile.delete.mismatch', request: $request)
            : null;
        throw new PropagateResponseException(
            new HtmlResponse(htmlspecialchars($message ?? 'Enter the exact username to confirm deletion.'), 422, ['Cache-Control' => 'no-store']),
            1797951601,
        );
    }
}
