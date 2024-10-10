<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Compatibility;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Init\Plugin\Plugin;

class CompatibilityLoader {

	private Plugin $plugin;

	public function __construct( Plugin $plugin ) {
		$this->plugin = $plugin;
	}

	public function load( string $plugin ): void {
		if ( $plugin === 'woocommerce-subscriptions' ) {
			$compat_path = $this->plugin->get_path( "/compat/$plugin/index.php" );
			if ( file_exists( $compat_path ) ) {
				require_once $compat_path;
			}
			return;
		}

		throw new \RuntimeException( "Couldn't find compatibility layer for $plugin" );
	}
}
