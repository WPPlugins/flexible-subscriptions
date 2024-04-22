<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Clock;

use DateTimeImmutable;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Clock\ClockInterface;

class FixedClock implements ClockInterface {

	/** @var DateTimeImmutable */
	private $date;


	/** @param string|DateTimeImmutable */
	public function __construct( $date ) {
		if ( is_string( $date ) ) {
			$date = new DateTimeImmutable( $date );
		}
		$this->date = $date;
	}

	public function now(): DateTimeImmutable {
		return $this->date;
	}
}
