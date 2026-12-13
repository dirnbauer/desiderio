<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Pictures whose single file was soft on screens with a pixel ratio of 2
 * (measured in the element previews, Desiderio 4.38.0) keep a srcset from
 * dv:imageSrcset: every f:image in these templates carries one, and a
 * width-descriptor list carries a sizes attribute too.
 */
final class ResponsiveImageTemplatesTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../..';

    /**
     * @return iterable<string, array{string}>
     */
    public static function templates(): iterable
    {
        $elements = [
            'textmedia', 'about-us', 'article-hero', 'awards', 'brand-story', 'card-overlay', 'case-study-card',
            'case-study-featured', 'case-study-grid', 'client-list', 'company-culture', 'contact-split',
            'cta-with-image', 'demo-request', 'download-form', 'feature-bento', 'footer-app-links', 'gallery',
            'hero-asymmetric', 'hero-carousel', 'how-to-steps', 'infographic', 'investor-grid', 'logo-grid',
            'partner-grid', 'press-mentions', 'pricing-enterprise', 'product-card', 'product-comparison',
            'product-feature', 'product-gallery', 'product-grid', 'product-hero', 'product-specs', 'rating-display',
            'team-member', 'testimonial-featured',
        ];
        foreach ($elements as $element) {
            yield $element => ["ContentBlocks/ContentElements/{$element}/templates/frontend.html"];
        }
        yield 'classic media' => ['Resources/Private/ClassicContent/Partials/Media.fluid.html'];
        yield 'image atom' => ['Resources/Private/Components/Atom/Image/Image.fluid.html'];
        yield 'figure molecule' => ['Resources/Private/Components/Molecule/Figure/Figure.fluid.html'];
        yield 'blog featured image' => ['Resources/Private/Extensions/Blog/Partials/General/FeaturedImage.html'];
    }

    #[Test]
    #[DataProvider('templates')]
    public function picturesOfferASrcset(string $path): void
    {
        $markup = (string)file_get_contents(self::ROOT . '/' . $path);
        if (str_starts_with($path, 'ContentBlocks/') || str_contains($path, '/Molecule/Figure/')) {
            self::assertStringContainsString('<d:atom.image ', $markup);
            self::assertStringNotContainsString('<f:image ', $markup);
            preg_match_all('/<d:atom\.image\b.*?\/>/s', $markup, $matches);
            foreach ($matches[0] as $tag) {
                self::assertMatchesRegularExpression('/ (?:width|maxWidth|height|maxHeight)=/', $tag, $path);
                self::assertStringContainsString(' alt=', $tag);
            }
            return;
        }

        self::assertStringContainsString('xmlns:dv="http://typo3.org/ns/Webconsulting/Desiderio/ViewHelpers"', $markup);
        self::assertStringContainsString('dv:imageSrcset(', $markup);
        preg_match_all('/<f:image\b.*?\/>/s', $markup, $matches);
        foreach ($matches[0] as $tag) {
            // Hand-written 1x/2x lists in additionalAttributes count as well.
            self::assertMatchesRegularExpression('/\bsrcset=|\{srcset:/', $tag, "{$path}: {$tag}");
            if (str_contains($tag, "descriptor: 'x'") || preg_match('/\{srcset:[^}]*\bx\b/', $tag) === 1 || str_contains($tag, ' 1x, ')) {
                continue;
            }
            $sizesInVariable = str_contains($tag, 'additionalAttributes="{imageAttributes}"') && str_contains($markup, '{sizes: imageSizes');
            self::assertTrue(
                $sizesInVariable || preg_match('/\bsizes=|additionalAttributes="\{[^"]*sizes:/', $tag) === 1,
                "{$path}: a width list needs sizes: {$tag}",
            );
        }
    }
}
