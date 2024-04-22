<?php
/**
 * Display the billing schedule for a subscription
 *
 * @var \WPDesk\FlexibleSubscriptions\Subscription\Subscription $subscription
 * @var \WPDesk\FlexibleSubscriptions\Vendor\Psr\Clock\ClockInterface $clock
 */

use WPDesk\FlexibleSubscriptions\Formatting\Date\HumanFriendlyFormat;
use WPDesk\FlexibleSubscriptions\Formatting\Date\Iso8601Format;
use WPDesk\FlexibleSubscriptions\Formatting\Date\JsDateFormat;
use WPDesk\FlexibleSubscriptions\IntervalIterator;
use WPDesk\FlexibleSubscriptions\PeriodIterator;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$start_date = $subscription->get_start_date() ?? new DateTime();
?>
<div id="billing-schedule" class="wc-metaboxes-wrapper">
	<table>
		<tbody>
			<tr>
				<th>
					<?php esc_html_e( 'Billing frequency', 'flexible-subscriptions' ); ?>
				</th>
				<td>
					<time datetime="<?php echo esc_attr( (string) $subscription->get_billing_frequency() ); ?>">
						<?php printf( esc_html__( 'every %s', 'flexible-subscriptions' ), esc_html( $subscription->get_billing_frequency()->forHumans() ) ); ?>
					</time>
				</td>
			</tr>
			<tr>
				<th>
					<?php echo $clock->now() > $start_date ? esc_html_x( 'Started', 'customer subscription table header', 'flexible-subscriptions' ) : esc_html_x( 'Starts', 'customer subscription table header', 'flexible-subscriptions' ); ?>
				</th>
				<td>
					<time datetime="<?php echo esc_attr( new Iso8601Format( $start_date ) ); ?>">
						<?php echo esc_html( new HumanFriendlyFormat( $start_date ) ); ?>
					</time>
				</td>
			</tr>
			<?php
			if ( $subscription->get_trial_end_date() instanceof \DateTimeInterface ) {
				?>
			<tr>
				<th>
					<?php echo esc_html_x( 'Trialing until', 'customer subscription table header', 'flexible-subscriptions' ); ?>
				</th>
				<td>
					<time datetime="<?php echo esc_attr( new Iso8601Format( $subscription->get_trial_end_date() ) ); ?>">
						<?php echo esc_html( new HumanFriendlyFormat( $subscription->get_trial_end_date() ) ); ?>
					</time>
				</td>
			</tr>
			<?php } ?>
			<?php
			$next_payment = $subscription->get_current_period_end();
			if ( $next_payment instanceof \DateTimeInterface ) {
				?>
			<tr>
				<th>
					<?php echo esc_html_x( 'Next payment', 'customer subscription table header', 'flexible-subscriptions' ); ?>
				</th>
				<td>
					<time datetime="<?php echo esc_attr( new Iso8601Format( $next_payment ) ); ?>">
						<?php echo esc_html( new HumanFriendlyFormat( $next_payment ) ); ?>
					</time>
				</td>
			</tr>
			<?php } ?>
			<?php
			$end_date = $subscription->get_end_date();
			if ( $end_date instanceof \DateTimeInterface ) {
				?>
			<tr>
				<th>
					<?php echo $clock->now() > $end_date ? esc_html_x( 'Ended', 'customer subscription table header', 'flexible-subscriptions' ) : esc_html_x( 'Ends', 'customer subscription table header', 'flexible-subscriptions' ); ?>
				</th>
				<td>
					<time datetime="<?php echo esc_attr( new Iso8601Format( $end_date ) ); ?>">
						<?php echo esc_html( new HumanFriendlyFormat( $end_date ) ); ?>
					</time>
				</td>
			</tr>
			<?php } ?>
		</tbody>
	</table>
</div>
