<?php

use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Subscription\SubscriptionFinder;

if ( ! function_exists( 'wcs_is_subscription' ) ) {
	/**
	 * Check if a given object is a WC_Subscription (compat layer), or if a given ID
	 * belongs to an FSB subscription post type.
	 *
	 * @param mixed $subscription A WC_Subscription object or an ID.
	 * @return boolean true if it's an FSB subscription.
	 */
	function wcs_is_subscription( $subscription ) {
		if ( $subscription instanceof Subscription ) {
			return true;
		}

		if ( ! is_numeric( $subscription ) || $subscription <= 0 ) {
			return false;
		}

		$finder = new SubscriptionFinder();
		$fsb_subscription = $finder->find( (int) $subscription );

		return $fsb_subscription instanceof Subscription;
	}
}
