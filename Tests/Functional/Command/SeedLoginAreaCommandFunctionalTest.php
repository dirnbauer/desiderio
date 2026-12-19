<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Configuration\SiteWriter;
use TYPO3\CMS\Core\Crypto\PasswordHashing\PasswordHashFactory;
use TYPO3\CMS\Core\Crypto\Random;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Command\SeedLoginAreaCommand;
use Webconsulting\Desiderio\Seeding\DataHandlerRecordWriter;

/**
 * The login area: a public login page, a page only the group may open, and
 * their translations. A second run changes nothing.
 */
final class SeedLoginAreaCommandFunctionalTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = [
        'felogin',
        'fluid_styled_content',
        'form',
        'workspaces',
    ];

    protected array $testExtensionsToLoad = [
        'webconsulting/desiderio',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/ThemeTranslations.csv');
        $this->get(ConnectionPool::class)->getConnectionForTable('pages')->insert('pages', ['uid' => 900, 'pid' => 0, 'title' => 'Home', 'slug' => '/', 'is_siteroot' => 1, 'doktype' => 1]);
        $this->get(SiteWriter::class)->write('login', [
            'rootPageId' => 900,
            'base' => 'https://login.example/',
            'languages' => [
                ['languageId' => 0, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/', 'enabled' => true],
                ['languageId' => 1, 'title' => 'Deutsch', 'locale' => 'de_AT.UTF-8', 'base' => '/de/', 'enabled' => true],
            ],
        ]);
        $this->setUpBackendUser(1);
    }

    public function testTheLoginAreaIsCreatedOnceAndTranslated(): void
    {
        putenv('DESIDERIO_DEMO_USER_PASSWORD=Correct-Horse-7-Battery');
        try {
            $this->run900();
            $first = $this->counts();
            $this->run900();
        } finally {
            putenv('DESIDERIO_DEMO_USER_PASSWORD');
        }

        self::assertSame($first, $this->counts());
        $group = $this->row('fe_groups', ['title' => 'Members']);
        $login = $this->row('pages', ['slug' => '/login', 'sys_language_uid' => 0]);
        $members = $this->row('pages', ['slug' => '/login/members', 'sys_language_uid' => 0]);
        self::assertContains((string)$login['fe_group'], ['', '0']);
        self::assertSame((string)$group['uid'], (string)$members['fe_group']);
        self::assertSame('Mitgliederbereich', $this->row('pages', ['slug' => '/login/members', 'sys_language_uid' => 1])['title']);
        self::assertSame((string)$group['uid'], (string)$this->row('pages', ['slug' => '/login/members', 'sys_language_uid' => 1])['fe_group']);

        $plugin = $this->row('tt_content', ['pid' => $login['uid'], 'CType' => 'felogin_login', 'sys_language_uid' => 0]);
        self::assertStringContainsString('getpost,login', (string)$plugin['pi_flexform']);

        $user = $this->row('fe_users', ['username' => 'demo']);
        self::assertTrue($this->get(PasswordHashFactory::class)->getDefaultHashInstance('FE')->checkPassword('Correct-Horse-7-Battery', (string)$user['password']));
    }

    public function testAMissingParentPageIsAnError(): void
    {
        self::assertSame(Command::FAILURE, $this->tester()->execute(['--parent' => '4711']));
    }

    private function run900(): void
    {
        $tester = $this->tester();
        self::assertSame(Command::SUCCESS, $tester->execute(['--parent' => '900', '--demo-user' => 'demo']), $tester->getDisplay());
        self::assertStringNotContainsString('Correct-Horse', $tester->getDisplay());
    }

    private function tester(): CommandTester
    {
        return new CommandTester(new SeedLoginAreaCommand(
            new DataHandlerRecordWriter($this->get(ConnectionPool::class)),
            $this->get(SiteFinder::class),
            new Random(),
        ));
    }

    /**
     * @return array<string, int>
     */
    private function counts(): array
    {
        $counts = [];
        foreach (['pages', 'tt_content', 'fe_users', 'fe_groups'] as $table) {
            $counts[$table] = $this->get(ConnectionPool::class)->getConnectionForTable($table)->count('*', $table, []);
        }

        return $counts;
    }

    /**
     * @param array<string, mixed> $where
     * @return array<string, int|string|null>
     */
    private function row(string $table, array $where): array
    {
        $row = $this->get(ConnectionPool::class)->getConnectionForTable($table)->select(['*'], $table, $where)->fetchAssociative();
        self::assertIsArray($row, $table);

        return array_map(static fn(mixed $value): int|string|null => is_int($value) || is_string($value) ? $value : null, $row);
    }
}
