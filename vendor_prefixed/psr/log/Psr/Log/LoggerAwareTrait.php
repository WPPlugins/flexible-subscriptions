<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\Psr\Log;

/**
 * Basic Implementation of LoggerAwareInterface.
 */
trait LoggerAwareTrait
{
    /**
     * The logger instance.
     *
     * @var LoggerInterface|null
     */
    protected $logger;
    /**
     * Sets a logger.
     *
     * @param LoggerInterface $logger
     */
    public function setLogger(\WPDesk\FlexibleSubscriptions\Vendor\Psr\Log\LoggerInterface $logger)
    {
        $this->logger = $logger;
    }
}
