<?php
declare( strict_types=1 );

namespace WPDesk\FlexibleSubscriptions;

/**
 * @implements \IteratorAggregate<string, string>
 */
class PeriodIterator implements \IteratorAggregate {
	public const DAY   = 'D';
	public const WEEK  = 'W';
	public const MONTH = 'M';
	public const YEAR  = 'Y';

	public function getIterator(): \Traversable {
		return new \ArrayIterator( $this->get_periods() );
	}

	/**
	 * @return array<string, string>
	 */
	private function get_periods(): array {
		return [
			self::DAY   => _x( 'day(s)', 'period', 'flexible-subscriptions' ),
			self::WEEK  => _x( 'week(s)', 'period', 'flexible-subscriptions' ),
			self::MONTH => _x( 'month(s)', 'period', 'flexible-subscriptions' ),
			self::YEAR  => _x( 'year(s)', 'period', 'flexible-subscriptions' ),
		];
	}

	public function get_period( int $number, string $period ): string {
		switch ( $period ) {
			case self::DAY:
				// translators: %d Number of days.
				return sprintf( _nx( '%d day', '%d days', $number, 'Subscription billing period', 'flexible-subscriptions' ), $number );
			case self::WEEK:
				// translators: %d Number of weeks.
				return sprintf( _nx( '%d week', '%d weeks', $number, 'Subscription billing period', 'flexible-subscriptions' ), $number );
			case self::MONTH:
				// translators: %d Number of months.
				return sprintf( _nx( '%d month', '%d months', $number, 'Subscription billing period', 'flexible-subscriptions' ), $number );
			case self::YEAR:
				// translators: %d Number of years.
				return sprintf( _nx( '%d year', '%d years', $number, 'Subscription billing period', 'flexible-subscriptions' ), $number );
			default:
				return '';
		}
	}

	public function get_trial_period( int $number, string $period ): string {
		switch ( $period ) {
			case self::DAY:
				// translators: %d Number of days.
				return sprintf( _n( '%d day', 'a %d-day', $number, 'flexible-subscriptions' ), $number );
			case self::WEEK:
				// translators: %d Number of weeks.
				return sprintf( _n( '%d week', 'a %d-week', $number, 'flexible-subscriptions' ), $number );
			case self::MONTH:
				// translators: %d Number of months.
				return sprintf( _n( '%d month', 'a %d-month', $number, 'flexible-subscriptions' ), $number );
			case self::YEAR:
				// translators: %d Number of years.
				return sprintf( _n( '%d year', 'a %d-year', $number, 'flexible-subscriptions' ), $number );
			default:
				return '';
		}
	}
}
