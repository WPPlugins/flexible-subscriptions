<?php

declare (strict_types=1);
/*
 * This file is part of the Monolog package.
 *
 * (c) Jordi Boggiano <j.boggiano@seld.be>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler;

use WPDesk\FlexibleSubscriptions\Vendor\Monolog\ResettableInterface;
use WPDesk\FlexibleSubscriptions\Vendor\Monolog\Formatter\FormatterInterface;
/**
 * This simple wrapper class can be used to extend handlers functionality.
 *
 * Example: A custom filtering that can be applied to any handler.
 *
 * Inherit from this class and override handle() like this:
 *
 *   public function handle(array $record)
 *   {
 *        if ($record meets certain conditions) {
 *            return false;
 *        }
 *        return $this->handler->handle($record);
 *   }
 *
 * @author Alexey Karapetov <alexey@karapetov.com>
 */
class HandlerWrapper implements \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface, \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ProcessableHandlerInterface, \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\FormattableHandlerInterface, \WPDesk\FlexibleSubscriptions\Vendor\Monolog\ResettableInterface
{
    /**
     * @var HandlerInterface
     */
    protected $handler;
    public function __construct(\WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface $handler)
    {
        $this->handler = $handler;
    }
    /**
     * {@inheritDoc}
     */
    public function isHandling(array $record) : bool
    {
        return $this->handler->isHandling($record);
    }
    /**
     * {@inheritDoc}
     */
    public function handle(array $record) : bool
    {
        return $this->handler->handle($record);
    }
    /**
     * {@inheritDoc}
     */
    public function handleBatch(array $records) : void
    {
        $this->handler->handleBatch($records);
    }
    /**
     * {@inheritDoc}
     */
    public function close() : void
    {
        $this->handler->close();
    }
    /**
     * {@inheritDoc}
     */
    public function pushProcessor(callable $callback) : \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface
    {
        if ($this->handler instanceof \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ProcessableHandlerInterface) {
            $this->handler->pushProcessor($callback);
            return $this;
        }
        throw new \LogicException('The wrapped handler does not implement ' . \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ProcessableHandlerInterface::class);
    }
    /**
     * {@inheritDoc}
     */
    public function popProcessor() : callable
    {
        if ($this->handler instanceof \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ProcessableHandlerInterface) {
            return $this->handler->popProcessor();
        }
        throw new \LogicException('The wrapped handler does not implement ' . \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\ProcessableHandlerInterface::class);
    }
    /**
     * {@inheritDoc}
     */
    public function setFormatter(\WPDesk\FlexibleSubscriptions\Vendor\Monolog\Formatter\FormatterInterface $formatter) : \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\HandlerInterface
    {
        if ($this->handler instanceof \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\FormattableHandlerInterface) {
            $this->handler->setFormatter($formatter);
            return $this;
        }
        throw new \LogicException('The wrapped handler does not implement ' . \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\FormattableHandlerInterface::class);
    }
    /**
     * {@inheritDoc}
     */
    public function getFormatter() : \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Formatter\FormatterInterface
    {
        if ($this->handler instanceof \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\FormattableHandlerInterface) {
            return $this->handler->getFormatter();
        }
        throw new \LogicException('The wrapped handler does not implement ' . \WPDesk\FlexibleSubscriptions\Vendor\Monolog\Handler\FormattableHandlerInterface::class);
    }
    public function reset()
    {
        if ($this->handler instanceof \WPDesk\FlexibleSubscriptions\Vendor\Monolog\ResettableInterface) {
            $this->handler->reset();
        }
    }
}
