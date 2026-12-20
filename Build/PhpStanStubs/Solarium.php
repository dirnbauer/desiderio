<?php

declare(strict_types=1);

/**
 * The parts of solarium/solarium that PostLongSolrRequest and its test use.
 * Solr is optional: without EXT:solr the package is not installed.
 */

namespace Solarium\Core\Client {
    class Endpoint {}

    class Request
    {
        public const METHOD_GET = 'GET';
        public const METHOD_POST = 'POST';
        public const CONTENT_TYPE_APPLICATION_X_WWW_FORM_URLENCODED = 'application/x-www-form-urlencoded';

        public function getMethod(): ?string
        {
            return null;
        }

        public function setMethod(string $method): self
        {
            return $this;
        }

        public function getParam(string $key): mixed
        {
            return null;
        }

        public function addParam(string $key, mixed $value, bool $overwrite = false): self
        {
            return $this;
        }

        public function clearParams(): self
        {
            return $this;
        }

        public function getQueryString(): string
        {
            return '';
        }

        public function getRawData(): ?string
        {
            return null;
        }

        public function setRawData(?string $data): self
        {
            return $this;
        }

        /** @param array<string, string>|null $params */
        public function setContentType(string $contentType, ?array $params = null): self
        {
            return $this;
        }
    }
}

namespace Solarium\Core\Event {
    use Solarium\Core\Client\Endpoint;
    use Solarium\Core\Client\Request;

    class PreExecuteRequest
    {
        public function __construct(protected Request $request, protected Endpoint $endpoint) {}

        public function getRequest(): Request
        {
            return $this->request;
        }
    }
}
