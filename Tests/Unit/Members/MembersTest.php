<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Members;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\EventListener\MemberMailLanguage;
use Webconsulting\Desiderio\ViewHelpers\Member\LoginPageViewHelper;

final class MembersTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../../';

    #[Test]
    public function theLoginPageComesFromTheSettingOrTheErrorHandler(): void
    {
        $site = ['errorHandling' => [
            ['errorCode' => 404, 'loginRedirectTarget' => 't3://page?uid=1'],
            ['errorCode' => '403', 'loginRedirectTarget' => 't3://page?uid=7'],
        ]];

        self::assertSame('12', LoginPageViewHelper::target('12', $site));
        self::assertSame('t3://page?uid=7', LoginPageViewHelper::target('', $site));
        self::assertSame('', LoginPageViewHelper::target('', []));
        self::assertSame('', LoginPageViewHelper::target(null, ['errorHandling' => 'broken']));
    }

    #[Test]
    public function aMailLinkKeepsOnlyTheArgumentsOfThePlugin(): void
    {
        self::assertSame(
            ['tx_femanager_registration' => ['action' => 'confirmCreateRequest', 'user' => '5']],
            MemberMailLanguage::pluginArguments('https://example.org/join/?tx_femanager_registration%5Baction%5D=confirmCreateRequest&tx_femanager_registration%5Buser%5D=5&cHash=abc&foo=bar'),
        );
    }

    /**
     * The profile form accepts no picture, so the set leaves no folder for one,
     * and femanager checks the username on registration only.
     */
    #[Test]
    public function theSetClosesWhatFemanagerLeavesOpen(): void
    {
        self::assertMatchesRegularExpression("/uploadFolder: ''/", $this->read('Configuration/Sets/DesiderioMembers/settings.yaml'));
        $typoScript = $this->read('Configuration/Sets/DesiderioMembers/setup.typoscript');
        self::assertStringContainsString('femanager_validation >', $typoScript);
        self::assertStringContainsString('feManagerStateSelection >', $typoScript);
        self::assertMatchesRegularExpression('/edit \{\s+validation \{.*?uniqueInDb = 1/s', $typoScript);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function languages(): iterable
    {
        yield 'de' => ['de'];
        yield 'zh' => ['zh'];
        yield 'hu' => ['hu'];
    }

    #[Test]
    #[DataProvider('languages')]
    public function everyLabelIsTranslatedAndKeepsItsPlaceholders(string $language): void
    {
        $sources = $this->segments('members.xlf');
        $translations = $this->segments($language . '.members.xlf');

        self::assertSame(array_keys($sources), array_keys($translations));
        foreach ($translations as $id => $segment) {
            self::assertSame($sources[$id]['source'], $segment['source'], $id);
            self::assertNotSame('', $segment['target'], $id);
            self::assertEqualsCanonicalizing($this->placeholders($segment['source']), $this->placeholders($segment['target']), $id);
        }
    }

    #[Test]
    public function memberLabelsRenderWithIcuInEveryLanguage(): void
    {
        foreach ([
            'en' => ['Email', 'One member', '2 members'],
            'de' => ['E-Mail', 'Ein Mitglied', '2 Mitglieder'],
            'zh' => ['电子邮箱', '1 位会员', '2 位会员'],
            'hu' => ['E-mail-cím', 'Egy tag', '2 tag'],
        ] as $language => [$email, $one, $two]) {
            $segments = $this->segments($language === 'en' ? 'members.xlf' : $language . '.members.xlf');
            $column = $language === 'en' ? 'source' : 'target';
            self::assertSame($email, $segments['field.email'][$column]);
            foreach ([1 => $one, 2 => $two] as $count => $expected) {
                $arguments = ['count' => $count, 'name' => 'Alex', 'format' => 'MM/DD/YYYY', 'date' => '01/31/2027'];
                foreach ($segments as $id => $segment) {
                    $pattern = $segment[$column];
                    if (!str_contains($pattern, '{')) {
                        continue;
                    }
                    $rendered = \MessageFormatter::formatMessage($language, $pattern, $arguments);
                    self::assertIsString($rendered, $language . '.' . $id);
                    self::assertStringNotContainsString('{', $rendered, $language . '.' . $id);
                    if ($id === 'list.count') {
                        self::assertSame($expected, $rendered);
                    }
                }
            }
        }
    }

    #[Test]
    public function everyLabelTheTemplatesNameExists(): void
    {
        $text = $this->read('Configuration/Sets/DesiderioMembers/setup.typoscript');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . 'Resources/Private/Extensions/Femanager', \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            self::assertInstanceOf(\SplFileInfo::class, $file);
            $text .= (string)file_get_contents($file->getPathname());
        }
        preg_match_all('/members\.xlf:([A-Za-z]+(?:\.[A-Za-z]+)+)/', $text, $matches);

        self::assertGreaterThan(50, count($matches[1]));
        self::assertSame([], array_values(array_diff($matches[1], array_keys($this->segments('members.xlf')))));
    }

    /**
     * Registration and profile share one set of groups. A field in no group
     * still has to show: it belongs to the group of the others.
     */
    #[Test]
    public function registrationAndProfileShareTheGroupsOfFields(): void
    {
        foreach (['New/New', 'Edit/Edit'] as $template) {
            self::assertStringContainsString('partial="Member/Sections"', $this->read('Resources/Private/Extensions/Femanager/Templates/' . $template . '.fluid.html'));
        }

        $sections = $this->read('Resources/Private/Extensions/Femanager/Partials/Member/Sections.fluid.html');
        self::assertSame(1, preg_match("/others: 1, names: \\{([^}]+)\\}/", $sections, $known));
        preg_match_all("/'([A-Za-z]+)'/", $known[1], $known);
        $grouped = [];
        preg_match_all("/(?:names: |contactFields\" value=\")\\{(0: '[^}]+)\\}/", str_replace('others: 1, names:', '', $sections), $groups);
        foreach ($groups[1] as $group) {
            preg_match_all("/'([A-Za-z]+)'/", $group, $names);
            $grouped = [...$grouped, ...$names[1]];
        }
        self::assertEqualsCanonicalizing($known[1], array_values(array_unique($grouped)));
    }

    private function read(string $file): string
    {
        return (string)file_get_contents(self::ROOT . $file);
    }

    /**
     * @return array<string, array{source: string, target: string}>
     */
    private function segments(string $file): array
    {
        $document = simplexml_load_string($this->read('Resources/Private/Language/' . $file));
        self::assertInstanceOf(\SimpleXMLElement::class, $document);
        $segments = [];
        foreach ($document->file->unit as $unit) {
            $segments[(string)$unit['id']] = ['source' => (string)$unit->segment->source, 'target' => (string)$unit->segment->target];
        }

        return $segments;
    }

    /**
     * @return list<string>
     */
    private function placeholders(string $label): array
    {
        preg_match_all('/\{([a-z0-9]+)[},]/i', $label, $matches);

        return array_values(array_unique($matches[1]));
    }
}
