<?php
/**
 * @var WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface $__fsb_compatibility_container
 */

use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidatesList;

global $__fsb_subscription_candidates;
$__fsb_subscription_candidates = $__fsb_compatibility_container->get(SubscriptionCandidatesList::class);

if ( ! class_exists( 'WC_Subscriptions_Cart' ) ) {
	class WC_Subscriptions_Cart {

		public static function cart_contains_subscription() {
			global $__fsb_subscription_candidates;

			return $__fsb_subscription_candidates->count() > 0;
		}

		/**
		 * Checks the cart to see if it contains a subscription product with a free trial
		 */
		public static function cart_contains_free_trial() {
			global $__fsb_subscription_candidates;

			$cart_contains_free_trial = false;

			if ( self::cart_contains_subscription() ) {
				foreach ($__fsb_subscription_candidates as $candidate) {
					if ($candidate->get_trial_duration() !== null) {
						$cart_contains_free_trial = true;
						break;
					}
				}
			}

			return $cart_contains_free_trial;
		}
	}
}
