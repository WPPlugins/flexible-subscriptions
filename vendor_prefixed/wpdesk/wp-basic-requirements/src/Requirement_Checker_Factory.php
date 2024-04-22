<?php

namespace WPDesk\FlexibleSubscriptions\Vendor;

interface WPDesk_Requirement_Checker_Factory
{
    /**
     * @param $plugin_file
     * @param $plugin_name
     * @param $text_domain
     * @param $php_version
     * @param $wp_version
     *
     * @return WPDesk_Requirement_Checker
     */
    public function create_requirement_checker($plugin_file, $plugin_name, $text_domain);
}
\class_alias('WPDesk\\FlexibleSubscriptions\\Vendor\\WPDesk_Requirement_Checker_Factory', 'WPDesk_Requirement_Checker_Factory', \false);
