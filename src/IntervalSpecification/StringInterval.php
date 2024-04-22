<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\IntervalSpecification;

final class StringInterval implements IntervalSpec {

	private string $spec;

	public function __construct( string $spec ) {
		$this->spec = $spec;
	}

	public function __toString(): string {
		return empty( $this->spec ) ? (string) ( new NullInterval() ) : $this->spec;
	}
}
