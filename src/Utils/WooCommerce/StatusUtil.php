<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Utils\WooCommerce;

class StatusUtil {

	public static function get_paid_statuses(): array {
		// WARN: This doesn't adhere to original filter. Missing arguments.
		return [ apply_filters( 'woocommerce_payment_complete_order_status', 'processing' ), 'processing', 'completed' ];
	}

	public static function get_unpaid_statuses(): array {
		return apply_filters( 'woocommerce_valid_order_statuses_for_payment', [ 'pending', 'on-hold', 'failed' ] );
	}
}
