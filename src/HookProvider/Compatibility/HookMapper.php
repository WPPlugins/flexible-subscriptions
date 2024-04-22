<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Compatibility;

use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

/**
 * Map Flexible Subscriptions hooks to mirrored WooCommerce Subscriptions hooks for compatibility with external plugins.
 */
final class HookMapper implements HookProvider {
	public function hooks(): void {
		add_action( 'fsub/subscription_renewal/created', [ $this, 'on_subscription_renewal_created' ], 10, 2 );
		add_action( 'fsub/subscription/payment_request/pay', [ $this, 'on_scheduled_payment' ], 10, 1 );
	}

	public function on_subscription_renewal_created( $payment_request, $subscription ): void {
		// TODO: only run if WCS compatibility loaded.
		apply_filters( 'wcs_renewal_order_created', $payment_request, $subscription );
	}

	public function on_scheduled_payment( $payment_request ): void {
		do_action( 'woocommerce_scheduled_subscription_payment_' . $payment_request->get_payment_method(), $payment_request->get_total(), $payment_request );
	}
}
