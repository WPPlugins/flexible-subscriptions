<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer\JsonSerializer;
class TimepickerField extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\BasicField
{
    public function get_type() : string
    {
        return 'time';
    }
    public function has_serializer() : bool
    {
        return \true;
    }
    public function get_serializer() : \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Serializer\JsonSerializer();
    }
    public function get_template_name() : string
    {
        return 'timepicker';
    }
}
