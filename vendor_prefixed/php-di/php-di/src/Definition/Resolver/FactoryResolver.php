<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\FactoryDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Invoker\FactoryParameterResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotCallableException;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotEnoughParametersException;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\Invoker;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\AssociativeArrayResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\DefaultValueResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\NumericArrayResolver;
use WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ResolverChain;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface;
/**
 * Resolves a factory definition to a value.
 *
 * @since 4.0
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
class FactoryResolver implements \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver
{
    /**
     * @var ContainerInterface
     */
    private $container;
    /**
     * @var Invoker|null
     */
    private $invoker;
    /**
     * @var DefinitionResolver
     */
    private $resolver;
    /**
     * The resolver needs a container. This container will be passed to the factory as a parameter
     * so that the factory can access other entries of the container.
     */
    public function __construct(\WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface $container, \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver $resolver)
    {
        $this->container = $container;
        $this->resolver = $resolver;
    }
    /**
     * Resolve a factory definition to a value.
     *
     * This will call the callable of the definition.
     *
     * @param FactoryDefinition $definition
     */
    public function resolve(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = [])
    {
        if (!$this->invoker) {
            $parameterResolver = new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\ResolverChain([new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\AssociativeArrayResolver(), new \WPDesk\FlexibleSubscriptions\Vendor\DI\Invoker\FactoryParameterResolver($this->container), new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\NumericArrayResolver(), new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\ParameterResolver\DefaultValueResolver()]);
            $this->invoker = new \WPDesk\FlexibleSubscriptions\Vendor\Invoker\Invoker($parameterResolver, $this->container);
        }
        $callable = $definition->getCallable();
        try {
            $providedParams = [$this->container, $definition];
            $extraParams = $this->resolveExtraParams($definition->getParameters());
            $providedParams = \array_merge($providedParams, $extraParams, $parameters);
            return $this->invoker->call($callable, $providedParams);
        } catch (\WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotCallableException $e) {
            // Custom error message to help debugging
            if (\is_string($callable) && \class_exists($callable) && \method_exists($callable, '__invoke')) {
                throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition(\sprintf('Entry "%s" cannot be resolved: factory %s. Invokable classes cannot be automatically resolved if autowiring is disabled on the container, you need to enable autowiring or define the entry manually.', $definition->getName(), $e->getMessage()));
            }
            throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition(\sprintf('Entry "%s" cannot be resolved: factory %s', $definition->getName(), $e->getMessage()));
        } catch (\WPDesk\FlexibleSubscriptions\Vendor\Invoker\Exception\NotEnoughParametersException $e) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition(\sprintf('Entry "%s" cannot be resolved: %s', $definition->getName(), $e->getMessage()));
        }
    }
    public function isResolvable(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = []) : bool
    {
        return \true;
    }
    private function resolveExtraParams(array $params) : array
    {
        $resolved = [];
        foreach ($params as $key => $value) {
            // Nested definitions
            if ($value instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition) {
                $value = $this->resolver->resolve($value);
            }
            $resolved[$key] = $value;
        }
        return $resolved;
    }
}
