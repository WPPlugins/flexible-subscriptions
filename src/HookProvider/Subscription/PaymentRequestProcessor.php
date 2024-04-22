<?php

declare(strict_types=1);

namespace WPDesk\FlexibleSubscriptions\HookProvider\Subscription;

use WPDesk\FlexibleSubscriptions\Subscription\Renewal\RequestPaymentStrategy;
use WPDesk\FlexibleSubscriptions\Subscription\Subscription;
use WPDesk\FlexibleSubscriptions\Subscription\SubscriptionFinder;
use WPDesk\FlexibleSubscriptions\Utils\HookProvider;
use WPDesk\FlexibleSubscriptions\Utils\OrderItemUtil;
use WPDesk\FlexibleSubscriptions\Utils\OrderUtil;
use WPDesk\FlexibleSubscriptions\Vendor\Psr\Log\LoggerInterface;

/**
 * Process subscription payment request from schedule.
 *
 * @see Schedule::schedule_payment_request()
 */
class PaymentRequestProcessor implements HookProvider {

	private SubscriptionFinder $finder;

	private RequestPaymentStrategy $renewal_strategy;

	private LoggerInterface $logger;

	public function __construct( SubscriptionFinder $finder, RequestPaymentStrategy $renewal_strategy, LoggerInterface $logger ) {
		$this->finder           = $finder;
		$this->renewal_strategy = $renewal_strategy;
		$this->logger           = $logger;
	}
	public function hooks(): void {
		// Hook early to create new payment request.
		add_action( 'fsub/subscription/payment_request/process', $this, 1, 1 );
	}

	/** @param int $subscription_id */
	public function __invoke( $subscription_id ): void {
		$this->logger->debug( 'Processing payment request for subscription "{sid}"...', [ 'sid' => $subscription_id ] );
		$subscription = $this->finder->find( $subscription_id );

		if ( ! $subscription instanceof Subscription ) {
			$this->logger->warning( 'Subscription "{sid}" not found, while processing payment request.', [ 'sid' => $subscription_id ] );
			return;
		}

		$this->logger->debug(
			'Changing subscription "{sid}" status to "on-hold"...',
			[
				'sid'          => $subscription_id,
				'subscription' => $subscription,
			]
		);
		$subscription->update_status( 'on-hold' );
		$this->logger->debug(
			'Subscription "{sid}" status changed to "on-hold".',
			[
				'sid'          => $subscription_id,
				'subscription' => $subscription,
			]
		);

		$this->logger->debug(
			'Creating a new payment request for subscription "{sid}"...',
			[
				'sid'          => $subscription_id,
				'subscription' => $subscription,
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

		OrderUtil::copy_data( $subscription, $payment_request );

		$this->logger->debug(
			'Moving subscription "{sid}" items to payment request...',
			[
				'sid'               => $subscription_id,
				'subscription'      => $subscription,
				'payment_request'   => $payment_request,
			]
		);
		foreach ( $subscription->get_items( [ 'line_item', 'fee', 'tax', 'shipping', 'coupon' ] ) as $item ) {
			$order_item_id = wc_add_order_item(
				$payment_request->get_id(),
				[
					'order_item_name' => $item->get_name(),
					'order_item_type' => $item->get_type(),
				]
			);

			$order_item = $payment_request->get_item( $order_item_id );
			OrderItemUtil::copy( $item, $order_item );
			$order_item->save();
		}
		$this->logger->debug(
			'Subscription "{sid}" items copied to payment request.',
			[
				'sid'               => $subscription_id,
				'subscription'      => $subscription,
				'payment_request'   => $payment_request,
			]
		);

		if ( ! $subscription->is_manual() ) {
			$payment_request->set_payment_method( $subscription->get_payment_method() );
			$payment_request->set_payment_method_title( $subscription->get_payment_method_title() );
		}

		$this->logger->debug(
			'Choosing a renewal strategy for a new payment request coming from subscription "{sid}"...',
			[
				'sid'               => $subscription_id,
				'subscription'      => $subscription,
				'payment_request'   => $payment_request,
			]
		);
		if ( $this->renewal_strategy->supports( $subscription, $payment_request ) ) {
			$this->renewal_strategy->request_payment( $payment_request );
			$this->logger->debug(
				'Payment request for subscription "{sid}" handled by renewal strategy',
				[
					'sid'              => $subscription_id,
					'subscription'     => $subscription,
					'payment_request'  => $payment_request,
				]
			);
		} else {
			$this->logger->debug(
				'No renewal strategy could handle a new payment request coming from subscription "{sid}".',
				[
					'sid'                   => $subscription_id,
					'subscription'          => $subscription,
					'payment_request'       => $payment_request,
				]
			);
		}

		$this->logger->debug(
			'Recording recent payment request for subscription "{sid}"',
			[
				'sid'             => $subscription_id,
				'subscription'    => $subscription,
				'payment_request' => $payment_request,
			]
		);
		$subscription->record_payment_request( $payment_request );
		$this->logger->debug(
			'Recorded recent payment request for subscription "{sid}"',
			[
				'sid'             => $subscription_id,
				'subscription'    => $subscription,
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
				'subscription'       => $subscription,
				'payment_request'    => $payment_request,
			]
		);

		do_action( 'fsub/subscription_renewal/created', $payment_request, $subscription );
	}
}
