<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

use WPDesk\FlexibleSubscriptions\Utils\DateTimeUtils;

/**
 * Subscription is no longer active, but we need to finalize current
 * period. Alternatively, customer can return to active state before
 * final cancellation.
 */
class Deactivated extends Status {

	public function activate(): void {
		$this->subscription->set_status( 'active' );

		$this->subscription->set_end_date( null );
		$this->subscription->set_cancelled_date( null );

		$this->subscription->save();
	}

	public function cancel(): void {
		$this->subscription->set_status( 'cancelled' );

		$this->subscription->set_end_date( DateTimeUtils::now() );
		$this->subscription->set_current_period_end( null );

		$this->subscription->save();
	}

	public function switch_to( string $status ): void {
		if ( $status === 'pending-cancel' ) {
			return;
		}

		if ( $status === 'cancelled' ) {
			$this->cancel();
		}

		if ( $status === 'active' ) {
			$this->activate();
		}
	}

	public function can_switch( string $to ): bool {
		if ( $to === 'pending-cancel' ) {
			return false;
		}

		if ( $to === 'active' || $to === 'cancelled' ) {
			return true;
		}

		return false;
	}
}
