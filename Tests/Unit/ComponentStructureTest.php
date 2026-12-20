<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class ComponentStructureTest extends TestCase
{
    private const int EXPECTED_TOTAL = 76;
    private const string COMPONENTS_DIR = __DIR__ . '/../../Resources/Private/Components';
    private const array EXPECTED_ATOMS = [
        'AspectRatio', 'Avatar', 'Badge', 'Button', 'ControlClass', 'File', 'Icon', 'Image', 'Input',
        'Label', 'Link', 'Progress', 'ScrollArea', 'Select', 'Separator',
        'Skeleton', 'Textarea', 'Typography', 'Typolink',
    ];
    private const array EXPECTED_MOLECULES = [
        'Accordion', 'AccordionItem', 'Alert', 'AlertDescription', 'AlertTitle',
        'Card', 'CardContent', 'CardFooter', 'CardHeader', 'CheckboxControl', 'CheckedListItem', 'DismissButton', 'Field',
        'FieldGroup', 'FieldLabel', 'FieldLegend', 'FieldSet', 'FormRenderer', 'Lightbox', 'OptionLabel',
        'RadioControl', 'SelectNative', 'Table', 'TableCell', 'TableHeader', 'TableRow',
        'Tabs', 'TabsContent', 'TabsList', 'TabsTrigger',
        'ActionGroup', 'CaptchaPlaceholder', 'FacetCheckbox', 'FeatureItem', 'Figure', 'Pagination',
        'ScrollControls', 'SectionIntro', 'Stat',
        'EmptyState', 'Fact', 'FactList', 'FilterRow', 'LinkMenu', 'PaginationItem', 'RecordCard', 'ResultBar',
    ];
    private const array EXPECTED_LAYOUTS = ['Container', 'Grid', 'RecordDetail', 'RecordGrid', 'Section', 'Stack'];
    private const array EXPECTED_ORGANISMS = ['Breadcrumb', 'PageHeader', 'SiteFooter', 'SiteHeader'];

    public function testExpectedNumberOfComponents(): void
    {
        $atoms = self::globList(self::COMPONENTS_DIR . '/Atom/*', GLOB_ONLYDIR);
        $molecules = self::globList(self::COMPONENTS_DIR . '/Molecule/*', GLOB_ONLYDIR);
        $layouts = self::globList(self::COMPONENTS_DIR . '/Layout/*', GLOB_ONLYDIR);
        $organismDirectories = glob(self::COMPONENTS_DIR . '/Organism/*', GLOB_ONLYDIR);
        $organisms = is_array($organismDirectories) ? $organismDirectories : [];

        self::assertCount(19, $atoms, 'Expected 19 atoms');
        self::assertCount(47, $molecules, 'Expected 47 molecules');
        self::assertCount(6, $layouts, 'Expected 6 layouts');
        self::assertCount(4, $organisms, 'Expected 4 organisms');
        self::assertSame(self::EXPECTED_TOTAL, count($atoms) + count($molecules) + count($layouts) + count($organisms));
    }

    public function testExpectedAtomsArePresent(): void
    {
        foreach (self::EXPECTED_ATOMS as $name) {
            self::assertFileExists(self::COMPONENTS_DIR . "/Atom/{$name}/{$name}.fluid.html");
        }
    }

    public function testExpectedMoleculesArePresent(): void
    {
        foreach (self::EXPECTED_MOLECULES as $name) {
            self::assertFileExists(self::COMPONENTS_DIR . "/Molecule/{$name}/{$name}.fluid.html");
        }
    }

    public function testExpectedLayoutsArePresent(): void
    {
        foreach (self::EXPECTED_LAYOUTS as $name) {
            self::assertFileExists(self::COMPONENTS_DIR . "/Layout/{$name}/{$name}.fluid.html");
        }
    }

    public function testExpectedOrganismsArePresent(): void
    {
        foreach (self::EXPECTED_ORGANISMS as $name) {
            self::assertFileExists(self::COMPONENTS_DIR . "/Organism/{$name}/{$name}.fluid.html");
        }
    }

    public function testOrganismsOwnTheirMarkupInsteadOfDelegatingToLegacyPagePartials(): void
    {
        foreach (['Breadcrumb', 'SiteFooter', 'SiteHeader'] as $name) {
            $template = (string)file_get_contents(self::COMPONENTS_DIR . "/Organism/{$name}/{$name}.fluid.html");

            self::assertStringNotContainsString(
                'partial="Pages/',
                $template,
                "{$name} must remain independently renderable in Fluid component context",
            );
        }
    }

    public function testComponentTemplatesDeclareFluidArgument(): void
    {
        $all = array_merge(
            array_map(fn($n) => "Atom/{$n}", self::EXPECTED_ATOMS),
            array_map(fn($n) => "Molecule/{$n}", self::EXPECTED_MOLECULES),
            array_map(fn($n) => "Layout/{$n}", self::EXPECTED_LAYOUTS),
            array_map(fn($n) => "Organism/{$n}", self::EXPECTED_ORGANISMS),
        );
        foreach ($all as $path) {
            $name = basename($path);
            $file = self::COMPONENTS_DIR . "/{$path}/{$name}.fluid.html";
            $content = (string)file_get_contents($file);
            self::assertStringContainsString('<f:argument', $content, "{$path} lacks typed <f:argument>");
        }
    }

    public function testCardRootUsesPresetRingAndDirectChildPaddingFallback(): void
    {
        $card = (string)file_get_contents(self::COMPONENTS_DIR . '/Molecule/Card/Card.fluid.html');

        // Radius is tokenized to the shadcn --radius scale (rounded-xl), so it switches
        // per preset; for the flat radix-lyra preset (--radius: 0) it still renders square.
        foreach (['rounded-xl', 'ring-1 ring-foreground/10', 'px-4', 'data-[size=sm]:px-3'] as $class) {
            self::assertStringContainsString($class, $card);
        }

        foreach ([
            'has-data-[slot=card-header]:px-0',
            'has-data-[slot=card-content]:px-0',
            'has-data-[slot=card-footer]:px-0',
            'has-[>img:first-child]:px-0',
        ] as $class) {
            self::assertStringContainsString($class, $card);
        }
    }

    public function testTailwindArbitrarySelectorsAreNotHtmlEntityEncoded(): void
    {
        $roots = [
            __DIR__ . '/../../Resources/Private',
            __DIR__ . '/../../ContentBlocks',
        ];
        $invalid = [];

        foreach ($roots as $root) {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($files as $file) {
                if (!$file instanceof \SplFileInfo || !$file->isFile()) {
                    continue;
                }

                $path = $file->getPathname();
                if (!str_ends_with($path, '.html') && !str_ends_with($path, '.fluid.html')) {
                    continue;
                }

                $template = (string)file_get_contents($path);
                if (preg_match_all('/(?:class|value)="[^"\n]*(?:\[&amp;|&amp;&gt;|has-\[&gt;|group-has-\[&gt;)[^"\n]*"/', $template, $matches, PREG_OFFSET_CAPTURE) === false) {
                    continue;
                }

                foreach ($matches[0] as $match) {
                    $line = substr_count(substr($template, 0, $match[1]), "\n") + 1;
                    $invalid[] = str_replace(__DIR__ . '/../../', '', $path) . ':' . $line;
                }
            }
        }

        self::assertSame([], $invalid);
    }

    public function testTypographyCarriesExtraAttributesThroughOneEscapeHatch(): void
    {
        $typography = (string)file_get_contents(self::COMPONENTS_DIR . '/Atom/Typography/Typography.fluid.html');

        self::assertStringContainsString('<f:argument name="attributes" type="array" optional="{true}" default="{}" />', $typography);
        self::assertStringContainsString('<f:for each="{attributes}" as="attributeValue" key="attributeName">', $typography);
        self::assertStringContainsString('<f:case value="blockquote"><blockquote', $typography);
        self::assertStringContainsString('mt-6 border-l-2 pl-6 italic', $typography);
    }

    /**
     * The molecules a collection loop renders as one entry's root take the
     * Visual Editor's row marker through `attributes` (like Card): declared
     * argument, spread onto every root tag, and the argument emits no
     * whitespace so the published markup did not change when it was added.
     */
    public function testRowRootMoleculesDeclareAttributes(): void
    {
        $spread = '<f:for each="{attributes}" as="attributeValue" key="attributeName"> {attributeName}="{attributeValue}"</f:for>';
        $rootTags = [
            'CheckedListItem' => ['<li data-slot="checked-list-item"'],
            'TableRow' => ['<tr data-slot="table-row"'],
            'TableCell' => ['<th scope="{scope}" data-slot="table-head"', '<td data-slot="table-cell"'],
            'FeatureItem' => ['<div data-slot="feature-item"'],
            'TabsTrigger' => ['<button'],
            'TabsContent' => ['<div'],
        ];
        foreach ($rootTags as $molecule => $tags) {
            $source = (string)file_get_contents(self::COMPONENTS_DIR . '/Molecule/' . $molecule . '/' . $molecule . '.fluid.html');
            self::assertMatchesRegularExpression(
                '#/>(?:<f:comment>.*?</f:comment>)?<f:argument name="attributes" type="array" optional="\{true\}" default="\{\}" />\n#s',
                $source,
                $molecule . ' declares attributes on the line of the previous argument',
            );
            self::assertSame(count($tags), substr_count($source, $spread), $molecule . ' spreads attributes once per root tag');
            foreach ($tags as $tag) {
                $start = strpos($source, $tag);
                self::assertIsInt($start, $molecule . ': ' . $tag);
                $openTag = substr($source, $start, (int)strpos($source, '</f:for>', $start) - $start);
                self::assertStringContainsString('<f:for each="{attributes}"', $openTag, $molecule . ': the spread sits in ' . $tag);
            }
        }
    }

    public function testFluidPrimitiveRecipesAreGeneratedFromConfiguredShadcnPreset(): void
    {
        $script = __DIR__ . '/../../Build/Scripts/sync-shadcn-fluid-primitives.php';
        self::assertFileExists($script);

        exec(PHP_BINARY . ' ' . escapeshellarg($script) . ' --check 2>&1', $output, $exitCode);

        self::assertSame(0, $exitCode, implode("\n", $output));

        $badge = (string)file_get_contents(self::COMPONENTS_DIR . '/Atom/Badge/Badge.fluid.html');
        self::assertStringContainsString('Generated by Build/Scripts/sync-shadcn-fluid-primitives.php.', $badge);
        self::assertStringContainsString('shadcn preset: b6G5977cw | style: radix-lyra', $badge);
    }

    /**
     * glob() returns false on failure; the tests always expect a list.
     *
     * @return list<string>
     */
    private static function globList(string $pattern, int $flags = 0): array
    {
        $matches = glob($pattern, $flags);
        self::assertIsArray($matches, 'glob() failed for ' . $pattern);
        return $matches;
    }
}
