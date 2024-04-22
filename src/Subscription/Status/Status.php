<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription\Status;

use WPDesk\FlexibleSubscriptions\Subscription\Subscription;

abstract class Status {

	/** @var Subscription */
	protected $subscription;

	public function __construct( Subscription $subscription ) {
		$this->subscription = $subscription;
	}

	abstract public function activate(): void;

	abstract public function cancel(): void;

	abstract public function switch_to( string $status ): void;

	abstract public function can_switch( string $to ): bool;

	public function with_status( string $status ): self {
		switch ( $status ) {
			case 'pending':
			case 'on-hold':
				return new Unpaid( $this->subscription );
			case 'active':
				return new Active( $this->subscription );
			case 'pending-cancel':
				return new Deactivated( $this->subscription );
			case 'cancelled':
			case 'expired':
				return new Terminated( $this->subscription );
			default:
				return new Unknown( $this->subscription, $status );
		}
	}
}
