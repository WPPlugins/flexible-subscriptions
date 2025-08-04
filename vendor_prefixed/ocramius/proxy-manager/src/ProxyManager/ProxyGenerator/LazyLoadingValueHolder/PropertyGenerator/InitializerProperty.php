<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\ProxyGenerator\LazyLoadingValueHolder\PropertyGenerator;

use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\Exception\InvalidArgumentException;
use WPDesk\FlexibleSubscriptions\Vendor\Laminas\Code\Generator\PropertyGenerator;
use WPDesk\FlexibleSubscriptions\Vendor\ProxyManager\Generator\Util\IdentifierSuffixer;
/**
 * Property that contains the initializer for a lazy object
 */
class InitializerProperty extends PropertyGenerator
{
    /**
     * Constructor
     *
     * @throws InvalidArgumentException
     */
    public function __construct()
    {
        parent::__construct(IdentifierSuffixer::getIdentifier('initializer'));
        $this->setVisibility(self::VISIBILITY_PRIVATE);
        $this->setDocBlock('@var \Closure|null initializer responsible for generating the wrapped object');
    }
}
