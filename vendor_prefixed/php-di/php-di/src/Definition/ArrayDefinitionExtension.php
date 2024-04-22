<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\DI\Definition;

use WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition;
/**
 * Extends an array definition by adding new elements into it.
 *
 * @since 5.0
 * @author Matthieu Napoli <matthieu@mnapoli.fr>
 */
class ArrayDefinitionExtension extends \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition implements \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ExtendsPreviousDefinition
{
    /**
     * @var ArrayDefinition
     */
    private $subDefinition;
    public function getValues() : array
    {
        if (!$this->subDefinition) {
            return parent::getValues();
        }
        return \array_merge($this->subDefinition->getValues(), parent::getValues());
    }
    public function setExtendedDefinition(\WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Definition $definition)
    {
        if (!$definition instanceof \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\ArrayDefinition) {
            throw new \WPDesk\FlexibleSubscriptions\Vendor\DI\Definition\Exception\InvalidDefinition(\sprintf('Definition %s tries to add array entries but the previous definition is not an array', $this->getName()));
        }
        $this->subDefinition = $definition;
    }
}
