<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseHeroPhotos;
use Webconsulting\Desiderio\Data\Showcase\ShowcasePricing;
use Webconsulting\Desiderio\Data\StyleguideShowcasePages;
use Webconsulting\Desiderio\Icon\IconRegistry;

/**
 * The plans, prices and first-level heroes of the showcase: one price scheme
 * everywhere, no retired offer left in any copy, and every first-level page
 * opening with the same hero and a photo in the size the hero shows.
 */
final class ShowcasePricingTest extends TestCase
{
    public function testThePlansComeInOrderWithAgencyRecommended(): void
    {
        $plans = ShowcasePricing::plans();

        self::assertSame(['community', 'studio', 'agency', 'partner'], array_column($plans, 'key'));
        self::assertSame(['€0', '€590', '€1,990', '€4,900'], array_column($plans, 'price'));
        self::assertSame(['agency'], array_values(array_column(array_filter($plans, static fn(array $plan): bool => $plan['featured']), 'key')));
        foreach ($plans as $plan) {
            if ($plan['key'] !== 'community') {
                self::assertSame(ShowcasePricing::ORDER_LINK, $plan['button']['link'], $plan['key'] . ' is ordered on the order page.');
            }
        }
    }

    public function testTheComparisonMatchesThePlans(): void
    {
        $rows = ShowcasePricing::comparison();
        foreach ($rows as $row) {
            self::assertCount(count(ShowcasePricing::plans()), $row['values'], $row['feature']);
        }
        // The column headers carry the prices; a price row would say them twice.
        self::assertNotContains('Price', array_column($rows, 'feature'));
        self::assertSame('Live sites', $rows[0]['feature']);
    }

    public function testTheLaunchPackAddsUpToItsParts(): void
    {
        $pack = ShowcasePricing::launchPack();
        $parts = array_map(static fn(array $item): int => (int)str_replace(['€', ','], '', $item['price']), $pack['items']);

        // The editor training (the last part) is the included bonus.
        self::assertSame((int)str_replace(['€', ','], '', $pack['price']), array_sum(array_slice($parts, 0, -1)));
    }

    /**
     * Every price string of the price source: "€390", "€1,990", "from €1,290".
     *
     * @return iterable<string, array{0: string}>
     */
    public static function prices(): iterable
    {
        foreach (ShowcasePricing::plans() as $plan) {
            yield 'plan ' . $plan['key'] => [$plan['price']];
        }
        foreach (ShowcasePricing::services() as $service) {
            yield 'service ' . $service['title'] => [$service['rate']];
        }
        yield 'Care' => [ShowcasePricing::care()['price']];
        yield 'Supporter' => [ShowcasePricing::supporter()['price']];
        yield 'Sponsored feature' => [ShowcasePricing::sponsoredFeature()['price']];
    }

    #[DataProvider('prices')]
    public function testEveryPriceIsWrittenTheSameWay(string $price): void
    {
        self::assertMatchesRegularExpression('/^(from )?€[0-9]{1,3}(,[0-9]{3})*$/u', $price);
    }

    public function testTheDecidedPricesOf20261105(): void
    {
        $care = ShowcasePricing::care();
        self::assertSame('€390', $care['price']);
        self::assertSame('a month per live site', $care['period']);
        self::assertStringContainsString('€3,900 a year', $care['yearly']);
        self::assertStringContainsString('€290 a month', $care['further_sites']);
        self::assertSame(ShowcasePricing::ORDER_LINK, $care['button']['link']);
        self::assertSame('€190', ShowcasePricing::supporter()['price']);
        self::assertSame('from €1,290', ShowcasePricing::sponsoredFeature()['price']);

        $hours = array_values(array_filter(ShowcasePricing::services(), static fn(array $service): bool => $service['title'] === 'Support hours'));
        self::assertCount(1, $hours);
        self::assertSame(['€690', '5 hours'], [$hours[0]['rate'], $hours[0]['unit']]);
    }

    public function testAServiceIsFoundByItsTitle(): void
    {
        self::assertSame('€2,490', ShowcasePricing::service('Brand Theme')['rate']);
        self::assertSame('€1,490', ShowcasePricing::service('Kickstart workshop')['rate']);

        $this->expectException(\LogicException::class);
        ShowcasePricing::service('Managed hosting');
    }

    public function testCareIsNeverCalledManagedHosting(): void
    {
        $copy = json_encode([ShowcasePricing::care(), ShowcasePricing::ways(), ShowcasePricing::costsMoney(), ShowcasePricing::modelFaq()], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        self::assertDoesNotMatchRegularExpression('/managed hosting/i', $copy);
    }

    public function testTheFourWaysLinkToPagesOrTheRepository(): void
    {
        $ways = ShowcasePricing::ways();

        self::assertSame(['Use it', 'Support it', 'Ask for features', 'Let us take care'], array_column($ways, 'title'));
        foreach ($ways as $way) {
            self::assertNotSame('', $way['icon'], $way['title']);
            self::assertSame($way['icon'], IconRegistry::normalizeKey($way['icon']), $way['title'] . ': the icon is in the icon set, not the fallback.');
            self::assertNotSame('', $way['description'], $way['title']);
            self::assertLessThanOrEqual(25, str_word_count($way['description'], 0, '€0123456789,-.'), $way['title']);
            self::assertMatchesRegularExpression('#^(\{\{page:[a-z0-9/-]*\}\}|https://|t3://)#', $way['link'], $way['title']);
        }
    }

    public function testTheModelListsAndQuestionsAreComplete(): void
    {
        self::assertCount(5, ShowcasePricing::alwaysFree());
        self::assertCount(5, ShowcasePricing::costsMoney());
        $faq = ShowcasePricing::modelFaq();
        self::assertCount(6, $faq);
        foreach ($faq as $item) {
            self::assertNotSame('', $item['question']);
            self::assertNotSame('', $item['answer']);
        }

        $invoice = $faq[5];
        self::assertStringContainsString(ShowcasePricing::SELLER_NAME, $invoice['answer']);
        self::assertStringContainsString('href="' . ShowcasePricing::SELLER_IMPRINT_URL . '"', $invoice['answer']);
        self::assertStringContainsString('href="' . ShowcasePricing::SELLER_TERMS_URL . '"', $invoice['answer']);
        self::assertSame('Desiderio is free with every release. Paid plans add our time.', ShowcasePricing::modelSentence());
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function retiredOffers(): iterable
    {
        // Prices and promises of the scheme before 2026-09-27.
        yield 'Pro plan price' => ['/€\s?49\b(?! a month)/u'];
        yield 'old Agency price' => ['/€\s?149\b/u'];
        // €390 is Care's monthly price since 2026-11-05; only the element price is retired.
        yield 'old custom element price' => ['/(custom elements?|elements? (cost |costs )?from)[^"]{0,40}€\s?390\b/iu'];
        yield 'old upgrade price' => ['/€\s?2,400\b/u'];
        yield 'old Launch bundle' => ['/€\s?1,790\b/u'];
        yield 'discount code' => ['/DESIDERIO20/'];
        yield 'Creator Care' => ['/Creator Care/'];
        yield 'hosting offer' => ['/managed hosting/i'];
        yield 'unlimited projects' => ['/unlimited (client )?projects/i'];
        yield 'four-hour answers' => ['/4 business hours/i'];
        yield 'installation service' => ['/installation service/i'];
        // Every release is free; the plans sell support (owner decision 2026-09-27).
        // The model page may say that it sells none ("Why no paid early access?").
        // in2code's Early Access Packagist, where Powermail 14 comes from, is not ours.
        yield 'paid early access' => ['/(?<!no paid )(?<!sell )(?<!no )(?<!in2code\'s )early[- ]access/i'];
    }

    #[DataProvider('retiredOffers')]
    public function testNoCopyNamesARetiredOffer(string $pattern): void
    {
        $copy = json_encode([
            StyleguideShowcasePages::homeContent(),
            StyleguideShowcasePages::subpages(),
            StyleguideShowcasePages::adoptedHeroes(),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        self::assertDoesNotMatchRegularExpression($pattern, $copy);
    }

    public function testEveryFirstLevelPageOpensWithTheSalesHero(): void
    {
        $firstLevel = array_filter(
            StyleguideShowcasePages::subpages(),
            static fn(array $page): bool => $page['parentSlug'] === null && !($page['hideInNav'] ?? false) && !in_array($page['slug'], ['/imprint', '/privacy', '/accessibility', '/404'], true),
        );

        self::assertSame(['/desiderio', '/features', '/ai', '/software', '/target-groups', '/pricing', '/resources'], array_values(array_column($firstLevel, 'slug')));
        $heroes = [
            StyleguideShowcasePages::homeContent()[0],
            ...array_map(static fn(array $page): array => $page['content'][0], array_values($firstLevel)),
            ...array_values(StyleguideShowcasePages::adoptedHeroes()),
        ];
        foreach ($heroes as $index => $hero) {
            self::assertSame('desiderio_hero', $hero['ctype'], (string)$index);
            self::assertSame('split', $hero['fields']['variant'], (string)$index);
            self::assertIsArray($hero['fields']['hero_image']);
            self::assertStringStartsWith('Resources/Public/Styleguide/Heroes/hero-', $hero['fields']['hero_image']['file'], (string)$index);
        }
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function heroPhotos(): iterable
    {
        foreach (ShowcaseHeroPhotos::pages() as $page) {
            yield $page => [$page];
        }
    }

    /**
     * The split hero crops to 16:10 and renders up to 720 px wide, 1440 px on
     * sharp screens: the photos are exactly that.
     */
    #[DataProvider('heroPhotos')]
    public function testEveryHeroPhotoFitsTheHero(string $page): void
    {
        $photo = ShowcaseHeroPhotos::for($page);
        $path = dirname(__DIR__, 2) . '/' . $photo['file'];

        self::assertFileExists($path);
        self::assertMatchesRegularExpression('/^hero-[a-z]+(-[a-z]+)*-[0-9a-f]{8}\.webp$/', basename($path));
        $size = getimagesize($path);
        self::assertIsArray($size);
        self::assertSame([1440, 900], [$size[0], $size[1]]);
        self::assertNotSame('', $photo['alternative']);
    }
}
