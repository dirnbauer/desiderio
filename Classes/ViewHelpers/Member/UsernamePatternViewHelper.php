<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Member;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/** An HTML pattern matches the whole input, even when JavaScript is off. */
final class UsernamePatternViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('username', 'string', 'Current login name', true);
    }

    public function render(): string
    {
        // Escape each code point so names containing regex operators always match literally.
        $pattern = '';
        foreach (mb_str_split((string)$this->arguments['username'], 1, 'UTF-8') as $character) {
            $pattern .= sprintf('\u{%x}', mb_ord($character, 'UTF-8'));
        }
        return $pattern;
    }
}
