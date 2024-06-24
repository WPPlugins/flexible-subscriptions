<?php
declare( strict_types=1 );

namespace WPDesk\FlexibleSubscriptions;

use WPDesk\FlexibleSubscriptions\HookProvider\HookRegistrator;
use WPDesk\FlexibleSubscriptions\Vendor\DI\ContainerBuilder;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\PluginBuilder\Plugin\AbstractPlugin;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk_Plugin_Info;

final class Plugin extends AbstractPlugin {

	/** @var Vendor\DI\Container */
	private $container;

	public function __construct( $plugin_info ) {
		parent::__construct( $plugin_info );

		$this->docs_url = __( 'https://wpde.sk/sub-docs', 'flexible-subscriptions' );
	}

	public function init(): void {
		$builder = new ContainerBuilder();
		$builder->addDefinitions(
			$this->plugin_info->get_plugin_dir() . '/config/services.inc.php',
			[
				WPDesk_Plugin_Info::class => $this->plugin_info,
			]
		);

		if ( false && ! getenv( 'FSB_DEVELOPMENT' ) ) {
			$builder->enableCompilation( $this->plugin_info->get_plugin_dir() . '/generated' );
		}

		$this->container = $builder->build();

		$this->container->set( \WPDesk_Plugin_Info::class, $this->plugin_info );

		parent::init();
	}

	public function hooks(): void {
		parent::hooks();

		( new HookRegistrator( $this->plugin_info, $this->container ) )->boot();
	}
}
