<?php // phpcs:ignoreFile WordPress.Security.NonceVerification.Missing -- Nonces are verified in attached hook parents.

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Admin\Subscription;

use DateTimeImmutable;
use DateTimeZone;
use WPDesk\FlexibleSubscriptions\Subscription\NullPeriod;
use WPDesk\FlexibleSubscriptions\Subscription\Schedule;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Subscription\SubscriptionFinder;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval\SingleUnitSpec;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval\WPInterval;

/**
 * Whenever admin saves subscription metaboxes with update action, we
 * want to save additional available subscription data.
 */
class AdminSubscriptionUpdate implements HookProvider {

	private SubscriptionFinder $finder;

	private Schedule $schedule;

	public function __construct( SubscriptionFinder $finder, Schedule $schedule ) {
		$this->finder   = $finder;
		$this->schedule = $schedule;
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

		try {
			/**
			 * Filters the payment meta data before saving the subscription.
			 *
			 * @param array        $post_data    The `$_POST` superglobal array.
			 * @param Subscription $subscription The subscription object being processed.
			 * @param string       $payment_method The slug of the payment method.
			 *
			 * @since 1.6.0
			 */
			do_action( 'fsub/subscription/validate_payment_meta', $_POST, $subscription, $subscription->get_payment_method() );
		} catch ( \Exception $e ) {
			$subscription->add_order_note( $e->getMessage(), 0, true );
		}

		// Save the linked parent order ID.
		if ( ! empty( $_POST['parent-order-id'] ) ) {
			$parent_order_id = absint( wp_unslash( $_POST['parent-order-id'] ) );
			$subscription->set_parent_id( $parent_order_id );

			$parent = $subscription->get_parent();
			// translators: %s: parent order number (linked to its details screen).
			$subscription->add_order_note(
				sprintf(
					_x( 'Subscription linked to parent order %s via admin.', 'subscription note after linking to a parent order', 'flexible-subscriptions' ),
					sprintf( '<a href="%1$s">#%2$s</a> ', esc_url( $parent->get_edit_order_url() ), $parent->get_order_number() )
				),
				0,
				true
			);
		}

		if ( isset( $_POST['order_status'], $_POST['original_order_status'] ) ) {
			$previous_status = str_replace( 'wc-', '', sanitize_text_field( wp_unslash( $_POST['original_order_status'] ) ) );
			$new_status      = str_replace( 'wc-', '', sanitize_text_field( wp_unslash( $_POST['order_status'] ) ) );

			if ( $previous_status !== $new_status && in_array( $new_status, [ 'pending-cancel', 'cancelled' ], true ) && ! in_array( $previous_status, [ 'pending-cancel', 'cancelled' ], true ) ) {
				$subscription->set_cancelled_date( new \DateTimeImmutable( gmdate( 'Y-m-d H:i:s' ), new \DateTimeZone( 'UTC' ) ) );
			}
		}

		if ( isset( $_POST['billing_interval'] ) || isset( $_POST['billing_period'] ) ) {
			$subscription->set_billing_frequency(
				WPInterval::from_spec(
					new SingleUnitSpec(
						isset( $_POST['billing_interval'] ) ? (int) wp_unslash( $_POST['billing_interval'] ) : $subscription->get_billing_frequency()->length(),
						isset( $_POST['billing_period'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_period'] ) ) : $subscription->get_billing_frequency()->unit(),
					)
				)
			);
		}

		$changed_dates = array_merge(
			[],
			$this->update_date_field( $subscription, 'start_date', esc_html__( 'Start date', 'flexible-subscriptions' ) ),
			$this->update_date_field( $subscription, 'current_period_end', esc_html__( 'Next payment date', 'flexible-subscriptions' ) ),
			$this->update_date_field( $subscription, 'trial_end_date', esc_html__( 'Trial end date', 'flexible-subscriptions' ) ),
			$this->update_date_field( $subscription, 'end_date', esc_html__( 'End date', 'flexible-subscriptions' ) )
		);

		$subscription->save();

		if ( ! empty( $changed_dates ) ) {
			if (
				(array_key_exists('trial_end_date', $changed_dates) && ! array_key_exists('current_period_end', $changed_dates)) || $subscription->get_current_period() instanceof NullPeriod ) {
				// If user changes only the trial date, we have to adjust the next payment to align.
				$subscription->recalculate_periods();
				$subscription->save();
				$this->schedule->schedule_payment_request( $subscription );

				$changed_dates['current_period_end'] = [
					'label' => esc_html__( 'Next payment date', 'flexible-subscriptions' ),
					'value' => $subscription->get_current_period_end()->format( get_option( 'date_format' ) ),
				];
			}

			if ( array_key_exists( 'current_period_end', $changed_dates ) ) {
				$this->schedule->schedule_payment_request( $subscription );
			}

			if (isset($changed_dates['end_date'])) {
				$this->schedule->cancel( $subscription );
			}

			$note_message = esc_html__( 'Subscription dates updated via admin', 'flexible-subscriptions' ) . ': ';
			$date_strings = [];
			foreach ( $changed_dates as $date_data ) {
				$date_strings[] = sprintf( '%1$s: %2$s', $date_data['label'], $date_data['value'] );
			}
			$note_message .= implode( '</br>', $date_strings );
			$subscription->add_order_note( $note_message, 0, true );
		}
	}

	/**
	 * @param Subscription $subscription
	 * @param string $field_name
	 * @param string $field_label
	 *
	 * @return array
	 */
	private function update_date_field( Subscription $subscription, string $field_name, string $field_label ): array {
		if ( ! isset( $_POST[ $field_name ] ) ) {
			return [];
		}

		$date_str     = sanitize_text_field( wp_unslash( $_POST[ $field_name ] ) );
		// @phpstan-ignore method.dynamicName
		$current_date = $subscription->{'get_' . $field_name}();
		$new_date     = null;

		if ( ! empty( $date_str ) ) {
			try {
				$new_date = DateTimeImmutable::createFromFormat( 'Y-m-d\TH:i', $date_str, wp_timezone() );

				$new_date = $new_date->setTimezone( new DateTimeZone( 'UTC' ) );
			} catch ( \Exception $e ) {
				// Date parsing error, ignore and don't update.
				return [];
			}
		}

		if ( $current_date != $new_date ) {
			// @phpstan-ignore method.dynamicName
			$subscription->{'set_' . $field_name}( $new_date );

			if ( $new_date instanceof \DateTimeInterface ) {
				// Convert back to site timezone.
				$new_date = $new_date->setTimezone( wp_timezone() );
			}

			return [
				$field_name => [
					'label' => $field_label,
					'value' => ( $new_date instanceof \DateTimeInterface ? date_i18n( get_option( 'date_format' ), $new_date->getTimestamp() ) : esc_html__( 'empty', 'flexible-subscriptions' ) ),
				]
			];
		}

		return [];
	}
}
