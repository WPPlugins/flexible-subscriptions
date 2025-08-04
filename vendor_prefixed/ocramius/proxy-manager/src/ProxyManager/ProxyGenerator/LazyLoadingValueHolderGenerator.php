<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator;

use InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ClassGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\MethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Reflection\MethodReflection;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Exception\InvalidProxiedClassException;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\Util\ClassGeneratorUtils;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Proxy\VirtualProxyInterface;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptor\MethodGenerator\MagicWakeup;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Assertion\CanProxyAssertion;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoading\MethodGenerator\StaticProxyConstructor;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\GetProxyInitializer;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\InitializeProxy;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\IsProxyInitialized;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\LazyLoadingMethodInterceptor;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicClone;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicGet;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicIsset;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicSet;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicSleep;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\MagicUnset;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\MethodGenerator\SetProxyInitializer;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\PropertyGenerator\InitializerProperty;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\PropertyGenerator\ValueHolderProperty;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\PropertyGenerator\PublicPropertiesMap;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\Properties;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\ProxiedMethodsFilter;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\ValueHolder\MethodGenerator\Constructor;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\ValueHolder\MethodGenerator\GetWrappedValueHolderValue;
use ReflectionClass;
use ReflectionMethod;
use function array_map;
use function array_merge;
/**
 * Generator for proxies implementing {@see \ProxyManager\Proxy\VirtualProxyInterface}
 *
 * {@inheritDoc}
 */
class LazyLoadingValueHolderGenerator implements ProxyGeneratorInterface
{
    /**
     * {@inheritDoc}
     *
     * @return void
     *
     * @throws InvalidProxiedClassException
     * @throws InvalidArgumentException
     */
    public function generate(ReflectionClass $originalClass, ClassGenerator $classGenerator)
    {
        CanProxyAssertion::assertClassCanBeProxied($originalClass);
        $interfaces = [VirtualProxyInterface::class];
        $publicProperties = new PublicPropertiesMap(Properties::fromReflectionClass($originalClass));
        if ($originalClass->isInterface()) {
            $interfaces[] = $originalClass->getName();
        } else {
            $classGenerator->setExtendedClass($originalClass->getName());
        }
        $classGenerator->setImplementedInterfaces($interfaces);
        $classGenerator->addPropertyFromGenerator($valueHolder = new ValueHolderProperty($originalClass));
        $classGenerator->addPropertyFromGenerator($initializer = new InitializerProperty());
        $classGenerator->addPropertyFromGenerator($publicProperties);
        array_map(static function (MethodGenerator $generatedMethod) use ($originalClass, $classGenerator): void {
            ClassGeneratorUtils::addMethodIfNotFinal($originalClass, $classGenerator, $generatedMethod);
        }, array_merge(array_map($this->buildLazyLoadingMethodInterceptor($initializer, $valueHolder), ProxiedMethodsFilter::getProxiedMethods($originalClass)), [new StaticProxyConstructor($initializer, Properties::fromReflectionClass($originalClass)), Constructor::generateMethod($originalClass, $valueHolder), new MagicGet($originalClass, $initializer, $valueHolder, $publicProperties), new MagicSet($originalClass, $initializer, $valueHolder, $publicProperties), new MagicIsset($originalClass, $initializer, $valueHolder, $publicProperties), new MagicUnset($originalClass, $initializer, $valueHolder, $publicProperties), new MagicClone($originalClass, $initializer, $valueHolder), new MagicSleep($originalClass, $initializer, $valueHolder), new MagicWakeup($originalClass), new SetProxyInitializer($initializer), new GetProxyInitializer($initializer), new InitializeProxy($initializer, $valueHolder), new IsProxyInitialized($valueHolder), new GetWrappedValueHolderValue($valueHolder)]));
    }
    private function buildLazyLoadingMethodInterceptor(InitializerProperty $initializer, ValueHolderProperty $valueHolder): callable
    {
        return static function (ReflectionMethod $method) use ($initializer, $valueHolder): LazyLoadingMethodInterceptor {
            return LazyLoadingMethodInterceptor::generateMethod(new MethodReflection($method->getDeclaringClass()->getName(), $method->getName()), $initializer, $valueHolder);
        };
    }
}
