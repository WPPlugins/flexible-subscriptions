<?php

use WPDesk\FlexibleSubscriptions\HookProvider\Admin\PluginLinks;
use WPDesk\FlexibleSubscriptions\HookProvider\Gateways;
use WPDesk\FlexibleSubscriptions\HookProvider\Init;
use WPDesk\FlexibleSubscriptions\HookProvider\WooCommerceSubscriptionsDetector;

defined( 'ABSPATH' ) || exit;

return [
	[
		'handler'  => WooCommerceSubscriptionsDetector::class,
		'priority' => -9,
	],
	'plugins_loaded' => [
		Init::class,
		Gateways\GatewayCompatibilityLoader::class,
		PluginLinks::class,
	],
];
