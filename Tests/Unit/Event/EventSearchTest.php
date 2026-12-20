<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Event;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\EventListener\PaginateEventSearch;

final class EventSearchTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../../';

    #[Test]
    public function aPageLinkCarriesTheFilledFieldsOfTheSearch(): void
    {
        self::assertSame(
            ['searchDemand' => ['search' => 'Berlin', 'startDate' => '2027-03-01']],
            PaginateEventSearch::linkArguments(['search' => ' Berlin ', 'startDate' => '2027-03-01', 'endDate' => '', 'fields' => 'password']),
        );
        self::assertSame([], PaginateEventSearch::linkArguments(['search' => ['nested'], 'endDate' => ' ']));
        self::assertSame([], PaginateEventSearch::linkArguments(null));
    }

    #[Test]
    public function suggestionsAreLimitedToEventsAndNeedSolr(): void
    {
        $template = (string)file_get_contents(self::ROOT . 'Resources/Private/Extensions/SfEventMgt/Templates/Event/Search.fluid.html');
        self::assertStringContainsString('<f:if condition="{settings.search.suggest}">', $template);
        self::assertStringContainsString('type:tx_sfeventmgt_domain_model_event', $template);

        $sets = self::ROOT . 'Configuration/Sets/';
        self::assertStringContainsString('settings.search.suggest = 1', (string)file_get_contents($sets . 'DesiderioSolrRecords/TypoScript/events.typoscript'));
        self::assertStringNotContainsString('suggest', (string)file_get_contents($sets . 'DesiderioEvents/setup.typoscript'));
    }

    #[Test]
    public function aCardHasOneTitleLinkThatCoversIt(): void
    {
        foreach (['SfEventMgt/Partials/Event/ListItem.fluid.html', 'Jobapplications/Partials/Posting/ListItem.html', 'TtAddress/Partials/ListItem.html'] as $file) {
            $template = (string)file_get_contents(self::ROOT . 'Resources/Private/Extensions/' . $file);
            self::assertStringContainsString('<d:molecule.recordCard', $template, $file);
            self::assertSame(1, substr_count($template, 'variant="title"'), $file);
            self::assertSame(1, substr_count($template, '<d:atom.link'), $file . ': the card is one link');
        }
        $css = (string)file_get_contents(self::ROOT . 'Resources/Private/Css/desiderio/20-molecules.css');
        self::assertMatchesRegularExpression('/\.d-card-link:has\([^{]+:focus-visible\) \{\s+outline: /', $css);
    }
}
