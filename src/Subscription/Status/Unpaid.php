<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

class Unpaid extends Status {

	public function activate(): void {
		$user = $this->subscription->get_user();

		if ( ! $user instanceof \WP_User ) { // phpcs:ignore
			// throw new StatusTransitionFailure( 'Failed to activate subscription because customer is missing. Assign a customer to activate a subscription.' );
		}

		if ( $this->is_currently_trialing() ) { // phpcs:ignore
			// We are during trial period, so no need to adjust anything.
		} else {
			$this->subscription->set_current_period_start(
				new \DateTimeImmutable( gmdate( 'Y-m-d H:i:s' ), new \DateTimeZone( 'UTC' ) )
			);

			$this->subscription->recalculate_periods();
		}

		$this->subscription->set_status( 'active' );
		$this->subscription->save();
	}

	public function cancel(): void {
		if ( $this->subscription->get_start_date() === $this->subscription->get_current_period_start() ) {
			$this->subscription->set_status( 'cancelled' );
			$this->subscription->set_end_date(
				new \DateTimeImmutable( gmdate( 'Y-m-d H:i:s' ), new \DateTimeZone( 'UTC' ) )
			);
		} else {
			$this->subscription->set_status( 'pending-cancel' );
			$this->subscription->set_end_date(
				$this->subscription->get_current_period_end()
			);
		}

		$this->subscription->set_cancelled_date(
			new \DateTimeImmutable( gmdate( 'Y-m-d H:i:s' ), new \DateTimeZone( 'UTC' ) )
		);
		$this->subscription->set_end_date(
			$this->subscription->get_current_period_end()
		);

		$this->subscription->save();
	}

	public function switch_to( string $status ): void {
		if ( $status === 'pending' ) {
			return;
		}

		if ( $status === 'active' ) {
			$this->activate();
		} elseif ( $status === 'cancelled' || $status === 'pending-cancel' ) {
			$this->cancel();
		}
	}

	public function can_switch( string $to ): bool {
		if ( $to === 'pending' ) {
			return false;
		}

		if ( $to === 'pending-cancel' || $to === 'active' ) {
			return true;
		}

		return false;
	}

	private function is_currently_trialing(): bool {
		return $this->subscription->has_trial() && $this->subscription->get_trial_end_date() > $this->subscription->get_current_period_start();
	}
}
