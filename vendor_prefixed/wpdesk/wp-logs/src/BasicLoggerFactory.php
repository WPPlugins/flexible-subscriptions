<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger;

use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Logger;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Registry;
/**
 * Manages and facilitates creation of logger
 *
 * @package WPDesk\Logger
 */
class BasicLoggerFactory implements \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Logger\LoggerFactory
{
    /** @var string Last created logger name/channel */
    private static $lastLoggerChannel;
    /**
     * Creates logger for plugin
     *
     * @param string $name The logging channel/name of logger
     * @param HandlerInterface[] $handlers Optional stack of handlers, the first one in the array is called first, etc.
     * @param callable[] $processors Optional array of processors
     * @return Logger
     */
    public function createLogger($name, $handlers = array(), array $processors = array())
    {
        if (\WPDesk\FlexibleSubscriptions\Vendor\Monolog\Registry::hasLogger($name)) {
            return \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Registry::getInstance($name);
        }
        self::$lastLoggerChannel = $name;
        $logger = new \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Logger($name, $handlers, $processors);
        \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Registry::addLogger($logger);
        return $logger;
    }
    /**
     * Returns created Logger by name or last created logger
     *
     * @param string $name Name of the logger
     *
     * @return Logger
     */
    public function getLogger($name = null)
    {
        if ($name === null) {
            $name = self::$lastLoggerChannel;
        }
        return \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Registry::getInstance($name);
    }
}
