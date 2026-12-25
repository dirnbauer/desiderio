<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Seeding;

/**
 * Where the showcase's placeholder links go.
 *
 * Fixtures and generated demo values used to link to example.com ("Docs",
 * "Pricing", "Privacy", a member's LinkedIn): 90 links on the showcase pages
 * left the site for a placeholder domain (found by a crawl of the showcase on 2026-12-05). Demo content
 * has to be as correct as real content, so every such link now goes to the page
 * of the demo site that fits its text, as a {{page:<slug>}} placeholder the
 * styleguide seeder resolves to a t3://page link (in the reader's language), or
 * it becomes plain text where no page fits (terms, job applications, a made-up
 * person's social profiles).
 *
 * The map works on the placeholder URL, which names what the link is about
 * (https://example.com/desiderio/docs/install, …/privacy, …/apply_link_2).
 * Email addresses on example.com stay: they are the reserved demo contact data
 * (canon facts.desiderio.demo_contact).
 */
final class DemoLinkMap
{
    /**
     * Path pattern (of the placeholder URL, lowercase, with its query) => page
     * slug below the Desiderio root, or '' for plain text. First match wins.
     *
     * @var list<array{0: string, 1: string}>
     */
    private const RULES = [
        ['#^/(desiderio/?)?$#', 'home'],
        ['#content-elements/hero#', 'desiderio/content-elements/hero-landing-intros'],
        ['#content-elements/data#', 'desiderio/content-elements/data-dashboards'],
        ['#content-elements/pricing#', 'desiderio/content-elements/plans-pricing'],
        ['#imprint#', 'imprint'],
        ['#privacy|cookie#', 'privacy'],
        ['#terms#', ''],
        ['#accessibility#', 'accessibility'],
        ['#how-we-earn#', 'pricing/how-we-earn'],
        ['#signup|primary_button_link|/pricing#', 'pricing'],
        ['#tour|secondary_button_link#', 'desiderio/design-system'],
        ['#themes#', 'desiderio/themes'],
        ['#docs/install|step=install#', 'downloads'],
        ['#content-elements|styleguide|/elements#', 'desiderio/content-elements'],
        ['#components|docs/(atoms|molecules|layout)#', 'desiderio/technology'],
        ['#integrations/forms|booking|office-hours|quote#', 'desiderio/content-elements/leads-conversion'],
        ['#integrations/news|/blog/#', 'news'],
        ['#integrations/solr#', 'extensions/solr'],
        ['#integrations/visual-editor|rte-link#', 'extensions/visual-editor'],
        ['#integrations#', 'extensions'],
        ['#docs#', 'desiderio/technology'],
    ];

    /** The reserved example domains (RFC 2606). */
    private const EXAMPLE_URL = '#^https?://(?:www\.)?example\.(?:com|org|net)(/[^\s"\'<>]*)?$#i';

    /** Made-up social profiles of the demo company and its people. */
    private const SOCIAL_PLACEHOLDER = '#^https?://(?:www\.)?(?:linkedin\.com/(?:in|company)/|mastodon\.social/@|instagram\.com/|youtube\.com/@|x\.com/|twitter\.com/)example/?$#i';

    /**
     * The {{page:…}} placeholder (or '' for plain text) for a placeholder URL;
     * null when the URL is not a placeholder.
     */
    public static function target(string $url): ?string
    {
        if (preg_match(self::SOCIAL_PLACEHOLDER, $url) === 1) {
            return '';
        }
        if (preg_match(self::EXAMPLE_URL, $url, $match) !== 1) {
            return null;
        }
        $path = strtolower(($match[1] ?? '') !== '' ? $match[1] : '/');
        foreach (self::RULES as [$pattern, $slug]) {
            if (preg_match($pattern, $path) === 1) {
                return $slug === '' ? '' : '{{page:' . $slug . '}}';
            }
        }

        return '';
    }

    /**
     * Every page placeholder the map can produce, so the seeder can resolve
     * them before it fills generated values.
     *
     * @return list<string>
     */
    public static function placeholders(): array
    {
        $slugs = array_values(array_unique(array_filter(array_column(self::RULES, 1))));

        return array_map(static fn(string $slug): string => '{{page:' . $slug . '}}', $slugs);
    }

    /**
     * Rewrites placeholder links (rewrite()) and resolves the page placeholders
     * at once, for seeders that have no {{page:}} step of their own (the element
     * library): $pageUid gives the uid of a slug below the site, or null, and a
     * link without a page becomes plain text.
     *
     * @param callable(string): ?int $pageUid
     */
    public static function resolve(mixed $value, callable $pageUid): mixed
    {
        $value = self::rewrite($value);
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::resolve($item, $pageUid);
            }

            return $value;
        }
        if (!is_string($value) || !str_contains($value, '{{page:')) {
            return $value;
        }
        $link = static function (string $slug) use ($pageUid): string {
            $uid = $pageUid($slug);

            return $uid !== null ? 't3://page?uid=' . $uid : '';
        };
        if (str_contains($value, '<a ')) {
            return (string)preg_replace_callback(
                '#<a\b([^>]*)\bhref="\{\{page:([^}]+)\}\}"([^>]*)>(.*?)</a>#is',
                static function (array $m) use ($link): string {
                    $href = $link($m[2]);

                    return $href === '' ? $m[4] : '<a' . $m[1] . 'href="' . $href . '"' . $m[3] . '>' . $m[4] . '</a>';
                },
                $value
            );
        }
        if (preg_match('/^\{\{page:([^}]+)\}\}(.*)$/s', $value, $m) === 1) {
            $href = $link($m[1]);

            return $href === '' ? '' : $href . $m[2];
        }

        return $value;
    }

    /**
     * Rewrites every placeholder link in a value (recursively for arrays): a
     * typolink field ("https://example.com/x - - \"Title\""), a bare URL, or an
     * <a href> in rich text. A link without a fitting page becomes plain text:
     * an empty link field, or the anchor's text without the anchor.
     */
    public static function rewrite(mixed $value): mixed
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = self::rewrite($item);
            }

            return $value;
        }
        if (!is_string($value) || preg_match('#https?://(?:www\.)?(?:example\.|linkedin\.com|mastodon\.social|instagram\.com|youtube\.com|x\.com|twitter\.com)#i', $value) !== 1) {
            return $value;
        }

        // Rich text: <a href="URL" …>text</a>.
        if (str_contains($value, '<a ')) {
            return (string)preg_replace_callback(
                '#<a\b([^>]*)\bhref="([^"]*)"([^>]*)>(.*?)</a>#is',
                static function (array $m): string {
                    $target = self::target(html_entity_decode($m[2]));
                    if ($target === null) {
                        return $m[0];
                    }

                    return $target === '' ? $m[4] : '<a' . $m[1] . 'href="' . $target . '"' . $m[3] . '>' . $m[4] . '</a>';
                },
                $value
            );
        }

        // A typolink field: the URL is its first part.
        $parts = preg_split('/\s+/', trim($value), 2);
        if ($parts === false || $parts === []) {
            return $value;
        }
        $target = self::target($parts[0]);
        if ($target === null) {
            return $value;
        }
        if ($target === '') {
            return '';
        }

        return $target . (isset($parts[1]) ? ' ' . $parts[1] : '');
    }
}
