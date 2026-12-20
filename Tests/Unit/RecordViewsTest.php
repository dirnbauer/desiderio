<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use TYPO3Fluid\Fluid\Core\Component\AbstractComponentCollection;
use TYPO3Fluid\Fluid\View\TemplatePaths;
use TYPO3Fluid\Fluid\View\TemplateView;
use Webconsulting\Desiderio\Icon\IconRegistry;
use Webconsulting\Desiderio\ViewHelpers\RecordFactViewHelper;
use Webconsulting\Desiderio\ViewHelpers\SearchFactsViewHelper;

final class RecordViewsTest extends TestCase
{
    public function testAddressCanStartWithAPlaceWhenPositionAndCompanyAreMissing(): void
    {
        self::assertSame([
            ['kind' => 'place', 'value' => 'Budapest, Hungary'],
        ], SearchFactsViewHelper::decode(['place|Budapest', 'place|Hungary']));
    }

    public function testIndexPreservesTextAndCombinesThePartsOfAPlace(): void
    {
        self::assertSame([
            ['kind' => 'other', 'value' => 'old | value'],
            ['kind' => 'place', 'value' => 'Paris, France'],
            ['kind' => 'category', 'value' => 'Arts | Music'],
            ['kind' => 'other', 'value' => 'unrecognised|kept'],
            ['kind' => 'price', 'value' => '0'],
        ], SearchFactsViewHelper::decode(['old | value', 'place|Paris', 'place|France', 'category|Arts | Music', 'unrecognised|kept', 'price|0', 'date| ', '']));
    }

    public function testOnlyDisplayFactsCarryKindsInTheSearchIndex(): void
    {
        $dir = __DIR__ . '/../../Configuration/Sets/DesiderioSolrRecords/TypoScript/';
        foreach (['events', 'addresses', 'glossary', 'jobs'] as $name) {
            $source = (string)file_get_contents($dir . $name . '.typoscript');
            $parts = explode('facts_stringM {', $source);
            self::assertCount(2, $parts);
            self::assertStringNotContainsString('kinds.', $parts[0]);
            preg_match_all('/kinds\.\d+ = (\w+)/', $parts[1], $matches);
            self::assertNotEmpty($matches[1]);
            foreach ($matches[1] as $kind) {
                self::assertArrayHasKey($kind, RecordFactViewHelper::ICONS);
            }
        }
    }

    public function testIconsExistAndEveryFactHasATranslatedLabel(): void
    {
        foreach (RecordFactViewHelper::ICONS as $kind => $icon) {
            if ($icon !== '') {
                self::assertContains($icon, IconRegistry::keys());
            }
            foreach (['', 'de.', 'hu.', 'zh.'] as $prefix) {
                $file = __DIR__ . '/../../Resources/Private/Language/' . $prefix . 'search.xlf';
                self::assertStringContainsString('id="fact.' . $kind . '"', (string)file_get_contents($file));
            }
        }
    }

    public function testCardEscapesItsSlotsAndSkipsMissingFacts(): void
    {
        $view = new TemplateView();
        $context = $view->getRenderingContext();
        $context->getViewHelperResolver()->addNamespace('d', new class extends AbstractComponentCollection {
            public function getTemplatePaths(): TemplatePaths
            {
                // Let nested components resolve d: through this local collection as well.
                $paths = new class extends TemplatePaths {
                    public function getTemplateSource(?string $controller = 'Default', ?string $action = 'Default'): string
                    {
                        return str_replace(
                            'xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"',
                            '',
                            (string)parent::getTemplateSource($controller, $action),
                        );
                    }
                };
                $paths->setTemplateRootPaths([__DIR__ . '/../../Resources/Private/Components/']);

                return $paths;
            }
        });
        $context->getTemplatePaths()->setTemplateSource(<<<'HTML'
            <d:layout.recordGrid>
                <d:molecule.recordCard tag="li" headingTag="h3">
                    <f:fragment name="title"><d:atom.link href="/event" variant="title">{title}</d:atom.link></f:fragment>
                    <f:fragment name="facts">
                        <d:molecule.factList>
                            <d:molecule.fact kind="place" label="City">   </d:molecule.fact>
                            <d:molecule.fact kind="deadline" label="Deadline"><time>{title}</time></d:molecule.fact>
                        </d:molecule.factList>
                    </f:fragment>
                </d:molecule.recordCard>
            </d:layout.recordGrid>
            HTML);
        $view->assign('title', 'A & <B>');
        $html = (string)$view->render();
        self::assertStringContainsString('<h3', $html);
        self::assertSame(1, substr_count($html, 'href="/event"'));
        self::assertStringContainsString('<time>A &amp; &lt;B&gt;</time>', $html);
        self::assertStringNotContainsString('data-kind="place"', $html);
        self::assertStringNotContainsString('data-slot="record-media"', $html);
        self::assertSame(count(IconRegistry::supportedLibraries()), substr_count($html, 'data-icon-name="calendar-clock"'));
    }
}
