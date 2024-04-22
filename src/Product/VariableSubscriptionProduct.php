<?php
declare( strict_types=1 );

namespace WPDesk\FlexibleSubscriptions\Product;

/**
 * @see SimpleSubscriptionProduct
 */
class VariableSubscriptionProduct extends \WC_Product_Variable implements SubscriptionProduct {
	use ProductTypeRenameTrait;

	/** @var SubscriptionProductWrapper */
	private $common_product;

	public function __construct( $product = 0 ) {
		$this->common_product = new SubscriptionProductWrapper( $this );
		parent::__construct( $product );
	}

	public function get_type(): string {
		return 'fsb-variable-subscription';
	}

	public function is_type( $type ) {
		return parent::is_type( $this->rename_type( $type ) );
	}

	public function get_price_html( $price = '' ): string {
		return $this->common_product->get_price_html( [ 'price' => parent::get_price_html( $price ) ] );
	}

	public function single_add_to_cart_text(): string {
		return $this->common_product->add_to_cart_text();
	}

	public function add_to_cart_text(): string {
		if ( $this->is_purchasable() && $this->is_in_stock() ) {
			return $this->common_product->add_to_cart_text();
		}

		return parent::add_to_cart_text();
	}
}
