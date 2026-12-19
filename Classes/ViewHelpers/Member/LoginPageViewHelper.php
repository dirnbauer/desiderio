<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Member;

use TYPO3\CMS\Core\Site\Entity\Site;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The link target of the site's login page, or an empty string. The setting
 * desiderio.login.pageId wins. Without it, the page counts to which the site
 * sends visitors who open a protected page (errorHandling, 403).
 *
 * Usage:
 *   <f:variable name="loginPage" value="{di:member.loginPage()}" />
 *   <f:if condition="{loginPage}"><f:link.typolink parameter="{loginPage}">…</f:link.typolink></f:if>
 */
final class LoginPageViewHelper extends AbstractRequestAwareViewHelper
{
    public function render(): string
    {
        $site = $this->request()?->getAttribute('site');

        return $site instanceof Site
            ? self::target($site->getSettings()->get('desiderio.login.pageId', ''), $site->getConfiguration())
            : '';
    }

    /**
     * @param array<string, mixed> $configuration The site configuration
     */
    public static function target(mixed $setting, array $configuration): string
    {
        if (is_scalar($setting) && (int)$setting > 0) {
            return (string)(int)$setting;
        }
        $handlers = $configuration['errorHandling'] ?? null;
        foreach (is_array($handlers) ? $handlers : [] as $handler) {
            $target = is_array($handler) && (int)($handler['errorCode'] ?? 0) === 403 ? ($handler['loginRedirectTarget'] ?? null) : null;
            if (is_string($target) && $target !== '') {
                return $target;
            }
        }

        return '';
    }
}
