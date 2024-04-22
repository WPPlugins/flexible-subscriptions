<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Utils;

class OrderItemUtil {

	/**
	 * Returns order item meta formated in HTML.
	 *
	 * @see wc_display_item_meta
	 */
	public static function get_formatted_item_meta( \WC_Order_Item $item ): string {
		return wc_display_item_meta(
			$item,
			[
				'before'    => '',
				'after'     => '',
				'separator' => '',
				'echo'      => false,
			]
		);
	}

	public static function get_product_link( \WC_Order_Item $item ): string {
		if ( ! $item instanceof \WC_Order_Item_Product ) {
			return '';
		}

		$_product = $item->get_product();

		if ( ! $_product instanceof \WC_Product ) {
			return '';
		}

		return get_edit_post_link(
			$_product->is_type( 'variation' ) ? $_product->get_parent_id() : $_product->get_id()
		);
	}

	/**
	 * Provide the name of the order item. If supported, prepend the product SKU. Note, this function
	 * respects WooCommerce filter for order item name.
	 */
	public static function get_name( \WC_Order_Item $item ): string {
		$item_name = '';

		if ( $item instanceof \WC_Order_Item_Product ) {
			$_product = $item->get_product();
			if ( wc_product_sku_enabled() && $_product && $_product->get_sku() ) {
				$item_name .= $_product->get_sku() . ' - ';
			}
		}

		$item_name .= apply_filters( 'woocommerce_order_item_name', $item['name'], $item, false );

		return $item_name;
	}

	public static function copy( \WC_Order_Item $source, \WC_Order_Item $destination ): void {
		foreach ( $source->get_meta_data() as $meta_data ) {
			if ( '_reduced_stock' === $meta_data->key ) {
				continue;
			}

			$destination->update_meta_data( $meta_data->key, $meta_data->value );
		}

		switch ( $source->get_type() ) {
			case 'line_item':
				/** @var \WC_Order_Item_Product $source */
				$destination->set_props(
					[
						'product_id'   => $source->get_product_id(),
						'variation_id' => $source->get_variation_id(),
						'quantity'     => $source->get_quantity(),
						'tax_class'    => $source->get_tax_class(),
						'subtotal'     => $source->get_subtotal(),
						'total'        => $source->get_total(),
						'taxes'        => $source->get_taxes(),
					]
				);
				break;
			case 'shipping':
				/** @var \WC_Order_Item_Shipping $source */
				/** @var \WC_Order_Item_Shipping $destination */
				$destination->set_props(
					[
						'method_id' => $source->get_method_id(),
						'total'     => $source->get_total(),
						'taxes'     => $source->get_taxes(),
					]
				);
				$destination->set_instance_id( $source->get_instance_id() );

				break;
			case 'tax':
				/**
				 * @var \WC_Order_Item_Tax $source
				 * @var \WC_Order_Item_Tax $destination
				 */
				$destination->set_props(
					[
						'rate_id'            => $source->get_rate_id(),
						'label'              => $source->get_label(),
						'compound'           => $source->get_compound(),
						'tax_total'          => $source->get_tax_total(),
						'shipping_tax_total' => $source->get_shipping_tax_total(),
					]
				);
				$destination->set_rate_percent( $source->get_rate_percent() );

				break;
			case 'fee':
				/** @var \WC_Order_Item_Fee $source */
				$destination->set_props(
					[
						'tax_class'  => $source->get_tax_class(),
						'tax_status' => $source->get_tax_status(),
						'total'      => $source->get_total(),
						'taxes'      => $source->get_taxes(),
					]
				);
				break;
			case 'coupon':
				/** @var \WC_Order_Item_Coupon $source */
				$destination->set_props(
					[
						'discount'     => $source->get_discount(),
						'discount_tax' => $source->get_discount_tax(),
					]
				);
				break;
		}
	}
}
