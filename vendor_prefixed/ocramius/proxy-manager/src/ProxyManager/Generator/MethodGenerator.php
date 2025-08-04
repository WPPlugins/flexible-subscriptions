<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\DocBlockGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\MethodGenerator as LaminasMethodGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Reflection\MethodReflection;
/**
 * Method generator that fixes minor quirks in ZF2's method generator
 */
class MethodGenerator extends LaminasMethodGenerator
{
    /**
     * @return static
     */
    public static function fromReflectionWithoutBodyAndDocBlock(MethodReflection $reflectionMethod): self
    {
        /** @var static $method */
        $method = parent::copyMethodSignature($reflectionMethod);
        $method->setInterface(\false);
        $method->setBody('');
        return $method;
    }
    /**
     * {@inheritDoc} override needed to specify type in more detail
     */
    public function getDocBlock(): ?DocBlockGenerator
    {
        return parent::getDocBlock();
    }
    /**
     * {@inheritDoc} override needed to specify type in more detail
     */
    public function getSourceContent(): ?string
    {
        return parent::getSourceContent();
    }
}
