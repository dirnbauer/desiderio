<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\EventListener;

use Solarium\Core\Client\Request;
use Solarium\Core\Event\PreExecuteRequest;
use TYPO3\CMS\Core\Attribute\AsEventListener;

/**
 * Sends a long Solr query as POST. Every facet adds to the query string, and
 * the Jetty server of Solr answers 414 once the request line and the headers
 * exceed 8 KB. EXT:solr has a switch for this, "enablePostBigRequest", which is
 * off by default and converts every query above 1 KB. Short queries stay GET
 * here, because only those can be cached between TYPO3 and Solr.
 */
final readonly class PostLongSolrRequest
{
    public const int MAX_QUERY_STRING_LENGTH = 4096;

    #[AsEventListener('desiderio/post-long-solr-request', event: PreExecuteRequest::class)]
    public function __invoke(PreExecuteRequest $event): void
    {
        $request = $event->getRequest();
        if ($request->getMethod() !== Request::METHOD_GET) {
            return;
        }
        $query = $request->getQueryString();
        if (strlen($query) <= self::MAX_QUERY_STRING_LENGTH) {
            return;
        }
        $charset = $request->getParam('ie');
        $request->setMethod(Request::METHOD_POST);
        $request->setContentType(Request::CONTENT_TYPE_APPLICATION_X_WWW_FORM_URLENCODED, ['charset' => is_string($charset) ? $charset : 'utf-8']);
        $request->setRawData($query);
        $request->clearParams();
    }
}
