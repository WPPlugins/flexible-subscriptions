<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\AccessInterceptorScopeLocalizer\MethodGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ParameterGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Exception\UnsupportedProxiedClassException;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\Util\Properties;
use ReflectionClass;
use function implode;
use function var_export;
/**
 * The `bindProxyProperties` method implementation for access interceptor scope localizers
 */
class BindProxyProperties extends MethodGenerator
{
    /**
     * Constructor
     */
    public function __construct(ReflectionClass $originalClass, PropertyGenerator $prefixInterceptors, PropertyGenerator $suffixInterceptors)
    {
        parent::__construct('bindProxyProperties', [new ParameterGenerator('localizedObject', $originalClass->getName()), new ParameterGenerator('prefixInterceptors', 'array', []), new ParameterGenerator('suffixInterceptors', 'array', [])], self::FLAG_PRIVATE, null, "@override constructor to setup interceptors\n\n" . '@param \\' . $originalClass->getName() . " \$localizedObject\n" . "@param \\Closure[] \$prefixInterceptors method interceptors to be used before method logic\n" . '@param \Closure[] $suffixInterceptors method interceptors to be used before method logic');
        $localizedProperties = [];
        $properties = Properties::fromReflectionClass($originalClass);
        $nonReferenceableProperties = $properties->onlyNonReferenceableProperties()->onlyInstanceProperties();
        if (!$nonReferenceableProperties->empty()) {
            throw UnsupportedProxiedClassException::nonReferenceableLocalizedReflectionProperties($originalClass, $nonReferenceableProperties);
        }
        foreach ($properties->getAccessibleProperties() as $property) {
            $propertyName = $property->getName();
            $localizedProperties[] = '$this->' . $propertyName . ' = & $localizedObject->' . $propertyName . ';';
        }
        foreach ($properties->getPrivateProperties() as $property) {
            $propertyName = $property->getName();
            $localizedProperties[] = "\\Closure::bind(function () use (\$localizedObject) {\n    " . '$this->' . $propertyName . ' = & $localizedObject->' . $propertyName . ";\n" . '}, $this, ' . var_export($property->getDeclaringClass()->getName(), \true) . ')->__invoke();';
        }
        $this->setBody(($localizedProperties ? implode("\n\n", $localizedProperties) . "\n\n" : '') . '$this->' . $prefixInterceptors->getName() . " = \$prefixInterceptors;\n" . '$this->' . $suffixInterceptors->getName() . ' = $suffixInterceptors;');
    }
}
