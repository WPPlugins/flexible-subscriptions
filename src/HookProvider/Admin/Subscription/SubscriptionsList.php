<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Admin\Subscription;

use WPDesk\FlexibleSubscriptions\Subscription\Utils\Status;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

class SubscriptionsList implements HookProvider {

	public function hooks(): void {
		add_filter( 'request', [ $this, 'request_query' ] );
	}

	/**
	 * @param array<string, mixed> $vars
	 * @return array<string, mixed>
	 */
	public function request_query( $vars ) {
		global $typenow;
		if ( $typenow !== 'fsb_subscription' ) {
			return $vars;
		}

		if ( empty( $vars['post_status'] ) ) {
			$vars['post_status'] = array_keys( Status::get_statuses() );
		}
		return $vars;
	}
}
