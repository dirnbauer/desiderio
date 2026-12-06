<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * BackendUserAuthentication::setWorkspace() stores the workspace on the user's
 * record (be_users.workspace_id). On the shared command-line user (_cli_) every
 * other command-line process then starts in that workspace and writes drafts
 * there (lab, 2026-12-06). Commands switch with setTemporaryWorkspace(), in
 * their own process only.
 */
final class NoStoredWorkspaceSwitchTest extends TestCase
{
    public function testNoClassStoresAWorkspaceOnTheBackendUser(): void
    {
        $found = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(__DIR__ . '/../../Classes', \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'php') {
                continue;
            }
            foreach (token_get_all((string)file_get_contents($file->getPathname())) as $index => $token) {
                if (is_array($token) && $token[0] === T_STRING && $token[1] === 'setWorkspace') {
                    $found[] = basename($file->getPathname()) . ':' . $token[2];
                }
            }
        }

        self::assertSame([], $found, 'use setTemporaryWorkspace(): setWorkspace() stores the workspace on the shared backend user');
    }
}
