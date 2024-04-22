<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer\TextFieldSanitizer;
class InputNumberField extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\BasicField
{
    public function get_type() : string
    {
        return 'number';
    }
    public function get_sanitizer() : \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer\TextFieldSanitizer();
    }
    public function get_template_name() : string
    {
        return 'input-number';
    }
}
