<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers\Event;

use TYPO3\CMS\Core\Cache\CacheDataCollector;
use Webconsulting\Desiderio\ViewHelpers\AbstractRequestAwareViewHelper;

/**
 * Keeps the page in the cache no longer than the given day. A price option of
 * EXT:sf_event_mgt is valid through its last day; without this, the cached
 * page would go on showing an early bird price that the registration form no
 * longer offers.
 *
 *     <dv:event.cacheUntil date="{priceOption.validUntil}"/>
 */
final class CacheUntilViewHelper extends AbstractRequestAwareViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('date', \DateTimeInterface::class, 'Last valid day.');
    }

    public function render(): string
    {
        $date = $this->arguments['date'] ?? null;
        $collector = $this->request()?->getAttribute('frontend.cache.collector');
        if ($date instanceof \DateTimeInterface && $collector instanceof CacheDataCollector) {
            $lifetime = self::secondsLeft($date, new \DateTimeImmutable());
            if ($lifetime > 0) {
                $collector->restrictMaximumLifetime($lifetime);
            }
        }

        return '';
    }

    /**
     * @internal public for the unit test
     */
    public static function secondsLeft(\DateTimeInterface $lastDay, \DateTimeImmutable $now): int
    {
        $end = \DateTimeImmutable::createFromInterface($lastDay)->modify('midnight')->modify('+1 day');

        return $end->getTimestamp() - $now->getTimestamp();
    }
}
