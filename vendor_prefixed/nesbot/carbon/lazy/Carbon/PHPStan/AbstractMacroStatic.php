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

use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection;
use ReflectionMethod;
if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan\AbstractReflectionMacro::class, \false)) {
    abstract class AbstractReflectionMacro extends \WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan\AbstractMacro
    {
        /**
         * {@inheritdoc}
         */
        public function getReflection() : ?\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\Adapter\ReflectionMethod
        {
            if ($this->reflectionFunction instanceof \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\Adapter\ReflectionMethod) {
                return $this->reflectionFunction;
            }
            if ($this->reflectionFunction instanceof \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\ReflectionMethod) {
                return new \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\Adapter\ReflectionMethod($this->reflectionFunction);
            }
            return $this->reflectionFunction instanceof \ReflectionMethod ? new \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\Adapter\ReflectionMethod(\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\BetterReflection\Reflection\ReflectionMethod::createFromName($this->reflectionFunction->getDeclaringClass()->getName(), $this->reflectionFunction->getName())) : null;
        }
    }
}
