<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Checkout;

use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidatesList;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

/**
 * If current WooCommerce settings prevent creating account during checkout, require customer to log in.
 */
final class RequireLoggedCustomer implements HookProvider {

	private SubscriptionCandidatesList $candidates;

	public function __construct( SubscriptionCandidatesList $candidates ) {
		$this->candidates = $candidates;
	}

	public function hooks(): void {
		add_filter( 'woocommerce_checkout_registration_required', [ $this, 'require_registration_during_checkout' ] );
		add_filter( 'woocommerce_checkout_must_be_logged_in_message', [ $this, 'account_required_message' ] );
	}

	/**
	 * @param bool $account_required
	 *
	 * @return bool
	 */
	public function require_registration_during_checkout( $account_required ) {
		if ( count( $this->candidates ) > 0 && ! is_user_logged_in() ) {
			return true;
		}

		return $account_required;
	}

	/**
	 * @param string $message
	 *
	 * @return string
	 */
	public function account_required_message( $message ) {
		if ( count( $this->candidates ) > 0 ) {
			return esc_html__( 'Your cart contains subscription products, but you must be logged in to make a purchase. Log to your account and proceed with checkout.', 'flexible-subscriptions' );
		}

		return $message;
	}
}
