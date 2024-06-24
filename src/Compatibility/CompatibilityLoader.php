<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Compatibility;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk_Plugin_Info;

class CompatibilityLoader {

	/** @var WPDesk_Plugin_Info */
	private $plugin;

	public function __construct( WPDesk_Plugin_Info $plugin ) {
		$this->plugin = $plugin;
	}

	public function load( string $plugin ): void {
		if ( $plugin === 'woocommerce-subscriptions' ) {
			$compat_path = $this->plugin->get_plugin_dir() . "/compat/$plugin/index.php";
			if ( file_exists( $compat_path ) ) {
				require_once $compat_path;
			}
			return;
		}

		throw new \RuntimeException( "Couldn't find compatibility layer for $plugin" );
	}
}
