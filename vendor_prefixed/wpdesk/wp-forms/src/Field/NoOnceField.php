<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field;

use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Validator;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Validator\NonceValidator;
class NoOnceField extends \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Field\BasicField
{
    public function __construct(string $action_name)
    {
        $this->meta['action'] = $action_name;
    }
    public function get_validator() : \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Validator
    {
        return new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\Validator\NonceValidator($this->get_meta_value('action'));
    }
    public function get_template_name() : string
    {
        return 'noonce';
    }
}
