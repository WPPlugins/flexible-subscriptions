<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\PluginBuilder\Plugin;

interface HookablePluginDependant extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\PluginBuilder\Plugin\Hookable
{
    /**
     * Set Plugin.
     *
     * @param AbstractPlugin $plugin Plugin.
     *
     * @return null
     */
    public function set_plugin(\WPDesk\FlexibleSubscriptions\Vendor\WPDesk\PluginBuilder\Plugin\AbstractPlugin $plugin);
    /**
     * Get plugin.
     *
     * @return AbstractPlugin.
     */
    public function get_plugin();
}
