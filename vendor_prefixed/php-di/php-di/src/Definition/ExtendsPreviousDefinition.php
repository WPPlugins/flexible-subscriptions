<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition;

/**
 * A definition that extends a previous definition with the same name.
 *
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
interface ExtendsPreviousDefinition extends \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition
{
    public function setExtendedDefinition(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition);
}
