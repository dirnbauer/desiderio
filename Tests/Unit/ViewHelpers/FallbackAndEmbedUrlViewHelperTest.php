<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\EmbedUrlViewHelper;
use Webconsulting\Desiderio\ViewHelpers\FallbackViewHelper;

final class FallbackAndEmbedUrlViewHelperTest extends TestCase
{
    /**
     * @return iterable<string, array{mixed, bool}>
     */
    public static function blankValues(): iterable
    {
        yield 'null' => [null, true];
        yield 'empty string' => ['', true];
        yield 'whitespace' => ["  \n", true];
        yield 'text' => ['Footer', false];
        yield 'zero int' => [0, false];
        yield 'zero string' => ['0', false];
        yield 'false' => [false, false];
        yield 'array' => [[], false];
    }

    #[Test]
    #[DataProvider('blankValues')]
    public function fallbackTreatsNullAndBlankStringsAsMissing(mixed $value, bool $blank): void
    {
        self::assertSame($blank, FallbackViewHelper::isBlank($value));
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function embedUrls(): iterable
    {
        yield 'youtube' => ['https://www.youtube-nocookie.com/embed/abc?rel=0', 'https://www.youtube-nocookie.com/embed/abc?rel=0'];
        yield 'trimmed' => ['  https://player.vimeo.com/video/1  ', 'https://player.vimeo.com/video/1'];
        yield 'http' => ['http://example.org/map', 'http://example.org/map'];
        yield 'javascript' => ['javascript:alert(1)', ''];
        yield 'javascript upper' => ['JaVaScRiPt:alert(1)', ''];
        yield 'javascript with newline' => ["java\nscript:alert(1)", ''];
        yield 'data' => ['data:text/html,<script>alert(1)</script>', ''];
        yield 'protocol relative' => ['//evil.example/x', ''];
        yield 'relative' => ['/embed/x', ''];
        yield 'no host' => ['https:///x', ''];
        yield 'empty' => ['', ''];
        yield 'null' => [null, ''];
        yield 'array' => [['https://example.org'], ''];
    }

    #[Test]
    #[DataProvider('embedUrls')]
    public function embedUrlOnlyPassesAbsoluteHttpUrls(mixed $url, string $expected): void
    {
        self::assertSame($expected, EmbedUrlViewHelper::sanitize($url));
    }
}
