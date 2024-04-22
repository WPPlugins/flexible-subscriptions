<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Utils\Renderer\Resolver;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Renderer\Renderer;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\View\Resolver\Resolver;

class WooTemplateResolver implements Resolver {

	/** @var string */
	private $base_path;

	public function __construct( string $base_path ) {
		$this->base_path = $base_path;
	}
	public function resolve( $name, Renderer $renderer = null ): string {
		return wc_locate_template( $name, '', $this->base_path );
	}
}
