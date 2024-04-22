<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Clock;

use DateTimeImmutable;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Clock\ClockInterface;

class RequestTimeClock implements ClockInterface {

	public function now(): DateTimeImmutable {
		$request_time = isset( $_SERVER['REQUEST_TIME'] ) ? absint( $_SERVER['REQUEST_TIME'] ) : 0;
		return (
			new DateTimeImmutable( "@{$request_time}" )
		)->setTimezone( wp_timezone() );
	}
}
