<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Source;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition;
/**
 * Describes a definition source to which we can add new definitions.
 *
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
interface MutableDefinitionSource extends \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Source\DefinitionSource
{
    public function addDefinition(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition);
}
