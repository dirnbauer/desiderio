<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data;

/**
 * Deterministic rich-text stress fixture for the Desiderio styleguide.
 *
 * The blocks walk every ordered pair of the nine primary RTE block types a
 * page can hold (self-pairs included) without a heading ever skipping a level
 * (blockSequence()). A fixed pseudo-random tail brings the fixture to 100
 * blocks without making visual regressions flaky.
 *
 * The headings are h2-h6, the levels the Desiderio RTE preset offers: the page
 * template already renders the page's only h1.
 */
final class RteCombinationFixtures
{
    /** @var list<string> */
    private const array PRIMARY_BLOCK_TYPES = [
        'p',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'ul',
        'ol',
        'blockquote',
    ];

    private const int BLOCK_COUNT = 100;

    /**
     * A table after the 100 blocks: a caption and a header row, the parts
     * the editors style on their own (CKEditor wraps tables in figure.table
     * and puts the caption in a figcaption). Written the way CKEditor stores
     * it, so saving the record from either editor leaves it unchanged.
     */
    public const string TABLE_FIXTURE = '<figure class="table"><table><thead><tr><th>Day</th><th>Hours</th><th>Channel</th></tr></thead>'
        . '<tbody><tr><td>Monday to Thursday</td><td>8:00–17:00</td><td>Phone and chat</td></tr>'
        . '<tr><td>Friday</td><td>8:00–13:00</td><td>Chat</td></tr></tbody></table>'
        . '<figcaption>Support desk hours</figcaption></figure>';

    public static function bodytext(): string
    {
        $blocks = [];
        foreach (self::blockSequence() as $index => $tag) {
            $blocks[] = self::renderBlock($tag, $index);
        }
        $blocks[] = self::TABLE_FIXTURE;

        return implode("\n", $blocks);
    }

    /**
     * The block order: every ordered pair of the nine primary types that a
     * well-formed page can hold, and no heading more than one level below the
     * heading before it (the element's own header is an h2).
     *
     * That rules out six pairs (h2 before h4, h5 or h6; h3 before h5 or h6;
     * h4 before h6): adjacent, they skip a level whatever comes around them.
     * Every other pair appears, h5 after a paragraph included, as long as an
     * h4 came earlier. The walk is deterministic: it takes an uncovered pair
     * from where it stands, otherwise the shortest way (breadth-first over
     * block type and current heading level) to a block that still has one; a
     * fixed pseudo-random tail of allowed blocks brings it to 100.
     *
     * A crawl of the showcase on 2026-12-05 found the old Eulerian circuit jumping from
     * h2 to h5 and h6 on all four language versions of the page.
     *
     * @return list<string>
     */
    public static function blockSequence(): array
    {
        $types = self::PRIMARY_BLOCK_TYPES;
        $uncovered = [];
        foreach ($types as $from) {
            foreach ($types as $to) {
                if (!self::skipsALevel($from, $to)) {
                    $uncovered[$from . '>' . $to] = true;
                }
            }
        }

        $current = 'p';
        $level = 2;
        $sequence = [$current];
        while ($uncovered !== [] && count($sequence) < 200) {
            $next = null;
            foreach (self::hashOrder('desiderio-rte|' . $current, $types) as $candidate) {
                if (isset($uncovered[$current . '>' . $candidate]) && self::allowedAfter($candidate, $level)) {
                    $next = $candidate;
                    break;
                }
            }
            if ($next === null) {
                $next = self::firstStepTowardsUncovered($current, $level, $uncovered);
            }
            unset($uncovered[$current . '>' . $next]);
            $level = self::levelAfter($next, $level);
            $current = $next;
            $sequence[] = $current;
        }

        for ($index = count($sequence); $index < self::BLOCK_COUNT; $index++) {
            foreach (self::hashOrder('desiderio-rte-tail|' . $index, $types) as $candidate) {
                if (self::allowedAfter($candidate, $level)) {
                    $level = self::levelAfter($candidate, $level);
                    $sequence[] = $candidate;
                    break;
                }
            }
        }

        return array_slice($sequence, 0, max(self::BLOCK_COUNT, count($sequence)));
    }

    /** A heading may go at most one level deeper than the heading before it. */
    public static function allowedAfter(string $tag, int $level): bool
    {
        $heading = self::headingLevel($tag);

        return $heading === null || $heading <= $level + 1;
    }

    /** Two adjacent headings that always skip a level. */
    public static function skipsALevel(string $from, string $to): bool
    {
        $a = self::headingLevel($from);
        $b = self::headingLevel($to);

        return $a !== null && $b !== null && $b > $a + 1;
    }

    private static function headingLevel(string $tag): ?int
    {
        return preg_match('/^h([2-6])$/', $tag, $m) === 1 ? (int)$m[1] : null;
    }

    private static function levelAfter(string $tag, int $level): int
    {
        return self::headingLevel($tag) ?? $level;
    }

    /**
     * @param array<string, true> $uncovered
     */
    private static function firstStepTowardsUncovered(string $start, int $level, array $uncovered): string
    {
        $types = self::PRIMARY_BLOCK_TYPES;
        $queue = [[$start, $level, null]];
        $seen = [$start . '|' . $level => true];
        while ($queue !== []) {
            [$tag, $lvl, $first] = array_shift($queue);
            foreach (self::hashOrder('desiderio-rte|' . $tag, $types) as $candidate) {
                if (!self::allowedAfter($candidate, $lvl)) {
                    continue;
                }
                $step = $first ?? $candidate;
                if (isset($uncovered[$tag . '>' . $candidate])) {
                    return $step;
                }
                $nextLevel = self::levelAfter($candidate, $lvl);
                $state = $candidate . '|' . $nextLevel;
                if (!isset($seen[$state])) {
                    $seen[$state] = true;
                    $queue[] = [$candidate, $nextLevel, $step];
                }
            }
        }

        return 'p';
    }

    /**
     * @param list<string> $values
     * @return list<string>
     */
    private static function hashOrder(string $salt, array $values): array
    {
        usort(
            $values,
            static fn(string $left, string $right): int => strcmp(hash('sha256', $salt . '|' . $left), hash('sha256', $salt . '|' . $right))
        );

        return $values;
    }

    private static function renderBlock(string $tag, int $index): string
    {
        if ($tag === 'ul' || $tag === 'ol') {
            return sprintf(
                '<%1$s%2$s><li>%3$s</li><li>%4$s</li><li>%5$s</li></%1$s>',
                $tag,
                self::blockAttributes($tag, $index),
                self::inlineFixture($index),
                self::inlineFixture($index + 5),
                self::inlineFixture($index + 11)
            );
        }

        if ($tag === 'blockquote') {
            return sprintf(
                '<blockquote%1$s><p>%2$s</p><p><cite>%3$s</cite></p></blockquote>',
                self::blockAttributes($tag, $index),
                self::inlineFixture($index),
                self::inlineFixture($index + 7)
            );
        }

        return sprintf(
            '<%1$s%2$s>%3$s</%1$s>',
            $tag,
            self::blockAttributes($tag, $index),
            self::inlineFixture($index)
        );
    }

    private static function blockAttributes(string $tag, int $index): string
    {
        $classes = [];
        if ($tag === 'p' && $index % 3 === 0) {
            $classes[] = 'lead';
        }
        if ($tag !== 'ul' && $tag !== 'ol' && $tag !== 'blockquote') {
            if ($index % 17 === 0) {
                $classes[] = 'text-center';
            } elseif ($index % 19 === 0) {
                $classes[] = 'text-end';
            } elseif ($index % 23 === 0) {
                $classes[] = 'text-justify';
            }
        }

        return $classes === [] ? '' : ' class="' . implode(' ', $classes) . '"';
    }

    private static function inlineFixture(int $index): string
    {
        $fixtures = [
            'Brief note.',
            'A <strong>bold statement</strong> checks weight without changing the reading rhythm.',
            'This sentence uses <em>italic emphasis</em> for a quiet change of voice.',
            'Read the <a href="https://github.com/dirnbauer/desiderio">Desiderio repository</a> for the implementation details.',
            'The <abbr title="Rich Text Editor">RTE</abbr> abbreviation keeps its expansion available to readers.',
            '<span lang="de">Guten Tag</span> switches the text-part language while the surrounding sentence stays English.',
            'Chemical H<sub>2</sub>O and the expression x<sup>2</sup> exercise subscript and superscript alignment.',
            'Nested <strong><em>bold italic emphasis</em></strong> must remain legible in every heading size.',
            '<mark>Highlighted copy</mark> draws attention without relying on colour alone.',
            'Use <code>inlineCode()</code>, press <kbd>Command</kbd> + <kbd>K</kbd>, and inspect the <samp>saved</samp> result.',
            '<small>Small print stays readable.</small> A <span class="text-muted">muted phrase</span> remains deliberately secondary.',
            '<del>Outdated wording</del> is followed by <ins>clear replacement copy</ins>.',
            'A soft&shy;hyphen gives an exceptionally long interoperability term a safe wrapping opportunity.',
            'The first thought ends here.<br>The second line checks an intentional soft return inside the same block.',
            'Special characters sit in the line like normal text: ©, €, →, ×, “quotes” and an en dash – all belong in editorial copy.',
            'This deliberately longer passage combines <strong>strong importance</strong>, <em>gentle emphasis</em> and a <a href="{{page:extensions/visual-editor}}">linked phrase</a> in one continuous piece of editorial text. It is long enough to wrap across several lines on narrow screens. That is where awkward spacing, overflow, underlines and line-height behaviour show up. A short placeholder would never reveal them. Read the passage at several widths and compare it with the shorter blocks around it.',
        ];

        return $fixtures[$index % count($fixtures)];
    }
}
