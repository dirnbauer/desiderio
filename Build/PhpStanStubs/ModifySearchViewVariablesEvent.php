<?php

declare(strict_types=1);

namespace DERHANSEN\SfEventMgt\Event;

use Psr\Http\Message\ServerRequestInterface;

if (!class_exists(ModifySearchViewVariablesEvent::class)) {
    final class ModifySearchViewVariablesEvent
    {
        /**
         * @param array<string, mixed> $variables
         */
        public function __construct(
            private array $variables,
            private readonly ServerRequestInterface $request,
        ) {}

        /**
         * @return array<string, mixed>
         */
        public function getVariables(): array
        {
            return $this->variables;
        }

        /**
         * @param array<string, mixed> $variables
         */
        public function setVariables(array $variables): void
        {
            $this->variables = $variables;
        }

        public function getRequest(): ServerRequestInterface
        {
            return $this->request;
        }
    }
}
