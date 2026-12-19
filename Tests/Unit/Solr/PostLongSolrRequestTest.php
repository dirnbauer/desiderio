<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Solr;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Solarium\Core\Client\Endpoint;
use Solarium\Core\Client\Request;
use Solarium\Core\Event\PreExecuteRequest;
use Webconsulting\Desiderio\EventListener\PostLongSolrRequest;

final class PostLongSolrRequestTest extends TestCase
{
    protected function setUp(): void
    {
        if (!class_exists(PreExecuteRequest::class)) {
            self::markTestSkipped('EXT:solr is not installed.');
        }
    }

    #[Test]
    public function aLongQueryIsSentAsPost(): void
    {
        $request = $this->request(str_repeat('a', PostLongSolrRequest::MAX_QUERY_STRING_LENGTH));
        $query = $request->getQueryString();
        (new PostLongSolrRequest())(new PreExecuteRequest($request, new Endpoint()));

        self::assertSame(Request::METHOD_POST, $request->getMethod());
        self::assertSame($query, $request->getRawData());
        self::assertSame('', $request->getQueryString());
    }

    #[Test]
    public function aShortQueryStaysGet(): void
    {
        $request = $this->request('typo3');
        (new PostLongSolrRequest())(new PreExecuteRequest($request, new Endpoint()));

        self::assertSame(Request::METHOD_GET, $request->getMethod());
        self::assertSame('q=typo3', $request->getQueryString());
    }

    private function request(string $query): Request
    {
        $request = new Request();
        $request->setMethod(Request::METHOD_GET);
        $request->addParam('q', $query);

        return $request;
    }
}
