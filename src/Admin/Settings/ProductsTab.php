<?php
declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Admin\Settings;

use WPDesk\FlexibleSubscriptions\Form\ExtendedForm;
use WPDesk\FlexibleSubscriptions\Form\Fields\AccountEndpointFields;
use WPDesk\FlexibleSubscriptions\Form\Fields\ActionField;
use WPDesk\FlexibleSubscriptions\Form\Fields\Section;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\InputTextField;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\SubmitField;

class ProductsTab extends ExtendedForm {

	public function __construct() {
		parent::__construct( $this->fields(), 'fsb-settings' );
		$this->set_action( admin_url( 'admin-post.php' ) );
	}

	public function id(): string {
		return 'products';
	}

	public function name(): string {
		return esc_html__( 'Products', 'flexible-subscriptions' );
	}

	private function fields(): array {
		return [
			( new NoOnceField( '_wpnonce' ) )->set_name( '_wpnonce' ),
			( new ActionField() )->set_name( 'action' )->set_default_value( 'fsb_save_settings' ),
			( new InputTextField() )
				->set_name( 'fsb_add_to_cart_text' )
				->set_label( __( 'Add to cart label', 'flexible-subscriptions' ) ),
			( new InputTextField() )
				->set_name( 'place_order_label' )
				->set_label( __( 'Place order label', 'flexible-subscriptions' ) ),
			( new SubmitField() )
					->set_label( esc_html__( 'Save', 'flexible-subscriptions' ) )
						->add_class( 'button-primary' )
						->set_name( 'save' ),
		];
	}
}
