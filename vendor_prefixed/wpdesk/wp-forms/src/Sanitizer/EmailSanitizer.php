<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer;
class EmailSanitizer implements \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Sanitizer
{
    public function sanitize($value) : string
    {
        return \sanitize_email($value);
    }
}
