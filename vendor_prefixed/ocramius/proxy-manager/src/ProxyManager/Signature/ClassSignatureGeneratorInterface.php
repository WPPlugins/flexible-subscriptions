<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Signature;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\ClassGenerator;
/**
 * Applies a signature to a given class generator
 */
interface ClassSignatureGeneratorInterface
{
    /**
     * Applies a signature to a given class generator
     *
     * @param array<string, mixed> $parameters
     */
    public function addSignature(ClassGenerator $classGenerator, array $parameters): ClassGenerator;
}
