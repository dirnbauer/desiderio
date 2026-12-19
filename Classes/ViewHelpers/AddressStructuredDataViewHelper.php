<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use Webconsulting\Desiderio\Address\AddressProfile;
use Webconsulting\Desiderio\Address\AddressStructuredData;

/**
 * An address as JSON-LD: Person, LocalBusiness or Organization, depending on
 * the record. Pass only what the page shows.
 */
final class AddressStructuredDataViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function initializeArguments(): void
    {
        $this->registerArgument('profile', AddressProfile::class, 'Result of di:addressProfile.', true);
        $this->registerArgument('values', 'array', 'name, jobTitle, description, url, telephone, email, image, streetAddress, postalCode, addressLocality, addressRegion', true);
    }

    public function render(): string
    {
        $profile = $this->arguments['profile'];
        if (!$profile instanceof AddressProfile || !is_array($this->arguments['values'])) {
            return '';
        }
        $values = [];
        foreach ($this->arguments['values'] as $key => $value) {
            if (is_scalar($value) || $value instanceof \Stringable) {
                $values[(string)$key] = trim(html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5));
            }
        }

        return '<script type="application/ld+json" data-desiderio-address' . $this->nonceAttribute() . '>'
            . AddressStructuredData::json(AddressStructuredData::build($profile, $values)) . '</script>';
    }
}
