<?php // phpcs:ignoreFile WordPress.Security.NonceVerification.Missing -- Nonces are verified in attached hook parents.

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Admin\Subscription;

use Exception;
use WPDesk\FlexibleSubscriptions\Subscription\Frequency;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Subscription\SubscriptionFinder;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\IntervalSpecification\SingleValueInterval;

/**
 * Whenever admin saves subscription metaboxes with update action, we
 * want to save additional available subscription data.
 */
class AdminSubscriptionUpdate implements HookProvider {

	private SubscriptionFinder $finder;

	public function __construct( SubscriptionFinder $finder ) {
		$this->finder = $finder;
	}

	public function hooks(): void {
		add_action( 'woocommerce_process_shop_order_meta', $this, 40, 1 );
	}

	/** @param int $subscription_id */
	public function __invoke( $subscription_id ): void {
		if ( empty( $_POST['woocommerce_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' ) ) {
			return;
		}

		// Check user has permission to edit.
		if ( ! current_user_can( 'edit_post', $subscription_id ) ) {
			return;
		}

		$subscription = $this->finder->find( $subscription_id );

		if ( ! $subscription instanceof Subscription ) {
			return;
		}

		// Save the linked parent order ID.
		if ( ! empty( $_POST['parent-order-id'] ) ) {
			$parent_order_id = wc_clean( wp_unslash( $_POST['parent-order-id'] ) );
			$subscription->set_parent_id( $parent_order_id );

			$parent = $subscription->get_parent();
			// translators: %s: parent order number (linked to its details screen).
			$subscription->add_order_note(
				sprintf(
					_x( 'Subscription linked to parent order %s via admin.', 'subscription note after linking to a parent order', 'flexible-subscriptions' ),
					sprintf( '<a href="%1$s">#%2$s</a> ', esc_url( $parent->get_edit_order_url() ), $parent->get_order_number() )
				),
				false,
				true
			);
		}

		$subscription->save();
	}
}
