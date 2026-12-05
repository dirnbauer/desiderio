<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Powermail;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * The id of a Powermail field's help text, the one di:powermail.describedBy
 * puts into the control's aria-describedby:
 *
 *     <p id="{di:powermail.descriptionId(field: field)}">{field.description}</p>
 *
 * Unique per form and field (see DescribedByViewHelper::descriptionId()).
 * Empty when the field has no help text.
 */
final class DescriptionIdViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('field', 'object', 'The Powermail field.', true);
    }

    public function render(): string
    {
        return DescribedByViewHelper::descriptionId($this->arguments['field']) ?? '';
    }
}
