<?php
/**
 * @var \WPDesk\FlexibleSubscriptions\Subscription\Subscription $subscription
 */
?>
<p class="form-field form-field-wide">
	<?php echo esc_html__( 'Related subscription: ', 'flexible-subscriptions' ); ?>
	<a href="<?php echo esc_url( $subscription->get_edit_order_url() ); ?>">
		<?php
		// translators: placeholder is an order number.
		printf( esc_html__( '#%1$s', 'flexible-subscriptions' ), esc_html( $subscription->get_order_number() ) );
		?>
	</a>
</p>
