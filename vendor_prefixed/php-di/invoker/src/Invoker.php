<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\Invoker;

use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotCallableException;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotEnoughParametersException;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\AssociativeArrayResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\DefaultValueResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\NumericArrayResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ParameterResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ResolverChain;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Reflection\CallableReflection;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface;
use ReflectionParameter;
/**
 * Invoke a callable.
 */
class Invoker implements \WPDesk\FlexibleSubscriptions\Vendor\Invoker\InvokerInterface
{
    /** @var CallableResolver|null */
    private $callableResolver;
    /** @var ParameterResolver */
    private $parameterResolver;
    /** @var ContainerInterface|null */
    private $container;
    public function __construct(?\WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ParameterResolver $parameterResolver = null, ?\WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface $container = null)
    {
        $this->parameterResolver = $parameterResolver ?: $this->createParameterResolver();
        $this->container = $container;
        if ($container) {
            $this->callableResolver = new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\CallableResolver($container);
        }
    }
    /**
     * {@inheritdoc}
     */
    public function call($callable, array $parameters = [])
    {
        if ($this->callableResolver) {
            $callable = $this->callableResolver->resolve($callable);
        }
        if (!\is_callable($callable)) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotCallableException(\sprintf('%s is not a callable', \is_object($callable) ? 'Instance of ' . \get_class($callable) : \var_export($callable, \true)));
        }
        $callableReflection = \WPDesk\FlexibleSubscriptions\Vendor\Invoker\Reflection\CallableReflection::create($callable);
        $args = $this->parameterResolver->getParameters($callableReflection, $parameters, []);
        // Sort by array key because call_user_func_array ignores numeric keys
        \ksort($args);
        // Check all parameters are resolved
        $diff = \array_diff_key($callableReflection->getParameters(), $args);
        $parameter = \reset($diff);
        if ($parameter && \assert($parameter instanceof \ReflectionParameter) && !$parameter->isVariadic()) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotEnoughParametersException(\sprintf('Unable to invoke the callable because no value was given for parameter %d ($%s)', $parameter->getPosition() + 1, $parameter->name));
        }
        return \call_user_func_array($callable, $args);
    }
    /**
     * Create the default parameter resolver.
     */
    private function createParameterResolver() : \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ParameterResolver
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ResolverChain([new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\NumericArrayResolver(), new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\AssociativeArrayResolver(), new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\DefaultValueResolver()]);
    }
    /**
     * @return ParameterResolver By default it's a ResolverChain
     */
    public function getParameterResolver() : \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ParameterResolver
    {
        return $this->parameterResolver;
    }
    public function getContainer() : ?\WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface
    {
        return $this->container;
    }
    /**
     * @return CallableResolver|null Returns null if no container was given in the constructor.
     */
    public function getCallableResolver() : ?\WPDesk\FlexibleSubscriptions\Vendor\Invoker\CallableResolver
    {
        return $this->callableResolver;
    }
}
