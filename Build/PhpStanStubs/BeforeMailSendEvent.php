<?php

declare(strict_types=1);

namespace In2code\Femanager\Event;

use Symfony\Component\Mime\Email;

if (!class_exists(BeforeMailSendEvent::class)) {
    final class BeforeMailSendEvent
    {
        /**
         * @param array<string, mixed> $variables
         */
        public function __construct(
            private readonly Email $email,
            private readonly array $variables,
        ) {}

        public function getEmail(): Email
        {
            return $this->email;
        }

        /**
         * @return array<string, mixed>
         */
        public function getVariables(): array
        {
            return $this->variables;
        }
    }
}
