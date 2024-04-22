<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider;

use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\PluginBuilder\Plugin\Conditional;

class HookRegistrator {

	private bool $propagation_stopped = false;

	private $plugin_info;

	private ContainerInterface $container;

	public function __construct( $plugin_info, ContainerInterface $container ) {
		$this->plugin_info = $plugin_info;
		$this->container   = $container;
	}

	public function boot() {
		foreach ( $this->find_hooks() as $hook ) {
			add_action( $hook, fn() => $this->register( $hook ) );
		}
	}

	private function find_hooks(): array {
		return [
			'plugins_loaded',
			'woocommerce_init',
		];
	}

	private function register( string $hook ): void {
		if ( $this->propagation_stopped ) {
			return;
		}

		$providers = require $this->plugin_info->get_plugin_dir() . "/config/hook_providers/$hook.php";
		foreach ( $providers as $class ) {
			$provider = $this->container->get( $class );
			if ( ! $provider instanceof HookProvider ) {
				continue;
			}

			if ( $provider instanceof Conditional && ! $provider::is_needed() ) {
				continue;
			}

			$provider->hooks();

			if ( $provider instanceof StoppableProvider && $provider->should_stop() ) {
				$this->propagation_stopped = true;
				break;
			}
		}
	}
}
