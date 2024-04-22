<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Clock;

use DateTimeImmutable;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Clock\ClockInterface;

class WpClock implements ClockInterface {

	public function now(): DateTimeImmutable {
		return new DateTimeImmutable( 'now', wp_timezone() );
	}
}
