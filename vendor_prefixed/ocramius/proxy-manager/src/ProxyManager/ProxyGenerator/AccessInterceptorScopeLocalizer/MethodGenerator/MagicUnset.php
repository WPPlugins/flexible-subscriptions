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
 * Magic `__unset` method for lazy loading ghost objects
 */
class MagicUnset extends MagicMethodGenerator
{
    /**
     * @throws InvalidArgumentException
     */
    public function __construct(ReflectionClass $originalClass, PropertyGenerator $prefixInterceptors, PropertyGenerator $suffixInterceptors)
    {
        parent::__construct($originalClass, '__unset', [new ParameterGenerator('name')]);
        $parent = GetMethodIfExists::get($originalClass, '__unset');
        $callParent = '$returnValue = & parent::__unset($name);';
        if (!$parent) {
            $callParent = PublicScopeSimulator::getPublicAccessSimulationCode(PublicScopeSimulator::OPERATION_UNSET, 'name', null, null, 'returnValue', $originalClass);
        }
        $this->setBody(InterceptorGenerator::createInterceptedMethodBody($callParent, $this, $prefixInterceptors, $suffixInterceptors, $parent));
    }
}
