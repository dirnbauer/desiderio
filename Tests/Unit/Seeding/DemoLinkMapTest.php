<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Seeding;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Seeding\DemoLinkMap;

/**
 * Showcase links never go to a placeholder domain (found by a crawl of the showcase on 2026-12-05: 90
 * example.com links on the showcase pages).
 */
final class DemoLinkMapTest extends TestCase
{
    /** @return iterable<string, array{string, ?string}> */
    public static function urls(): iterable
    {
        yield 'docs' => ['https://example.com/desiderio/docs', '{{page:desiderio/technology}}'];
        yield 'install' => ['https://example.com/desiderio/docs/install', '{{page:downloads}}'];
        yield 'components tab' => ['https://example.com/desiderio/components?tab=atoms', '{{page:desiderio/technology}}'];
        yield 'hero chapter' => ['https://example.com/desiderio/content-elements/hero', '{{page:desiderio/content-elements/hero-landing-intros}}'];
        yield 'pricing chapter' => ['https://example.com/desiderio/content-elements/pricing', '{{page:desiderio/content-elements/plans-pricing}}'];
        yield 'pricing' => ['https://example.com/desiderio/pricing', '{{page:pricing}}'];
        yield 'how we earn' => ['https://example.org/desiderio/pricing/how-we-earn/', '{{page:pricing/how-we-earn}}'];
        yield 'privacy' => ['https://example.com/privacy/cookies', '{{page:privacy}}'];
        yield 'imprint' => ['https://example.com/imprint', '{{page:imprint}}'];
        yield 'home' => ['https://example.com/desiderio/', '{{page:home}}'];
        yield 'booking' => ['https://example.com/desiderio/booking', '{{page:desiderio/content-elements/leads-conversion}}'];
        yield 'blog post' => ['https://example.com/blog/per-page-theme-presets', '{{page:news}}'];
        yield 'terms: no page' => ['https://example.com/terms', ''];
        yield 'job application: no page' => ['https://example.com/desiderio/apply_link_2', ''];
        yield 'made-up profile' => ['https://www.linkedin.com/in/example', ''];
        yield 'made-up mastodon' => ['https://mastodon.social/@example', ''];
        yield 'real site' => ['https://ui.shadcn.com/docs', null];
        yield 'a real person' => ['https://www.linkedin.com/in/someone-real', null];
    }

    #[Test]
    #[DataProvider('urls')]
    public function aPlaceholderUrlGoesToAFittingPageOrNowhere(string $url, ?string $expected): void
    {
        self::assertSame($expected, DemoLinkMap::target($url));
    }

    #[Test]
    public function typolinksAndRichTextAreRewritten(): void
    {
        self::assertSame('{{page:desiderio/technology}} - - "Docs"', DemoLinkMap::rewrite('https://example.com/desiderio/docs - - "Docs"'));
        self::assertSame('', DemoLinkMap::rewrite('https://example.com/terms'));
        self::assertSame(
            '<p>Read <a href="{{page:privacy}}">privacy</a> and the terms. Mail hello@example.com.</p>',
            DemoLinkMap::rewrite('<p>Read <a href="https://example.com/privacy">privacy</a> and the <a href="https://example.com/terms">terms</a>. Mail hello@example.com.</p>')
        );
        self::assertSame(
            ['row' => ['link' => '{{page:pricing}}', 'email' => 'hello@example.com']],
            DemoLinkMap::rewrite(['row' => ['link' => 'https://example.com/signup', 'email' => 'hello@example.com']])
        );
    }

    #[Test]
    public function everyTargetIsAPagePlaceholder(): void
    {
        self::assertNotEmpty(DemoLinkMap::placeholders());
        foreach (DemoLinkMap::placeholders() as $placeholder) {
            self::assertMatchesRegularExpression('/^\{\{page:[a-z0-9\/-]+\}\}$/', $placeholder);
        }
    }

    #[Test]
    public function theElementLibraryGetsSiteLinksOrPlainText(): void
    {
        // The library has no {{page:}} step: resolve() maps and resolves at once.
        $pages = ['desiderio/technology' => 1149, 'home' => 505];
        $pageUid = static fn(string $slug): ?int => $pages[$slug] ?? null;
        self::assertSame('t3://page?uid=1149 - - "Docs"', DemoLinkMap::resolve('https://example.com/desiderio/docs - - "Docs"', $pageUid));
        self::assertSame('', DemoLinkMap::resolve('https://example.com/desiderio/pricing', $pageUid), 'no pricing page in this site: plain text');
        self::assertSame('t3://page?uid=505', DemoLinkMap::resolve('https://example.com/desiderio/', $pageUid));
        self::assertSame(
            '<p>See <a href="t3://page?uid=1149">the docs</a> and the privacy policy.</p>',
            DemoLinkMap::resolve('<p>See <a href="https://example.com/desiderio/docs">the docs</a> and the <a href="https://example.com/privacy">privacy policy</a>.</p>', $pageUid)
        );
        self::assertSame(['link' => '', 'email' => 'hello@example.com'], DemoLinkMap::resolve(['link' => 'https://www.linkedin.com/in/example', 'email' => 'hello@example.com'], $pageUid));
    }
}
