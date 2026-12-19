<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * An array with one entry whose key comes from a variable. Fluid's array
 * syntax only takes fixed keys:
 *
 *     {f:uri.action(arguments: '{di:pair(name: pageArgument, value: 2)}')}
 */
final class PairViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('name', 'string', 'Key of the entry.', true);
        $this->registerArgument('value', 'mixed', 'Value of the entry.', true);
    }

    /**
     * @return array<string, mixed>
     */
    public function render(): array
    {
        $name = $this->arguments['name'];

        return [is_string($name) ? $name : '' => $this->arguments['value']];
    }
}
