<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

/**
 * Vite entries of the page shells from the built manifest.
 */
final class ViteEntryBuildFunctionalTest extends ViteEntryEmbeddingTestCase
{
    protected array $configurationToUseInTestInstance = [
        ...self::BASE_CONFIGURATION,
        'EXTENSIONS' => ['vite_asset_collector' => ['useDevServer' => '0']],
    ];

    protected function usesDevServer(): bool
    {
        return false;
    }
}
