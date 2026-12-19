<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\SearchSnippetViewHelper;

final class SearchSnippetViewHelperTest extends TestCase
{
    /** @return array<string, array{string, string, list<string>}> */
    public static function queries(): array
    {
        return [
            'short term, whole words only' => ['KI', 'KI-Chat, Skills und zwölf Kilometer mit KI.', ['KI', 'KI']],
            'umlaut is part of the word' => ['bau', 'Bau, Baugröße, übbau', ['Bau']],
            'longer term, also inside a word' => ['suche', 'Websuche und Suche', ['suche', 'Suche']],
            'Chinese has no spaces' => ['搜索', '网站搜索结果', ['搜索']],
            'a word of the query may be short' => ['KI Suche', 'Skizze der KI-Suche', ['KI', 'Suche']],
        ];
    }

    /** @param list<string> $expected */
    #[Test]
    #[DataProvider('queries')]
    public function marksTerms(string $query, string $text, array $expected): void
    {
        $viewHelper = new SearchSnippetViewHelper();
        $viewHelper->setArguments(['text' => $text, 'query' => $query]);
        preg_match_all('#<mark[^>]*>(.*?)</mark>#u', $viewHelper->render(), $matches);

        self::assertSame($expected, $matches[1]);
    }
}
