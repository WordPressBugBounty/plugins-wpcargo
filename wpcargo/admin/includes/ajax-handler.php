<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/**
 * Returns true only if the current user is allowed to see this shipment.
 */
function wpcargo_current_user_can_view_shipment( $shipment_id ) {
	if ( ! is_user_logged_in() ) {
		return false;
	}

	// Staff who manage shipments. Use your plugin's own capability if you have one.
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	$user_id  = get_current_user_id();
	$shipper  = (int) get_post_meta( $shipment_id, 'registered_shipper', true );
	$receiver = (int) get_post_meta( $shipment_id, 'registered_receiver', true );

	return $user_id === $shipper || $user_id === $receiver;
}

function view_shipment_details_callback(){
	// Nonce check. Fails the request if the token is missing or wrong.
	check_ajax_referer( 'wpcargo_view_shipment', 'security' );

	// Validate the ID and confirm it is a real, published shipment.
	$shipment_id = isset( $_POST['shipmentID'] ) ? absint( wp_unslash( $_POST['shipmentID'] ) ) : 0;

	if ( ! $shipment_id
		|| 'wpcargo_shipment' !== get_post_type( $shipment_id )
		|| 'publish' !== get_post_status( $shipment_id ) ) {
		status_header( 404 );
		wp_die( esc_html__( 'Shipment not found.', 'wpcargo' ) );
	}

	// Ownership check.
	if ( ! wpcargo_current_user_can_view_shipment( $shipment_id ) ) {
		status_header( 403 );
		wp_die( esc_html__( 'You are not allowed to view this shipment.', 'wpcargo' ) );
	}

	$shipment             = new stdClass;
	$shipment->ID         = $shipment_id;
	$shipment->post_title = esc_html( get_the_title( $shipment_id ) );
	?>
	<div id="wpcargo-result">
		<div id="wpcargo-result-wrapper" class="wpcargo-wrap-details container">
			<?php
			do_action( 'wpcargo_before_track_details', $shipment );
			do_action( 'wpcargo_track_header_details', $shipment );
			do_action( 'wpcargo_track_shipper_details', $shipment );
			do_action( 'wpcargo_before_shipment_details', $shipment );
			do_action( 'wpcargo_track_shipment_details', $shipment );
			do_action( 'wpcargo_after_package_details', $shipment );
			if ( wpcargo_package_settings()->frontend_enable ) {
				do_action( 'wpcargo_after_package_totals', $shipment );
			}
			do_action( 'wpcargo_after_track_details', $shipment );
			?>
		</div>
	</div>
	<?php
	wp_die();
}
add_action('wp_ajax_view_shipment_details', 'view_shipment_details_callback' );