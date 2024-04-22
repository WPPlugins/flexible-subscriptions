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

use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\ChoiceMessageFormatterInterface;
use WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\MessageFormatterInterface;
if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\MessageFormatter\LazyMessageFormatter::class, \false)) {
    abstract class LazyMessageFormatter implements \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\MessageFormatterInterface, \WPDesk\FlexibleSubscriptions\Vendor\Symfony\Component\Translation\Formatter\ChoiceMessageFormatterInterface
    {
        protected abstract function transformLocale(?string $locale) : ?string;
        public function format($message, $locale, array $parameters = [])
        {
            return $this->formatter->format($message, $this->transformLocale($locale), $parameters);
        }
        public function choiceFormat($message, $number, $locale, array $parameters = [])
        {
            return $this->formatter->choiceFormat($message, $number, $locale, $parameters);
        }
    }
}
