<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\IntervalSpecification;

final class NullInterval implements IntervalSpec {

	public const SPEC = 'PT0S';

	public function __toString(): string {
		return self::SPEC;
	}
}
