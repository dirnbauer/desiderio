<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Jobs;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\Jobs\ApplicationValidator;

final class ApplicationValidatorTest extends TestCase
{
    private const array VALID = ['firstName' => 'Ada', 'lastName' => 'Example', 'email' => 'ada@example.org'];

    #[Test]
    public function aCompleteApplicationHasNoErrors(): void
    {
        self::assertSame([], ApplicationValidator::validate(self::VALID, true, 2000));
    }

    #[Test]
    public function anEmptyFormNamesEveryRequiredField(): void
    {
        self::assertSame([
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required',
            'privacyAgreement' => 'consent',
        ], ApplicationValidator::validate(['firstName' => '  '], false));
    }

    #[Test]
    public function aWrongAddressAndTooLongTextsAreRefused(): void
    {
        self::assertSame(
            ['email' => 'email', 'phone' => 'tooLong', 'message' => 'tooLong'],
            ApplicationValidator::validate(['email' => 'ada@', 'phone' => str_repeat('1', 256), 'message' => str_repeat('a', 11)] + self::VALID, true, 10),
        );
    }

    #[Test]
    public function theLimitOfTheMessageCountsBytesAsTheExtensionDoes(): void
    {
        $message = ['message' => '申请职位'] + self::VALID;

        self::assertSame(['message' => 'tooLong'], ApplicationValidator::validate($message, true, 10));
        self::assertSame([], ApplicationValidator::validate($message, true, 12));
        self::assertSame([], ApplicationValidator::validate($message, true, 0));
    }
}
