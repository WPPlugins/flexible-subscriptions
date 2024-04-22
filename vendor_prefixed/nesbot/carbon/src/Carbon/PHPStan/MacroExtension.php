<?php

/**
 * This file is part of the Carbon package.
 *
 * (c) Brian Nesbitt <brian@nesbot.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan;

use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\Assertions;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\ClassReflection;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\MethodReflection;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\MethodsClassReflectionExtension;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\Php\PhpMethodReflectionFactory;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\ReflectionProvider;
use WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Type\TypehintHelper;
/**
 * Class MacroExtension.
 *
 * @codeCoverageIgnore Pure PHPStan wrapper.
 */
final class MacroExtension implements \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\MethodsClassReflectionExtension
{
    /**
     * @var PhpMethodReflectionFactory
     */
    protected $methodReflectionFactory;
    /**
     * @var MacroScanner
     */
    protected $scanner;
    /**
     * Extension constructor.
     *
     * @param PhpMethodReflectionFactory $methodReflectionFactory
     * @param ReflectionProvider         $reflectionProvider
     */
    public function __construct(\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\Php\PhpMethodReflectionFactory $methodReflectionFactory, \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\ReflectionProvider $reflectionProvider)
    {
        $this->scanner = new \WPDesk\FlexibleSubscriptions\Vendor\Carbon\PHPStan\MacroScanner($reflectionProvider);
        $this->methodReflectionFactory = $methodReflectionFactory;
    }
    /**
     * {@inheritdoc}
     */
    public function hasMethod(\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\ClassReflection $classReflection, string $methodName) : bool
    {
        return $this->scanner->hasMethod($classReflection->getName(), $methodName);
    }
    /**
     * {@inheritdoc}
     */
    public function getMethod(\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\ClassReflection $classReflection, string $methodName) : \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\MethodReflection
    {
        $builtinMacro = $this->scanner->getMethod($classReflection->getName(), $methodName);
        $supportAssertions = \class_exists(\WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\Assertions::class);
        return $this->methodReflectionFactory->create($classReflection, null, $builtinMacro, $classReflection->getActiveTemplateTypeMap(), [], \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Type\TypehintHelper::decideTypeFromReflection($builtinMacro->getReturnType()), null, null, $builtinMacro->isDeprecated()->yes(), $builtinMacro->isInternal(), $builtinMacro->isFinal(), $supportAssertions ? null : $builtinMacro->getDocComment(), $supportAssertions ? \WPDesk\FlexibleSubscriptions\Vendor\PHPStan\Reflection\Assertions::createEmpty() : null, null, $builtinMacro->getDocComment(), []);
    }
}
