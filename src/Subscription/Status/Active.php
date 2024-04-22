<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

class Active extends Status {

	public function activate(): void {
	}

	public function cancel(): void {
		$this->subscription->set_status( 'pending-cancel' );
		$this->subscription->set_cancelled_date(
			new \DateTimeImmutable( gmdate( 'Y-m-d H:i:s' ), new \DateTimeZone( 'UTC' ) )
		);
		$this->subscription->set_end_date(
			$this->subscription->get_current_period_end()
		);

		$this->subscription->save();
	}

	public function switch_to( string $status ): void {
		if ( $status === 'active' ) {
			return;
		}

		if ( $status === 'pending-cancel' ) {
			$this->cancel();
		}
	}

	public function can_switch( string $status ): bool {
		if ( $status === 'active' ) {
			return false;
		}

		if ( $status === 'pending-cancel' || $status === 'on-hold' ) {
			return true;
		}

		return false;
	}
}
