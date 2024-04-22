<?php

declare (strict_types=1);
/**
 * This file is part of the Carbon package.
 *
 * (c) Brian Nesbitt <brian@nesbot.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan;

if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan\LazyMacro::class, \false)) {
    abstract class LazyMacro extends \WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan\AbstractReflectionMacro
    {
        /**
         * {@inheritdoc}
         */
        public function getFileName() : ?string
        {
            $file = $this->reflectionFunction->getFileName();
            return (($file ? \realpath($file) : null) ?: $file) ?: null;
        }
        /**
         * {@inheritdoc}
         */
        public function getStartLine() : ?int
        {
            return $this->reflectionFunction->getStartLine();
        }
        /**
         * {@inheritdoc}
         */
        public function getEndLine() : ?int
        {
            return $this->reflectionFunction->getEndLine();
        }
    }
}
