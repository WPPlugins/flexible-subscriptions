<?php

use WPDesk\FlexibleSubscriptions\HookProvider\Account;
use WPDesk\FlexibleSubscriptions\HookProvider\Admin;
use WPDesk\FlexibleSubscriptions\HookProvider\Ajax;
use WPDesk\FlexibleSubscriptions\HookProvider\Blocks;
use WPDesk\FlexibleSubscriptions\HookProvider\Cart;
use WPDesk\FlexibleSubscriptions\HookProvider\Checkout;
use WPDesk\FlexibleSubscriptions\HookProvider\Compatibility;
use WPDesk\FlexibleSubscriptions\HookProvider\Coupons;
use WPDesk\FlexibleSubscriptions\HookProvider\Email;
use WPDesk\FlexibleSubscriptions\HookProvider\Gateways;
use WPDesk\FlexibleSubscriptions\HookProvider\Marketing;
use WPDesk\FlexibleSubscriptions\HookProvider\OrderStatusListener;
use WPDesk\FlexibleSubscriptions\HookProvider\OverrideDataStores;
use WPDesk\FlexibleSubscriptions\HookProvider\Product;
use WPDesk\FlexibleSubscriptions\HookProvider\Subscription;
use WPDesk\FlexibleSubscriptions\HookProvider\SubscriptionOrderType;
use WPDesk\FlexibleSubscriptions\HookProvider\Telemetry;
use WPDesk\FlexibleSubscriptions\HookProvider\WcQueryFix;

defined( 'ABSPATH' ) || exit;

return [
	Account\AccountEndpoints::class,
	Account\CustomerActionsController::class,
	Account\SubscriptionViewPage::class,
	Account\SubscriptionsPage::class,
	Admin\AccountEndpointsSettings::class,
	Admin\AccountSettings::class,
	Admin\AdminScripts::class,
	Admin\CustomerLoginReminder::class,
	Admin\FailedPaymentRequestNotice::class,
	Admin\Menu::class,
	Admin\OrderColumns::class,
	Admin\OrphanSubscriptionsRemover::class,
	Admin\ProductView::class,
	Admin\QueryEnhancement::class,
	Admin\RelatedSubscription::class,
	Admin\SettingsPage::class,
	Admin\SubscriptionColumns::class,
	Admin\SubscriptionEditedMessages::class,
	Admin\SubscriptionFilter::class,
	Admin\Subscription\AdminSubscriptionUpdate::class,
	Admin\Subscription\PaymentRequestsMetaBox::class,
	Admin\Subscription\ScheduleMetaBox::class,
	Admin\Subscription\SubscriptionActions::class,
	Admin\Subscription\SubscriptionDataMetaBox::class,
	Admin\Subscription\SubscriptionErrorsNotice::class,
	Admin\Subscription\SubscriptionsList::class,
	Admin\SupportedGateways::class,
	Ajax\AddingNonSubscriptionProducts::class,
	Ajax\LoadParentOrder::class,
	Cart\DisplayRecurringTotals::class,
	Cart\PaymentRequired::class,
	Cart\RecurrentCartAdder::class,
	Cart\ShippingDetails::class,
	Checkout\ForceCheckoutEnabled::class,
	Checkout\OrderRelatedSubscriptionsDetails::class,
	Checkout\SubscriptionCheckout::class,
	Compatibility\HookMapper::class,
	Coupons\SubscriptionCouponTypes::class,
	Email\OrderAdditionalInfo::class,
	Gateways\AvailableGateways::class,
	Gateways\WooPaymentsIncompatibility::class,
	Marketing\EncourageRating::class,
	Marketing\SupportPage::class,
	OrderStatusListener::class,
	OverrideDataStores::class,
	Product\AddToCartTemplate::class,
	Product\ChangeAddButtonText::class,
	Product\SimpleSubscriptionProductSaver::class,
	Product\SubscriptionProductType::class,
	Product\VariableSubscriptionProductSaver::class,
	Product\VariationProductAid::class,
	SubscriptionOrderType::class,
	Subscription\PaymentRequestProcessor::class,
	Subscription\SubscriptionScheduledCancel::class,
	Subscription\SubscriptionStatusListener::class,
	Telemetry\TelemetryData::class,
	WcQueryFix::class,
];
