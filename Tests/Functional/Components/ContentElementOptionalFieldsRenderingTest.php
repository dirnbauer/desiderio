<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Components;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Configuration\SiteWriter;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequestContext;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use Webconsulting\Desiderio\Command\SeedElementLibraryCommand;
use Webconsulting\Desiderio\Data\ContentBlockDefinitionRegistry;

/**
 * Renders every Desiderio content element through the element preview page
 * type in three states and checks the frontend HTML of each:
 *
 *  - filled:   the seeded element library record (all demo values),
 *  - bare:     a record that carries nothing but its CType,
 *  - stripped: the library record without any file reference or link.
 *
 * Each state must render (HTTP 200, no exception) and must not produce
 * markup that breaks assistive technology: unresolved Fluid, duplicate ids,
 * ARIA or label references to missing ids, images without an alt attribute,
 * visible empty headings, landmarks or regions whose label is blank, frames
 * without a title or without a source, embedded frames with a non-http(s)
 * source, class modifiers cut off by an empty value ("grid--cols-"), list
 * items without content.
 *
 * Empty records and entries without a file or link must not leave an empty
 * landmark, table or keyboard stop. An empty navigation section would still
 * reserve vertical space even if its navigation landmark were hidden.
 *
 * Set DESIDERIO_DUMP_RENDERS=/some/dir to also write every render to
 * <dir>/<state>/<CType>.html for manual review.
 */
final class ContentElementOptionalFieldsRenderingTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces', 'rte_ckeditor'];

    protected array $testExtensionsToLoad = [
        'friendsoftypo3/content-blocks',
        'friendsoftypo3/visual-editor',
        'praetorius/vite-asset-collector',
        'webconsulting/visual-editor-enhancements',
        'webconsulting/desiderio',
    ];

    protected array $configurationToUseInTestInstance = [
        'FE' => ['cacheHash' => ['enforceValidation' => false]],
        'EXTENSIONS' => ['vite_asset_collector' => ['useDevServer' => '1']],
    ];

    private string $dumpDirectory = '';

    protected function setUp(): void
    {
        parent::setUp();
        ContentBlockDefinitionRegistry::resetCache();
        $this->importCSVDataSet(__DIR__ . '/../Command/Fixtures/SeedingBase.csv');
        $this->dumpDirectory = rtrim((string)getenv('DESIDERIO_DUMP_RENDERS'), '/');
    }

    protected function tearDown(): void
    {
        ContentBlockDefinitionRegistry::resetCache();
        parent::tearDown();
    }

    public function testEveryElementRendersAccessibleMarkupWithFilledEmptyAndStrippedFields(): void
    {
        $siteWriter = $this->get(SiteWriter::class);
        $siteWriter->write('main', [
            'rootPageId' => 1,
            'base' => 'http://localhost/',
            'dependencies' => ['webconsulting/desiderio-content-elements'],
            'languages' => [['title' => 'English', 'enabled' => true, 'languageId' => 0, 'base' => '/', 'locale' => 'en_US.UTF-8']],
        ]);
        $tester = new CommandTester($this->get(SeedElementLibraryCommand::class));
        self::assertSame(
            Command::SUCCESS,
            $tester->execute(['--parent' => '1', '--hosts' => 'desiderio', '--no-warm' => true, '--include-video' => true]),
            $tester->getDisplay(),
        );

        $connection = $this->getConnectionPool()->getConnectionForTable('tt_content');
        $folder = (int)$connection->executeQuery('SELECT pid FROM tt_content WHERE CType LIKE ? LIMIT 1', ['desiderio_%'])->fetchOne();
        $siteWriter->writeSettings('main', ['elementLibrary' => ['storagePid' => $folder]]);
        /** @var list<array{uid: int|string, CType: string}> $rows */
        $rows = $connection->executeQuery(
            'SELECT uid, CType FROM tt_content WHERE pid = ? AND deleted = 0 AND CType LIKE ? ORDER BY CType',
            [$folder, 'desiderio_%'],
        )->fetchAllAssociative();
        $definitions = glob(__DIR__ . '/../../../ContentBlocks/ContentElements/*/config.yaml');
        self::assertIsArray($definitions);
        $elementCount = count($definitions);
        self::assertGreaterThan(240, $elementCount);
        self::assertCount($elementCount, $rows, 'The element library seeds one record per content element.');

        $problems = [];
        foreach ($rows as $row) {
            $problems[] = $this->inspect('filled', $row['CType'], $this->render((int)$row['uid']));
        }

        foreach ($rows as $row) {
            $connection->insert('tt_content', ['pid' => $folder, 'CType' => $row['CType']]);
            $problems[] = $this->inspect('bare', $row['CType'], $this->render((int)$connection->lastInsertId()));
        }

        $connection->executeStatement('DELETE FROM sys_file_reference');
        foreach ($GLOBALS['TCA'] as $table => $tca) {
            foreach ($tca['columns'] ?? [] as $column => $definition) {
                $type = $definition['config']['type'] ?? '';
                if ($type !== 'link' && $type !== 'file') {
                    continue;
                }
                $tableConnection = $this->getConnectionPool()->getConnectionForTable($table);
                $tableConnection->executeStatement(sprintf(
                    'UPDATE %s SET %s = %s',
                    $tableConnection->quoteIdentifier($table),
                    $tableConnection->quoteIdentifier($column),
                    $type === 'link' ? "''" : '0',
                ));
            }
        }
        $this->get(CacheManager::class)->flushCaches();
        foreach ($rows as $row) {
            $problems[] = $this->inspect('stripped', $row['CType'], $this->render((int)$row['uid']));
        }

        $problems = array_merge(...$problems);
        self::assertSame([], $problems, count($problems) . " rendering problems:\n" . implode("\n", $problems));
    }

    private function render(int $uid): string
    {
        $request = (new InternalRequest('http://localhost/'))->withQueryParameters(['type' => 1777200001, 'elPreview' => $uid]);
        try {
            $response = $this->executeFrontendSubRequest($request, new InternalRequestContext());
        } catch (\Throwable $exception) {
            return 'EXCEPTION ' . $exception::class . ': ' . $exception->getMessage();
        }
        if ($response->getStatusCode() !== 200) {
            return 'STATUS ' . $response->getStatusCode() . "\n" . substr((string)$response->getBody(), 0, 3000);
        }

        return (string)$response->getBody();
    }

    /**
     * @return list<string>
     */
    private function inspect(string $state, string $cType, string $html): array
    {
        if ($this->dumpDirectory !== '') {
            @mkdir($this->dumpDirectory . '/' . $state, 0777, true);
            file_put_contents($this->dumpDirectory . '/' . $state . '/' . $cType . '.html', $html);
        }
        $prefix = $cType . ' [' . $state . ']: ';
        if (str_starts_with($html, 'EXCEPTION ') || str_starts_with($html, 'STATUS ')) {
            return [$prefix . strtok($html, "\n")];
        }
        if (preg_match('#<main class="desiderio-element-preview">(.*)</main>#s', $html, $match) !== 1) {
            return [$prefix . 'no element preview landmark'];
        }

        if ($state === 'bare' && in_array($cType, ['desiderio_navtabs', 'desiderio_sitemapgrid'], true)
            && str_contains($match[1], 'data-d-section=')
        ) {
            return [$prefix . 'empty navigation still reserves section space'];
        }

        return array_map(static fn(string $problem): string => $prefix . $problem, self::problemsIn($match[1]));
    }

    /**
     * @return list<string>
     */
    private static function problemsIn(string $fragment): array
    {
        $problems = [];
        if (preg_match('/\{(?:data|item|settings)\.[a-z_]|<(?:f|d|dv):[a-z]/', $fragment, $leak) === 1) {
            $problems[] = 'unrendered Fluid "' . $leak[0] . '"';
        }

        $document = new \DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8"?><body>' . $fragment . '</body>', LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $xpath = new \DOMXPath($document);

        $ids = [];
        foreach (self::elements($xpath, '//*[@id]') as $node) {
            $id = $node->getAttribute('id');
            if (isset($ids[$id])) {
                $problems[] = 'duplicate id "' . $id . '"';
            }
            $ids[$id] = $node;
        }

        foreach (self::elements($xpath, '//*[@aria-labelledby or @aria-describedby or @aria-controls or self::label[@for]]') as $node) {
            foreach (['aria-labelledby', 'aria-describedby', 'aria-controls', 'for'] as $attribute) {
                foreach (self::tokens($node->getAttribute($attribute)) as $reference) {
                    if ($reference !== '' && !isset($ids[$reference])) {
                        $problems[] = self::describe($node) . ' ' . $attribute . ' points to missing id "' . $reference . '"';
                    }
                }
            }
        }

        foreach (self::elements($xpath, '//img[not(@alt)]') as $node) {
            $problems[] = self::describe($node) . ' has no alt attribute';
        }

        foreach (self::elements($xpath, '//h1|//h2|//h3|//h4|//h5|//h6') as $node) {
            if (!self::isHidden($node) && self::accessibleName($node, $ids) === '') {
                $problems[] = self::describe($node) . ' is an empty heading';
            }
        }

        foreach (self::elements($xpath, '//nav|//aside|//footer|//*[@role="region" or @role="img" or @role="dialog" or @role="navigation"]|//section[@aria-label or @aria-labelledby]') as $node) {
            // An empty aria-labelledby names nothing and is ignored; an empty aria-label is a blank label.
            $labelled = $node->hasAttribute('aria-label') || trim($node->getAttribute('aria-labelledby')) !== '' || $node->getAttribute('role') !== '';
            if ($labelled && !self::isHidden($node) && self::labelOf($node, $ids) === '') {
                $problems[] = self::describe($node) . ' has a blank accessible label';
            }
        }

        foreach (self::elements($xpath, '//iframe') as $node) {
            if (trim($node->getAttribute('title')) === '') {
                $problems[] = self::describe($node) . ' has no title';
            }
            $source = trim($node->getAttribute('src'));
            if ($source === '') {
                $problems[] = self::describe($node) . ' has no source';
            } elseif (preg_match('#^https?://[^/]#i', $source) !== 1) {
                $problems[] = self::describe($node) . ' loads a non-http(s) source';
            }
        }

        foreach (self::elements($xpath, '//*[@class]') as $node) {
            foreach (self::tokens($node->getAttribute('class')) as $class) {
                if (preg_match('/(?:--|__|[a-z0-9]-)$/', $class) === 1) {
                    $problems[] = self::describe($node) . ' carries the cut-off class "' . $class . '"';
                }
            }
        }

        foreach (self::elements($xpath, '//li') as $node) {
            if (!self::isHidden($node) && !self::holdsContent($node, $xpath)) {
                $problems[] = self::describe($node) . ' is an empty list item';
            }
        }

        $containers = '//nav|//aside|//footer|//table|//*[@role="region" or @role="group" or @role="navigation" or @role="list" or @role="tablist"]|//*[@tabindex="0"]';
        foreach (self::elements($xpath, $containers) as $node) {
            // Without any element inside, the stylesheet removes a list.
            $removedByStylesheet = in_array($node->tagName, ['ul', 'ol', 'dl', 'menu'], true) && self::countNodes($xpath, '*', $node) === 0;
            if (!$removedByStylesheet && !self::isHidden($node) && !self::holdsContent($node, $xpath)) {
                $problems[] = self::describe($node) . ' is an empty container';
            }
        }

        return $problems;
    }

    /**
     * @param array<string, \DOMElement> $ids
     */
    private static function labelOf(\DOMElement $node, array $ids): string
    {
        $referenced = [];
        foreach (self::tokens($node->getAttribute('aria-labelledby')) as $reference) {
            if (isset($ids[$reference])) {
                $referenced[] = self::accessibleName($ids[$reference], $ids);
            }
        }
        $label = trim(implode(' ', $referenced));

        return $label !== '' ? $label : trim($node->getAttribute('aria-label'));
    }

    /**
     * @param array<string, \DOMElement> $ids
     */
    private static function accessibleName(\DOMElement $node, array $ids): string
    {
        $label = self::labelOf($node, $ids);
        if ($label !== '') {
            return $label;
        }
        $text = trim(preg_replace('/\s+/', ' ', $node->textContent) ?? '');
        if ($text !== '') {
            return $text;
        }
        foreach ($node->getElementsByTagName('img') as $image) {
            if (trim($image->getAttribute('alt')) !== '') {
                return trim($image->getAttribute('alt'));
            }
        }

        return '';
    }

    /**
     * Text, media or a control somewhere inside the node.
     */
    private static function holdsContent(\DOMElement $node, \DOMXPath $xpath): bool
    {
        if (trim($node->textContent) !== '') {
            return true;
        }

        return self::countNodes($xpath, './/img|.//svg|.//video|.//audio|.//iframe|.//canvas|.//input|.//select|.//textarea|.//button|.//a[@href]|.//hr|.//*[@role="img" or @role="separator" or @role="progressbar"]', $node) > 0;
    }

    /**
     * @return iterable<\DOMElement>
     */
    private static function elements(\DOMXPath $xpath, string $expression): iterable
    {
        $nodes = $xpath->query($expression);
        if ($nodes === false) {
            self::fail('Invalid XPath: ' . $expression);
        }
        foreach ($nodes as $node) {
            if (!$node instanceof \DOMElement) {
                self::fail('Expected elements for XPath: ' . $expression);
            }
            yield $node;
        }
    }

    /**
     * @return list<string>
     */
    private static function tokens(string $value): array
    {
        $tokens = preg_split('/\s+/', trim($value), -1, PREG_SPLIT_NO_EMPTY);
        if ($tokens === false) {
            self::fail('Could not split attribute into tokens.');
        }
        return $tokens;
    }

    private static function countNodes(\DOMXPath $xpath, string $expression, \DOMElement $context): int
    {
        $nodes = $xpath->query($expression, $context);

        if ($nodes === false) {
            self::fail('Invalid XPath: ' . $expression);
        }
        return $nodes->length;
    }

    private static function isHidden(\DOMElement $node): bool
    {
        for ($current = $node; $current instanceof \DOMElement; $current = $current->parentNode) {
            if ($current->hasAttribute('hidden') || $current->getAttribute('aria-hidden') === 'true') {
                return true;
            }
        }

        return false;
    }

    private static function describe(\DOMElement $node): string
    {
        $classes = array_slice(self::tokens($node->getAttribute('class')), 0, 2);

        return '<' . $node->tagName . ($classes !== [] && $classes[0] !== '' ? '.' . implode('.', $classes) : '') . '>';
    }
}
