<?php

use WPDesk\FlexibleSubscriptions\Product\SubscriptionProduct;
use WPDesk\FlexibleSubscriptions\Product\SubscriptionProductWrapper;

if ( class_exists( 'WC_Subscriptions_Product' ) ) {
	return;
}

class WC_Subscriptions_Product {

	/**
	 * Checks a given product to determine if it is a subscription.
	 *
	 * @param int|\WC_Product $product Either a product object or product's post ID.
	 *
	 * @return bool
	 */
	public static function is_subscription( $product ) {
		if ( $product instanceof SubscriptionProduct ) {
			return true;
		}

		if ( is_numeric( $product ) ) {
			return wc_get_product( $product ) instanceof SubscriptionProduct;
		}

		return false;
	}

	/**
	 * Returns the trial length.
	 *
	 * @param mixed $product A WC_Product object or product ID
	 * @return int Length of the trial, or 0 if none.
	 */
	public static function get_trial_length( $product ) {
		$product_instance = self::get_fsb_product_wrapper( $product );
		if ( ! $product_instance ) {
			return 0;
		}

		return $product_instance->get_trial_length();
	}

	/**
	 * Returns the sign-up fee for a subscription.
	 *
	 * @param mixed $product A WC_Product object or product ID
	 * @return string|float The value of the sign-up fee, or 0.
	 */
	public static function get_sign_up_fee( $product ) {
		$product_instance = self::get_fsb_product_wrapper( $product );
		if ( ! $product_instance ) {
			return 0;
		}

		return $product_instance->get_signup_fee() ?: 0;
	}

	private static function get_fsb_product_wrapper( $product ): ?SubscriptionProductWrapper {
		if ( $product instanceof SubscriptionProduct ) {
			return new SubscriptionProductWrapper( $product );
		}

		if ( is_numeric( $product ) ) {
			$_product = wc_get_product( $product );
			if ( $_product instanceof SubscriptionProduct ) {
				return new SubscriptionProductWrapper( $_product );
			}
		}

		return null;
	}
}
