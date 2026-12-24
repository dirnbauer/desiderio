<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\ViewHelpers;

use TYPO3\CMS\Core\Cache\CacheDataCollectorInterface;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Extbase\DomainObject\AbstractDomainObject;
use Webconsulting\Desiderio\Address\AddressProfile;
use Webconsulting\Desiderio\Address\AddressProfileFactory;

/**
 * The fields Desiderio adds to an address of EXT:tt_address:
 *
 *     <f:variable name="profile" value="{di:addressProfile(address: address)}"/>
 *     {profile.industry} {profile.country} {profile.mapUrl}
 */
final class AddressProfileViewHelper extends AbstractRequestAwareViewHelper
{
    protected $escapeOutput = false;

    public function __construct(
        private readonly AddressProfileFactory $factory,
        private readonly Context $context,
    ) {}

    public function initializeArguments(): void
    {
        $this->registerArgument('address', AbstractDomainObject::class, 'The address record of the plugin.', true);
    }

    public function render(): ?AddressProfile
    {
        $address = $this->arguments['address'];
        if (!$address instanceof AbstractDomainObject) {
            return null;
        }
        $uid = $address->_getProperty('_localizedUid');
        $uid = is_int($uid) && $uid > 0 ? $uid : (int)$address->getUid();
        $this->addPageCacheTags('tt_address_' . $uid, 'tt_address_' . $address->getUid());
        $collector = $this->request()?->getAttribute('frontend.cache.collector');
        $language = $this->request()?->getAttribute('language');
        $aspect = $this->context->getAspect('language');

        return $this->factory->create(
            $uid,
            $language instanceof SiteLanguage ? (string)$language->getLocale() : 'en',
            $aspect instanceof LanguageAspect ? $aspect : new LanguageAspect(),
            $collector instanceof CacheDataCollectorInterface ? $collector : null,
        );
    }
}
