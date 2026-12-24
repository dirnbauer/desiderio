<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Functional\Cache;

use Composer\InstalledVersions;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContext;
use Webconsulting\Desiderio\Jobs\LocationRepository;
use Webconsulting\Desiderio\ViewHelpers\Jobs\LocationsViewHelper;

final class JobLocationsCacheTagsTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['fluid_styled_content', 'form', 'workspaces'];
    protected array $testExtensionsToLoad = ['webconsulting/desiderio', 'itx/jobapplications'];

    protected function setUp(): void
    {
        if (!InstalledVersions::isInstalled('itx/jobapplications')) {
            self::markTestSkipped('Requires optional EXT:jobapplications.');
        }
        parent::setUp();
    }

    public function testOnlyDesideriosFallbackQueryAddsPageDependencies(): void
    {
        $collector = new CacheDataCollector();
        $content = GeneralUtility::makeInstance(ContentObjectRenderer::class);
        $content->data = ['pages' => '1'];
        $request = new ServerRequest()
            ->withAttribute('currentContentObject', $content)
            ->withAttribute('language', new SiteLanguage(0, 'en_US', new Uri('/'), []))
            ->withAttribute('frontend.cache.collector', $collector);
        $context = new RenderingContext();
        $context->setAttribute(ServerRequestInterface::class, $request);
        $helper = new LocationsViewHelper(new LocationRepository($this->getConnectionPool(), GeneralUtility::makeInstance(PageRepository::class)));
        $helper->setRenderingContext($context);
        $supplied = [['uid' => 11, 'name' => 'Vienna']];
        $helper->setArguments(['locations' => $supplied]);
        self::assertSame($supplied, $helper->render());
        self::assertSame([], $collector->getCacheTags());

        $helper->setArguments(['locations' => []]);
        self::assertSame([], $helper->render());
        self::assertSame(
            ['tx_jobapplications_domain_model_posting', 'tx_jobapplications_domain_model_location'],
            array_column($collector->getCacheTags(), 'name'),
        );
    }
}
