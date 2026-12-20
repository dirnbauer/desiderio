<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * One source per look: content elements and extension templates arrange the
 * shared components, they do not draw their own copies of them.
 */
final class ComponentReuseTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../..';

    /** Cards that tint or outline the shared surface on purpose. */
    private const array ACCENTED_CARDS = [
        'bundle-pricing__footer' => 'the total row is muted',
        'code-block' => 'code sits on a slightly muted card',
        'special-offer__banner' => 'the offer carries a primary outline',
        'team-carousel__footer' => 'a footer inside the carousel card has no corners of its own',
    ];

    #[Test]
    public function contentElementsDrawNoTableIconOrCardByHand(): void
    {
        $violations = [];
        $accented = [];
        foreach ($this->frontendTemplates() as $element => $template) {
            preg_match_all('/<table[^>]*>/', $template, $tables);
            foreach ($tables[0] as $table) {
                if (!str_contains($table, 'sr-only')) {
                    $violations[] = $element . ': visible tables use d:molecule.table';
                }
            }
            // charts.js fills an empty <svg>; every icon comes from the registry.
            if (preg_match('/<(?:path|polyline|circle)\b/', $template) === 1) {
                $violations[] = $element . ': icons use d:atom.icon';
            }
            $css = self::ROOT . '/ContentBlocks/ContentElements/' . $element . '/assets/frontend.css';
            if (!is_file($css)) {
                continue;
            }
            preg_match_all('/<d:molecule\.card[^>]*?class="([\w-]+)/', $template, $cards);
            preg_match_all('/([^{}]+)\{([^{}]*)\}/', (string)preg_replace('#/\*.*?\*/#s', '', (string)file_get_contents($css)), $rules, PREG_SET_ORDER);
            foreach (array_unique($cards[1]) as $class) {
                foreach ($rules as [, $selectors, $body]) {
                    if (!in_array('.' . $class, array_map(trim(...), explode(',', $selectors)), true)) {
                        continue;
                    }
                    if (preg_match('/(?<![\w-])(?:border-radius|border|background|background-color|box-shadow|color)\s*:/', $body) !== 1) {
                        continue;
                    }
                    if (isset(self::ACCENTED_CARDS[$class])) {
                        $accented[$class] = true;
                        continue;
                    }
                    $violations[] = $element . ': .' . $class . ' redraws the surface of d:molecule.card';
                }
            }
        }
        self::assertSame([], $violations);
        self::assertSame([], array_diff_key(self::ACCENTED_CARDS, $accented), 'Remove accents that no longer exist.');
    }

    #[Test]
    public function controlAtomsTakeAnIdAndFurtherAttributes(): void
    {
        foreach (['Input', 'Select', 'Textarea'] as $atom) {
            $source = $this->component('Atom/' . $atom);
            self::assertStringContainsString('<f:argument name="id" type="string" optional="{true}" default="" />', $source, $atom);
            self::assertStringContainsString('{attributeName}="{attributeValue}"', $source, $atom);
        }
    }

    #[Test]
    public function moleculesThatElementsConfigurePassAttributesToTheirRoot(): void
    {
        foreach (['Alert' => 'data-slot="alert"', 'Table' => 'data-slot="table"', 'TableCell' => 'data-slot="table-head"', 'Card' => 'data-slot="card"'] as $molecule => $root) {
            self::assertMatchesRegularExpression(
                '/<\w+[^\n]*' . preg_quote($root, '/') . '[^\n]*<f:for each="\{attributes\}"/',
                $this->component('Molecule/' . $molecule),
                $molecule,
            );
        }
    }

    #[Test]
    public function theLinkAtomReadsItsCardVariantsFromTheSharedRecipes(): void
    {
        $link = $this->component('Atom/Link');
        $recipes = $this->component('Atom/ControlClass');
        foreach (['title' => 'linkTitle', 'action' => 'linkAction'] as $variant => $slot) {
            self::assertStringContainsString("{variant} == '" . $variant . "'", $link);
            self::assertStringContainsString('slot="' . $slot . '"', $link);
            self::assertStringContainsString('<f:case value="' . $slot . '">', $recipes);
        }
    }

    #[Test]
    public function extensionTemplatesWriteNoControlOrSurfaceClassesThemselves(): void
    {
        $violations = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . '/Resources/Private/Extensions', \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || $file->getExtension() !== 'html') {
                continue;
            }
            $source = (string)file_get_contents($file->getPathname());
            foreach (['border-input', 'bg-card', ' focus-visible:ring', 'bg-primary '] as $class) {
                if (str_contains($source, $class)) {
                    $violations[] = $file->getFilename() . ': ' . $class . ' belongs to a component or d:atom.controlClass';
                }
            }
        }
        self::assertSame([], $violations);
    }

    #[Test]
    public function formFrameworkAndLoginReadTheControlRecipes(): void
    {
        $yaml = (string)file_get_contents(self::ROOT . '/Configuration/Yaml/FormControls.yaml');
        foreach (['Text:', 'Textarea:', 'SingleSelect:', 'FileUpload:'] as $type) {
            self::assertStringContainsString($type, $yaml);
        }
        self::assertStringContainsString('d-shadcn-control', $yaml);
        $setup = (string)file_get_contents(self::ROOT . '/Configuration/Sets/Desiderio/setup.typoscript');
        self::assertStringContainsString('EXT:desiderio/Configuration/Yaml/FormControls.yaml', $setup);
        self::assertStringContainsString('EXT:desiderio/Resources/Private/Extensions/Felogin/', $setup);
    }

    #[Test]
    public function recordAdaptersLeavePresentationToComponents(): void
    {
        $root = self::ROOT . '/Resources/Private/';
        $adapters = [
            'molecule.recordCard' => [
                'Extensions/SfEventMgt/Partials/Event/ListItem.fluid.html',
                'Extensions/SfEventMgt/Partials/UserRegistration/ListItem.fluid.html',
                'Extensions/Jobapplications/Partials/Posting/ListItem.html',
                'Extensions/TtAddress/Partials/ListItem.html',
                'Extensions/Femanager/Templates/User/List.fluid.html',
                'Extensions/DpnGlossary/Partials/Term/List.html',
                'Extensions/News/Partials/List/Item.html',
                'Solr/Partials/Result/Document.html',
            ],
            'layout.recordGrid' => [
                'Extensions/SfEventMgt/Templates/UserRegistration/List.fluid.html',
                'Extensions/DpnGlossary/Partials/Term/List.html',
                'Extensions/Femanager/Templates/User/List.fluid.html',
                'Extensions/SfEventMgt/Templates/Event/List.fluid.html',
                'Extensions/SfEventMgt/Templates/Event/Search.fluid.html',
                'Extensions/Jobapplications/Templates/Posting/List.html',
                'Extensions/TtAddress/Templates/Address/List.html',
                'Extensions/News/Templates/News/List.html',
                'Solr/Templates/Search/Results.html',
            ],
            'layout.recordDetail' => [
                'Extensions/Jobapplications/Templates/Posting/Show.html',
                'Extensions/TtAddress/Partials/Full.html',
            ],
            'molecule.factList' => [
                'Extensions/Blog/Partials/Meta/Elements/Published.html',
                'Extensions/Blog/Modern/Partials/List/Post.html',
                'Extensions/Femanager/Partials/Member/Facts.fluid.html',
                'Extensions/SfEventMgt/Partials/Registration/Summary.fluid.html',
                'Solr/Partials/Result/Facts.html',
            ],
            'molecule.resultBar' => [
                'Extensions/SfEventMgt/Templates/Event/Search.fluid.html',
                'Extensions/Jobapplications/Templates/Posting/List.html',
                'Extensions/TtAddress/Templates/Address/List.html',
                'Extensions/News/Templates/News/SearchResult.html',
                'Extensions/Femanager/Templates/User/List.fluid.html',
                'Solr/Templates/Search/Results.html',
            ],
            'molecule.filterRow' => [
                'Extensions/SfEventMgt/Partials/Event/CategoryFilter.fluid.html',
            ],
            'molecule.emptyState' => [
                'Extensions/Blog/Partials/List.html',
                'Extensions/Blog/Modern/Partials/List.html',
                'Extensions/SfEventMgt/Templates/UserRegistration/List.fluid.html',
                'Extensions/DpnGlossary/Partials/Term/Empty.html',
                'Solr/Templates/Search/Results.html',
            ],
            'molecule.linkMenu' => [
                'Extensions/TtAddress/Partials/PageSize.html',
                'Solr/Partials/Result/PerPage.html',
                'Solr/Partials/Result/Sorting.html',
            ],
            'molecule.paginationItem' => [
                'Components/Molecule/Pagination/Pagination.fluid.html',
                'Solr/Partials/Result/Pagination.html',
            ],
            'molecule.fact' => [
                'Extensions/Jobapplications/Partials/Posting/Fact.html',
                'Extensions/SfEventMgt/Partials/Event/Fact.fluid.html',
                'Extensions/News/Partials/General/RecordFacts.html',
                'Solr/Partials/Result/Facts.html',
            ],
        ];
        foreach ($adapters as $component => $paths) {
            foreach ($paths as $path) {
                $source = (string)file_get_contents($root . $path);
                self::assertStringContainsString('<d:' . $component, $source, $path);
                self::assertDoesNotMatchRegularExpression(
                    '~<ul [^>]*grid-cols-|d-menu-popover|<a [^>]*rel="(?:prev|next)"|<d:atom.icon name="(?:calendar|calendar-clock|map-pin|tag|clock|user|building|briefcase)"~',
                    $source,
                    $path,
                );
            }
        }
        // The separate speaker list has its own avatar fallback and two-column grid.
        self::assertStringContainsString('<d:layout.recordDetail', (string)file_get_contents($root . 'Extensions/SfEventMgt/Templates/Event/Detail.fluid.html'));
        self::assertStringContainsString('d-card-link', $this->component('Molecule/RecordCard'));
    }

    /** @return iterable<string, string> */
    private function frontendTemplates(): iterable
    {
        $templates = glob(self::ROOT . '/ContentBlocks/ContentElements/*/templates/frontend.html');
        self::assertIsArray($templates);
        self::assertNotSame([], $templates);
        foreach ($templates as $path) {
            yield basename(dirname($path, 2)) => (string)file_get_contents($path);
        }
    }

    private function component(string $path): string
    {
        return (string)file_get_contents(self::ROOT . '/Resources/Private/Components/' . $path . '/' . basename($path) . '.fluid.html');
    }
}
