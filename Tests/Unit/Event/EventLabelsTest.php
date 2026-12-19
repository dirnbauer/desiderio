<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Event;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class EventLabelsTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../../';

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
        $sources = self::segments('events.xlf');
        $translations = self::segments($language . '.events.xlf');

        self::assertSame(array_keys($sources), array_keys($translations));
        foreach ($translations as $id => $segment) {
            self::assertSame($sources[$id]['source'], $segment['source'], $id);
            self::assertSame('final', $segment['state'], $id);
            self::assertNotSame('', $segment['target'], $id);
            self::assertEqualsCanonicalizing(self::placeholders($segment['source']), self::placeholders($segment['target']), $id);
        }
    }

    #[Test]
    public function everyLabelTheTemplatesNameExists(): void
    {
        $labels = self::segments('events.xlf');
        $named = [];
        $templates = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::ROOT . 'Resources/Private/Extensions/SfEventMgt', \FilesystemIterator::SKIP_DOTS));
        foreach ($templates as $file) {
            self::assertInstanceOf(\SplFileInfo::class, $file);
            $template = (string)file_get_contents($file->getPathname());
            preg_match_all('/desiderio\.events\\\\?["\'],? key[=:] ?\\\\?["\']([A-Za-z.]+)\\\\?["\']/', $template, $direct);
            preg_match_all('/label: \'([A-Za-z.]+)\'/', $template, $passed);
            $named = [...$named, ...$direct[1], ...$passed[1]];
        }

        self::assertGreaterThan(30, count($named));
        self::assertSame([], array_values(array_diff($named, array_keys($labels))));
    }

    /**
     * @return array<string, array{source: string, target: string, state: string}>
     */
    private static function segments(string $file): array
    {
        $document = simplexml_load_string((string)file_get_contents(self::ROOT . 'Resources/Private/Language/' . $file));
        self::assertInstanceOf(\SimpleXMLElement::class, $document);
        $segments = [];
        foreach ($document->file->unit as $unit) {
            $segments[(string)$unit['id']] = [
                'source' => (string)$unit->segment->source,
                'target' => (string)$unit->segment->target,
                'state' => (string)$unit->segment['state'],
            ];
        }

        return $segments;
    }

    /**
     * @return list<string>
     */
    private static function placeholders(string $label): array
    {
        // The branches of plural and select hold words, not placeholders.
        $label = (string)preg_replace('/\b(?:YEAR|MONTH|WEEK|DAY|HOUR|one|other) \{/', '', $label);
        preg_match_all('/\{([a-z]+)[},]/i', $label, $matches);

        return array_values(array_unique($matches[1]));
    }
}
