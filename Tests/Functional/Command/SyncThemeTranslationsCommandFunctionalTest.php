<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Command\SyncThemeTranslationsCommand;

/**
 * Page translations made before the theme fields became `l10n_mode`
 * exclude kept their own (mostly empty) preset, so translated pages
 * rendered the site's default preset. The command copies the default
 * page's theme fields to its live translations through the DataHandler.
 */
final class SyncThemeTranslationsCommandFunctionalTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = [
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
        $this->setUpBackendUser(1);
    }

    public function testThemeFieldsAreTheSameInEveryLanguage(): void
    {
        self::assertSame(
            ['tx_desiderio_h1_sronly', 'tx_desiderio_shadcn_preset'],
            SyncThemeTranslationsCommand::themeFields()
        );
    }

    public function testADryRunListsTheDifferencesAndWritesNothing(): void
    {
        $tester = $this->tester();

        self::assertSame(Command::SUCCESS, $tester->execute(['--dry-run' => true]));
        $display = $this->squash($tester->getDisplay());

        self::assertStringContainsString('4 value(s) on 2 page(s) would follow', $display);
        self::assertStringContainsString('(empty) → b0', $display);
        self::assertStringContainsString('ember → forest', $display);
        self::assertSame(['', ''], [$this->field(2, 'tx_desiderio_shadcn_preset'), $this->field(3, 'tx_desiderio_shadcn_preset')]);
        self::assertSame('ember', $this->field(5, 'tx_desiderio_shadcn_preset'));
    }

    public function testTranslationsFollowTheirDefaultPageAndASecondRunFindsNothing(): void
    {
        $tester = $this->tester();

        self::assertSame(Command::SUCCESS, $tester->execute([]), $tester->getDisplay());
        self::assertStringContainsString('4 value(s) on 2 page(s) now follow', $this->squash($tester->getDisplay()));

        // Hidden translations are translations too.
        self::assertSame(['b0', 'b0'], [$this->field(2, 'tx_desiderio_shadcn_preset'), $this->field(3, 'tx_desiderio_shadcn_preset')]);
        self::assertSame(['1', '1'], [$this->field(2, 'tx_desiderio_h1_sronly'), $this->field(3, 'tx_desiderio_h1_sronly')]);
        // A page with its own preset keeps it, in every language.
        self::assertSame(['forest', 'forest'], [$this->field(4, 'tx_desiderio_shadcn_preset'), $this->field(5, 'tx_desiderio_shadcn_preset')]);
        // Pages that agree already and deleted translations stay as they are.
        self::assertSame('', $this->field(7, 'tx_desiderio_shadcn_preset'));
        self::assertSame('aurora', $this->field(8, 'tx_desiderio_shadcn_preset'));

        $second = $this->tester();
        self::assertSame(Command::SUCCESS, $second->execute([]));
        self::assertStringContainsString('All page translations follow their default page', $this->squash($second->getDisplay()));
    }

    private function tester(): CommandTester
    {
        return new CommandTester($this->get(SyncThemeTranslationsCommand::class));
    }

    private function field(int $uid, string $field): string
    {
        $queryBuilder = $this->get(ConnectionPool::class)->getQueryBuilderForTable('pages');
        $queryBuilder->getRestrictions()->removeAll();
        $value = $queryBuilder->select($field)->from('pages')
            ->where($queryBuilder->expr()->eq('uid', $uid))
            ->executeQuery()->fetchOne();
        return is_scalar($value) ? (string)$value : '';
    }

    private function squash(string $display): string
    {
        return (string)preg_replace('/\s+/', ' ', $display);
    }
}
