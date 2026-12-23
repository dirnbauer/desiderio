<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\PageTitle\PageTitleProviderManager;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\Page\PageInformation;
use Webconsulting\Desiderio\Theme\BreadcrumbTitle;

final class BreadcrumbTitleTest extends TestCase
{
    public function testDisplayNameIsScopedToTheRenderedPageAndNotReplacedBySeoCopy(): void
    {
        $providers = $this->createMock(PageTitleProviderManager::class);
        $providers->expects($this->never())->method('getTitle');
        $titles = new BreadcrumbTitle($providers);
        $page = new PageInformation();
        $request = (new ServerRequest())->withAttribute('frontend.page.information', $page);
        $titles->set($page, '  Tisch & Stuhl  ');
        $titles->set($page, '  ');

        self::assertSame('Tisch & Stuhl', $titles->render('', [], $request));
        self::assertSame('', $titles->render('', [], $request->withAttribute('frontend.page.information', new PageInformation())));
    }

    /** @return iterable<string, array{bool, string, string}> */
    public static function titles(): iterable
    {
        yield 'list keeps navigation label' => [false, 'Some teaser', ''];
        yield 'plugin provides record title' => [true, '  KI im Rathaus ', 'KI im Rathaus'];
        yield 'page title falls back to navigation' => [true, 'Events', ''];
        yield 'page SEO title falls back to navigation' => [true, 'All events in 2027', ''];
        yield 'missing record' => [true, '', ''];
    }

    #[DataProvider('titles')]
    public function testOnlyDynamicProviderTitlesReplaceTheMenuLabel(bool $ownsHeading, string $title, string $expected): void
    {
        $page = new PageInformation();
        $page->setPageRecord(['title' => 'Events', 'seo_title' => 'All events in 2027']);
        $renderer = self::createStub(ContentObjectRenderer::class);
        $renderer->data = ['ownsHeading' => $ownsHeading];
        $request = (new ServerRequest())
            ->withAttribute('frontend.page.information', $page)
            ->withAttribute('currentContentObject', $renderer);
        $providers = $this->createMock(PageTitleProviderManager::class);
        $providers->expects($ownsHeading ? $this->once() : $this->never())->method('getTitle')->with($request)->willReturn($title);

        self::assertSame($expected, (new BreadcrumbTitle($providers))->render('', [], $request));
    }
}
