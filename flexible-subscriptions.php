<?php
/**
 * Plugin Name: Flexible Subscriptions
 * Plugin URI: https://www.wpdesk.net/products/flexible-subscriptions/
 * Description: Flexible Subscriptions is a WooCommerce extension that allows you to create flexible subscription products.
 * Version: 1.1.0
 * Author: WP Desk
 * Author URI: https://www.wpdesk.net/
 * Text Domain: flexible-subscriptions
 * Domain Path: /lang/
 * Requires at least: 6.3
 * Tested up to: 6.5
 * WC requires at least: 8.7
 * WC tested up to: 8.9
 * License: GPL v2 or later
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 *
 * Copyright 2024 WP Desk Ltd.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/vendor/autoload.php';

$plugin_version = '1.1.0';

$plugin_name        = 'Flexible Subscriptions';
$plugin_class_name  = \WPDesk\FlexibleSubscriptions\Plugin::class;
$plugin_text_domain = 'flexible-subscriptions';
$product_id         = 'Flexible Subscriptions';
$plugin_file        = __FILE__;
$plugin_dir         = __DIR__;

$requirements = [
	'php'          => '7.4',
	'wp'           => '6.2',
	'repo_plugins' => [
		[
			'name'      => 'woocommerce/woocommerce.php',
			'nice_name' => 'WooCommerce',
			'version'   => '8.5',
		],
	],
// 	'modules'      => [
// 		[
// 			'name'      => 'intl',
// 			'nice_name' => 'intl',
// 		],
// 	],
];


require __DIR__ . '/vendor_prefixed/php-di/php-di/src/functions.php';
require __DIR__ . '/vendor_prefixed/wpdesk/wp-plugin-flow-common/src/plugin-init-php52-free.php';
