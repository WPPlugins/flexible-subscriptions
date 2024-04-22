<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer\ProductSelectSerializer;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer;
class ProductSelect extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\SelectField
{
    public function __construct()
    {
        $this->set_multiple();
    }
    public function has_serializer() : bool
    {
        return \true;
    }
    public function get_serializer() : \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer\ProductSelectSerializer();
    }
    public function get_template_name() : string
    {
        return 'product-select';
    }
}
