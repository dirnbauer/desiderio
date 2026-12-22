<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Members;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Event\Mvc\BeforeActionCallEvent;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;
use TYPO3\CMS\Frontend\Authentication\FrontendUserAuthentication;
use Webconsulting\Desiderio\EventListener\ConfirmMemberDeletion;

final class ConfirmMemberDeletionTest extends TestCase
{
    private const string USERNAME = 'Jörg+team(1)@example.org';

    #[Test]
    #[DataProvider('requests')]
    public function checksOnlyTheAuthenticatedNameOnMemberDeletion(
        mixed $confirmation,
        bool $allow,
        string $method = 'POST',
        ?string $username = self::USERNAME,
        string $action = 'deleteAction',
        bool $enabled = true,
        string $extension = 'Femanager',
    ): void {
        $configuration = self::createStub(ConfigurationManagerInterface::class);
        $configuration->method('getConfiguration')->willReturn(['edit' => ['requireDeleteConfirmation' => $enabled]]);
        $member = self::createStub(FrontendUserAuthentication::class);
        $member->method('getUserName')->willReturn($username);
        $request = self::createStub(RequestInterface::class);
        $request->method('getControllerExtensionName')->willReturn($extension);
        $request->method('getControllerName')->willReturn('Edit');
        $request->method('getMethod')->willReturn($method);
        $request->method('getAttribute')->willReturnCallback(static fn(string $name): mixed => $name === 'frontend.user' ? $member : null);
        $request->method('getParsedBody')->willReturn(['tx_femanager_edit' => [
            'user' => ['username' => 'forged'],
            ...($confirmation === null ? [] : ['deleteConfirmation' => $confirmation]),
        ]]);

        $event = new BeforeActionCallEvent('In2code\Femanager\Controller\EditController', $action, [], $request);
        try {
            (new ConfirmMemberDeletion($configuration))($event);
            self::assertTrue($allow, 'An unconfirmed deletion reached the controller.');
        } catch (PropagateResponseException $exception) {
            self::assertFalse($allow);
            self::assertSame(422, $exception->getResponse()->getStatusCode());
            self::assertSame('no-store', $exception->getResponse()->getHeaderLine('Cache-Control'));
        }
    }

    /** @return iterable<string, array<mixed>> */
    public static function requests(): iterable
    {
        yield 'exact username' => [self::USERNAME, true];
        yield 'omitted confirmation' => [null, false];
        yield 'different case' => [mb_strtolower(self::USERNAME), false];
        yield 'trailing whitespace' => [self::USERNAME . ' ', false];
        yield 'submitted user field is untrusted' => ['forged', false];
        yield 'array instead of string' => [[self::USERNAME], false];
        yield 'wrong method' => [self::USERNAME, false, 'GET'];
        yield 'logged out' => [self::USERNAME, false, 'POST', null];
        yield 'empty login' => ['', false, 'POST', ''];
        yield 'other action' => [null, true, 'POST', self::USERNAME, 'updateAction'];
        yield 'different site set' => [null, true, 'POST', self::USERNAME, 'deleteAction', false];
        yield 'other extension' => [null, true, 'POST', self::USERNAME, 'deleteAction', true, 'Other'];
    }
}
