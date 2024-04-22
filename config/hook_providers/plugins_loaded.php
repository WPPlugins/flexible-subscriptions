<?php

use WPDesk\FlexibleSubscriptions\HookProvider\Gateways;
use WPDesk\FlexibleSubscriptions\HookProvider\WooCommerceSubscriptionsDetector;

defined('ABSPATH') || exit;

return [
	WooCommerceSubscriptionsDetector::class,
	Gateways\GatewayCompatibilityLoader::class,
];
