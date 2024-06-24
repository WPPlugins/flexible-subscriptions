<?php

namespace WPDesk\FlexibleSubscriptions\HookProvider;

use WPDesk\FlexibleSubscriptions\Utils\HookProvider;

final class Init implements HookProvider {

	public function hooks(): void {
		add_action( 'init', $this );
	}

	public function __invoke(): void {
		do_action( 'fsub/initialized' );
	}
}
