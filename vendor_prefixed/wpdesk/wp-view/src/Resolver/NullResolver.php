<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Resolver;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Renderer\Renderer;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Resolver\Exception\CanNotResolve;
/**
 * This resolver never finds the file
 *
 * @package WPDesk\View\Resolver
 */
class NullResolver implements \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Resolver\Resolver
{
    public function resolve($name, \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Renderer\Renderer $renderer = null)
    {
        throw new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Resolver\Exception\CanNotResolve("Null Cannot resolve");
    }
}
