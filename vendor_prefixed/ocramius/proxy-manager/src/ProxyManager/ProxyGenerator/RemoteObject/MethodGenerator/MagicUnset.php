<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\RemoteObject\MethodGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\Exception\InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ParameterGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MagicMethodGenerator;
use ReflectionClass;
use function var_export;
/**
 * Magic `__unset` method for remote objects
 */
class MagicUnset extends MagicMethodGenerator
{
    /**
     * Constructor
     *
     * @throws InvalidArgumentException
     */
    public function __construct(ReflectionClass $originalClass, PropertyGenerator $adapterProperty)
    {
        parent::__construct($originalClass, '__unset', [new ParameterGenerator('name')]);
        $this->setDocBlock('@param string $name');
        $this->setBody('$return = $this->' . $adapterProperty->getName() . '->call(' . var_export($originalClass->getName(), \true) . ', \'__unset\', array($name));' . "\n\n" . 'return $return;');
    }
}
