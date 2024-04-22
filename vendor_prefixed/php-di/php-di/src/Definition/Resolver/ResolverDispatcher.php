<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\DecoratorDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\EnvironmentVariableDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\FactoryDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\InstanceDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ObjectDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\SelfResolvingDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Proxy\ProxyFactory;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface;
/**
 * Dispatches to more specific resolvers.
 *
 * Dynamic dispatch pattern.
 *
 * @since 5.0
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
class ResolverDispatcher implements \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver
{
    /**
     * @var ContainerInterface
     */
    private $container;
    /**
     * @var ProxyFactory
     */
    private $proxyFactory;
    private $arrayResolver;
    private $factoryResolver;
    private $decoratorResolver;
    private $objectResolver;
    private $instanceResolver;
    private $envVariableResolver;
    public function __construct(\WPDesk\FlexibleSubscriptions\Vendor\Psr\Container\ContainerInterface $container, \WPDesk\FlexibleSubscriptions\Vendor\DI\Proxy\ProxyFactory $proxyFactory)
    {
        $this->container = $container;
        $this->proxyFactory = $proxyFactory;
    }
    /**
     * Resolve a definition to a value.
     *
     * @param Definition $definition Object that defines how the value should be obtained.
     * @param array      $parameters Optional parameters to use to build the entry.
     *
     * @throws InvalidDefinition If the definition cannot be resolved.
     *
     * @return mixed Value obtained from the definition.
     */
    public function resolve(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = [])
    {
        // Special case, tested early for speed
        if ($definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\SelfResolvingDefinition) {
            return $definition->resolve($this->container);
        }
        $definitionResolver = $this->getDefinitionResolver($definition);
        return $definitionResolver->resolve($definition, $parameters);
    }
    public function isResolvable(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = []) : bool
    {
        // Special case, tested early for speed
        if ($definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\SelfResolvingDefinition) {
            return $definition->isResolvable($this->container);
        }
        $definitionResolver = $this->getDefinitionResolver($definition);
        return $definitionResolver->isResolvable($definition, $parameters);
    }
    /**
     * Returns a resolver capable of handling the given definition.
     *
     * @throws \RuntimeException No definition resolver was found for this type of definition.
     */
    private function getDefinitionResolver(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition) : \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver
    {
        switch (\true) {
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ObjectDefinition:
                if (!$this->objectResolver) {
                    $this->objectResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\ObjectCreator($this, $this->proxyFactory);
                }
                return $this->objectResolver;
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\DecoratorDefinition:
                if (!$this->decoratorResolver) {
                    $this->decoratorResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DecoratorResolver($this->container, $this);
                }
                return $this->decoratorResolver;
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\FactoryDefinition:
                if (!$this->factoryResolver) {
                    $this->factoryResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\FactoryResolver($this->container, $this);
                }
                return $this->factoryResolver;
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition:
                if (!$this->arrayResolver) {
                    $this->arrayResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\ArrayResolver($this);
                }
                return $this->arrayResolver;
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\EnvironmentVariableDefinition:
                if (!$this->envVariableResolver) {
                    $this->envVariableResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\EnvironmentVariableResolver($this);
                }
                return $this->envVariableResolver;
            case $definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\InstanceDefinition:
                if (!$this->instanceResolver) {
                    $this->instanceResolver = new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\InstanceInjector($this, $this->proxyFactory);
                }
                return $this->instanceResolver;
            default:
                throw new \RuntimeException('No definition resolver was configured for definition of type ' . \get_class($definition));
        }
    }
}
