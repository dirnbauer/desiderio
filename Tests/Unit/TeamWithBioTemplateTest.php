<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * The member card is a two-column grid (portrait 200px, text). Any extra
 * element inside it becomes a grid cell: the profile anchor once took the
 * portrait's column, the portrait grew to the text column (672px wide from a
 * 320px file) and the bio was squeezed into 200px.
 */
final class TeamWithBioTemplateTest extends TestCase
{
    public function testTheMemberGridHoldsOnlyPortraitAndText(): void
    {
        $html = (string)file_get_contents(dirname(__DIR__, 2) . '/ContentBlocks/ContentElements/team-with-bio/templates/frontend.html');
        self::assertMatchesRegularExpression(
            '#<article class="team-with-bio__member">\s*<div class="team-with-bio__image-wrapper">#',
            $html,
        );
        self::assertStringContainsString('<span id="{memberAnchor}"', $html);
    }
}
