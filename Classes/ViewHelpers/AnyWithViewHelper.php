<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3Fluid\Fluid\Core\Parser\SyntaxTree\BooleanNode;
use TYPO3Fluid\Fluid\Core\Rendering\RenderingContextInterface;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * Whether at least one entry of a collection has the given property set.
 *
 * Navigation, logo and gallery elements render an entry only when it has its
 * link or its file. `<f:if condition="{data.items}">` is still true when every
 * entry lacks it (a link field left empty, a file deleted), so the element
 * printed an empty navigation landmark, an empty list or a focusable region
 * without content. The property is read and judged exactly as Fluid does in
 * `<f:if condition="{item.link.url}">`.
 *
 * Usage:
 *   <f:if condition="{dv:anyWith(entries: data.link_items, property: 'link.url')}">
 */
final class AnyWithViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('entries', 'mixed', 'The collection to look through.');
        $this->registerArgument('property', 'string', 'Property path inside each entry, for example "link.url" or "image".', true);
    }

    public function render(): bool
    {
        $entries = $this->renderChildren();
        $property = trim((string)$this->arguments['property']);
        $context = $this->renderingContext;
        if (!$context instanceof RenderingContextInterface || !is_iterable($entries) || $property === '') {
            return false;
        }
        $variables = $context->getVariableProvider();
        foreach ($entries as $entry) {
            $value = $variables->getScopeCopy(['entry' => $entry])->getByPath('entry.' . $property);
            if (BooleanNode::convertToBoolean($value, $context)) {
                return true;
            }
        }

        return false;
    }

    public function getContentArgumentName(): string
    {
        return 'entries';
    }
}
