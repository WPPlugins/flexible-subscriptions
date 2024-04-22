<?php

namespace WPDesk\FlexibleSubscriptions\Vendor;

/**
 * This file is part of the Carbon package.
 *
 * (c) Brian Nesbitt <brian@nesbot.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\PluralizationRules;
// @codeCoverageIgnoreStart
if (\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\PluralizationRules::class)) {
    \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\PluralizationRules::set(static function ($number) {
        return \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\PluralizationRules::get($number, 'ca');
    }, 'ca_ES_Valencia');
}
// @codeCoverageIgnoreEnd
return \array_replace_recursive(require __DIR__ . '/ca.php', []);
