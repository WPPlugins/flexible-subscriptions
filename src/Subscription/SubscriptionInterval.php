<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription;

use WPDesk\FlexibleSubscriptions\IntervalSpecification\IntervalSpec;
use WPDesk\FlexibleSubscriptions\Vendor\Carbon\CarbonInterval;

/** @phpstan-consistent-constructor */
abstract class SubscriptionInterval extends CarbonInterval {

	/** @return static */
	public static function from_spec( IntervalSpec $spec ): self {
		return new static( (string) $spec );
	}

	public function length(): int {
		if ( $this->isEmpty() ) {
			return 0;
		}

		[$length] = array_values( $this->getNonZeroValues() );
		return $length;
	}

	/** TODO: rename to unit() ? **/
	public function period(): string {
		if ( $this->isEmpty() ) {
			return 'M';
		}
		[$period] = array_keys( $this->getNonZeroValues() );
		return strtoupper( substr( $period, 0, 1 ) );
	}

	public function __toString(): string {
		return $this->spec();
	}

	/**
	 * Strip the interval value from single frequency intervals.
	 */
	#[\Override]
	public function forHumans( $syntax = null, $short = \false, $parts = -1, $options = null ): string {
		if ( $this->length() === 1 ) {
			switch ( $this->period() ) {
				case 'D':
					return __( 'day', 'flexible-subscriptions' );
				case 'W':
					return __( 'week', 'flexible-subscriptions' );
				case 'M':
					return __( 'month', 'flexible-subscriptions' );
				case 'Y':
					return __( 'year', 'flexible-subscriptions' );
			}
		}

		// This is VERY non-pure, as we set locale for the whole object.
		$this->locale( get_user_locale() );

		return parent::forHumans( $syntax, $short, $parts, $options );
	}
}
