<?php
declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Cart;

use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidatesList;
use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidate;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

/**
 * Verify if cart payment is required for multiple cases, like
 * subscription with free trial.
 */
class PaymentRequired implements HookProvider {

	private SubscriptionCandidatesList $candidates;

	public function __construct( SubscriptionCandidatesList $candidates ) {
		$this->candidates = $candidates;
	}

	public function hooks(): void {
		add_filter( 'woocommerce_cart_needs_payment', $this, 10, 2 );
	}

	/**
	 * @param bool $needs_payment
	 *
	 * @param \WC_Cart $cart
	 * @return bool
	 */
	public function __invoke( $needs_payment, $cart ) {
		if ( $needs_payment === true || $cart->get_total() > 0 ) {
			return $needs_payment;
		}

		if ( count( $this->candidates ) === 0 ) {
			return $needs_payment;
		}

		$total = array_reduce(
			iterator_to_array( $this->candidates ),
			fn ( $tot, SubscriptionCandidate $item ) => $tot + $item->get_subtotal(),
			0
		);

		return $total > 0;
	}
}
