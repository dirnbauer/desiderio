<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/** One icon per meaning across lists, search results and detail pages. */
final class RecordFactViewHelper extends AbstractViewHelper
{
    public const array ICONS = [
        'date' => 'calendar',
        'deadline' => 'calendar-clock',
        'time' => 'clock',
        'place' => 'map-pin',
        'online' => 'globe',
        'price' => 'tag',
        'person' => 'user',
        'people' => 'users',
        'organisation' => 'building',
        'level' => 'briefcase',
        'category' => 'folder',
        'document' => 'file',
        'mail' => 'mail',
        'phone' => 'phone',
        'language' => 'languages',
        'author' => 'user',
        'employment' => 'clock',
        'other' => '',
    ];

    public function initializeArguments(): void
    {
        $this->registerArgument('kind', 'string', 'Meaning of a record field', false, '');
    }

    /** @return array{kind: string, icon: string} */
    public function render(): array
    {
        $kind = (string)$this->arguments['kind'];
        if (!isset(self::ICONS[$kind])) {
            $kind = 'other';
        }

        return ['kind' => $kind, 'icon' => self::ICONS[$kind]];
    }
}
