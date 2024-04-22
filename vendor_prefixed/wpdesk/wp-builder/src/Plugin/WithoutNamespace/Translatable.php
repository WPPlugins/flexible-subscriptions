<?php

namespace WPDesk\FlexibleSubscriptions\Vendor;

if (!\interface_exists('WPDesk\\FlexibleSubscriptions\\Vendor\\WPDesk_Translable')) {
    require_once 'Translable.php';
}
/**
 * Have info about textdomain - how to translate texts
 *
 * have to be compatible with PHP 5.2.x
 */
interface WPDesk_Translatable extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk_Translable
{
    /** @return string */
    public function get_text_domain();
}
/**
 * Have info about textdomain - how to translate texts
 *
 * have to be compatible with PHP 5.2.x
 */
\class_alias('WPDesk\\FlexibleSubscriptions\\Vendor\\WPDesk_Translatable', 'WPDesk_Translatable', \false);
