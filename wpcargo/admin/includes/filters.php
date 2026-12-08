<?php
if (!defined('ABSPATH')){
	exit; // Exit if accessed directly
}
add_action('restrict_manage_posts', 'wpcargo_filter_status');
function wpcargo_filter_status() {
	global $typenow, $wpcargo;
	$shipmentCat = 'wpcargo_shipment_cat';
	$args = array(
		'taxonomy' => $shipmentCat,
	);
	$shipment_category	= ( 'wpcargo_shipment' === $typenow ) ? get_terms( $args ) : array();
	$shipment_category	= is_wp_error( $shipment_category ) ? array() : $shipment_category;
	$post_type 			= 'wpcargo_shipment'; // change to your post type
	$status  			= 'wpcargo_status'; // change to your taxonomy
	if ($typenow == $post_type) {
		$shipment_status = array_filter( $wpcargo->status );
		if( !empty( $shipment_status ) ){
			echo '<select name="wpcargo_status">';
				echo '<option value="">'.esc_html__('-- Select All Status --', 'wpcargo').'</option>';
					foreach( $shipment_status as $val ){
						$selected_val = isset($_REQUEST[$status]) && $_REQUEST[$status] == trim( esc_html($val) ) ? 'selected' : '';
						echo wp_kses('<option value="'.trim( esc_html($val) ).'" '.$selected_val.'>'.trim( esc_html($val) ).'</option>', array(
							'option' => array(
								'value' => array(),
								'selected' => array()
							)
						));
					}
			echo '</select>';
		}
		//Agents
		$args_agent = array(
			'role'         => 'cargo_agent',
			'meta_key' => 'first_name',
			'orderby'  => 'meta_value',
		 );
		$get_wpcargo_agent = get_users( $args_agent );
		$registered_shippers = wpcargo_has_registered_shipper();
		if( !empty( $shipment_category ) ){
			echo '<select name="wpcargo_shipment_cat">';
				echo '<option value="">'.esc_html__('-- Select All Category --', 'wpcargo').'</option>';
					foreach( $shipment_category as $objShipmentCat ){
						$selectedCategory = isset($_REQUEST[$shipmentCat]) && $_REQUEST[$shipmentCat] == $objShipmentCat->slug ? 'selected' : '';
						echo wp_kses('<option value="'. esc_html( $objShipmentCat->slug ).'" '.$selectedCategory.'>'.esc_html($objShipmentCat->name).' ('.esc_html($objShipmentCat->count).')</option>', array(
							'option' => array(
								'value' => array(),
								'selected' => array()
							)
						));
					}
			echo '</select>';
		}
		if(!empty($get_wpcargo_agent) && is_array($get_wpcargo_agent)) {
			echo '<select name="cargo_agent">';
				echo '<option value="">'.esc_html__('-- All Agents --', 'wpcargo').'</option>';
			foreach($get_wpcargo_agent as $agent_details){
				$user_fullname = $wpcargo->user_fullname( $agent_details->ID );
				$selected_val = isset($_REQUEST['cargo_agent']) && $_REQUEST['cargo_agent'] == $agent_details->ID ? 'selected' : '';
				echo wp_kses('<option value="'.(int)esc_html($agent_details->ID).'" '.$selected_val.'>'.esc_html($user_fullname).'</option>', array(
					'option' => array(
						'value' => array(),
						'selected' => array()
					)
				));
			}
			echo '</select>';
		}
		// Registered Shipper
		if(!empty( $registered_shippers ) ) {
			echo '<select name="registered_shipper">';
				echo wp_kses('<option value="">'.apply_filters( 'wpcargo_filter_registered_shipper_label', esc_html__('-- All Owners --', 'wpcargo') ).'</option>', array(
					'option' => array(
						'value' => array(),
						'selected' => array()
					)
				));
				cache_users( array_map( 'absint', $registered_shippers ) );
				foreach( $registered_shippers as $shipper_id ){
					$user_fullname = apply_filters( 'wpcargo_filter_registered_shipper_option_label', $wpcargo->user_fullname(  $shipper_id ), $shipper_id );
					$selected_val = isset($_REQUEST['registered_shipper']) && $_REQUEST['registered_shipper'] ==  $shipper_id ? 'selected' : '';
					echo wp_kses('<option value="'.(int)esc_html($shipper_id) .'" '.$selected_val.'>'.esc_html($user_fullname).'</option>', array(
						'option' => array(
							'value' => array(),
							'selected' => array()
						)
					));
				}
			echo '</select>';
		}
		//Shipper Name
		$get_shippers = wpc_get_meta_values( wpcargo_shipper_meta_filter() );
		if(!empty($get_shippers) && is_array($get_shippers)) {
			$get_wpcargo_shipper = $get_shippers;
			echo '<select name="'.esc_html(wpcargo_shipper_meta_filter()).'">';
				echo '<option value="">'.esc_html__('-- All Shipper --', 'wpcargo').'</option>';
			foreach($get_wpcargo_shipper as $shipper_details){
				$selected_val = isset($_REQUEST[wpcargo_shipper_meta_filter()]) && $_REQUEST[wpcargo_shipper_meta_filter()] == $shipper_details ? 'selected' : '';
				echo wp_kses('<option value="'.esc_html($shipper_details).'" '.$selected_val.'>'.esc_html($shipper_details).'</option>', array(
					'option' => array(
						'value' => array(),
						'selected' => array()
					)
				));
			}
			echo '</select>';
		}
		//Receiver Name
		$get_receiver = wpc_get_meta_values(wpcargo_receiver_meta_filter());
		if(!empty($get_receiver) && is_array($get_receiver)) {
			$get_wpcargo_receiver = $get_receiver;
			echo '<select name="'.esc_html(wpcargo_receiver_meta_filter()).'">';
				echo '<option value="">'.esc_html__('-- All Receiver --', 'wpcargo').'</option>';
			foreach($get_wpcargo_receiver as $receiver_details){
				$selected_val = isset($_REQUEST[wpcargo_receiver_meta_filter()]) && $_REQUEST[wpcargo_receiver_meta_filter()] == $receiver_details ? 'selected' : '';
				echo wp_kses('<option value="'.esc_html($receiver_details).'" '.$selected_val.'>'.esc_html($receiver_details).'</option>', array(
					'option' => array(
						'value' => array(),
						'selected' => array()
					)
				));
			}
			echo '</select>';
		}
	}
}
add_filter('parse_query', 'wpc_status_query');
/**
 * Is this the main shipment list query on wp-admin/edit.php?
 */
function wpcargo_is_admin_shipment_list_query($query) {
	global $pagenow;
	return is_admin()
		&& 'edit.php' === $pagenow
		&& $query instanceof WP_Query
		&& $query->is_main_query()
		&& 'wpcargo_shipment' === $query->get('post_type')
		&& ! isset($_GET['page']);
}
function wpc_status_query($query) {
	if ( ! wpcargo_is_admin_shipment_list_query( $query ) ) {
		return;
	}
	$get_wpc_query = array();
	$filters = array(
		'wpcargo_status'               => 'wpcargo_status',
		'cargo_agent'                  => 'agent_fields',
		'registered_shipper'           => 'registered_shipper',
		wpcargo_shipper_meta_filter()  => wpcargo_shipper_meta_filter(),
		wpcargo_receiver_meta_filter() => wpcargo_receiver_meta_filter(),
	);
	//** Export custom query for WPCargo Shipment table
	foreach ( (array) apply_filters( 'wpcargo_shipment_query_filter', array() ) as $metakey ) {
		$filters[ $metakey ] = $metakey;
	}
	foreach ( $filters as $request_key => $meta_key ) {
		if ( ! isset( $_GET[ $request_key ] ) || '' === $_GET[ $request_key ] ) {
			continue;
		}
		$raw = wp_unslash( $_GET[ $request_key ] );
		if ( is_array( $raw ) ) {
			$get_wpc_query[] = array(
				'key'     => $meta_key,
				'value'   => array_map( 'sanitize_text_field', array_filter( $raw, 'is_scalar' ) ),
				'compare' => 'IN',
			);
		} else {
			$get_wpc_query[] = array(
				'key'     => $meta_key,
				'value'   => sanitize_text_field( $raw ),
				'compare' => '=',
			);
		}
	}
	if ( ! empty( $get_wpc_query ) ) {
		$existing = $query->get( 'meta_query' );
		$meta_query = is_array( $existing ) ? $existing : array();
		$meta_query[] = array_merge( array( 'relation' => 'AND' ), $get_wpc_query );
		$query->set( 'meta_query', $meta_query );
	}
	if ( ! empty( $_GET['wpcargo_shipment_cat'] ) && is_scalar( $_GET['wpcargo_shipment_cat'] ) ) {
		$query->set( 'tax_query', array(
			array(
				'taxonomy'         => 'wpcargo_shipment_cat',
				'field'            => 'slug',
				'terms'            => array( sanitize_title( wp_unslash( $_GET['wpcargo_shipment_cat'] ) ) ),
				'include_children' => true,
				'operator'         => 'IN',
			),
		) );
	}
}
/*
 * Shipment list search: also match post meta values (e.g. shipper / receiver names).
 * Uses an EXISTS sub-query instead of a JOIN so results are not duplicated.
 */
add_filter( 'posts_search', 'wpc_search_query_admin_tbl_lists', 10, 2 );
function wpc_search_query_admin_tbl_lists( $search, $query ){
	global $wpdb;
	if ( ! wpcargo_is_admin_shipment_list_query( $query ) || '' === $search ) {
		return $search;
	}
	$term = $query->get( 's' );
	if ( ! is_string( $term ) || '' === trim( $term ) ) {
		return $search;
	}
	$like = '%' . $wpdb->esc_like( trim( $term ) ) . '%';
	$meta_search = $wpdb->prepare(
		" OR EXISTS ( SELECT 1 FROM {$wpdb->postmeta} AS wpcpm WHERE wpcpm.post_id = {$wpdb->posts}.ID AND wpcpm.meta_value LIKE %s )",
		$like
	);
	// $search looks like " AND (((...title LIKE...) OR (...))) "; widen the outer group.
	$search = preg_replace( '/^\s*AND\s*\(/', ' AND ( (', $search, 1 );
	$search = preg_replace( '/\)\s*$/', ')' . $meta_search . ' ) ', $search, 1 );
	return $search;
}
function wpc_get_meta_values( $key = '', $type = 'wpcargo_shipment', $status = 'publish' ) {
    global $wpdb;
    if( empty( $key ) )
        return;
    static $cache = array();
    $cache_key = $key . '|' . $type . '|' . $status;
    if ( ! isset( $cache[ $cache_key ] ) ) {
        $cache[ $cache_key ] = $wpdb->get_col( $wpdb->prepare( "
            SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
            WHERE pm.meta_key = %s
            AND pm.meta_value <> ''
            AND p.post_status = %s
            AND p.post_type = %s
            ORDER BY pm.meta_value ASC
        ", $key, $status, $type ) );
    }
    return $cache[ $cache_key ];
}
/*
 * My Account filter Query
 */
add_filter('wpcargo_account_query', function( $args, $sort ){
	$user_id 	= get_current_user_id();
	$user_info	= get_userdata( $user_id );
	$user_roles = $user_info ? (array) $user_info->roles : array();
	if( in_array( 'administrator', $user_roles, true ) ){
		unset( $args['meta_query'] );
	}else{
		if(  $sort == 'owned' ){
			$args['meta_query'] = array(
				array(
					'key' => 'registered_shipper',
					'value' => (int) $user_id
				)
			);
		}elseif( $sort == 'receivable' ){
			$args['meta_query'] = array(
				array(
					'key' => 'registered_receiver',
					'value' => (int) $user_id
				)
			);
		}
	}
	return $args;
}, 10, 2 );