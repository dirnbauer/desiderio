<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Solr;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Solr\FacetLabel;
use Webconsulting\Desiderio\Solr\IndexField;

final class SolrRecordsTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../../..';

    /** @return iterable<string, array{string, string}> */
    public static function words(): iterable
    {
        yield 'plain' => ['cache', 'C'];
        yield 'umlaut' => ['Änderung', 'A'];
        yield 'Hungarian' => ['Őrzött', 'O'];
        yield 'Chinese by its pinyin' => ['内容元素', 'N'];
        yield 'number' => ['404 page', '0-9'];
        yield 'quoted' => ['“Site set”', 'S'];
        yield 'nothing' => ['', ''];
    }

    #[Test]
    #[DataProvider('words')]
    public function aWordIsFiledUnderItsLatinLetter(string $word, string $letter): void
    {
        self::assertSame($letter, IndexField::letter($word));
    }

    #[Test]
    public function aMonthReadsInTheLanguageOfThePage(): void
    {
        self::assertSame('March 2027', FacetLabel::monthName('2027-03', 'en_US'));
        self::assertSame('März 2027', FacetLabel::monthName('2027-03', 'de_AT'));
        self::assertSame('2027年3月', FacetLabel::monthName('2027-03', 'zh_CN'));
        self::assertSame('2027-13', FacetLabel::monthName('2027-13', 'en_US'));
    }

    #[Test]
    public function nothingPersonalOrProtectedGetsIntoTheIndex(): void
    {
        $directory = self::ROOT . '/Configuration/Sets/';
        $addresses = (string)file_get_contents($directory . 'DesiderioSolrRecords/TypoScript/addresses.typoscript');
        self::assertDoesNotMatchRegularExpression('/(?:=|field = )\s*(?:email|phone|mobile|fax)\b/', $addresses);
        self::assertStringContainsString("fe_group IN ('', '0')", $addresses);
        self::assertStringContainsString("fe_group IN ('', '0')", (string)file_get_contents($directory . 'DesiderioSolrRecords/TypoScript/events.typoscript'));

        foreach (['DesiderioSolr', 'SolrDefaults'] as $set) {
            $setup = (string)file_get_contents($directory . $set . '/setup.typoscript');
            self::assertMatchesRegularExpression("/additionalWhereClause = .*fe_group IN \('', '0'\).*extendToSubpages = 1/", $setup, $set);
        }
        self::assertStringContainsString('authorEmail_stringS >', (string)file_get_contents($directory . 'SolrDefaults/setup.typoscript'));
    }

    #[Test]
    public function everyLabelOfAFacetExistsInFourLanguages(): void
    {
        $keys = [];
        $typoScript = glob(self::ROOT . '/Configuration/Sets/DesiderioSolrRecords/TypoScript/*.typoscript');
        $files = [
            ...($typoScript === false ? [] : $typoScript),
            self::ROOT . '/Configuration/Sets/DesiderioSolrRecords/setup.typoscript',
            self::ROOT . '/Configuration/Sets/SolrDefaults/setup.typoscript',
        ];
        foreach ($files as $file) {
            preg_match_all('#Language/(search|addresses)\.xlf:([\w.]*\w)\s*$#m', (string)file_get_contents($file), $matches, PREG_SET_ORDER);
            foreach ($matches as $match) {
                $keys[$match[1]][] = $match[2];
            }
        }
        self::assertNotEmpty($keys);
        foreach ($keys as $domain => $ids) {
            foreach (['', 'de.', 'zh.', 'hu.'] as $language) {
                $xliff = (string)file_get_contents(self::ROOT . '/Resources/Private/Language/' . $language . $domain . '.xlf');
                foreach (array_unique($ids) as $id) {
                    self::assertStringContainsString('<unit id="' . $id . '">', $xliff, $language . $domain . '.xlf');
                }
            }
        }
    }
}
