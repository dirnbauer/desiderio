<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Seeding;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Seeding\DesiderioContentCleaner;

/**
 * The styleguide seed keeps elements another seeder owns, where they stood
 * (found on 2026-12-06: every styleguide seed deleted the films on 61 pages and
 * only a films:seed run afterwards put them back).
 */
final class DesiderioContentCleanerTest extends TestCase
{
    #[Test]
    public function anElementMarkedByAnotherSeederIsNotOurs(): void
    {
        self::assertTrue(DesiderioContentCleaner::isOwnedByAnotherSeeder('Seeded by sitepackage:films:seed (content-types-navigation). A reseed replaces it.'));
        self::assertTrue(DesiderioContentCleaner::isOwnedByAnotherSeeder('Seeded by webcon-templates:overview:seed (film). A reseed replaces it.'));
        self::assertFalse(DesiderioContentCleaner::isOwnedByAnotherSeeder('Seeded by desiderio:styleguide:seed (x).'));
        self::assertFalse(DesiderioContentCleaner::isOwnedByAnotherSeeder(''));
        self::assertFalse(DesiderioContentCleaner::isOwnedByAnotherSeeder('An editor note that mentions Seeded by someone'));
        self::assertFalse(DesiderioContentCleaner::isOwnedByAnotherSeeder('redaktion:hero'));
    }

    #[Test]
    public function aKeptElementReturnsBetweenTheSameSeededElements(): void
    {
        // Header (128), film (4800), transcript (4832), then the seeded elements.
        $before = [['uid' => 1, 'sorting' => 128], ['uid' => 50, 'sorting' => 4800], ['uid' => 51, 'sorting' => 4832], ['uid' => 2, 'sorting' => 4864], ['uid' => 3, 'sorting' => 5120]];
        $positions = DesiderioContentCleaner::positionsAmong($before, [50, 51]);
        self::assertSame([['uid' => 50, 'after' => 1], ['uid' => 51, 'after' => 1]], $positions);

        // The reseed writes new elements at 128, 256, 512.
        $after = [['uid' => 10, 'sorting' => 128], ['uid' => 11, 'sorting' => 256], ['uid' => 12, 'sorting' => 512]];
        self::assertSame([50 => 170, 51 => 212], DesiderioContentCleaner::sortingsFor($after, $positions));
    }

    #[Test]
    public function aKeptElementAtTheTopOrEndStaysThere(): void
    {
        $own = [['uid' => 10, 'sorting' => 256], ['uid' => 11, 'sorting' => 512]];
        self::assertSame([50 => 128], DesiderioContentCleaner::sortingsFor($own, [['uid' => 50, 'after' => 0]]));
        self::assertSame([51 => 640], DesiderioContentCleaner::sortingsFor($own, [['uid' => 51, 'after' => 5]]));
    }
}
