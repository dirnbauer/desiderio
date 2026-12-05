<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Powermail;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Connects a Powermail control to its help text.
 *
 * A field's description is rendered below the control by
 * Partials/Form/FieldDescription.html with the id that descriptionId()
 * returns (di:powermail.descriptionId). This ViewHelper adds that id to the
 * control's `aria-describedby`, next to whatever is already there, and only
 * when the field has a description: an attribute that points at nothing is
 * worse than none.
 *
 * The id holds the uid of the field's form as well as its marker:
 * `powermail_field_description_<form uid>_<marker>`. Markers are unique per
 * form only, so two forms on one page that both have an `email` field got the
 * same id from the marker alone, and the second field's aria-describedby
 * pointed at the first form's text. A field without a page or form (a
 * duck-typed stand-in) keeps the marker-only id.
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
        $id = self::descriptionId($field);
        if ($id === null) {
            return $attributes;
        }

        $existing = $attributes['aria-describedby'] ?? '';
        $ids = preg_split('/\s+/', is_string($existing) ? $existing : '', -1, PREG_SPLIT_NO_EMPTY);
        if ($ids === false) {
            $ids = [];
        }
        if (!in_array($id, $ids, true)) {
            $ids[] = $id;
        }
        $attributes['aria-describedby'] = implode(' ', $ids);

        return $attributes;
    }

    /**
     * The id of the field's help text, or null when the field has none (no
     * description, no marker, or no field at all).
     */
    public static function descriptionId(mixed $field): ?string
    {
        if (!is_object($field) || !method_exists($field, 'getDescription') || !method_exists($field, 'getMarker')) {
            return null;
        }
        $description = $field->getDescription();
        $marker = $field->getMarker();
        if (!is_string($description) || trim($description) === '' || !is_string($marker) || $marker === '') {
            return null;
        }

        $formUid = self::formUid($field);

        return self::ID_PREFIX . ($formUid !== null ? $formUid . '_' : '') . $marker;
    }

    private static function formUid(object $field): ?int
    {
        if (!method_exists($field, 'getPage')) {
            return null;
        }
        $page = $field->getPage();
        if (!is_object($page) || !method_exists($page, 'getForm')) {
            return null;
        }
        try {
            $form = $page->getForm();
        } catch (\Throwable) {
            // Powermail's Page::getForm() is typed non-nullable but the
            // property is nullable: a page without a form throws a TypeError.
            return null;
        }
        if (!is_object($form) || !method_exists($form, 'getUid')) {
            return null;
        }
        $uid = $form->getUid();

        return is_int($uid) && $uid > 0 ? $uid : null;
    }

    public function getContentArgumentName(): string
    {
        return 'additionalAttributes';
    }
}
