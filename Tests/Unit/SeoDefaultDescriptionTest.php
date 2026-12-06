<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * A page without a description falls back to its language's default before
 * the site-wide one (found by a crawl of the showcase on 2026-12-05: one English default on the German,
 * Chinese and Hungarian pages).
 */
final class SeoDefaultDescriptionTest extends TestCase
{
    #[Test]
    public function theLanguageDefaultComesBeforeTheSiteSetting(): void
    {
        $partial = (string)file_get_contents(__DIR__ . '/../../Resources/Private/Templates/Partials/Pages/SeoMeta.fluid.html');
        self::assertMatchesRegularExpression(
            '/f:or\(alternative: language\.configuration\.desiderioSeoDefaultDescription\) -> f:or\(alternative: site\.configuration\.settings\.desiderio\.seo\.defaultDescription\)/',
            $partial
        );
    }
}
