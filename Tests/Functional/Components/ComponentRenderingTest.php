<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Components;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Resource\FileInterface;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContextFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\View\TemplateView;
use Webconsulting\Desiderio\Components\ComponentCollection;

/**
 * Fluid 5 validates component arguments strictly: an unknown or missing
 * required argument throws at parse time. This renders every component of the
 * collection once with the minimal argument set from
 * Fixtures/component-arguments.php, so a renamed <f:argument> or a new
 * required argument fails here instead of on a live page.
 */
final class ComponentRenderingTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces', 'rte_ckeditor'];

    protected array $testExtensionsToLoad = [
        'friendsoftypo3/content-blocks',
        'friendsoftypo3/visual-editor',
        'webconsulting/visual-editor-enhancements',
        'webconsulting/desiderio',
    ];

    /**
     * Data providers run before TYPO3 is bootstrapped, so the component list
     * comes straight from the directory layout the collection maps
     * (Layer/Name/Name.fluid.html => layer.name).
     *
     * @return iterable<string, array{string, array<string, mixed>, array<string, string>, string|null}>
     */
    public static function componentProvider(): iterable
    {
        $fixtures = require __DIR__ . '/../Fixtures/component-arguments.php';
        self::assertIsArray($fixtures);
        $components = self::componentsOnDisk();
        self::assertNotSame([], $components);
        foreach ($components as $component) {
            $fixture = $fixtures[$component] ?? [];
            self::assertIsArray($fixture);
            $arguments = $fixture['arguments'] ?? [];
            $slots = $fixture['slots'] ?? [];
            $skip = $fixture['skip'] ?? null;
            self::assertIsArray($arguments);
            self::assertIsArray($slots);
            /** @var array<string, mixed> $arguments */
            /** @var array<string, string> $slots */
            yield $component => [$component, $arguments, $slots, is_string($skip) ? $skip : null];
        }
    }

    /**
     * @return list<string>
     */
    private static function componentsOnDisk(): array
    {
        $files = glob(__DIR__ . '/../../../Resources/Private/Components/*/*/*.fluid.html');
        self::assertIsArray($files);
        $components = [];
        foreach ($files as $file) {
            $name = basename($file, '.fluid.html');
            $directory = dirname($file);
            if (basename($directory) !== $name) {
                continue;
            }
            $components[] = lcfirst(basename(dirname($directory))) . '.' . lcfirst($name);
        }
        sort($components);
        return $components;
    }

    /**
     * @param array<string, mixed> $arguments
     * @param array<string, string> $slots
     */
    #[Test]
    #[DataProvider('componentProvider')]
    public function componentRendersWithMinimalArguments(string $component, array $arguments, array $slots, ?string $skip): void
    {
        if ($skip !== null) {
            self::markTestSkipped($component . ': ' . $skip);
        }
        $arguments = array_map(static fn(mixed $value): mixed => $value instanceof \Closure ? $value() : $value, $arguments);
        if ($component === 'atom.file') {
            $file = self::createStub(FileInterface::class);
            $file->method('getPublicUrl')->willReturn('/files/guide.pdf');
            $arguments['file'] = $file;
        }
        $source = $this->callSite($component, $arguments, $slots);
        $renderingContext = $this->get(RenderingContextFactory::class)->create([], $this->frontendRequest());
        $view = new TemplateView($renderingContext);
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($source);
        $view->assignMultiple($arguments);

        $rendered = $view->render();

        self::assertIsString($rendered);
        if ($component === 'atom.file') {
            self::assertStringContainsString('href="/files/guide.pdf"', $rendered);
            self::assertStringContainsString('download=', $rendered);
        }
        if ($component === 'atom.typolink') {
            self::assertStringContainsString('target="_blank"', $rendered);
            self::assertStringContainsString('title="Read more"', $rendered);
            self::assertStringContainsString('class="docs"', $rendered);
        }
    }

    #[Test]
    public function theHeaderKeepsNestedFlyoutsAndTheirCurrentPage(): void
    {
        $request = $this->frontendRequest();
        $search = ['title' => 'Event search', 'link' => '/events/search/', 'current' => true, 'active' => true];
        $events = ['title' => 'Events', 'link' => '/events/', 'children' => [$search]];
        $jobs = ['title' => 'Jobs', 'link' => '/jobs/', 'children' => [['title' => 'Job list', 'link' => '/jobs/list/']]];
        $extensions = ['title' => 'Extensions', 'link' => '/extensions/', 'children' => [$events, $jobs]];
        $arguments = [
            'site' => $request->getAttribute('site'),
            'breadcrumb' => [],
            'mainMenu' => [['title' => 'Showcase', 'link' => '/showcase/', 'children' => [$extensions]]],
        ];
        $view = new TemplateView($this->get(RenderingContextFactory::class)->create([], $request));
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($this->callSite('organism.siteHeader', $arguments, []));
        $view->assignMultiple($arguments);
        $html = $view->render();

        self::assertSame(2, substr_count($html, 'data-d-nav-level="3"'));
        foreach (['1', '1-1', '1-1-1', '1-1-2'] as $path) {
            self::assertSame(1, substr_count($html, 'aria-controls="desiderio-subnav-' . $path . '"'));
            self::assertSame(1, substr_count($html, 'id="desiderio-subnav-' . $path . '"'));
        }
        self::assertMatchesRegularExpression('/<a [^>]*aria-current="page"[^>]*>\s*Event search\s*<\/a>/', $html);
        self::assertStringContainsString('href="/jobs/list/"', $html);
    }

    #[Test]
    public function linkButtonsEmitOneRelationshipForCalendarStepsAndNewTabs(): void
    {
        $calendar = ['href' => '/calendar/2027/1/', 'attributes' => ['rel' => 'next nofollow']];
        foreach ([
            [$calendar, 'next nofollow'],
            [$calendar + ['target' => '_blank'], 'noopener noreferrer'],
            [['href' => 'https://www.openstreetmap.org/', 'target' => '_blank'], 'noopener noreferrer'],
        ] as [$args, $expected]) {
            $view = new TemplateView($this->get(RenderingContextFactory::class)->create([], $this->frontendRequest()));
            $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($this->callSite('atom.button', $args, ['default' => 'January']));
            $view->assignMultiple($args);
            $html = $view->render();
            self::assertSame(1, substr_count($html, ' rel="'));
            self::assertStringContainsString('rel="' . $expected . '"', $html);
        }
    }

    #[Test]
    public function elementControlsPreserveContactTextAndInteractiveAttributes(): void
    {
        $context = $this->get(RenderingContextFactory::class)->create([], $this->frontendRequest());
        $view = new TemplateView($context);
        $source = $this->callSite('atom.button', ['variant' => '', 'class' => '', 'attributes' => []], ['default' => 'Copy']);
        $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($source);
        $view->assignMultiple([
            'variant' => 'unstyled',
            'class' => 'copy',
            'attributes' => ['aria-label' => 'Copy "code"', 'data-slide' => 0, 'aria-current' => 'false'],
        ]);
        $html = $view->render();
        self::assertStringContainsString('<button type="button" class="copy"', $html);
        self::assertStringContainsString('aria-label="Copy &quot;code&quot;"', $html);
        self::assertStringContainsString('data-slide="0"', $html);
        self::assertStringContainsString('aria-current="false"', $html);

        foreach (['phone' => ['+43 1 234', 'tel:+431234'], 'email' => ['team@example.org', 'mailto:team@example.org']] as $variant => [$value, $href]) {
            $view = new TemplateView($this->get(RenderingContextFactory::class)->create([], $this->frontendRequest()));
            $args = ['variant' => $variant, 'href' => $value];
            $view->getRenderingContext()->getTemplatePaths()->setTemplateSource($this->callSite('atom.link', $args, ['default' => $value]));
            $view->assignMultiple($args);
            $html = $view->render();
            self::assertStringContainsString('href="' . $href . '"', $html);
            self::assertStringContainsString($value, $html);
        }
    }

    #[Test]
    public function fixtureOnlyDescribesExistingComponents(): void
    {
        $fixtures = require __DIR__ . '/../Fixtures/component-arguments.php';
        self::assertIsArray($fixtures);
        $components = new ComponentCollection()->getAvailableComponents();
        sort($components);

        self::assertSame(self::componentsOnDisk(), $components, 'The collection must expose exactly the components on disk');
        self::assertSame([], array_values(array_diff(array_keys($fixtures), $components)), 'component-arguments.php lists components that do not exist');
    }

    /**
     * The link and translate ViewHelpers a component may use need a frontend
     * request with a site and language; this is the smallest one that works.
     */
    private function frontendRequest(): ServerRequest
    {
        $site = new Site('main', 1, [
            'base' => 'https://example.com/',
            'websiteTitle' => 'Desiderio',
            'languages' => [['languageId' => 0, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/']],
        ]);
        $request = new ServerRequest('https://example.com/', 'GET')
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE)
            ->withAttribute('site', $site)
            ->withAttribute('language', $site->getDefaultLanguage());
        return $request->withAttribute('normalizedParams', NormalizedParams::createFromRequest($request));
    }

    /**
     * Builds a template calling the component; scalar arguments are passed as
     * template variables so arrays/objects survive the round trip.
     *
     * @param array<string, mixed> $arguments
     * @param array<string, string> $slots
     */
    private function callSite(string $component, array $arguments, array $slots): string
    {
        $attributes = '';
        foreach (array_keys($arguments) as $name) {
            $attributes .= sprintf(' %s="{%s}"', $name, $name);
        }
        $body = '';
        foreach ($slots as $slot => $content) {
            $body .= $slot === 'default' ? $content : sprintf('<f:fragment name="%s">%s</f:fragment>', $slot, $content);
        }
        return sprintf(
            '<html xmlns:f="http://typo3.org/ns/TYPO3/CMS/Fluid/ViewHelpers" xmlns:d="http://typo3.org/ns/Webconsulting/Desiderio/Components/ComponentCollection" data-namespace-typo3-fluid="true">'
            . '<d:%1$s%2$s>%3$s</d:%1$s></html>',
            $component,
            $attributes,
            $body,
        );
    }
}
