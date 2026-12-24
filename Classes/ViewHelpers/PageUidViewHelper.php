<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3\CMS\Core\Site\Entity\SiteInterface;
use Webconsulting\Desiderio\Utility\PageReference;

/**
 * The uid of a page that a site setting names by uid or by path, 0 when the
 * site has no such page:
 *
 *     <f:variable name="searchPage" value="{di:pageUid(page: settings.searchPage)}"/>
 */
final class PageUidViewHelper extends AbstractRequestAwareViewHelper
{
    public function __construct(private readonly PageReference $pages) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('page', 'string', 'Uid or path of the page.', false, '');
    }

    public function render(): int
    {
        $site = $this->request()?->getAttribute('site');

        $reference = trim($this->stringArgument('page'));
        if (!$site instanceof SiteInterface || $reference === '') {
            return 0;
        }
        $uid = $this->pages->uid($reference, $site);
        if (!ctype_digit($reference)) {
            // A missing path can start resolving when a new page is published.
            $this->addPageCacheTags($uid > 0 ? 'pages_' . $uid : 'pages');
        }

        return $uid;
    }
}
