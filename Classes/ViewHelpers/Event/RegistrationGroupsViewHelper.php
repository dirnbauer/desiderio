<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Extbase\Reflection\ObjectAccess;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Sorts the registrations of a member by what they mean for that member: to be
 * confirmed, confirmed, on the waiting list, over. Groups without entries are
 * left out.
 *
 *     <f:for each="{dv:event.registrationGroups(registrations: registrations)}" as="group">
 *         {group.key} {group.registrations}
 *     </f:for>
 *
 * EXT:sf_event_mgt stores one record for each person of a registration. Only
 * the main record is returned: it carries the number of people, and only it
 * can be cancelled. Registrations whose event no longer exists are left out.
 */
final class RegistrationGroupsViewHelper extends AbstractViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('registrations', 'mixed', 'The registrations in the order of the plugin.', true);
    }

    /**
     * @return list<array{key: string, registrations: non-empty-list<object>}>
     */
    public function render(): array
    {
        $registrations = $this->arguments['registrations'] ?? null;

        return self::groups(is_iterable($registrations) ? $registrations : []);
    }

    /**
     * @param iterable<mixed> $registrations
     * @return list<array{key: string, registrations: non-empty-list<object>}>
     *
     * @internal public for the unit test
     */
    public static function groups(iterable $registrations): array
    {
        $groups = ['unconfirmed' => [], 'confirmed' => [], 'waitlist' => [], 'past' => []];
        foreach ($registrations as $registration) {
            if (!is_object($registration)) {
                continue;
            }
            $event = ObjectAccess::getProperty($registration, 'event');
            if (!is_object($event) || ObjectAccess::getProperty($registration, 'mainRegistration') !== null) {
                continue;
            }
            $key = match (true) {
                (bool)ObjectAccess::getProperty($event, 'isEnded') => 'past',
                (bool)ObjectAccess::getProperty($registration, 'waitlist') => 'waitlist',
                (bool)ObjectAccess::getProperty($registration, 'confirmed') => 'confirmed',
                default => 'unconfirmed',
            };
            $groups[$key][] = $registration;
        }

        $result = [];
        foreach ($groups as $key => $members) {
            if ($members !== []) {
                $result[] = ['key' => $key, 'registrations' => $members];
            }
        }

        return $result;
    }
}
