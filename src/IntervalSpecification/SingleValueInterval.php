<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\IntervalSpecification;

final class SingleValueInterval implements IntervalSpec {

	private int $length;

	private string $period;

	public function __construct( int $length, string $period ) {
		$this->length = $length;
		$this->period = $period;
	}

	public function __toString(): string {
		return "P{$this->length}{$this->period}";
	}
}
