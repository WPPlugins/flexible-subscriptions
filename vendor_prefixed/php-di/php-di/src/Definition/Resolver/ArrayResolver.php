<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\DependencyException;
use Exception;
/**
 * Resolves an array definition to a value.
 *
 * @since 5.0
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
class ArrayResolver implements \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver
{
    /**
     * @var DefinitionResolver
     */
    private $definitionResolver;
    /**
     * @param DefinitionResolver $definitionResolver Used to resolve nested definitions.
     */
    public function __construct(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Resolver\DefinitionResolver $definitionResolver)
    {
        $this->definitionResolver = $definitionResolver;
    }
    /**
     * Resolve an array definition to a value.
     *
     * An array definition can contain simple values or references to other entries.
     *
     * @param ArrayDefinition $definition
     */
    public function resolve(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = []) : array
    {
        $values = $definition->getValues();
        // Resolve nested definitions
        \array_walk_recursive($values, function (&$value, $key) use($definition) {
            if ($value instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition) {
                $value = $this->resolveDefinition($value, $definition, $key);
            }
        });
        return $values;
    }
    public function isResolvable(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition, array $parameters = []) : bool
    {
        return \true;
    }
    private function resolveDefinition(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $value, \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition $definition, $key)
    {
        try {
            return $this->definitionResolver->resolve($value);
        } catch (\WPDesk\FlexibleSubscriptions\Vendor\DI\DependencyException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\DependencyException(\sprintf('Error while resolving %s[%s]. %s', $definition->getName(), $key, $e->getMessage()), 0, $e);
        }
    }
}
