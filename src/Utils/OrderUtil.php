<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Utils;

class OrderUtil {

	/**
	 * The default data keys that are excluded from the copy.
	 *
	 * @var string[]
	 */
	private const EXCLUDED_META_KEYS = [
		'_paid_date',
		'_date_paid',
		'_completed_date',
		'_date_completed',
		'_edit_last',
		'_subscription_switch_data',
		'_order_key',
		'_edit_lock',
		'_wc_points_earned',
		'_transaction_id',
		'_billing_interval',
		'_billing_period',
		'_subscription_resubscribe',
		'_subscription_renewal',
		'_subscription_switch',
		'_payment_method',
		'_payment_method_title',
		'_suspension_count',
		'_requires_manual_renewal',
		'_cancelled_email_sent',
		'_trial_period',
		'_created_via',
		'_order_stock_reduced',
	];

	public static function copy_data( \WC_Order $source, \WC_Order $destination ) {
		$data  = self::get_meta_data( $source );
		$data += self::get_order_data( $source );
		$data += self::get_operational_data( $source );
		$data += self::get_address_data( $source );

		// Payment token meta isn't accounted from in the above methods, so we need to add it separately.
		if ( ! isset( $data['_payment_tokens'] ) ) {
			$tokens = $source->get_payment_tokens();

			if ( ! empty( $tokens ) ) {
				$data['_payment_tokens'] = $tokens;
			}
		}

		// Remove any excluded meta keys.
		$data = array_filter(
			$data,
			function ( $key ) {
				return ! in_array( $key, self::EXCLUDED_META_KEYS, true );
			},
			\ARRAY_FILTER_USE_KEY
		);

		foreach ( $data as $key => $value ) {
			self::set_data( $destination, $key, maybe_unserialize( $value ) );
		}

		$destination->save();
	}

	private static function set_data( \WC_Order $destination, string $key, $value ): void {
		// WC will automatically set/update these keys when a shipping/billing address attribute changes so we can ignore these keys.
		if ( in_array( $key, [ '_shipping_address_index', '_billing_address_index' ], true ) ) {
			return;
		}

		// The WC_Order setter for these keys will expect an array of values, return early if the value is not an array.
		if (
			in_array( $key, [ '_shipping_address', '_shipping', '_billing_address', '_billing' ], true )
			&& ! is_array( $value )
		) {
			return;
		}

		// Special cases where properties with setters don't map nicely to their function names.
		$setter_map = [
			'_cart_discount'      => 'set_discount_total',
			'_cart_discount_tax'  => 'set_discount_tax',
			'_customer_user'      => 'set_customer_id',
			'_order_tax'          => 'set_cart_tax',
			'_order_shipping'     => 'set_shipping_total',
			'_order_currency'     => 'set_currency',
			'_order_shipping_tax' => 'set_shipping_tax',
			'_order_total'        => 'set_total',
			'_order_version'      => 'set_version',
		];

		$setter = isset( $setter_map[ $key ] ) ? $setter_map[ $key ] : 'set_' . ltrim( $key, '_' );

		if ( is_callable( [ $destination, $setter ] ) ) {
			// Re-bool the value before setting it. Setters like `set_prices_include_tax()` expect a bool.
			if ( is_string( $value ) && in_array( $value, [ 'yes', 'no' ], true ) ) {
				$value = 'yes' === $value;
			}

			$destination->{$setter}( $value );
		} elseif ( '_payment_tokens' === $key ) {
			// Payment tokens don't have a setter and cannot be set via metadata so we need to set them via the datastore.
			$destination->get_data_store()->update_payment_token_ids( $destination, $value );
		} else {
			$destination->update_meta_data( $key, $value );
		}
	}

		/**
		 * Gets the "from" object's meta data.
		 *
		 * @return string[] The meta data.
		 */
	private static function get_meta_data( \WC_Order $source ): array {
		$meta_data = [];

		foreach ( $source->get_meta_data() as $meta ) {
			$meta_data[ $meta->key ] = $meta->value;
		}

		return $meta_data;
	}

	/**
	 * Gets the "from" object's operational data that was previously stored in wp post meta.
	 *
	 * @return string[] The operational data with the legacy meta key.
	 */
	private static function get_operational_data( \WC_Order $source ): array {
		return [
			'_created_via'                  => $source->get_created_via( 'edit' ),
			'_order_version'                => $source->get_version( 'edit' ),
			'_prices_include_tax'           => wc_bool_to_string( $source->get_prices_include_tax( 'edit' ) ),
			'_recorded_coupon_usage_counts' => wc_bool_to_string( $source->get_recorded_coupon_usage_counts( 'edit' ) ),
			'_download_permissions_granted' => wc_bool_to_string( $source->get_download_permissions_granted( 'edit' ) ),
			'_cart_hash'                    => $source->get_cart_hash( 'edit' ),
			'_new_order_email_sent'         => wc_bool_to_string( $source->get_new_order_email_sent( 'edit' ) ),
			'_order_key'                    => $source->get_order_key( 'edit' ),
			'_order_stock_reduced'          => $source->get_order_stock_reduced( 'edit' ),
			'_date_paid'                    => $source->get_date_paid( 'edit' ),
			'_date_completed'               => $source->get_date_completed( 'edit' ),
			'_order_shipping_tax'           => $source->get_shipping_tax( 'edit' ),
			'_order_shipping'               => $source->get_shipping_total( 'edit' ),
			'_cart_discount_tax'            => $source->get_discount_tax( 'edit' ),
			'_cart_discount'                => $source->get_discount_total( 'edit' ),
			'_recorded_sales'               => wc_bool_to_string( $source->get_recorded_sales( 'edit' ) ),
		];
	}

	/**
	 * Gets the "from" object's core data that was previously stored in wp post meta.
	 *
	 * @return string[] The core data with the legacy meta keys.
	 */
	private static function get_order_data( \WC_Order $source ): array {
		return [
			'_order_currency'       => $source->get_currency( 'edit' ),
			'_order_tax'            => $source->get_cart_tax( 'edit' ),
			'_order_total'          => $source->get_total( 'edit' ),
			'_customer_user'        => $source->get_customer_id( 'edit' ),
			'_billing_email'        => $source->get_billing_email( 'edit' ),
			'_payment_method'       => $source->get_payment_method( 'edit' ),
			'_payment_method_title' => $source->get_payment_method_title( 'edit' ),
			'_customer_ip_address'  => $source->get_customer_ip_address( 'edit' ),
			'_customer_user_agent'  => $source->get_customer_user_agent( 'edit' ),
			'_transaction_id'       => $source->get_transaction_id( 'edit' ),
		];
	}

	/**
	 * Gets the "from" object's address data that was previously stored in wp post meta.
	 *
	 * @return string[] The address data with the legacy meta keys.
	 */
	private static function get_address_data( \WC_Order $source ): array {
		return array_filter(
			[
				'_billing_first_name'  => $source->get_billing_first_name( 'edit' ),
				'_billing_last_name'   => $source->get_billing_last_name( 'edit' ),
				'_billing_company'     => $source->get_billing_company( 'edit' ),
				'_billing_address_1'   => $source->get_billing_address_1( 'edit' ),
				'_billing_address_2'   => $source->get_billing_address_2( 'edit' ),
				'_billing_city'        => $source->get_billing_city( 'edit' ),
				'_billing_state'       => $source->get_billing_state( 'edit' ),
				'_billing_postcode'    => $source->get_billing_postcode( 'edit' ),
				'_billing_country'     => $source->get_billing_country( 'edit' ),
				'_billing_email'       => $source->get_billing_email( 'edit' ),
				'_billing_phone'       => $source->get_billing_phone( 'edit' ),
				'_shipping_first_name' => $source->get_shipping_first_name( 'edit' ),
				'_shipping_last_name'  => $source->get_shipping_last_name( 'edit' ),
				'_shipping_company'    => $source->get_shipping_company( 'edit' ),
				'_shipping_address_1'  => $source->get_shipping_address_1( 'edit' ),
				'_shipping_address_2'  => $source->get_shipping_address_2( 'edit' ),
				'_shipping_city'       => $source->get_shipping_city( 'edit' ),
				'_shipping_state'      => $source->get_shipping_state( 'edit' ),
				'_shipping_postcode'   => $source->get_shipping_postcode( 'edit' ),
				'_shipping_country'    => $source->get_shipping_country( 'edit' ),
				'_shipping_phone'      => $source->get_shipping_phone( 'edit' ),
			]
		);
	}
}
