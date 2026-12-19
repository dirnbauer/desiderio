<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Jobs;

use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Checks an application on the server. EXT:jobapplications marks its fields as
 * required in the browser only.
 */
final class ApplicationValidator
{
    public const string REQUIRED = 'required';
    public const string EMAIL = 'email';
    public const string TOO_LONG = 'tooLong';
    public const string CONSENT = 'consent';

    /** Size of the database fields. */
    private const int FIELD_LENGTH = 255;

    /**
     * @param array<string, string> $values property => submitted value
     * @param int $messageLimit the plugin's limit in bytes, 0 for none
     * @return array<string, string> property => one of the constants above
     */
    public static function validate(array $values, bool $consent, int $messageLimit = 0): array
    {
        $errors = [];
        foreach (['firstName', 'lastName', 'email'] as $property) {
            if (trim($values[$property] ?? '') === '') {
                $errors[$property] = self::REQUIRED;
            }
        }
        if (!isset($errors['email']) && !GeneralUtility::validEmail(trim($values['email']))) {
            $errors['email'] = self::EMAIL;
        }
        foreach (['firstName', 'lastName', 'email', 'phone', 'salaryExpectation'] as $property) {
            if (!isset($errors[$property]) && mb_strlen($values[$property] ?? '') > self::FIELD_LENGTH) {
                $errors[$property] = self::TOO_LONG;
            }
        }
        // The extension counts bytes and would drop the whole form.
        if ($messageLimit > 0 && strlen($values['message'] ?? '') > $messageLimit) {
            $errors['message'] = self::TOO_LONG;
        }
        if (!$consent) {
            $errors['privacyAgreement'] = self::CONSENT;
        }

        return $errors;
    }
}
