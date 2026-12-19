<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * A price in the currency of the event and the notation of the page language:
 * "€890", "890 €", "CN¥4,200".
 *
 *     {dv:event.price(amount: priceOption.price, currency: event.currencyIso)}
 *
 * Whole amounts come without decimals. `currency` is an ISO 4217 code; an
 * editor may also have typed something else ("Euro"), which then follows the
 * number as it is.
 */
final class PriceViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('amount', 'float', 'The price.', true);
        $this->registerArgument('currency', 'string', 'ISO 4217 code, or the currency as typed by the editor.', false, '');
    }

    public function render(): string
    {
        $amount = $this->arguments['amount'] ?? 0;
        $language = $this->request()?->getAttribute('language');

        return self::format(
            is_numeric($amount) ? (float)$amount : 0.0,
            trim($this->stringArgument('currency')),
            $language instanceof SiteLanguage ? $language->getLocale()->getName() : 'en-US',
        );
    }

    /**
     * @internal public for the unit test
     */
    public static function format(float $amount, string $currency, string $locale): string
    {
        $isCode = preg_match('/^[A-Z]{3}$/', $currency) === 1;
        $formatter = new \NumberFormatter($locale, $isCode ? \NumberFormatter::CURRENCY : \NumberFormatter::DECIMAL);
        $decimals = fmod($amount, 1.0) === 0.0 ? 0 : 2;
        $formatter->setAttribute(\NumberFormatter::MIN_FRACTION_DIGITS, $decimals);
        $formatter->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, $decimals);

        if ($isCode) {
            return (string)$formatter->formatCurrency($amount, $currency);
        }

        return trim($formatter->format($amount) . "\u{00A0}" . $currency, "\u{00A0} ");
    }
}
