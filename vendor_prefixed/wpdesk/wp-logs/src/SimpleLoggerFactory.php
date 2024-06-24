<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger;

use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\NullHandler;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Logger;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ErrorLogHandler;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\WC\WooCommerceHandler;
final class SimpleLoggerFactory implements \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\LoggerFactory
{
    /** @var Settings */
    private $options;
    /** @var string */
    private $channel;
    /** @var Logger */
    private $logger;
    public function __construct(string $channel, \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\Settings $options = null)
    {
        $this->channel = $channel;
        $this->options = $options ?? new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\Settings();
    }
    public function getLogger($name = null) : \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Logger
    {
        if ($this->logger) {
            return $this->logger;
        }
        $this->logger = new \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Logger($this->channel);
        if ($this->options->use_wc_log) {
            if (\function_exists('wc_get_logger') && \did_action('woocommerce_init')) {
                $this->create_wc_handler();
            } else {
                \add_action('woocommerce_init', [$this, 'create_wc_handler']);
            }
        }
        // Adding WooCommerce logger may have failed, if so add WP by default.
        if ($this->options->use_wp_log || empty($this->logger->getHandlers())) {
            $this->logger->pushHandler($this->get_wp_handler());
        }
        return $this->logger;
    }
    /**
     * @internal
     */
    public function create_wc_handler()
    {
        while (!$this->options->use_wp_log && !empty($this->logger->getHandlers())) {
            $this->logger->popHandler();
        }
        $this->logger->pushHandler(new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\WC\WooCommerceHandler(\wc_get_logger(), $this->channel));
    }
    private function get_wp_handler() : \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface
    {
        if (\defined('WPDesk\\FlexibleSubscriptions\\Vendor\\WP_DEBUG_LOG') && WP_DEBUG_LOG) {
            return new \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ErrorLogHandler(\WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ErrorLogHandler::OPERATING_SYSTEM, $this->options->level);
        }
        return new \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\NullHandler();
    }
}
