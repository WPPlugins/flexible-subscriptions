<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

use WPDesk\FlexibleSubscriptions\Subscription\Subscription;

/**
 * Null status set when we don't actually know the status class. Very
 * permissive, can switch to anything.
 */
class Unknown extends Status {

	/** @var string */
	private $status;

	public function __construct( Subscription $subscription, string $status = '' ) {
		parent::__construct( $subscription );

		$this->status = $status;
	}

	public function activate(): void {
	}

	public function cancel(): void {
	}

	public function switch_to( string $status ): void {
		$this->subscription->set_status( $status );
	}

	public function get_status(): string {
		return $this->status;
	}
	public function can_switch( string $status ): bool {
		return true;
	}
}
