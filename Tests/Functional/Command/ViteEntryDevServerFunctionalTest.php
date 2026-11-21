<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

/**
 * Vite entries of the page shells through the development server.
 */
final class ViteEntryDevServerFunctionalTest extends ViteEntryEmbeddingTestCase
{
    protected array $configurationToUseInTestInstance = [
        ...self::BASE_CONFIGURATION,
        'EXTENSIONS' => ['vite_asset_collector' => ['useDevServer' => '1']],
    ];

    protected function usesDevServer(): bool
    {
        return true;
    }
}
