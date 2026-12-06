<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * lib.parseFunc.tags.code makes code, kbd and samp tags with a handler.
 * TYPO3 parses the content of a link that holds one again with the whole
 * parseFunc_RTE configuration; unless encapsLines leaves a line starting with
 * them alone, "<a><code>x</code></a>" rendered as an empty link followed by
 * a paragraph (found on /agent-nexus/poppy by a crawl of the showcase on 2026-12-05).
 */
final class RteInlineCodeTypoScriptTest extends TestCase
{
    public function testEncapsLinesLeavesInlineCodeTagsAlone(): void
    {
        $setup = (string)file_get_contents(dirname(__DIR__, 2) . '/Configuration/Sets/Desiderio/setup.typoscript');
        self::assertStringContainsString('lib.parseFunc.tags.code = COA', $setup);
        self::assertMatchesRegularExpression('/encapsTagList = div, p, pre, h1, h2, h3, h4, h5, h6, hr, dt, code, kbd, samp\n/', $setup);
    }
}
