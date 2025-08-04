<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptorScopeLocalizer\MethodGenerator;

use InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ParameterGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MagicMethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptorScopeLocalizer\MethodGenerator\Util\InterceptorGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\GetMethodIfExists;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\PublicScopeSimulator;
use ReflectionClass;
/**
 * Magic `__set` for lazy loading ghost objects
 */
class MagicSet extends MagicMethodGenerator
{
    /**
     * @throws InvalidArgumentException
     */
    public function __construct(ReflectionClass $originalClass, PropertyGenerator $prefixInterceptors, PropertyGenerator $suffixInterceptors)
    {
        parent::__construct($originalClass, '__set', [new ParameterGenerator('name'), new ParameterGenerator('value')]);
        $parent = GetMethodIfExists::get($originalClass, '__set');
        $callParent = '$returnValue = & parent::__set($name, $value);';
        if (!$parent) {
            $callParent = PublicScopeSimulator::getPublicAccessSimulationCode(PublicScopeSimulator::OPERATION_SET, 'name', 'value', null, 'returnValue', $originalClass);
        }
        $this->setBody(InterceptorGenerator::createInterceptedMethodBody($callParent, $this, $prefixInterceptors, $suffixInterceptors, $parent));
    }
}
