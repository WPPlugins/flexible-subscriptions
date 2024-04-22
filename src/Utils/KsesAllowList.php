<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Utils;

class KsesAllowList {

	public static function allowed_html(): array {
		return array_merge(
			wp_kses_allowed_html( 'post' ),
			[
				'input' => [
					'type'        => [],
					'name'        => [],
					'value'       => [],
					'id'          => [],
					'placeholder' => [],
					'class'       => [],
				],
				'form' => [
					'class'  => [],
					'method' => [],
					'action' => [],
				],
			],
		);
	}
}
