<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval;

use WPDesk\FlexibleSubscriptions\Vendor\Carbon\CarbonInterval;
class WPInterval extends \WPDesk\FlexibleSubscriptions\Vendor\Carbon\CarbonInterval
{
    /** @return static */
    public static function from_spec(\WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval\IntervalSpec $spec) : self
    {
        return new static((string) $spec);
    }
    public function length() : int
    {
        if ($this->isEmpty()) {
            return 0;
        }
        [$length] = \array_values($this->getNonZeroValues());
        return $length;
    }
    public function unit() : string
    {
        if ($this->isEmpty()) {
            return 'M';
        }
        [$period] = \array_keys($this->getNonZeroValues());
        return \strtoupper(\substr($period, 0, 1));
    }
    public function __toString() : string
    {
        return $this->spec();
    }
    #[\Override]
    public function forHumans($syntax = null, $short = \false, $parts = -1, $options = null) : string
    {
        if ($this->length() === 1) {
            // Short circut display of single units, as Carbon translates with excessive length prepended, e.g. "1 day".
            switch ($this->unit()) {
                case 'D':
                    return \__('day', 'flexible-subscriptions');
                case 'W':
                    return \__('week', 'flexible-subscriptions');
                case 'M':
                    return \__('month', 'flexible-subscriptions');
                case 'Y':
                    return \__('year', 'flexible-subscriptions');
                default:
                    // Lower values are handled by Carbon.
                    break;
            }
        }
        // This is VERY non-pure, as we set locale for the whole object.
        $this->locale(\get_user_locale());
        return parent::forHumans($syntax, $short, $parts, $options);
    }
}
