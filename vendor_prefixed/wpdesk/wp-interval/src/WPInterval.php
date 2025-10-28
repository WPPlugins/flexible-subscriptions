<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Interval;

use WPDesk\FlexibleSubscriptions\Vendor\Carbon\CarbonInterval;
class WPInterval extends CarbonInterval
{
    /** @return static */
    public static function from_spec(IntervalSpec $spec): self
    {
        // @phpstan-ignore new.static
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
    /** @return array<string, int> */
    private function get_raw_values(): array
    {
        return array_filter(
            ['years' => $this->years, 'months' => $this->months, 'weeks' => $this->weeks, 'days' => $this->dayz],
            // @phpstan-ignore argument.type
            'intval'
        );
    }
    public function unit(): string
    {
        if ($this->isEmpty()) {
            return 'M';
        }
        $raw_values = array_keys($this->get_raw_values());
        $raw_values = array_map(static fn($unit) => strtoupper(substr($unit, 0, 1)), $raw_values);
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
        if ($this->isEmpty()) {
            return '';
        }
        $length = $this->length();
        $unit = $this->unit();
        if ($length === 1) {
            switch ($unit) {
                case 'D':
                    return __('day', 'flexible-subscriptions');
                case 'W':
                    return __('week', 'flexible-subscriptions');
                case 'M':
                    return __('month', 'flexible-subscriptions');
                case 'Y':
                    return __('year', 'flexible-subscriptions');
                case 'H':
                    return __('hour', 'flexible-subscriptions');
                case 'I':
                    return __('minute', 'flexible-subscriptions');
                default:
                    return trim(sprintf('%d %s', $length, strtolower($unit)));
            }
        }
        switch ($unit) {
            case 'D':
                /* translators: %d: number of days. */
                return sprintf(_n('%d day', '%d days', $length, 'flexible-subscriptions'), $length);
            case 'W':
                /* translators: %d: number of weeks. */
                return sprintf(_n('%d week', '%d weeks', $length, 'flexible-subscriptions'), $length);
            case 'M':
                /* translators: %d: number of months. */
                return sprintf(_n('%d month', '%d months', $length, 'flexible-subscriptions'), $length);
            case 'Y':
                /* translators: %d: number of years. */
                return sprintf(_n('%d year', '%d years', $length, 'flexible-subscriptions'), $length);
            case 'H':
                /* translators: %d: number of hours. */
                return sprintf(_n('%d hour', '%d hours', $length, 'flexible-subscriptions'), $length);
            case 'I':
                /* translators: %d: number of minutes. */
                return sprintf(_n('%d minute', '%d minutes', $length, 'flexible-subscriptions'), $length);
            default:
                return trim(sprintf('%d %s', $length, strtolower($unit)));
        }
    }
}
