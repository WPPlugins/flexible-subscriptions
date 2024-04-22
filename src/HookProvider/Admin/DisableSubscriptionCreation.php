<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Admin;

use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

class DisableSubscriptionCreation implements HookProvider {
	public function hooks(): void {
		add_action( 'current_screen', $this );
	}

	public function __invoke() {
		global $post_type_object;
		$screen = get_current_screen();

		if (
			$screen instanceof \WP_Screen &&
				$screen->id === 'fsb_subscription' &&
			$screen->action === 'add'
		) {
			wp_die(
				__( 'Sorry, at this stage it is impossible to create a subscription manually. Try to create a new subscription at checkout and modify it instead.', 'flexible-subscriptions' ),
				'',
				[
					'back_link' => true,
					'code'      => 503,
				]
			);
		}
	}
}
