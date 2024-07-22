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

	public function links_filter($links) {
		return array_merge(
			[
				'<a style="font-weight: bold; color: #007050" href="'. menu_page_url('wpdesk-marketing-flexible-subscriptions', false) .'">' . \esc_html__('Start here', 'flexible-subscriptions') . '</a>',
				'<a href="'. menu_page_url('fsb-settings', false) .'">' . \esc_html__('Settings', 'flexible-subscriptions') . '</a>',
				'<a target="_blank" href="' . __( 'https://wpde.sk/sub-docs', 'flexible-subscriptions' ) . '">' . \esc_html__('Docs', 'flexible-subscriptions') . '</a>',
				'<a target="_blank" href="https://wordpress.org/support/plugin/flexible-subscriptions/">' . \esc_html__('Support', 'flexible-subscriptions') . '</a>',
				'<a style="font-weight: bold; color: #FF9743" target="_blank" href="https://wpdesk.net/products/flexible-subscriptions-recurring-shipping/?utm_source=wp-admin-plugins&utm_medium=quick-link&utm_campaign=flexible-subscriptions-addon-upgrade-link&utm_content=plugin-addon">' . \esc_html__('Add-on', 'flexible-subscriptions') . ' &rarr;</a>',
			],
			$links
		);
	}
}
