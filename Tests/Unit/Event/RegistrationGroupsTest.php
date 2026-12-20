<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Tests\Unit\Event;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Webconsulting\Desiderio\ViewHelpers\Event\RegistrationGroupsViewHelper;

final class RegistrationGroupsTest extends TestCase
{
    #[Test]
    public function registrationsAreGroupedByWhatTheyMeanForTheMember(): void
    {
        $confirmed = self::registration(confirmed: true);
        $second = self::registration(confirmed: true);
        $waiting = self::registration(confirmed: true, waitlist: true);
        $open = self::registration();
        $past = self::registration(confirmed: true, ended: true);

        self::assertSame(
            [
                ['key' => 'unconfirmed', 'registrations' => [$open]],
                ['key' => 'confirmed', 'registrations' => [$confirmed, $second]],
                ['key' => 'waitlist', 'registrations' => [$waiting]],
                ['key' => 'past', 'registrations' => [$past]],
            ],
            RegistrationGroupsViewHelper::groups([$past, $confirmed, $waiting, $second, $open]),
        );
    }

    #[Test]
    public function furtherPeopleAndLostEventsAreNoRegistrationsOfTheirOwn(): void
    {
        $main = self::registration(confirmed: true);
        $companion = self::registration(confirmed: true);
        $companion->mainRegistration = $main;
        $withoutEvent = self::registration(confirmed: true);
        $withoutEvent->event = null;

        self::assertSame(
            [['key' => 'confirmed', 'registrations' => [$main]]],
            RegistrationGroupsViewHelper::groups([$main, $companion, $withoutEvent]),
        );
        self::assertSame([], RegistrationGroupsViewHelper::groups([$withoutEvent]));
    }

    private static function registration(bool $confirmed = false, bool $waitlist = false, bool $ended = false): \stdClass
    {
        $registration = new \stdClass();
        $registration->event = new \stdClass();
        $registration->event->isEnded = $ended;
        $registration->mainRegistration = null;
        $registration->confirmed = $confirmed;
        $registration->waitlist = $waitlist;

        return $registration;
    }
}
