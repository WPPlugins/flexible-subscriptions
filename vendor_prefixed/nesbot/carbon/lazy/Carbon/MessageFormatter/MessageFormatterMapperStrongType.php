<?php

/**
 * This file is part of the Carbon package.
 *
 * (c) Brian Nesbitt <brian@nesbot.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Carbon\MessageFormatter;

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\MessageFormatterInterface;
if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\MessageFormatter\LazyMessageFormatter::class, \false)) {
    abstract class LazyMessageFormatter implements \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\MessageFormatterInterface
    {
        public function format(string $message, string $locale, array $parameters = []) : string
        {
            return $this->formatter->format($message, $this->transformLocale($locale), $parameters);
        }
    }
}
