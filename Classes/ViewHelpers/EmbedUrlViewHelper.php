<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Passes an editor-entered embed URL (iframe src) only when it is an absolute
 * http(s) URL with a host; anything else (javascript:, data:, relative paths,
 * stray text) becomes ''.
 *
 * The video and map elements take the embed URL from a plain text field and
 * print it into an iframe's src. HTML escaping keeps the attribute intact but
 * does not stop a javascript: URL from running in the site's origin.
 *
 * Usage:
 *   <iframe src="{data.video_url -> dv:embedUrl()}" …>
 */
final class EmbedUrlViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('url', 'mixed', 'The URL to check; defaults to the tag content.');
    }

    public function render(): string
    {
        return self::sanitize($this->renderChildren());
    }

    public function getContentArgumentName(): string
    {
        return 'url';
    }

    public static function sanitize(mixed $url): string
    {
        if (!is_string($url) && !$url instanceof \Stringable) {
            return '';
        }
        $url = trim((string)$url);
        // Browsers drop tabs and newlines inside a URL ("java\nscript:").
        if ($url === '' || preg_match('/[\x00-\x20\x7f]/', $url) === 1) {
            return '';
        }
        $parts = parse_url($url);
        if ($parts === false) {
            return '';
        }
        $scheme = strtolower($parts['scheme'] ?? '');
        if (!in_array($scheme, ['https', 'http'], true) || ($parts['host'] ?? '') === '') {
            return '';
        }

        return $url;
    }
}
