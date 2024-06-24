<?php

declare (strict_types=1);
namespace WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Format\Date;

use WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Format\Format;
/**
 * Display date in a human friendly manner, but only if the difference
 * is less than a month from now.
 */
class HumanFriendlyFormat implements \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Format\Format
{
    private \DateTimeInterface $date;
    public function __construct(\DateTimeInterface $date)
    {
        if (!\class_exists(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon::class)) {
            throw new \RuntimeException(\sprintf('You cannot use "%s" formatter as Carbon is not installed. Try running "composer require nesbot/carbon".', __CLASS__));
        }
        $this->date = $date;
    }
    public function __toString() : string
    {
        $date = new \WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon($this->date, \wp_timezone());
        if ($date->greaterThan(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon::now(\wp_timezone())) || $date->diffInMonths(\WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon::now(\wp_timezone())) > 0) {
            return (string) new \WPDesk\FlexibleSubscriptions\Vendor\WPDesk\Format\Date\DefaultDateFormat($date);
        }
        return $date->locale(\get_user_locale())->diffForHumans(['parts' => 1, 'options' => \WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon::FLOOR | \WPDesk\FlexibleSubscriptions\Vendor\Carbon\Carbon::JUST_NOW, 'skip' => ['m', 's']]);
    }
}
