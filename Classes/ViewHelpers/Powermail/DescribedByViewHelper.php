<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Powermail;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Connects a Powermail control to its help text.
 *
 * A field's description is rendered below the control by
 * Partials/Form/FieldDescription.html with the id
 * `powermail_field_description_<marker>`. This ViewHelper adds that id to the
 * control's `aria-describedby`, next to whatever is already there, and only
 * when the field has a description: an attribute that points at nothing is
 * worse than none.
 *
 *     additionalAttributes="{vh:validation.validationDataAttribute(field: field) -> di:powermail.describedBy(field: field)}"
 *
 * Powermail 14.3 ships the same idea as vh:misc.ariaDescribedByAttribute.
 * Desiderio brings its own so that its templates also render on earlier 14.x
 * releases, and so that this class needs nothing from Powermail: the field is
 * any object with getDescription() and getMarker().
 */
final class DescribedByViewHelper extends AbstractViewHelper
{
    public const string ID_PREFIX = 'powermail_field_description_';

    public function initializeArguments(): void
    {
        $this->registerArgument('field', 'object', 'The Powermail field.', true);
        $this->registerArgument('additionalAttributes', 'array', 'Attributes collected so far (also taken as the chained value).');
    }

    /**
     * @return array<string, mixed>
     */
    public function render(): array
    {
        $attributes = $this->renderChildren();
        if (!is_array($attributes)) {
            $attributes = [];
        }

        $field = $this->arguments['field'];
        if (!is_object($field) || !method_exists($field, 'getDescription') || !method_exists($field, 'getMarker')) {
            return $attributes;
        }
        $description = $field->getDescription();
        $marker = $field->getMarker();
        if (!is_string($description) || trim($description) === '' || !is_string($marker) || $marker === '') {
            return $attributes;
        }

        $existing = $attributes['aria-describedby'] ?? '';
        $ids = preg_split('/\s+/', is_string($existing) ? $existing : '', -1, PREG_SPLIT_NO_EMPTY);
        if ($ids === false) {
            $ids = [];
        }
        $id = self::ID_PREFIX . $marker;
        if (!in_array($id, $ids, true)) {
            $ids[] = $id;
        }
        $attributes['aria-describedby'] = implode(' ', $ids);

        return $attributes;
    }

    public function getContentArgumentName(): string
    {
        return 'additionalAttributes';
    }
}
