<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Admin\QueryEnhancer\OrderSubtype;

final class RenewalSubtype implements SubtypeEnhancer {

	public function is_needed( string $subtype ): bool {
		return $subtype === 'renewal';
	}

	public function enhance( array $query, string $subtype ): array {
		$query['meta_query'][] = [
			[
				'key'     => '_fsb_order_type',
				'value'   => 'renewal',
				'compare' => '=',
			],
		];

		return $query;
	}
}
