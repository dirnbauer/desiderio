<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Pagination\ArrayPaginator;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContext;
use Webconsulting\Desiderio\ViewHelpers\PageSizeViewHelper;

final class PageSizeTest extends TestCase
{
    #[Test]
    public function theSizesAreSortedAndIncludeTheDefault(): void
    {
        self::assertSame([20, 50, 100, 500], PageSizeViewHelper::sizes('500, 20,50,100', 20));
        self::assertSame([12, 20, 50], PageSizeViewHelper::sizes('20,50,x,-5,0', 12));
        self::assertSame([20], PageSizeViewHelper::sizes('', 20));
    }

    /** @return iterable<string, array{mixed, int}> */
    public static function choices(): iterable
    {
        yield 'offered' => ['50', 50];
        yield 'not offered' => ['5000', 20];
        yield 'nothing' => [null, 20];
        yield 'text' => ['50 OR 1', 20];
        yield 'list' => [['50'], 20];
    }

    #[Test]
    #[DataProvider('choices')]
    public function onlyAnOfferedSizeCounts(mixed $wanted, int $expected): void
    {
        self::assertSame($expected, PageSizeViewHelper::choose($wanted, [20, 50, 100, 500], 20));
    }

    #[Test]
    public function theChoiceChangesThePagesAndStaysInTheLinks(): void
    {
        $result = $this->pageSize(299, ['itemsPerPage' => '50', 'currentPage' => '6']);

        self::assertSame(6, $result['paginator']->getNumberOfPages());
        self::assertSame(6, $result['paginator']->getCurrentPageNumber());
        self::assertCount(49, [...$result['paginator']->getPaginatedItems()]);
        self::assertSame(['itemsPerPage' => 50], $result['linkArguments']);
        self::assertSame([[], ['itemsPerPage' => 50], ['itemsPerPage' => 100], ['itemsPerPage' => 500]], array_column($result['options'], 'linkArguments'));
        self::assertSame([false, true, false, false], array_column($result['options'], 'active'));
    }

    #[Test]
    public function aShortListOffersNoChoice(): void
    {
        self::assertSame([], $this->pageSize(20, [])['options']);
        self::assertCount(4, $this->pageSize(21, [])['options']);
    }

    /**
     * @param array<string, string> $arguments
     * @return array{paginator: \TYPO3\CMS\Core\Pagination\PaginatorInterface, linkArguments: array<string, int>, options: list<array{size: int, active: bool, linkArguments: array<string, int>}>}
     */
    private function pageSize(int $total, array $arguments): array
    {
        $parameters = new ExtbaseRequestParameters();
        $parameters->setArguments($arguments);
        $context = new RenderingContext();
        $context->setAttribute(ServerRequestInterface::class, new Request((new ServerRequest())->withAttribute('extbase', $parameters)));
        $viewHelper = new PageSizeViewHelper();
        $viewHelper->setRenderingContext($context);
        $viewHelper->setArguments(['paginator' => new ArrayPaginator(range(1, $total), 1, 20), 'total' => $total, 'default' => 20, 'sizes' => '20,50,100,500', 'pageArgument' => 'currentPage']);

        return $viewHelper->render();
    }
}
