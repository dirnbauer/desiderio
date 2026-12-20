<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * A price in the currency of the event and the notation of the page language:
 * "€890.00", "890,00 €", "CN¥4,200.00".
 *
 *     {dv:event.price(amount: priceOption.price, currency: event.currencyIso)}
 *
 * Prices always have two decimals. German puts the currency after the number,
 * Austrian German too: ICU would write "€ 890,00" there. `currency` is an
 * ISO 4217 code; an editor may also have typed something else ("Euro"), which
 * then follows the number as it is.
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
        if (preg_match('/^de[-_]AT\b/i', $locale) === 1) {
            $locale = 'de-DE';
        }
        $formatter = new \NumberFormatter($locale, $isCode ? \NumberFormatter::CURRENCY : \NumberFormatter::DECIMAL);
        $formatter->setAttribute(\NumberFormatter::MIN_FRACTION_DIGITS, 2);
        $formatter->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, 2);

        if ($isCode) {
            return (string)$formatter->formatCurrency($amount, $currency);
        }

        return trim($formatter->format($amount) . "\u{00A0}" . $currency, "\u{00A0} ");
    }
}
