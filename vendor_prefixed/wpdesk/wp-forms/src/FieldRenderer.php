<?php

namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms;

interface FieldRenderer
{
    /** @return string|array String or normalized array */
    public function render_fields(\WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Forms\FieldProvider $provider, array $fields_data, string $name_prefix = '');
}
