<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Blog;

use T3G\AgencyPack\Blog\AvatarProvider\ImageProvider;
use T3G\AgencyPack\Blog\Domain\Model\Author;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * URL of a blog author's own picture, or an empty string.
 *
 * EXT:blog asks Gravatar for every author whose avatar provider is empty:
 * the browser then sends the MD5 of the author's e-mail address to
 * gravatar.com, and the site's own Content Security Policy blocks the
 * picture (found by a crawl of the showcase on 2026-12-05). The Desiderio blog templates take the
 * picture from the author record only (the "image" field, processed by
 * EXT:blog's ImageProvider); without one they show the author's initial.
 *
 *   <d:atom.avatar src="{di:blog.authorAvatar(author: author, size: 64)}" fallback="…"/>
 */
final class AuthorAvatarViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('author', 'object', 'The blog author', true);
        $this->registerArgument('size', 'int', 'Edge length in pixels', false, 64);
    }

    public function render(): string
    {
        $author = $this->arguments['author'];
        if (!class_exists(Author::class) || !$author instanceof Author || !$author->getImage() instanceof FileReference) {
            return '';
        }
        $size = is_numeric($this->arguments['size']) ? max(16, (int)$this->arguments['size']) : 64;

        return GeneralUtility::makeInstance(ImageProvider::class)->getAvatarUrl($author, $size);
    }
}
