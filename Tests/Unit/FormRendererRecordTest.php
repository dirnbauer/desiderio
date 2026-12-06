<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * EXT:form appends the uid of the current content element to a form's
 * identifier. Without the record, every form of one definition renders as
 * "desiderio-contact-": duplicate ids on a page that shows the form twice.
 */
final class FormRendererRecordTest extends TestCase
{
    public function testEveryFormRendererCallPassesTheContentElement(): void
    {
        $root = dirname(__DIR__, 2);
        $calls = 0;
        $templates = glob($root . '/ContentBlocks/ContentElements/*/templates/*.html');
        self::assertIsArray($templates);
        foreach ($templates as $template) {
            $html = (string)file_get_contents($template);
            preg_match_all('/<d:molecule\.formRenderer\b[^>]*>/', $html, $matches);
            foreach ($matches[0] as $tag) {
                $calls++;
                self::assertStringContainsString('record="{data}"', $tag, basename(dirname($template, 2)));
            }
        }
        self::assertGreaterThan(0, $calls);
    }

    public function testTheComponentHandsTheRecordToTheFormPlugin(): void
    {
        $component = (string)file_get_contents(dirname(__DIR__, 2) . '/Resources/Private/Components/Molecule/FormRenderer/FormRenderer.fluid.html');
        self::assertStringContainsString('<f:argument name="record"', $component);
        self::assertStringContainsString('data="{record}" table="tt_content"', $component);
    }
}
