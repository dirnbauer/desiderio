<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Blog;

use T3G\AgencyPack\Blog\DataTransferObject\PostRepositoryDemand;
use Webconsulting\Desiderio\Cache\BlogCacheTags;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * The action listener tracks configured IDs, including hidden ones. If none
 * resolve, EXT:blog drops the constraints and returns posts from all folders.
 */
final class DemandCacheViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('demand', PostRepositoryDemand::class, 'Resolved post selection', true);
    }

    public function render(): string
    {
        $demand = $this->arguments['demand'];
        if ($demand instanceof PostRepositoryDemand && $demand->getPosts() === []
            && $demand->getCategories() === [] && $demand->getTags() === []
        ) {
            $this->addPageCacheTags(BlogCacheTags::POSTS);
        }
        return '';
    }
}
