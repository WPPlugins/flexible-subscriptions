<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ClassGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\Exception\InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Reflection\MethodReflection;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Exception\InvalidProxiedClassException;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\Util\ClassGeneratorUtils;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Proxy\NullObjectInterface;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Assertion\CanProxyAssertion;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\NullObject\MethodGenerator\NullObjectMethodInterceptor;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\NullObject\MethodGenerator\StaticProxyConstructor;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\ProxiedMethodsFilter;
use ReflectionClass;
/**
 * Generator for proxies implementing {@see \ProxyManager\Proxy\NullObjectInterface}
 *
 * {@inheritDoc}
 */
class NullObjectGenerator implements ProxyGeneratorInterface
{
    /**
     * {@inheritDoc}
     *
     * @throws InvalidProxiedClassException
     * @throws InvalidArgumentException
     */
    public function generate(ReflectionClass $originalClass, ClassGenerator $classGenerator): void
    {
        CanProxyAssertion::assertClassCanBeProxied($originalClass);
        $interfaces = [NullObjectInterface::class];
        if ($originalClass->isInterface()) {
            $interfaces[] = $originalClass->getName();
        } else {
            $classGenerator->setExtendedClass($originalClass->getName());
        }
        $classGenerator->setImplementedInterfaces($interfaces);
        foreach (ProxiedMethodsFilter::getProxiedMethods($originalClass, []) as $method) {
            $classGenerator->addMethodFromGenerator(NullObjectMethodInterceptor::generateMethod(new MethodReflection($method->getDeclaringClass()->getName(), $method->getName())));
        }
        ClassGeneratorUtils::addMethodIfNotFinal($originalClass, $classGenerator, new StaticProxyConstructor($originalClass));
    }
}
