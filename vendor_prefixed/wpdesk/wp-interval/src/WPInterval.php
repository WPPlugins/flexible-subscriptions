<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval;

use WPDesk\FlexibleSubscriptions\Vendor\Carbon\CarbonInterval;
class WPInterval extends CarbonInterval
{
    /** @return static */
    public static function from_spec(IntervalSpec $spec): self
    {
        return new static((string) $spec);
    }
    public function length(): int
    {
        if ($this->isEmpty()) {
            return 0;
        }
        $raw_values = $this->get_raw_values();
        if (count($raw_values) === 1) {
            return current($raw_values);
        }
        if (array_key_exists('days', $raw_values)) {
            return $raw_values['days'];
        }
        return array_values($raw_values)[0];
    }
    private function get_raw_values(): array
    {
        return array_filter(['years' => $this->years, 'months' => $this->months, 'weeks' => $this->weeks, 'days' => $this->dayz], 'intval');
    }
    public function unit(): string
    {
        if ($this->isEmpty()) {
            return 'M';
        }
        $raw_values = array_keys($this->get_raw_values());
        $raw_values = array_map(fn($u) => strtoupper(substr($u, 0, 1)), $raw_values);
        if (in_array('D', $raw_values, \true)) {
            return 'D';
        }
        return $raw_values[0];
    }
    public function __toString(): string
    {
        return $this->spec();
    }
    public function to_readable_string(): string
    {
        if ($this->length() === 1) {
            // Short circuit display of single units, as Carbon translates with excessive length prepended, e.g. "1 day".
            switch ($this->unit()) {
                case 'D':
                    return __('day', 'flexible-subscriptions');
                case 'W':
                    return __('week', 'flexible-subscriptions');
                case 'M':
                    return __('month', 'flexible-subscriptions');
                case 'Y':
                    return __('year', 'flexible-subscriptions');
                default:
                    // Lower values are handled by Carbon.
                    break;
            }
        }
        return $this->copy()->locale(get_user_locale())->cascade()->forHumans(['join' => \true]);
    }
}
