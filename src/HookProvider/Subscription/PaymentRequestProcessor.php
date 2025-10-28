<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Subscription;

use WPDesk\FlexibleSubscriptions\Subscription\Renewal\RequestPaymentStrategy;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Subscription\SubscriptionFinder;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Log\LoggerInterface;
use WPDesk\FlexibleSubscriptions\Vendor\WPDesk\OrderDataTransfer\OrderDataTransfer;

/**
 * Process subscription payment request from schedule.
 *
 * @see Schedule::schedule_payment_request()
 */
class PaymentRequestProcessor implements HookProvider {

	private SubscriptionFinder $finder;

	private RequestPaymentStrategy $renewal_strategy;

	private LoggerInterface $logger;

	private OrderDataTransfer $order_transfer;

	public function __construct( SubscriptionFinder $finder, RequestPaymentStrategy $renewal_strategy, OrderDataTransfer $order_transfer, LoggerInterface $logger ) {
		$this->finder           = $finder;
		$this->renewal_strategy = $renewal_strategy;
		$this->logger           = $logger;
		$this->order_transfer   = $order_transfer;
	}
	public function hooks(): void {
		// Hook early to create new payment request.
		add_action( 'fsub/subscription/payment_request/process', $this, 1, 1 );
	}

	/** @param int $subscription_id */
	public function __invoke( $subscription_id ): void {
		try {
			$this->do_process( $subscription_id );
		} catch ( \Throwable $e ) {
			$error_message = $e->getMessage();
			$this->logger->critical(
				'Error processing payment request for subscription "{sid}": {message}',
				[
					'sid'     => $subscription_id,
					'message' => $error_message,
					'trace'   => $e->getTraceAsString(),
				]
			);
			// Clear dismissed notice on new errors.
			delete_option( 'wpdesk_notice_dismiss_flexible-subscriptions-failed-payment-request-notice' );

			set_transient(
				'fsub_payment_request_error_' . $subscription_id,
				[
					'subscription_id' => $subscription_id,
					'message'         => $error_message,
				],
				\WEEK_IN_SECONDS
			);
		}
	}

	private function do_process( $subscription_id ): void {
		$subscription = $this->finder->find( $subscription_id );

		if ( ! $subscription instanceof Subscription ) {
			$this->logger->warning( 'Subscription "{sid}" not found, while processing payment request.', [ 'sid' => $subscription_id ] );
			return;
		}

		if ( ! $subscription->is_active() ) {
			$this->logger->warning( 'Subscription "{sid}" is not active, while processing payment request. Skipping the process...', [ 'sid' => $subscription_id ] );
			return;
		}

		if ( $subscription->is_expired() ) {
			$this->logger->warning( 'Subscription "{sid}" is expired, while processing payment request. Skipping the process...', [ 'sid' => $subscription_id ] );
			$subscription->update_status( 'expired' );
			return;
		}

		$can_renew = apply_filters( 'fsub/subscription_renewal/should_interrupt_renewal', true, $subscription );

		if ( ! $can_renew ) {
			$this->logger->warning(
				'Creating a new payment request for subscription {sid} have been prevented by external integration',
				[
					'sid' => $subscription_id,
				]
			);
			return;
		}

		/**
		 * Filters the subscription status when awaiting payment.
		 *
		 * @param string $status Default 'on-hold' status
		 * @param Subscription $subscription The subscription object
		 * @return string
		 */
		$status = apply_filters( 'fsub/subscription/status_awaiting', 'on-hold', $subscription );

		$this->logger->debug(
			'Changing subscription "{sid}" status to "{status}"...',
			[
				'sid'          => $subscription_id,
				'subscription' => (string) $subscription,
				'status'       => $status,
			]
		);
		$subscription->update_status( $status );
		$this->logger->debug(
			'Subscription "{sid}" status changed to "{status}".',
			[
				'sid'          => $subscription_id,
				'subscription' => (string) $subscription,
				'status'       => $status,
			]
		);

		$this->logger->debug(
			'Creating a new payment request for subscription "{sid}"...',
			[
				'sid'          => $subscription_id,
				'subscription' => (string) $subscription,
			]
		);
		$payment_request = wc_create_order(
			[
				'customer_id'   => $subscription->get_user_id(),
				'customer_note' => $subscription->get_customer_note(),
				'created_via'   => 'subscription',
				'parent'        => $subscription->get_id(),
			]
		);

		assert( $payment_request instanceof \WC_Order );

		$this->order_transfer->copy( $subscription, $payment_request );

		if ( ! $subscription->is_manual() ) {
			$payment_request->set_payment_method( $subscription->get_payment_method() );
			$payment_request->set_payment_method_title( $subscription->get_payment_method_title() );
		}

		$this->logger->debug(
			'Choosing a renewal strategy for a new payment request coming from subscription "{sid}"...',
			[
				'sid'               => $subscription_id,
				'subscription'      => (string) $subscription,
				'payment_request'   => $payment_request,
			]
		);
		if ( $this->renewal_strategy->supports( $subscription, $payment_request ) ) {
			$this->renewal_strategy->request_payment( $payment_request );
			$this->logger->debug(
				'Payment request for subscription "{sid}" handled by renewal strategy',
				[
					'sid'              => $subscription_id,
					'subscription'     => (string) $subscription,
					'payment_request'  => $payment_request,
				]
			);
		} else {
			$this->logger->debug(
				'No renewal strategy could handle a new payment request coming from subscription "{sid}".',
				[
					'sid'                   => $subscription_id,
					'subscription'          => (string) $subscription,
					'payment_request'       => $payment_request,
				]
			);
		}

		$this->logger->debug(
			'Recording recent payment request for subscription "{sid}"',
			[
				'sid'             => $subscription_id,
				'subscription'    => (string) $subscription,
				'payment_request' => $payment_request,
			]
		);

		// Fetch fresh subscription, we might have changed it in the meantime.
		$subscription = $this->finder->find( $subscription_id );

		$subscription->record_payment_request( $payment_request );
		$payment_request->add_meta_data( '_fsb_order_type', 'renewal', true );
		$payment_request->add_meta_data( '_subscription_renewal', $subscription_id, false );
		$this->logger->debug(
			'Recorded recent payment request for subscription "{sid}"',
			[
				'sid'             => $subscription_id,
				'subscription'    => (string) $subscription,
				'payment_request' => $payment_request,
			]
		);

		$subscription->save();
		$payment_request->save();
		$this->logger->debug(
			'Created a new payment request "{prid}" for subscription "{sid}"',
			[
				'prid'               => $payment_request->get_id(),
				'sid'                => $subscription_id,
				'subscription'       => (string) $subscription,
				'payment_request'    => $payment_request,
			]
		);

		do_action( 'fsub/subscription_renewal/created', $payment_request, $subscription );
	}
}
