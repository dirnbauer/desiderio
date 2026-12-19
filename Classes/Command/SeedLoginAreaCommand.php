<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use TYPO3\CMS\Backend\Utility\BackendUtility;
use TYPO3\CMS\Core\Core\Bootstrap;
use TYPO3\CMS\Core\Crypto\Random;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Exception\SiteNotFoundException;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\SiteFinder;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use Webconsulting\Desiderio\Data\LoginAreaTexts;
use Webconsulting\Desiderio\Seeding\DataHandlerRecordWriter;

/**
 * Sets up a login area for website users (fe_users) with EXT:felogin: a login
 * page, a page for members only, a folder for the users and their group.
 * Runs as often as needed; texts an editor changed are only replaced with
 * --reset-content.
 */
#[AsCommand(
    name: 'desiderio:login:seed-pages',
    description: 'Create a login page, a protected member page, a user folder and a user group (fe_users).'
)]
final class SeedLoginAreaCommand extends Command
{
    private const string GROUP = 'Members';

    /** felogin takes the last target it finds unless this is set, so the page the visitor asked for would lose to the member page. */
    private const array FIRST_TARGET_WINS = ['redirectFirstMethod' => '1'];

    public function __construct(
        private readonly DataHandlerRecordWriter $writer,
        private readonly SiteFinder $siteFinder,
        private readonly Random $random,
        private readonly ConnectionPool $connectionPool,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('parent', null, InputOption::VALUE_REQUIRED, 'Uid of the page that gets the login page as a subpage, for example the root page of the site')
            ->addOption('behind', null, InputOption::VALUE_REQUIRED, 'Uid of a subpage of --parent. The menu shows the login page behind it')
            ->addOption('demo-user', null, InputOption::VALUE_REQUIRED, 'Also create this website user. Its password comes from DESIDERIO_DEMO_USER_PASSWORD or is generated and shown once')
            ->addOption('reset-content', null, InputOption::VALUE_NONE, 'Also rewrite the texts of elements that exist already');
        ProductionContextGuard::addOption($this);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if (!ProductionContextGuard::allows($input, $io)) {
            return self::FAILURE;
        }
        if (!ExtensionManagementUtility::isLoaded('felogin')) {
            $io->error('EXT:felogin is not installed. Run: composer require typo3/cms-felogin');
            return self::FAILURE;
        }
        $parentOption = $input->getOption('parent');
        $parent = is_numeric($parentOption) ? (int)$parentOption : 0;
        $parentRow = $parent > 0 ? BackendUtility::getRecord('pages', $parent, 'uid,slug') : null;
        if ($parentRow === null) {
            $io->error('Name an existing page with --parent=<uid>.');
            return self::FAILURE;
        }
        try {
            $site = $this->siteFinder->getSiteByPageId($parent);
        } catch (SiteNotFoundException) {
            $io->error(sprintf('Page %d does not belong to a site.', $parent));
            return self::FAILURE;
        }

        Bootstrap::initializeBackendAuthentication();
        $parentSlug = is_string($parentRow['slug'] ?? null) ? rtrim($parentRow['slug'], '/') : '';
        $reset = $input->getOption('reset-content') === true;

        $folder = $this->writer->upsert('pages', ['pid' => $site->getRootPageId(), 'slug' => '/website-users', 'sys_language_uid' => 0], [
            'title' => 'Website users',
            'doktype' => 254,
            'hidden' => 0,
            'nav_hide' => 1,
        ]);
        $group = $this->writer->upsert('fe_groups', ['pid' => $folder, 'title' => self::GROUP], ['hidden' => 0]);

        $loginPage = $this->page($site, $parent, $parentSlug . '/login', 'login', ['no_index' => 1]);
        $memberPage = $this->page($site, $loginPage, $parentSlug . '/login/members', 'member', ['no_index' => 1, 'fe_group' => (string)$group]);

        $behind = $input->getOption('behind');
        if (is_numeric($behind)) {
            $this->writer->moveBehind('pages', $loginPage, (int)$behind);
        }

        $loginElements = [];
        $loginElements[] = $this->element($site, $loginPage, 'desiderio_headersection', static fn(array $text): array => [
            'header' => $text['loginTitle'],
            'eyebrow' => $text['loginEyebrow'],
            'subheadline' => $text['loginText'],
            'variant' => 'left',
        ], $reset);
        $loginElements[] = $this->element($site, $loginPage, 'felogin_login', static fn(): array => [], $reset, [
            'sDEF' => ['pages' => (string)$folder, 'showForgotPassword' => '1', 'showPermaLogin' => '0'],
            's_redirect' => [...self::FIRST_TARGET_WINS, 'redirectMode' => 'getpost,login', 'redirectPageLogin' => (string)$memberPage],
        ]);
        $this->correctRedirect($loginElements[1], $memberPage);
        $this->writer->sort('tt_content', $loginPage, $loginElements);

        $memberElements = [];
        $memberElements[] = $this->element($site, $memberPage, 'desiderio_headersection', static fn(array $text): array => [
            'header' => $text['memberTitle'],
            'eyebrow' => $text['memberEyebrow'],
            'subheadline' => $text['memberText'],
            'variant' => 'left',
        ], $reset);
        $memberElements[] = $this->element($site, $memberPage, 'desiderio_textmedia', static fn(array $text): array => [
            'header' => $text['helpTitle'],
            'content' => $text['helpText'],
        ], $reset);
        $memberElements[] = $this->element($site, $memberPage, 'felogin_login', static fn(): array => [], $reset, [
            'sDEF' => ['pages' => (string)$folder],
            's_redirect' => ['redirectMode' => 'logout', 'redirectPageLogout' => (string)$loginPage],
        ]);
        $this->writer->sort('tt_content', $memberPage, $memberElements);

        $userName = $input->getOption('demo-user');
        if (is_string($userName) && $userName !== '') {
            $this->demoUser($io, $folder, $group, $userName);
        }

        $io->success('The login area is ready.');
        $io->definitionList(
            ['Login page' => sprintf('%d (%s/login)', $loginPage, $parentSlug)],
            ['Member page' => sprintf('%d (%s/login/members)', $memberPage, $parentSlug)],
            ['User folder' => (string)$folder],
            ['User group' => sprintf('%d (%s)', $group, self::GROUP)],
        );
        $io->section('Send visitors from protected pages to the login (config.yaml of the site)');
        $io->writeln(implode("\n", [
            'errorHandling:',
            '  -',
            '    errorCode: 403',
            '    errorHandler: PHP',
            '    errorPhpClassFQCN: TYPO3\CMS\Core\Error\PageErrorHandler\RedirectLoginErrorHandler',
            sprintf('    loginRedirectTarget: \'t3://page?uid=%d\'', $loginPage),
            '    loginRedirectParameter: return_url',
        ]));
        $io->section('Show the login button in the page header (settings.yaml of the site, optional)');
        $io->writeln([sprintf('desiderio.login.pageId: \'%d\'', $loginPage), sprintf('desiderio.login.memberPageId: \'%d\'', $memberPage)]);

        return self::SUCCESS;
    }

    /**
     * @param 'login'|'member' $kind
     * @param array<string, int|string> $fields
     */
    private function page(Site $site, int $pid, string $slug, string $kind, array $fields): int
    {
        $values = static fn(array $text): array => [
            'title' => $text[$kind . 'Title'],
            'nav_title' => $kind === 'login' ? $text['loginNavigation'] : '',
            'description' => $text[$kind . 'Text'],
            'hidden' => 0,
            'tx_desiderio_h1_sronly' => 1,
        ];
        $identity = ['pid' => $pid, 'slug' => $slug, 'sys_language_uid' => 0];
        $texts = LoginAreaTexts::all();
        $uid = $this->writer->find('pages', $identity)
            ?? $this->writer->upsert('pages', $identity, ['doktype' => 1, ...$values($texts['en'])]);
        $this->writer->upsert('pages', $identity, $fields);
        foreach ($this->translations($site) as $languageId => $text) {
            if ($this->writer->find('pages', ['l10n_parent' => $uid, 'sys_language_uid' => $languageId]) === null) {
                $this->writer->translate('pages', $uid, $pid, $languageId, ['slug' => $slug, ...$values($text)]);
            }
        }

        return $uid;
    }

    /**
     * @param \Closure(array<string, string>): array<string, string> $values
     * @param array<string, array<string, string>> $flexForm Sheet => setting => value
     */
    private function element(Site $site, int $pid, string $cType, \Closure $values, bool $reset, array $flexForm = []): int
    {
        $identity = ['pid' => $pid, 'CType' => $cType, 'sys_language_uid' => 0];
        $fields = ['colPos' => 0];
        foreach ($flexForm as $sheet => $settings) {
            foreach ($settings as $name => $value) {
                $fields['pi_flexform']['data'][$sheet]['lDEF']['settings.' . $name]['vDEF'] = $value;
            }
        }
        $uid = $this->writer->find('tt_content', $identity);
        if ($uid === null || $reset) {
            $uid = $this->writer->upsert('tt_content', $identity, [...$fields, ...$values(LoginAreaTexts::all()['en'])]);
        }
        foreach ($this->translations($site) as $languageId => $text) {
            $exists = $this->writer->find('tt_content', ['l18n_parent' => $uid, 'sys_language_uid' => $languageId]) !== null;
            if (!$exists || $reset) {
                $this->writer->translate('tt_content', $uid, $pid, $languageId, ['CType' => $cType, ...$fields, ...$values($text)]);
            }
        }

        return $uid;
    }

    /**
     * Up to version 4.44 this command left out redirectFirstMethod, and every
     * login ended on the member page. Login elements that still hold exactly
     * those redirect settings get the missing one, all others stay as they are.
     */
    private function correctRedirect(int $uid, int $memberPage): void
    {
        $seeded = ['settings.redirectMode' => 'getpost,login', 'settings.redirectPageLogin' => (string)$memberPage];
        $connection = $this->connectionPool->getConnectionForTable('tt_content');
        $rows = [
            ...$connection->select(['uid', 'pi_flexform'], 'tt_content', ['uid' => $uid])->fetchAllAssociative(),
            ...$connection->select(['uid', 'pi_flexform'], 'tt_content', ['l18n_parent' => $uid, 'deleted' => 0, 't3ver_wsid' => 0])->fetchAllAssociative(),
        ];
        foreach ($rows as $row) {
            $flexForm = is_string($row['pi_flexform']) ? GeneralUtility::xml2array($row['pi_flexform']) : null;
            $redirect = is_array($flexForm) ? ($flexForm['data']['s_redirect']['lDEF'] ?? null) : null;
            if (!is_array($redirect) || !is_numeric($row['uid'])) {
                continue;
            }
            $current = array_map(static fn(mixed $field): mixed => is_array($field) ? ($field['vDEF'] ?? null) : null, $redirect);
            ksort($current);
            if ($current !== $seeded) {
                continue;
            }
            $this->writer->upsert('tt_content', ['uid' => (int)$row['uid']], [
                'pi_flexform' => ['data' => ['s_redirect' => ['lDEF' => ['settings.redirectFirstMethod' => ['vDEF' => self::FIRST_TARGET_WINS['redirectFirstMethod']]]]]],
            ]);
        }
    }

    /**
     * @return array<int, array<string, string>> Language id => texts, for every further language of the site we have texts for
     */
    private function translations(Site $site): array
    {
        $translations = [];
        $texts = LoginAreaTexts::all();
        foreach ($site->getAllLanguages() as $language) {
            $code = $language->getLocale()->getLanguageCode();
            if ($language->getLanguageId() > 0 && isset($texts[$code])) {
                $translations[$language->getLanguageId()] = $texts[$code];
            }
        }

        return $translations;
    }

    private function demoUser(SymfonyStyle $io, int $folder, int $group, string $userName): void
    {
        $identity = ['pid' => $folder, 'username' => $userName];
        if ($this->writer->find('fe_users', $identity) !== null) {
            $io->note(sprintf('The user "%s" exists already and keeps the password.', $userName));
            return;
        }
        $configured = getenv('DESIDERIO_DEMO_USER_PASSWORD');
        $password = is_string($configured) && $configured !== ''
            ? $configured
            : $this->random->generateRandomPassword(['length' => 20, 'upperCaseCharacters' => true, 'lowerCaseCharacters' => true, 'digitCharacters' => true, 'specialCharacters' => true]);
        $this->writer->upsert('fe_users', $identity, [
            'password' => $password,
            'usergroup' => (string)$group,
            'email' => $userName . '@example.com',
        ]);
        $io->writeln($password === $configured
            ? sprintf('User "%s" created with the password from DESIDERIO_DEMO_USER_PASSWORD.', $userName)
            : sprintf('User "%s" created. Password, shown only now: %s', $userName, $password));
    }
}
