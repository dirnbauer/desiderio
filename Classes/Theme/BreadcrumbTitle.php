<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Theme;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\PageTitle\PageTitleProviderManager;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Page\PageInformation;

/**
 * Extbase and PAGEVIEW have distinct requests but share the page information.
 * Keep a display name local to that page, including during subrequests.
 */
final class BreadcrumbTitle
{
    /** @var \WeakMap<PageInformation, string> */
    private readonly \WeakMap $labels;

    public function __construct(private readonly PageTitleProviderManager $titles)
    {
        $this->labels = new \WeakMap();
    }

    public function set(PageInformation $page, string $label): void
    {
        $label = trim($label);
        if ($label !== '') {
            $this->labels[$page] = $label;
        }
    }

    /** @param array<string, mixed> $conf */
    #[AsAllowedCallable]
    public function render(string $content, array $conf, ServerRequestInterface $request): string
    {
        $page = $request->getAttribute('frontend.page.information');
        if (!$page instanceof PageInformation) {
            return '';
        }
        if (isset($this->labels[$page])) {
            return $this->labels[$page];
        }

        // Only content which owns the heading can supply a dynamic page title.
        // Leave the rootline's nav_title intact on lists and ordinary pages.
        $cObj = $request->getAttribute('currentContentObject');
        if (!$cObj instanceof ContentObjectRenderer || !($cObj->data['ownsHeading'] ?? false)) {
            return '';
        }
        $title = trim($this->titles->getTitle($request));
        $record = $page->getPageRecord();
        return in_array($title, [$record['title'] ?? '', $record['seo_title'] ?? ''], true) ? '' : $title;
    }
}
