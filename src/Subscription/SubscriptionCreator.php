<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription;

use WPDesk\FlexibleSubscriptions\Cart\SubscriptionCandidate;
use WPDesk\FlexibleSubscriptions\PaymentMethodSeeker;

class SubscriptionCreator {

	/** @var PaymentMethodSeeker */
	private $gateway_seeker;

	public function __construct( PaymentMethodSeeker $gateway_seeker ) {
		$this->gateway_seeker = $gateway_seeker;
	}

	public function build_subscription( \WC_Order $order, SubscriptionCandidate $candidate ): Subscription {
		$subscription = new Subscription();

		$subscription->set_customer_note( $order->get_customer_note( 'edit' ) );
		$subscription->set_customer_id( $order->get_customer_id( 'edit' ) );
		$subscription->set_date_created( $order->get_date_created( 'edit' )->format( 'Y-m-d H:i:s' ) );
		$subscription->set_created_via( $order->get_created_via( 'edit' ) );
		// Perhaps, those two may be set from global settings.
		$subscription->set_currency( $order->get_currency( 'edit' ) );
		$subscription->set_prices_include_tax( $order->get_prices_include_tax( 'edit' ) );

		if ( $this->requires_manual_renewal( $candidate, $order ) ) {
			$subscription->set_manual( true );
		} else {
			$subscription->set_manual( false );
		}

		$subscription->set_payment_method( $order->get_payment_method( 'edit' ) );
		$subscription->set_payment_method_title( $order->get_payment_method_title( 'edit' ) );

		$subscription->set_parent_id( $order->get_id() );

		// Properties set from cart.
		$subscription->set_start_date( $candidate->get_start_date() );
		$subscription->set_billing_frequency( $candidate->get_billing_frequency() );

		// Following two may be nullable.
		$subscription->set_trial_end_date( $candidate->get_trial_end_date() );
		$subscription->set_expiration( $candidate->get_expiration() );

		$subscription->recalculate_periods();

		$this->set_addresses( $subscription, $order );

		$cart = $candidate->get_cart();

		WC()->checkout()->create_order_line_items( $subscription, $cart );
		WC()->checkout()->create_order_fee_lines( $subscription, $cart );
		WC()->checkout()->create_order_tax_lines( $subscription, $cart );
		WC()->checkout()->create_order_coupon_lines( $subscription, $cart );

		$this->add_shipping( $subscription, $candidate );

		$subscription->set_discount_total( $cart->get_cart_discount_total() );
		$subscription->set_discount_tax( $cart->get_cart_discount_tax_total() );
		$subscription->set_cart_tax( $cart->get_cart_contents_tax() + $cart->get_fee_tax() );
		$subscription->set_total( $candidate->get_total() );

		$subscription->save();

		return $subscription;
	}

	/**
	 * Copy the billing and shipping addresses from order to subscription.
	 */
	private function set_addresses( Subscription $subscription, \WC_Order $order ): void {
		$subscription->set_shipping_first_name( $order->get_shipping_first_name() );
		$subscription->set_shipping_last_name( $order->get_shipping_last_name() );
		$subscription->set_shipping_company( $order->get_shipping_company() );
		$subscription->set_shipping_address_1( $order->get_shipping_address_1() );
		$subscription->set_shipping_address_2( $order->get_shipping_address_2() );
		$subscription->set_shipping_city( $order->get_shipping_city() );
		$subscription->set_shipping_state( $order->get_shipping_state() );
		$subscription->set_shipping_postcode( $order->get_shipping_postcode() );
		$subscription->set_shipping_country( $order->get_shipping_country() );
		$subscription->set_billing_first_name( $order->get_billing_first_name() );
		$subscription->set_billing_last_name( $order->get_billing_last_name() );
		$subscription->set_billing_company( $order->get_billing_company() );
		$subscription->set_billing_address_1( $order->get_billing_address_1() );
		$subscription->set_billing_address_2( $order->get_billing_address_2() );
		$subscription->set_billing_city( $order->get_billing_city() );
		$subscription->set_billing_state( $order->get_billing_state() );
		$subscription->set_billing_postcode( $order->get_billing_postcode() );
		$subscription->set_billing_country( $order->get_billing_country() );
		$subscription->set_billing_email( $order->get_billing_email() );
		$subscription->set_billing_phone( $order->get_billing_phone() );
	}

	private function add_shipping( Subscription $subscription, SubscriptionCandidate $cart ): void {
		if ( $cart->needs_shipping() ) {
			$subscription->set_shipping_total( $cart->get_shipping_total() );
			$subscription->set_shipping_tax( $cart->get_shipping_tax() );
			foreach ( $cart->get_shipping_packages() as $recurring_cart_package_key => $recurring_cart_package ) {
				$package_index      = isset( $recurring_cart_package['package_index'] ) ? $recurring_cart_package['package_index'] : 0;
				$package            = WC()->shipping()->calculate_shipping_for_package( $recurring_cart_package );
				$shipping_method_id = isset( WC()->checkout()->shipping_methods[ $package_index ] ) ? WC()->checkout()->shipping_methods[ $package_index ] : '';

				if ( isset( WC()->checkout()->shipping_methods[ $recurring_cart_package_key ] ) ) {
					$shipping_method_id = WC()->checkout()->shipping_methods[ $recurring_cart_package_key ];
					$package_key        = $recurring_cart_package_key;
				} else {
					$package_key = $package_index;
				}

				if ( isset( $package['rates'][ $shipping_method_id ] ) ) {
					$shipping_rate = $package['rates'][ $shipping_method_id ];
					$item          = new \WC_Order_Item_Shipping();
					$item->set_props(
						[
							'method_title' => $shipping_rate->label,
							'total'        => wc_format_decimal( $shipping_rate->cost ),
							'taxes'        => [ 'total' => $shipping_rate->taxes ],
							'order_id'     => $subscription->get_id(),
						]
					);

					$item->set_method_id( $shipping_rate->method_id );
					$item->set_instance_id( $shipping_rate->instance_id );

					foreach ( $shipping_rate->get_meta_data() as $key => $value ) {
						$item->add_meta_data( $key, $value, true );
					}

					$subscription->add_item( $item );

					do_action( 'woocommerce_checkout_create_order_shipping_item', $item, $package_key, $package, $subscription ); // WC 3.0+ will also trigger the deprecated 'woocommerce_add_shipping_order_item' hook.
				}
			}
		}
	}

	private function requires_manual_renewal( SubscriptionCandidate $cart, \WC_Order $order ): bool {
		if ( ! $cart->needs_payment() ) {
			return true;
		}

		$gateway = $this->gateway_seeker->available_gateway( $order->get_payment_method( 'edit' ) );

		if ( ! $gateway instanceof \WC_Payment_Gateway ) {
			return true;
		}

		if ( ! $gateway->supports( 'subscriptions' ) ) {
			return true;
		}

		return false;
	}
}
