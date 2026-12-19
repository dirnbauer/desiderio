<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use TYPO3Fluid\Fluid\Core\Component\AbstractComponentCollection;
use TYPO3Fluid\Fluid\View\TemplatePaths;
use TYPO3Fluid\Fluid\View\TemplateView;

final class NewsTemplateTest extends TestCase
{
    private static function template(string $path): string
    {
        return (string)file_get_contents(__DIR__ . '/../../Resources/Private/Extensions/News/' . $path . '.html');
    }

    public function testCardHeaderRendersAnEscapedLabelWithoutAddingAHeadingLevel(): void
    {
        // Resolve the real components locally without booting TYPO3.
        $view = new TemplateView();
        $context = $view->getRenderingContext();
        $context->getViewHelperResolver()->addNamespace('d', new class extends AbstractComponentCollection {
            public function getTemplatePaths(): TemplatePaths
            {
                $paths = new TemplatePaths();
                $paths->setTemplateRootPaths([__DIR__ . '/../../Resources/Private/Components/']);
                return $paths;
            }
        });
        $context->getTemplatePaths()->setTemplateSource(str_replace([
            'xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers"',
            'xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection"',
        ], '', self::template('Partials/General/CardHeader')));
        $view->assignMultiple(['icon' => 'file', 'title' => 'Files & <links>']);

        $html = (string)$view->render();
        self::assertStringContainsString('data-slot="card-header"', $html);
        self::assertStringContainsString('data-icon-name="file"', $html);
        self::assertStringContainsString('<span data-slot="card-title"', $html);
        self::assertStringContainsString('Files &amp; &lt;links&gt;', $html);
        self::assertStringNotContainsString('<h3', $html);
    }

    public function testArticleCardsKeepTheNewsPluginRouteAndAccessibleLinkText(): void
    {
        foreach (['Partials/List/Item' => 'newsItem', 'Templates/News/MagazineList' => 'featured'] as $path => $item) {
            $source = self::template($path);
            self::assertStringContainsString('<d:molecule.card tag="article"', $source);
            self::assertStringContainsString("itemtype: 'https://schema.org/NewsArticle'", $source);
            self::assertStringContainsString("f:uri.action(action: 'detail', controller: 'News', extensionName: 'News', pluginName: 'Pi1', pageUid: settings.detailPid, arguments: {news: " . $item . '}', $source);
            self::assertStringContainsString('<d:atom.link href="{detailUrl}"', $source);
            self::assertStringContainsString("aria-hidden: 'true', tabindex: '-1'", $source);
            self::assertStringContainsString('<span class="sr-only">{' . $item . '.title}</span>', $source);
        }
        // Content frames underline plain links; the title and action variants of the link atom opt out.
        foreach (['variant="title"', 'variant="action"'] as $variant) {
            self::assertStringContainsString($variant, self::template('Partials/List/Item'));
        }
        self::assertStringContainsString('!no-underline', (string)file_get_contents(__DIR__ . '/../../Resources/Private/Components/Atom/ControlClass/ControlClass.fluid.html'));
        self::assertStringContainsString('<d:atom.button href="{detailUrl}"', self::template('Templates/News/MagazineList'));
        self::assertStringContainsString('<n:excludeDisplayedNews', self::template('Partials/List/Item'));
    }

    public function testSearchKeepsExtbasePropertyBindingsAndLabelsWithTheSharedInputRecipe(): void
    {
        $form = self::template('Templates/News/SearchForm');
        self::assertStringContainsString('<n:searchForm object="{search}" name="search" pageUid="{settings.listPid}" method="get">', $form);
        self::assertStringContainsString('<d:atom.controlClass slot="input"', $form);
        foreach (['subject', 'minimumDate', 'maximumDate'] as $property) {
            self::assertStringContainsString('<d:atom.label for="news-' . $property . '"', $form);
            self::assertStringContainsString('<f:form.textfield id="news-' . $property . '" property="' . $property . '"', $form);
        }
        self::assertSame(2, substr_count($form, 'type="date"'));
        self::assertSame(3, substr_count($form, 'class="{inputClass -> f:format.trim()}"'));
        self::assertStringContainsString('<d:atom.button type="submit"', $form);
    }

    public function testFilterLinksKeepTheNewsDemandAndCountHelpers(): void
    {
        foreach (['Category' => 'categories: category.item.uid', 'Tag' => 'tags: tag'] as $type => $demand) {
            $source = self::template('Templates/' . $type . '/List');
            self::assertStringContainsString('n:' . strtolower($type) . '.count(', $source);
            self::assertStringContainsString('f:uri.page(pageUid: settings.listPid, additionalParams: {tx_news_pi1: {overwriteDemand: {' . $demand . '}}}', $source);
            self::assertStringContainsString('partial="General/FilterLink"', $source);
        }
        $taxonomy = self::template('Partials/Taxonomy');
        self::assertStringContainsString('<d:atom.link typolink="{category.shortcut}"', $taxonomy);
        self::assertStringContainsString('<f:if condition="{settings.listPid}">', $taxonomy);
        self::assertStringContainsString('href="{tagUrl}"', $taxonomy);
        self::assertStringContainsString('overwriteDemand: {year: year, month: month}', self::template('Templates/News/DateMenu'));
    }

    public function testLoadMoreButtonPreservesTheProgressiveEnhancementHooks(): void
    {
        $source = self::template('Partials/List/LoadMore');
        self::assertStringContainsString('data-news-loadmore="actions" hidden', $source);
        self::assertStringContainsString('<d:atom.button type="button" variant="outline"', $source);
        self::assertStringContainsString("data-news-loadmore: 'trigger', aria-controls: loadMoreId", $source);
        self::assertStringContainsString('data-news-loadmore="counter"', $source);
        self::assertStringContainsString('aria-live="polite"', $source);
        self::assertStringContainsString('a[href]:not([tabindex="-1"])', $source);
    }

    public function testDetailMediaAndRelatedLinksRetainPluginTargetsAndLightboxSettings(): void
    {
        $detail = self::template('Templates/News/Detail');
        self::assertStringContainsString('<n:simplePrevNext', $detail);
        foreach (['paginated.prev', 'paginated.next', 'related'] as $record) {
            self::assertStringContainsString('pageUid: settings.detailPid, arguments: {news: ' . $record . '}', $detail);
        }
        self::assertStringContainsString('<d:atom.link href="{relatedFile.originalResource.publicUrl}" external="{true}"', $detail);
        self::assertStringContainsString('target="{n:targetLink(link: relatedLink.uri)}"', $detail);
        $image = self::template('Partials/Detail/MediaImage');
        self::assertStringContainsString('target="{n:targetLink(link: mediaElement.link)}"', $image);
        self::assertStringContainsString('rel="{settings.detail.media.image.lightbox.rel}"', $image);
        self::assertStringContainsString('<d:atom.image image="{mediaElement}" alt="{mediaElement.alternative}"', $image);
    }
}
