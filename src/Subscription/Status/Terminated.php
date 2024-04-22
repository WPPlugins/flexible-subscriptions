<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

/**
 * Cancelled or expired subscription. No longer editable.
 */
class Terminated extends Status {

	public function activate(): void {
		throw new StatusTransitionFailure( 'Failed to activate subscription because subscription is no longer active.' );
	}

	public function cancel(): void {
	}

	public function switch_to( string $status ): void {
	}

	public function can_switch( string $status ): bool {
		return false;
	}
}
