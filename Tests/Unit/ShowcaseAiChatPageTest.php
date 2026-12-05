<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseBlocks;
use Webconsulting\Desiderio\Data\Showcase\ShowcaseFeaturePages;
use Webconsulting\Desiderio\Data\StyleguideShowcasePages;

/**
 * /ai/ai-assistant presents the lab's backend chat: Netresearch's
 * nr-mcp-agent with our shadcn/ui skin. Our own typo3-ai-assistant is no
 * longer installed in the lab, so no showcase page may offer it, and the
 * page keeps its slug so links, menus and translations keep working.
 *
 * @phpstan-import-type ShowcasePage from ShowcaseBlocks
 */
final class ShowcaseAiChatPageTest extends TestCase
{
    private const string REPOSITORY = 'https://github.com/lufox-digital/t3x-nr-mcp-agent';

    public function testThePageKeepsItsSlugAndNamesNetresearch(): void
    {
        $page = $this->chatPage();

        self::assertSame('AI chat by Netresearch: ask TYPO3, approve every change', $page['title']);
        self::assertSame('AI chat by Netresearch', $page['navTitle']);
        self::assertStringContainsString('Netresearch', $page['description']);
        $hero = $page['content'][0];
        self::assertSame('desiderio_herosaas', $hero['ctype']);
        self::assertSame('By Netresearch', $hero['fields']['badge_text'] ?? null);
        self::assertSame(self::REPOSITORY, $hero['fields']['primary_button_link'] ?? null);
        self::assertStringContainsString('Netresearch DTT GmbH', (string)($hero['fields']['subheadline'] ?? ''));
    }

    public function testThePageLinksTheTalkWithAFallback(): void
    {
        $links = $this->links($this->chatPage()['content']);

        self::assertContains('{{page:ai/netresearch-talk/modular-ai-stack|ai/nr-llm-manual}}', $links);
        self::assertContains('{{page:ai/netresearch-talk|ai}}', $links);
        self::assertContains(self::REPOSITORY, $links);
    }

    public function testThePageSaysWhatWeAddAndWhereItStops(): void
    {
        $text = json_encode($this->chatPage()['content'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        foreach (['shadcn/ui look, by CSS only', 'A configuration seed', 'Workers in the container', 'What are the limits here?', 'not the tools of our MCP Server', 'Thank you very much'] as $phrase) {
            self::assertStringContainsString($phrase, $text);
        }
    }

    public function testNoShowcasePageOffersOurRetiredAssistant(): void
    {
        $pages = [['slug' => '/', 'content' => StyleguideShowcasePages::homeContent()], ...StyleguideShowcasePages::subpages()];
        $text = json_encode($pages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        self::assertStringNotContainsString('github.com/dirnbauer/typo3-ai-assistant', $text);
        self::assertStringNotContainsString('composer require webconsulting/typo3-ai-assistant', $text);
        self::assertStringNotContainsString('Meet the assistant', $text);
    }

    /**
     * @return ShowcasePage
     */
    private function chatPage(): array
    {
        foreach (ShowcaseFeaturePages::aiPages() as $page) {
            if ($page['slug'] === '/ai/ai-assistant') {
                return $page;
            }
        }
        self::fail('No page /ai/ai-assistant');
    }

    /**
     * @param array<int, array<string, mixed>> $content
     * @return list<string>
     */
    private function links(array $content): array
    {
        $links = [];
        array_walk_recursive($content, static function (mixed $value, int|string $key) use (&$links): void {
            if (is_string($value) && is_string($key) && str_ends_with($key, 'link')) {
                $links[] = $value;
            }
        });

        return $links;
    }
}
