<?php

/**
 * This file is part of the Carbon package.
 *
 * (c) Brian Nesbitt <brian@nesbot.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Carbon;

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogueInterface;
if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\LazyTranslator::class, \false)) {
    class LazyTranslator extends \WPDesk\FlexibleSubscriptions\Vendor\Carbon\AbstractTranslator implements \WPDesk\FlexibleSubscriptions\Vendor\Carbon\TranslatorStrongTypeInterface
    {
        public function trans(?string $id, array $parameters = [], ?string $domain = null, ?string $locale = null) : string
        {
            return $this->translate($id, $parameters, $domain, $locale);
        }
        public function getFromCatalogue(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogueInterface $catalogue, string $id, string $domain = 'messages')
        {
            $messages = $this->getPrivateProperty($catalogue, 'messages');
            if (isset($messages[$domain . \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogueInterface::INTL_DOMAIN_SUFFIX][$id])) {
                return $messages[$domain . \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\MessageCatalogueInterface::INTL_DOMAIN_SUFFIX][$id];
            }
            if (isset($messages[$domain][$id])) {
                return $messages[$domain][$id];
            }
            $fallbackCatalogue = $this->getPrivateProperty($catalogue, 'fallbackCatalogue');
            if ($fallbackCatalogue !== null) {
                return $this->getFromCatalogue($fallbackCatalogue, $id, $domain);
            }
            return $id;
        }
        private function getPrivateProperty($instance, string $field)
        {
            return (function (string $field) {
                return $this->{$field};
            })->call($instance, $field);
        }
    }
}
