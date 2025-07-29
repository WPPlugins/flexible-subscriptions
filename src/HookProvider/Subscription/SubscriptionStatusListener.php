<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Subscription;

use WPDesk\FlexibleSubscriptions\Subscription\Schedule;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Log\LoggerInterface;

class SubscriptionStatusListener implements HookProvider {

	private Schedule $schedule;

	private LoggerInterface $logger;

	public function __construct( Schedule $schedule, LoggerInterface $logger ) {
		$this->schedule = $schedule;
		$this->logger   = $logger;
	}

	public function hooks(): void {
		add_action( 'fsub/subscription/status/updated', $this );
	}

	public function __invoke( Subscription $subscription ): void {
		$this->logger->debug(
			'Reacting to subscription "{sid}" status change...',
			[
				'sid'            => $subscription->get_id(),
				'subscription'   => (string) $subscription,
				'current_status' => $subscription->get_status(),
			]
		);
		if ( $subscription->is_active() ) {
			try {
				$this->schedule->remove_cancellation( $subscription );

				$this->schedule->schedule_payment_request( $subscription );
				$this->logger->debug(
					'Scheduled payment request for active subscription "{sid}".',
					[
						'sid'          => $subscription->get_id(),
						'subscription' => (string) $subscription,
					]
				);
			} catch ( \RuntimeException $e ) {
				$this->logger->warning(
					'Failed to schedule payment request for active subscription "{sid}": {message}',
					[
						'sid'          => $subscription->get_id(),
						'subscription' => (string) $subscription,
						'message'      => $e->getMessage(),
					]
				);
			}
		} elseif ( $subscription->is_pending_cancel() ) {
			$this->schedule->cancel( $subscription );
			$this->logger->debug(
				'Cancelled subscription "{sid}".',
				[
					'sid'          => $subscription->get_id(),
					'subscription' => (string) $subscription,
				]
			);
		} else {
			$this->logger->debug(
				'Nothing to do for subscription "{sid}".',
				[
					'sid'          => $subscription->get_id(),
					'subscription' => (string) $subscription,
				]
			);
		}
	}
}
