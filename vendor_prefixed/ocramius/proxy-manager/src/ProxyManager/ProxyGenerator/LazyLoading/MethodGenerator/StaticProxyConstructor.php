<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoading\MethodGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\Exception\InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ParameterGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\Properties;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\UnsetPropertiesGenerator;
/**
 * The `staticProxyConstructor` implementation for lazy loading proxies
 */
class StaticProxyConstructor extends MethodGenerator
{
    /**
     * Static constructor
     *
     * @throws InvalidArgumentException
     */
    public function __construct(PropertyGenerator $initializerProperty, Properties $properties)
    {
        parent::__construct('staticProxyConstructor', [], self::FLAG_PUBLIC | self::FLAG_STATIC);
        $this->setParameter(new ParameterGenerator('initializer'));
        $this->setDocBlock("Constructor for lazy initialization\n\n@param \\Closure|null \$initializer");
        $this->setBody('static $reflection;' . "\n\n" . '$reflection = $reflection ?? new \ReflectionClass(__CLASS__);' . "\n" . '$instance   = $reflection->newInstanceWithoutConstructor();' . "\n\n" . UnsetPropertiesGenerator::generateSnippet($properties, 'instance') . '$instance->' . $initializerProperty->getName() . ' = $initializer;' . "\n\n" . 'return $instance;');
    }
}
