<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\ViewHelpers;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * Renders dv:fallback, dv:embedUrl and dv:anyWith through Fluid, in the
 * positions the content elements use them: attribute values, f:variable
 * bodies, conditions and component-style arguments. Editor text must reach
 * the HTML escaped exactly once, whether it is the value or the alternative.
 */
final class DesiderioViewHelperRenderingTest extends TestCase
{
    private const HOSTILE = 'Tom & "Jerry" <script>alert(1)</script>';
    private const ESCAPED = 'Tom &amp; &quot;Jerry&quot; &lt;script&gt;alert(1)&lt;/script&gt;';

    /**
     * @return iterable<string, array{string, array<string, mixed>, string}>
     */
    public static function templates(): iterable
    {
        yield 'value in an attribute' => [
            '<nav aria-label="{value -> dv:fallback(alternative: alternative)}"></nav>',
            ['value' => self::HOSTILE, 'alternative' => 'Footer'],
            '<nav aria-label="' . self::ESCAPED . '"></nav>',
        ];
        yield 'alternative in an attribute' => [
            '<nav aria-label="{value -> dv:fallback(alternative: alternative)}"></nav>',
            ['value' => '', 'alternative' => self::HOSTILE],
            '<nav aria-label="' . self::ESCAPED . '"></nav>',
        ];
        yield 'alternative for a missing value' => [
            '<nav aria-label="{value -> dv:fallback(alternative: alternative)}"></nav>',
            ['alternative' => self::HOSTILE],
            '<nav aria-label="' . self::ESCAPED . '"></nav>',
        ];
        yield 'quoted alternative with a nested variable' => [
            '<img alt="{value -> dv:fallback(alternative: \'{alternative}\')}"/>',
            ['value' => '   ', 'alternative' => self::HOSTILE],
            '<img alt="' . self::ESCAPED . '"/>',
        ];
        yield 'value kept in a variable and printed later' => [
            '<f:variable name="label">{value -> dv:fallback(alternative: alternative)}</f:variable><p title="{label}">{label}</p>',
            ['value' => self::HOSTILE, 'alternative' => 'Video'],
            '<p title="' . self::ESCAPED . '">' . self::ESCAPED . '</p>',
        ];
        yield 'alternative kept in a variable and printed later' => [
            '<f:variable name="label">{value -> dv:fallback(alternative: alternative)}</f:variable><p title="{label}">{label}</p>',
            ['value' => '', 'alternative' => self::HOSTILE],
            '<p title="' . self::ESCAPED . '">' . self::ESCAPED . '</p>',
        ];
        yield 'variable chained into a second fallback' => [
            '<f:variable name="first">{value -> dv:fallback(alternative: alternative)}</f:variable>'
            . '<f:variable name="second">{missing -> dv:fallback(alternative: \'{first}\')}</f:variable><button title="{second}"></button>',
            ['value' => '', 'alternative' => self::HOSTILE],
            '<button title="' . self::ESCAPED . '"></button>',
        ];
        yield 'zero is a value' => [
            '<output>{value -> dv:fallback(alternative: \'none\')}</output>',
            ['value' => 0],
            '<output>0</output>',
        ];
        yield 'embed url in an attribute' => [
            '<iframe src="{url -> dv:embedUrl()}"></iframe>',
            ['url' => 'https://example.org/embed?a=1&b="2"'],
            '<iframe src="https://example.org/embed?a=1&amp;b=&quot;2&quot;"></iframe>',
        ];
        yield 'script url in an attribute' => [
            '<iframe src="{url -> dv:embedUrl()}"></iframe>',
            ['url' => 'javascript:alert(document.domain)'],
            '<iframe src=""></iframe>',
        ];
        yield 'script url in a condition' => [
            '<f:if condition="{url -> dv:embedUrl()}"><f:then>frame</f:then><f:else>none</f:else></f:if>',
            ['url' => 'javascript:alert(document.domain)'],
            'none',
        ];
        yield 'http url in a condition' => [
            '<f:if condition="{url -> dv:embedUrl()}"><f:then>frame</f:then><f:else>none</f:else></f:if>',
            ['url' => 'https://www.youtube-nocookie.com/embed/abc'],
            'frame',
        ];
        yield 'embed url as a tag' => [
            '<dv:embedUrl url="{url}"/>|<dv:embedUrl>{url}</dv:embedUrl>',
            ['url' => 'https://example.org/?a=1&b=2'],
            'https://example.org/?a=1&amp;b=2|https://example.org/?a=1&amp;b=2',
        ];
    }

    /**
     * @return iterable<string, array{mixed, string, string}>
     */
    public static function collections(): iterable
    {
        $linked = ['label' => 'Docs', 'link' => ['url' => '/docs']];
        $unlinked = ['label' => 'Soon', 'link' => ['url' => '']];
        yield 'one entry has the property' => [[$unlinked, $linked], 'link.url', 'yes'];
        yield 'no entry has the property' => [[$unlinked, ['label' => 'Bare']], 'link.url', 'no'];
        yield 'empty collection' => [[], 'link.url', 'no'];
        yield 'missing collection' => [null, 'link.url', 'no'];
        yield 'text instead of a collection' => ['items', 'link.url', 'no'];
        yield 'empty file list' => [[['image' => []], ['image' => new \ArrayObject()]], 'image', 'no'];
        yield 'file list with an entry' => [[['image' => []], ['image' => new \ArrayObject(['logo.svg'])]], 'image', 'yes'];
        yield 'iterator of objects' => [new \ArrayIterator([(object)['image' => ''], (object)['image' => 'logo.svg']]), 'image', 'yes'];
        yield 'zero is not set' => [[['rating' => 0], ['rating' => '0']], 'rating', 'no'];
        yield 'blank property path' => [[$linked], ' ', 'no'];
    }

    #[Test]
    #[DataProvider('collections')]
    public function anyWithJudgesEntriesLikeAFluidCondition(mixed $entries, string $property, string $expected): void
    {
        $view = new TemplateView();
        $context = $view->getRenderingContext();
        $context->getViewHelperResolver()->addNamespace('dv', 'Webconsulting\\Desiderio\\ViewHelpers');
        $context->getTemplatePaths()->setTemplateSource(
            '<f:if condition="{dv:anyWith(entries: entries, property: property)}"><f:then>yes</f:then><f:else>no</f:else></f:if>'
            . '|<f:if condition="{entries -> dv:anyWith(property: property)}"><f:then>yes</f:then><f:else>no</f:else></f:if>',
        );
        $view->assignMultiple(['entries' => $entries, 'property' => $property]);

        self::assertSame($expected . '|' . $expected, trim((string)$view->render()));
    }

    /**
     * @param array<string, mixed> $variables
     */
    #[Test]
    #[DataProvider('templates')]
    public function editorTextIsEscapedExactlyOnce(string $template, array $variables, string $expected): void
    {
        $view = new TemplateView();
        $context = $view->getRenderingContext();
        $context->getViewHelperResolver()->addNamespace('dv', 'Webconsulting\\Desiderio\\ViewHelpers');
        $context->getTemplatePaths()->setTemplateSource($template);
        $view->assignMultiple($variables);

        self::assertSame($expected, trim((string)$view->render()));
    }
}
