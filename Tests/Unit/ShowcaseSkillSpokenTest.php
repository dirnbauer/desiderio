<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseSkillPages;

/**
 * The "Say:" request of a skill page: an example address is code, not text the
 * RTE's makelinks turns into a link (https://acme.ddev.site answered 404 in a
 * crawl of the showcase on 2026-12-05).
 */
final class ShowcaseSkillSpokenTest extends TestCase
{
    public function testAnAddressInTheRequestIsCode(): void
    {
        self::assertSame(
            'Scan our DDEV site at <code>https://acme.ddev.site</code> and tell me everything that fails.',
            ShowcaseSkillPages::spoken('Scan our DDEV site at https://acme.ddev.site and tell me everything that fails.'),
        );
        self::assertSame('Open <code>https://example.org/a</code>.', ShowcaseSkillPages::spoken('Open https://example.org/a.'));
        self::assertSame('Plan the upgrade &amp; test it.', ShowcaseSkillPages::spoken('Plan the upgrade & test it.'));
    }
}
