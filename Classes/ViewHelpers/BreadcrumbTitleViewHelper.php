<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3\CMS\Frontend\Page\PageInformation;
use Webconsulting\Desiderio\Theme\BreadcrumbTitle;

/** Use the record's visible name when its page title can be an SEO alternative. */
final class BreadcrumbTitleViewHelper extends AbstractRequestAwareViewHelper
{
    public function __construct(private readonly BreadcrumbTitle $title) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('label', 'string', 'Localized display name of the current record', true);
    }

    public function render(): string
    {
        $page = $this->request()?->getAttribute('frontend.page.information');
        if ($page instanceof PageInformation) {
            $this->title->set($page, $this->stringArgument('label'));
        }
        return '';
    }
}
