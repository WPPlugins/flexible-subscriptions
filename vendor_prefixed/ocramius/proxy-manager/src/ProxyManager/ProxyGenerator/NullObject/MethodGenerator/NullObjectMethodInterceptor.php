<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\NullObject\MethodGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Reflection\MethodReflection;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\MethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\Util\IdentifierSuffixer;
/**
 * Method decorator for null objects
 */
class NullObjectMethodInterceptor extends MethodGenerator
{
    /**
     * @return static
     */
    public static function generateMethod(MethodReflection $originalMethod): self
    {
        /** @var static $method */
        $method = static::fromReflectionWithoutBodyAndDocBlock($originalMethod);
        if ($originalMethod->returnsReference()) {
            $reference = IdentifierSuffixer::getIdentifier('ref');
            $method->setBody("\$reference = null;\nreturn \$" . $reference . ';');
        }
        return $method;
    }
}
