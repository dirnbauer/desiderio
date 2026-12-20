<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Options of a group are shadcn choice cards: d:molecule.optionLabel with
 * variant="card". The state is CSS only, so no template repeats the look.
 */
final class ChoiceCardTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../';
    private const string EXTENSIONS = 'Resources/Private/Extensions/';

    #[Test]
    public function theCardShowsEveryStateWithoutAScript(): void
    {
        $component = $this->read('Resources/Private/Components/Molecule/OptionLabel/OptionLabel.fluid.html');
        self::assertSame(1, preg_match('/<f:case value="card">([^<]+)<\/f:case>/', $component, $match));
        $classes = explode(' ', $match[1]);

        foreach ([
            'selected' => 'has-checked:border-primary',
            'selected, tint' => 'has-checked:bg-primary/5',
            'selected, dark' => 'dark:has-checked:bg-primary/10',
            'selected, forced colours' => 'forced-colors:has-checked:border-[Highlight]',
            'hover' => 'not-has-[:checked,:disabled]:hover:bg-muted/50',
            'keyboard focus' => 'has-focus-visible:ring-[length:max(2px,var(--d-ring-width))]',
            'keyboard focus, forced colours' => 'forced-colors:has-focus-visible:outline-2',
            'invalid' => 'not-has-checked:has-aria-invalid:border-destructive',
            'disabled' => 'has-disabled:cursor-not-allowed',
            'reduced motion' => 'motion-reduce:transition-none',
        ] as $state => $class) {
            self::assertContains($class, $classes, $state);
        }
        self::assertStringContainsString(':has(:checked){border-color:var(--primary)}', $this->read('Resources/Public/Css/desiderio-tailwind.css'), 'Run `npm run build:css`.');
        self::assertStringContainsString('forced-colors:bg-[Highlight]', $this->read('Resources/Private/Components/Atom/ControlClass/ControlClass.fluid.html'), 'the dot stays visible in forced colours');
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function optionGroupTemplates(): iterable
    {
        yield 'event ticket and gender' => ['SfEventMgt/Templates/Event/Registration.fluid.html', 'variant="card"'];
        yield 'event radio field' => ['SfEventMgt/Partials/Registration/Fields/Radio.fluid.html', 'variant="card"'];
        yield 'member gender' => ['Femanager/Partials/Fields/Gender.fluid.html', 'variant="card"'];
        yield 'Powermail radio' => ['Powermail/Partials/Form/Field/Radio.html', 'variant="card"'];
        yield 'EXT:form radio' => ['Form/Partials/RadioButton.fluid.html', 'variant="card"'];
        // One box alone is a consent, not a choice.
        yield 'event check field' => ['SfEventMgt/Partials/Registration/Fields/Check.fluid.html', 'variant="{f:if(condition: \'{i.total} > 1\', then: \'card\', else: \'default\')}"'];
        yield 'Powermail check' => ['Powermail/Partials/Form/Field/Check.html', 'variant="{f:if(condition: \'{index.total} > 1\', then: \'card\', else: \'default\')}"'];
        yield 'EXT:form check' => ['Form/Partials/MultiCheckbox.fluid.html', 'variant="{f:if(condition: \'{idIterator.total} > 1\', then: \'card\', else: \'default\')}"'];
    }

    #[Test]
    #[DataProvider('optionGroupTemplates')]
    public function everyOptionGroupUsesTheCard(string $template, string $variant): void
    {
        self::assertStringContainsString($variant, $this->read(self::EXTENSIONS . $template));
    }

    #[Test]
    public function everyRadioIsInACardAndEveryConsentIsNot(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . self::EXTENSIONS, \FilesystemIterator::SKIP_DOTS));
        $radios = 0;
        foreach ($files as $file) {
            self::assertInstanceOf(\SplFileInfo::class, $file);
            $source = (string)file_get_contents($file->getPathname());
            preg_match_all('/<d:molecule\.optionLabel(?<tag>(?:[^>"]|"[^"]*")*)>(?<body>.*?)<\/d:molecule\.optionLabel>/s', $source, $labels, PREG_SET_ORDER);
            $cards = implode('', array_column(array_filter($labels, static fn(array $label): bool => str_contains($label['tag'], 'variant="card"')), 'body'));
            self::assertSame(substr_count($source, '<f:form.radio'), substr_count($cards, '<f:form.radio'), $file->getPathname());
            $radios += substr_count($cards, '<f:form.radio');
        }
        self::assertSame(6, $radios);

        foreach (['Femanager/Partials/Fields/Terms.fluid.html', 'Jobapplications/Partials/Application/FormFields.html', 'Felogin/Templates/Login/Login.fluid.html'] as $consent) {
            self::assertStringNotContainsString('variant="card"', $this->read(self::EXTENSIONS . $consent), $consent);
        }
    }

    private function read(string $path): string
    {
        return (string)file_get_contents(self::ROOT . $path);
    }
}
