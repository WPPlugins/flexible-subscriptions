<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Formatting\Date;

use WPDesk\FlexibleSubscriptions\Formatting\Format;

class JsDateFormat implements Format {

	private \DateTimeImmutable $date;

	public function __construct( \DateTimeInterface $date ) {
		if ( $date instanceof \DateTime ) {
			$date = \DateTimeImmutable::createFromMutable( $date );
		}

		$this->date = $date;
	}

	public function __toString(): string {
		return $this->date->format( 'Y-m-d\TH:i' );
	}
}
