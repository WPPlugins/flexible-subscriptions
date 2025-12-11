<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Compatibility;

use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidate;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

/**
 * Map Flexible Subscriptions hooks to mirrored WooCommerce Subscriptions hooks for compatibility with external plugins.
 */
final class HookMapper implements HookProvider {
	public function hooks(): void {
		add_action( 'fsub/subscription/new', [ $this, 'on_subscription_created' ], 10, 3 );
		add_action( 'fsub/subscription_renewal/created', [ $this, 'on_subscription_renewal_created' ], 10, 2 );
		add_action( 'fsub/subscription/payment_request/pay', [ $this, 'on_scheduled_payment' ], 10, 1 );
		add_action( 'fsub/subscription/payment_request/updated_failing_payment_method', [ $this, 'on_updated_failing_payment_method' ], 10, 2 );
		add_filter( 'fsub/subscription/payment_meta_fields', [ $this, 'add_payment_meta' ], 10, 2 );
		add_action( 'fsub/subscription/validate_payment_meta', [ $this, 'validate_payment_meta' ], 10, 3 );
		add_action( 'woocommerce_fsb-variable-subscription_add_to_cart', [ $this, 'variation_add_to_cart_template' ] );
		\add_action( 'woocommerce_fsb-subscription_add_to_cart', [ $this, 'subscription_add_to_cart_template' ] );
	}

	public function on_subscription_created( $subscription, $order, $candidate ): void {
		$cart = $candidate instanceof SubscriptionCandidate ? $candidate->get_cart() : null;

		do_action( 'woocommerce_checkout_subscription_created', $subscription, $order, $cart );
	}

	public function on_subscription_renewal_created( $payment_request, $subscription ): void {
		// TODO: only run if WCS compatibility loaded.
		apply_filters( 'wcs_renewal_order_created', $payment_request, $subscription );
	}

	public function on_scheduled_payment( $payment_request ): void {
		do_action( 'woocommerce_scheduled_subscription_payment_' . $payment_request->get_payment_method(), $payment_request->get_total(), $payment_request );
	}

	public function on_updated_failing_payment_method( $subscription, $order ): void {
		$gateway_id = $order->get_payment_method();
		if ( $gateway_id ) {
			do_action( 'woocommerce_subscription_failing_payment_method_updated_' . $gateway_id, $subscription, $order );
		}
	}

	/**
	 * @param array        $payment_meta
	 * @param Subscription $subscription
	 *
	 * @return array
	 */
	public function add_payment_meta( $payment_meta, $subscription ) {
		return apply_filters( 'woocommerce_subscription_payment_meta', $payment_meta, $subscription );
	}

	/**
	 * @param array        $post_data
	 * @param Subscription $subscription
	 * @param string       $payment_mehtod
	 */
	public function validate_payment_meta( $post_data, $subscription, $payment_method ): void {
		do_action(
			'woocommerce_subscription_validate_payment_meta',
			$payment_method,
			$post_data,
			$subscription
		);
		do_action(
			'woocommerce_subscription_validate_payment_meta_' . $payment_method,
			$post_data,
			$subscription
		);
	}

	public function variation_add_to_cart_template(): void {
		do_action( 'woocommmerce_variable-subscription_add_to_cart' );
	}

	public function subscription_add_to_cart_template(): void {
		do_action( 'woocommmerce_subscription_add_to_cart' );
	}
}
