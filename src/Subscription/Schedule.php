<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\Subscription;

use WPDesk\FlexibleSubscriptions\Vendor\Psr\Log\LoggerInterface;

class Schedule {

	private LoggerInterface $logger;

	public function __construct( LoggerInterface $logger ) {
		$this->logger = $logger;
	}

	public function schedule_payment_request( Subscription $subscription ): void {
		if ( $this->is_scheduled( $subscription ) ) {
			$this->logger->debug( sprintf( 'Subscription #%d is already scheduled for payment request', $subscription->get_id() ) );
			return;
		}

		$period = $subscription->get_current_period();

		if ( ! $period->getEndDate() instanceof \DateTimeInterface ) {
			throw new \RuntimeException( sprintf( 'Subscription period is missing end date for subscription #%d', $subscription->get_id() ) );
		}

		$this->logger->debug(
			'Scheduling payment request for subscription #{id} at "{stamp}"...',
			[
				'id'           => $subscription->get_id(),
				'subscription' => $subscription,
				'stamp'        => $period->getEndDate()->format( 'c' ),
				'period'       => $period,
			]
		);

		$scheduled = as_schedule_single_action(
			$period->getEndDate()->getTimestamp() + $period->getEndDate()->getOffset(),
			'fsub/subscription/payment_request/process',
			[ 'subscription' => $subscription->get_id() ],
			'fsb-payment-request'
		);

		if ( $scheduled !== false ) {
			$this->logger->debug(
				'Succesfully scheduled payment request for subscription #{id}',
				[
					'id'     => $subscription->get_id(),
					'period' => $period,
				]
			);
		} else {
			$this->logger->warning(
				'Failed to schedule payment request for subscription #{id}',
				[
					'id'     => $subscription->get_id(),
					'period' => $period,
				]
			);
		}
	}

	public function is_scheduled( Subscription $subscription ): bool {
		return as_has_scheduled_action(
			'fsub/subscription/payment_request/process',
			[
				'subscription' => $subscription->get_id(),
			],
			'fsb-payment-request'
		);
	}

	/**
	 * Schedule subscription for cancellation with the end of the
	 * period.
	 */
	public function cancel( Subscription $subscription ): void {
		as_schedule_single_action(
			$subscription->get_end_date()->getTimestamp(),
			'fsub/subscription/cancel',
			[ 'subscription' => $subscription->get_id() ],
			'fsb-subscription-cancel'
		);
	}
}
