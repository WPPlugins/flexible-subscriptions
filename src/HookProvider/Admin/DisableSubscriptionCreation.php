<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Admin;

use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

class DisableSubscriptionCreation implements HookProvider {
	public function hooks(): void {
		add_action( 'current_screen', $this );
	}

	public function __invoke(): void {
		if ( $this->is_cpt_add_subscription() || $this->is_hpos_add_subscription() ) {
			wp_die(
				esc_html__( 'Sorry, at this stage it is impossible to create a subscription manually. Try to create a new subscription at checkout and modify it instead.', 'flexible-subscriptions' ),
				'',
				[
					'back_link' => true,
					'code'      => 503,
				]
			);
		}
	}

	private function is_hpos_add_subscription(): bool {
		if ( ! function_exists( 'wc_get_page_screen_id' ) ) {
			return false;
		}

		$screen         = get_current_screen();
		$hpos_screen_id = wc_get_page_screen_id( 'fsb_subscription' );
		return $screen instanceof \WP_Screen && $screen->id === $hpos_screen_id && isset( $_GET['action'] ) && $_GET['action'] === 'new';
	}

	private function is_cpt_add_subscription(): bool {
		$screen = get_current_screen();
		return $screen instanceof \WP_Screen && $screen->id === 'fsb_subscription' && $screen->action === 'add';
	}
}
