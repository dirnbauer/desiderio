<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * An array with one entry whose key comes from a variable. Fluid's array
 * syntax only takes fixed keys:
 *
 *     {f:uri.action(arguments: '{di:pair(name: pageArgument, value: 2)}')}
 *
 * `with` holds further entries of the array.
 */
final class PairViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('name', 'string', 'Key of the entry.', true);
        $this->registerArgument('value', 'mixed', 'Value of the entry.', true);
        $this->registerArgument('with', 'array', 'Further entries of the array.', false, []);
    }

    /**
     * @return array<array-key, mixed>
     */
    public function render(): array
    {
        $name = $this->arguments['name'];
        $with = $this->arguments['with'];

        return [is_string($name) ? $name : '' => $this->arguments['value']] + (is_array($with) ? $with : []);
    }
}
