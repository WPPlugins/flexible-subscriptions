<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Source;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition;
use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ObjectDefinition;
/**
 * Implementation used when autowiring is completely disabled.
 *
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
class NoAutowiring implements \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Source\Autowiring
{
    public function autowire(string $name, \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ObjectDefinition $definition = null)
    {
        throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition(\sprintf('Cannot autowire entry "%s" because autowiring is disabled', $name));
    }
}
