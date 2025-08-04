<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptorValueHolder\MethodGenerator;

use InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ParameterGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MagicMethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptorValueHolder\MethodGenerator\Util\InterceptorGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\PropertyGenerator\PublicPropertiesMap;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\GetMethodIfExists;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\PublicScopeSimulator;
use ReflectionClass;
/**
 * Magic `__isset` for method interceptor value holder objects
 */
class MagicIsset extends MagicMethodGenerator
{
    /**
     * Constructor
     *
     * @throws InvalidArgumentException
     */
    public function __construct(ReflectionClass $originalClass, PropertyGenerator $valueHolder, PropertyGenerator $prefixInterceptors, PropertyGenerator $suffixInterceptors, PublicPropertiesMap $publicProperties)
    {
        parent::__construct($originalClass, '__isset', [new ParameterGenerator('name')]);
        $parent = GetMethodIfExists::get($originalClass, '__isset');
        $valueHolderName = $valueHolder->getName();
        $callParent = PublicScopeSimulator::getPublicAccessSimulationCode(PublicScopeSimulator::OPERATION_ISSET, 'name', null, $valueHolder, 'returnValue', $originalClass);
        if (!$publicProperties->isEmpty()) {
            $callParent = 'if (isset(self::$' . $publicProperties->getName() . "[\$name])) {\n" . '    $returnValue = isset($this->' . $valueHolderName . '->$name);' . "\n} else {\n    " . $callParent . "\n}\n\n";
        }
        $this->setBody(InterceptorGenerator::createInterceptedMethodBody($callParent, $this, $valueHolder, $prefixInterceptors, $suffixInterceptors, $parent));
    }
}
