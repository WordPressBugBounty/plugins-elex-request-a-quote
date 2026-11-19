<?php
/**
 *
 * Order Statuses Related Settings.
 *
 * @package Elex Request a Quote
 */

add_action( 'init', 'elex_register_order_status' );
/** Register new order statuses. */
function elex_register_order_status() {
	register_post_status(
		'wc-quote-requested',
		array(
			'label'                     => __( 'Quote Requested', 'elex-request-a-quote' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Quote Requested (%s)', 'Quote Requested (%s)', 'elex-request-a-quote' ),
		)
	);
	register_post_status(
		'wc-quote-approved',
		array(
			'label'                     => __( 'Quote Approved', 'elex-request-a-quote' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Quote Approved (%s)', 'Quote Approved (%s)', 'elex-request-a-quote' ),
		)
	);
	register_post_status(
		'wc-quote-rejected',
		array(
			'label'                     => __( 'Quote Rejected', 'elex-request-a-quote' ),
			'public'                    => false,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Quote Rejected (%s)', 'Quote Rejected (%s)', 'elex-request-a-quote' ),
		)
	);
}

add_filter( 'woocommerce_register_shop_order_post_statuses', 'elex_register_shop_order_post_statuses' );
/** Register new order statuses for WooCommerce.
 *
 * @param array $order_statuses Order statuses.
 * @return array
 */
function elex_register_shop_order_post_statuses( $order_statuses ) {
	$order_statuses['wc-quote-requested'] = array(
		'label'                     => __( 'Quote Requested', 'elex-request-a-quote' ),
		'public'                    => false,
		'exclude_from_search'       => false,
		'show_in_admin_all_list'    => true,
		'show_in_admin_status_list' => true,
		'label_count'               => _n_noop( 'Quote Requested (%s)', 'Quote Requested (%s)', 'elex-request-a-quote' ),
	);
	$order_statuses['wc-quote-approved']  = array(
		'label'                     => __( 'Quote Approved', 'elex-request-a-quote' ),
		'public'                    => false,
		'exclude_from_search'       => false,
		'show_in_admin_all_list'    => true,
		'show_in_admin_status_list' => true,
		'label_count'               => _n_noop( 'Quote Approved (%s)', 'Quote Approved (%s)', 'elex-request-a-quote' ),
	);
	$order_statuses['wc-quote-rejected']  = array(
		'label'                     => __( 'Quote Rejected', 'elex-request-a-quote' ),
		'public'                    => false,
		'exclude_from_search'       => false,
		'show_in_admin_all_list'    => true,
		'show_in_admin_status_list' => true,
		'label_count'               => _n_noop( 'Quote Rejected (%s)', 'Quote Rejected (%s)', 'elex-request-a-quote' ),
	);
	return $order_statuses;
}

add_filter( 'wc_order_statuses', 'elex_add_order_statuses' );
/** Add to list of WC Order statuses.
 *
 * @param var $order_statuses order statuses.
 */
function elex_add_order_statuses( $order_statuses ) {
	$new_order_statuses = array();
	$added              = false;
	// Add new order status after processing.
	foreach ( $order_statuses as $key => $status ) {
		$new_order_statuses[ $key ] = $status;
		if ( 'wc-processing' === $key ) {
			$new_order_statuses['wc-quote-requested'] = __( 'Quote Requested', 'elex-request-a-quote' );
			$new_order_statuses['wc-quote-approved']  = __( 'Quote Approved', 'elex-request-a-quote' );
			$new_order_statuses['wc-quote-rejected']  = __( 'Quote Rejected', 'elex-request-a-quote' );
			$added                                    = true;
		}
	}
	if ( ! $added ) {
		$new_order_statuses['wc-quote-requested'] = __( 'Quote Requested', 'elex-request-a-quote' );
		$new_order_statuses['wc-quote-approved']  = __( 'Quote Approved', 'elex-request-a-quote' );
		$new_order_statuses['wc-quote-rejected']  = __( 'Quote Rejected', 'elex-request-a-quote' );
	}
	return $new_order_statuses;
}


add_filter( 'woocommerce_valid_order_statuses_for_payment', 'elex_order_status_valid_for_payment_and_cancel', 10, 2 );
add_filter( 'woocommerce_valid_order_statuses_for_cancel', 'elex_order_status_valid_for_payment_and_cancel', 10, 2 );
/** Register the approved status as valid for payment.
 *
 * @param var $statuses order.
 * @param var $order order.
 */
function elex_order_status_valid_for_payment_and_cancel( $statuses, $order ) {
	$statuses[] = 'quote-approved';
	return $statuses;
}


add_filter( 'wc_order_is_editable', 'elex_order_status_is_editable', 10, 2 );
/** Make a particular order status as editable.
 *
 * @param var $editable editable.
 * @param var $order order.
 */
function elex_order_status_is_editable( $editable, $order ) {
	if ( $order && is_callable( array( $order, 'get_status' ) ) && 'quote-requested' === $order->get_status() ) {
		$editable = true;
	}
	return $editable;
}
