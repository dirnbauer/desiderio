<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

final readonly class Employer
{
    public function __construct(
        public string $name,
        public string $website = '',
        public string $logo = '',
    ) {}
}
