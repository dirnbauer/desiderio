<?php

declare(strict_types=1);

namespace ITX\Jobapplications\Event;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;

if (!class_exists(BeforeApplicationProcessedEvent::class)) {
    final class BeforeApplicationProcessedEvent
    {
        public function __construct(
            private readonly AbstractEntity $application,
            private readonly ?AbstractEntity $posting,
            private readonly RequestInterface $request,
            private ?ResponseInterface $response = null,
        ) {}

        public function getApplication(): AbstractEntity
        {
            return $this->application;
        }

        public function getPosting(): ?AbstractEntity
        {
            return $this->posting;
        }

        public function getRequest(): RequestInterface
        {
            return $this->request;
        }

        public function setResponse(ResponseInterface $response): void
        {
            $this->response = $response;
        }

        public function getResponse(): ?ResponseInterface
        {
            return $this->response;
        }
    }
}
