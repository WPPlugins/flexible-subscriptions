<?php

use WPDesk\FlexibleSubscriptions\HookProvider\Gateways;
use WPDesk\FlexibleSubscriptions\HookProvider\Init;
use WPDesk\FlexibleSubscriptions\HookProvider\WooCommerceSubscriptionsDetector;

defined('ABSPATH') || exit;

return [
	Init::class,
	WooCommerceSubscriptionsDetector::class,
	Gateways\GatewayCompatibilityLoader::class,
];
