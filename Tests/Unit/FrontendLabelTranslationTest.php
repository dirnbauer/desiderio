<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The German, Chinese and Hungarian label files of the frontend: every
 * translation keeps the placeholders, ICU arguments and markup of its source,
 * and the generated theme-preset overview is translated completely.
 */
final class FrontendLabelTranslationTest extends TestCase
{
    private const LANGUAGES = ['de', 'zh', 'hu'];

    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function translationFiles(): iterable
    {
        $root = dirname(__DIR__, 2);
        $sources = [];
        foreach (['/Resources/Private/Language/*.xlf', '/ContentBlocks/ContentElements/*/language/labels.xlf'] as $pattern) {
            $found = glob($root . $pattern);
            $sources = [...$sources, ...($found === false ? [] : $found)];
        }
        foreach ($sources as $source) {
            if (preg_match('/^[a-z]{2}\./', basename($source)) === 1) {
                continue;
            }
            foreach (self::LANGUAGES as $language) {
                $translation = dirname($source) . '/' . $language . '.' . basename($source);
                if (is_file($translation)) {
                    yield substr($translation, strlen($root) + 1) => [$source, $translation];
                }
            }
        }
    }

    /**
     * @return iterable<string, array{0: string, 1: string}>
     */
    public static function frontendLabelFiles(): iterable
    {
        foreach (['forms', 'labels', 'locallang', 'powermail', 'addresses', 'events', 'glossary', 'jobs', 'members', 'search'] as $name) {
            foreach (self::LANGUAGES as $language) {
                yield $language . '.' . $name => [$name, $language];
            }
        }
    }

    #[DataProvider('frontendLabelFiles')]
    public function testEveryFrontendLabelIsTranslated(string $name, string $language): void
    {
        $directory = dirname(__DIR__, 2) . '/Resources/Private/Language/';
        $translated = array_filter($this->units($directory . $language . '.' . $name . '.xlf'), static fn(array $unit): bool => ($unit[1] ?? '') !== '');

        self::assertSame([], array_keys(array_diff_key($this->units($directory . $name . '.xlf'), $translated)));
    }

    public function testFileCountsAndFormNavigationAreLocalised(): void
    {
        $root = dirname(__DIR__, 2) . '/Resources/Private/';
        $files = (string)file_get_contents($root . 'ClassicContent/Partials/FileList.fluid.html');
        $navigation = (string)file_get_contents($root . 'Extensions/Form/Partials/Form/Navigation.fluid.html');
        self::assertStringContainsString('labels.xlf:fsc.download_count" arguments="{count: fileCount}"', $files);
        self::assertStringContainsString("key: 'form.navigation', domain: 'desiderio.labels'", $navigation);
        self::assertStringContainsString('aria-label="{navigationLabel}"', $navigation);
        foreach ([
            'en' => ['1 file', '2 files'],
            'de' => ['1 Datei', '2 Dateien'],
            'hu' => ['1 fájl', '2 fájl'],
            'zh' => ['1 个文件', '2 个文件'],
        ] as $language => $expected) {
            $prefix = $language === 'en' ? '' : $language . '.';
            $labels = $this->units($root . 'Language/' . $prefix . 'labels.xlf');
            $column = $language === 'en' ? 0 : 1;
            $name = $labels['form.navigation'][$column] ?? '';
            self::assertNotSame('', trim($name));
            if ($language !== 'en') {
                self::assertNotSame('form navigation', strtolower($name));
            }
            foreach ($expected as $index => $text) {
                self::assertSame($text, \MessageFormatter::formatMessage(
                    $language,
                    $labels['fsc.download_count'][$column] ?? '',
                    ['count' => $index + 1]
                ));
            }
        }
    }

    /**
     * Texts for screen readers are easily forgotten: nobody sees them.
     */
    public function testFrontendTemplatesNameNothingInEnglishOnly(): void
    {
        $root = dirname(__DIR__, 2);
        $problems = [];
        $files = new \RegexIterator(
            new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/Resources/Private', \FilesystemIterator::SKIP_DOTS)),
            '/\.html$/'
        );
        $elements = glob($root . '/ContentBlocks/ContentElements/*/templates/frontend.html');
        self::assertIsArray($elements);
        $paths = array_merge(
            array_map(static fn(mixed $file): string => (string)$file, iterator_to_array($files, false)),
            $elements
        );
        foreach ($paths as $path) {
            if (str_contains($path, 'Styleguide') || str_contains($path, '/Email/')) {
                continue;
            }
            $template = (string)preg_replace('/<f:comment>.*?<\/f:comment>/s', '', (string)file_get_contents($path));
            preg_match_all('/\s(?:aria-label|title|placeholder|alt)="[^"{}]*[A-Za-z]{3}[^"{}]*"/', $template, $matches);
            foreach ($matches[0] as $attribute) {
                $problems[] = substr($path, strlen($root) + 1) . ':' . $attribute;
            }
        }

        self::assertSame([], $problems);
    }

    #[DataProvider('translationFiles')]
    public function testTranslationsKeepPlaceholdersAndMarkup(string $sourceFile, string $translationFile): void
    {
        $source = $this->units($sourceFile);
        $problems = [];
        foreach ($this->units($translationFile) as $id => [$unitSource, $target]) {
            if ($target === null || !isset($source[$id])) {
                continue;
            }
            // Compare against the current English text only where the
            // translation was made from it; older units are updated separately.
            if (trim($unitSource) !== trim($source[$id][0])) {
                continue;
            }
            if (trim($target) === '') {
                $problems[] = $id . ': empty target';
                continue;
            }
            foreach (['placeholders' => $this->placeholders(...), 'markup' => $this->tags(...)] as $what => $extract) {
                if ($extract($unitSource) !== $extract($target)) {
                    $problems[] = sprintf('%s: %s differ', $id, $what);
                }
            }
        }

        self::assertSame([], $problems);
    }

    /**
     * TYPO3 14 skips an XLIFF 2.0 segment in state "initial" or "translated"
     * while requireApprovedLocalizations is on (the default) and shows the
     * English text instead: the footer's trademark notice was English on
     * every Chinese and Hungarian page for that reason (found by a crawl of the showcase on 2026-12-05).
     */
    #[DataProvider('translationFiles')]
    public function testEveryTranslatedSegmentIsApproved(string $sourceFile, string $translationFile): void
    {
        unset($sourceFile);
        $xml = simplexml_load_file($translationFile);
        self::assertNotFalse($xml, $translationFile . ' is valid XML');
        $xml->registerXPathNamespace('x', 'urn:oasis:names:tc:xliff:document:2.0');
        $found = $xml->xpath('//x:unit[x:segment[@state="initial" or @state="translated"]]/@id');
        $ids = [];
        foreach ($found === false || $found === null ? [] : $found as $id) {
            $ids[] = (string)$id;
        }

        self::assertSame([], $ids, 'Units TYPO3 would not load (state initial or translated)');
    }

    public function testThePresetOverviewIsTranslatedCompletely(): void
    {
        $root = dirname(__DIR__, 2) . '/Resources/Private/Language/';
        $source = array_keys($this->units($root . 'presets.xlf'));
        self::assertNotEmpty($source);

        foreach (self::LANGUAGES as $language) {
            $translated = array_keys(array_filter(
                $this->units($root . $language . '.presets.xlf'),
                static fn(array $unit): bool => $unit[1] !== null && trim($unit[1]) !== ''
            ));
            self::assertSame([], array_values(array_diff($source, $translated)), $language . '.presets.xlf lacks units');
        }
    }

    /**
     * @return array<string, array{0: string, 1: ?string}> id => [source, target]
     */
    private function units(string $file): array
    {
        $xml = simplexml_load_file($file);
        self::assertNotFalse($xml, $file . ' is valid XML');
        $xml->registerXPathNamespace('x', 'urn:oasis:names:tc:xliff:document:2.0');
        $units = [];
        $found = $xml->xpath('//x:unit');
        foreach ($found === false || $found === null ? [] : $found as $unit) {
            $unit->registerXPathNamespace('x', 'urn:oasis:names:tc:xliff:document:2.0');
            $source = $unit->xpath('.//x:source');
            $target = $unit->xpath('.//x:target');
            $units[(string)$unit['id']] = [
                $source !== false && isset($source[0]) ? (string)$source[0] : '',
                $target !== false && isset($target[0]) ? (string)$target[0] : null,
            ];
        }

        return $units;
    }

    /**
     * sprintf placeholders, {name} arguments and the head of every ICU
     * argument ("{count, plural"): the text inside a branch may change.
     *
     * @return list<string>
     */
    private function placeholders(string $text): array
    {
        preg_match_all('/%(?:\d+\$)?[sdf]/', $text, $matches);
        $position = 0;
        $found = array_merge($matches[0], array_values(array_unique($this->icuArguments($text, $position))));
        sort($found);

        return $found;
    }

    /**
     * Names of the ICU arguments, also inside plural and select branches. A
     * language may need other branches than English, so only names count.
     *
     * @return list<string>
     */
    private function icuArguments(string $text, int &$position): array
    {
        $names = [];
        for ($length = strlen($text); $position < $length && $text[$position] !== '}'; $position++) {
            if ($text[$position] !== '{') {
                continue;
            }
            $position++;
            $end = $position + strcspn($text, ',}', $position);
            $names[] = trim(substr($text, $position, $end - $position));
            $position = $end;
            if (preg_match('/\G,\s*(?:plural|select|selectordinal)\s*,/', $text, $match, 0, $position) === 1) {
                $position += strlen($match[0]);
                while ($position < $length && $text[$position += strcspn($text, '{}', $position)] === '{') {
                    $position++;
                    $names = [...$names, ...$this->icuArguments($text, $position)];
                    $position++;
                }
            } else {
                $position += strcspn($text, '}', $position);
            }
        }

        return $names;
    }

    /**
     * @return list<string>
     */
    private function tags(string $text): array
    {
        preg_match_all('/<\s*\/?\s*([a-zA-Z][a-zA-Z0-9]*)[^>]*>/', $text, $matches);
        $tags = $matches[0];
        sort($tags);

        return $tags;
    }
}
