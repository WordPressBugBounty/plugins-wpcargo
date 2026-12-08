<?php
if ( ! defined( 'ABSPATH' ) ) { die; }
class WPC_Export{
	function form_fields(){
		$wpcargo_meta_data = array(
			array(
				'meta_key' 	=> 'wpcargo_shipper_name',
				'label' 	=> esc_html__( 'Shipper Name', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_shipper_phone',
				'label' 	=> esc_html__( 'Phone Number', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_shipper_address',
				'label' 	=> esc_html__( 'Shipper Address', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_shipper_email',
				'label' 	=> esc_html__( 'Shipper Email', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_receiver_name',
				'label' 	=> esc_html__( 'Receiver Name', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_receiver_phone',
				'label' 	=> esc_html__( 'Phone Number', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_receiver_address',
				'label' 	=> esc_html__( 'Receiver Address', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_receiver_phone',
				'label' 	=> esc_html__( 'Phone Number', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_receiver_email',
				'label' 	=> esc_html__( 'Receiver Email', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'agent_fields',
				'label' 	=> esc_html__( 'Agent Name', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_type_of_shipment',
				'label' 	=> esc_html__( 'Type of Shipment', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_courier',
				'label' 	=> esc_html__( 'Courier', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_mode_field',
				'label' 	=> esc_html__( 'Mode', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_qty',
				'label' 	=> esc_html__( 'Quantity', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_total_freight',
				'label' 	=> esc_html__( 'Total Freight', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_carrier_ref_number',
				'label' 	=> esc_html__( 'Carrier Reference No.', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_origin_field',
				'label' 	=> esc_html__( 'Origin', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_pickup_date_picker',
				'label' 	=> esc_html__( 'Pickup Date', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_status',
				'label' 	=> esc_html__( 'Shipment Status', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_comments',
				'label' 	=> esc_html__( 'Comments', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_weight',
				'label' 	=> esc_html__( 'Weight', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_packages',
				'label' 	=> esc_html__( 'Packages', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_product',
				'label' 	=> esc_html__( 'Product', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'payment_wpcargo_mode_field',
				'label' 	=> esc_html__( 'Payment Mode', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_carrier_field',
				'label' 	=> esc_html__( 'Carrier', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_departure_time_picker',
				'label' 	=> esc_html__( 'Departure Time', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_destination',
				'label' 	=> esc_html__( 'Destination', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_pickup_time_picker',
				'label' 	=> esc_html__( 'Pickup Time', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_expected_delivery_date_picker',
				'label' 	=> esc_html__( 'Expected Delivery Date', 'wpcargo' ),
				'fields' 	=> array()
			),
			array(
				'meta_key' 	=> 'wpcargo_shipments_update',
				'label' 	=> esc_html__( 'History', 'wpcargo' ),
				'fields' 	=> array()
			),
		);
		$form_fields = apply_filters( 'ie_registered_fields', $wpcargo_meta_data );
		return  $form_fields;
	}
	/**
	 * Shows a notice after a report request. The CSV itself is streamed by
	 * stream_export() on admin_init, before any HTML is sent.
	 */
	function wpc_export_request( ){
		if ( isset( $_GET['wpc_export_empty'] ) ) {
			?>
			<div class="notice notice-error"><p><?php esc_html_e( 'No Result Found!', 'wpcargo' ); ?></p></div>
			<?php
		}
	}
	/**
	 * Neutralise spreadsheet formulas (CSV/formula injection) in exported cells.
	 */
	protected function csv_cell( $value ) {
		if ( is_array( $value ) || is_object( $value ) ) {
			$value = $this->flatten( $value );
		}
		$value = (string) $value;
		if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) && ! is_numeric( $value ) ) {
			$value = "'" . $value;
		}
		return $value;
	}
	protected function flatten( $value, $glue = ' | ' ) {
		if ( ! is_array( $value ) && ! is_object( $value ) ) {
			return (string) $value;
		}
		$parts = array();
		foreach ( (array) $value as $item ) {
			$item = $this->flatten( $item, ', ' );
			if ( '' !== trim( $item ) ) {
				$parts[] = $item;
			}
		}
		return implode( $glue, $parts );
	}
	/**
	 * Build the WP_Query arguments for a report request.
	 */
	protected function export_query_args( array $request ) {
		$text = function( $key ) use ( $request ) {
			return ( isset( $request[ $key ] ) && is_scalar( $request[ $key ] ) ) ? sanitize_text_field( wp_unslash( $request[ $key ] ) ) : '';
		};
		$meta_query = array();
		if ( '' !== $text( 'search-shipper' ) ) {
			$meta_query[] = array(
				'key'     => apply_filters( 'wpc_report_search_shipper_name_metakey', 'wpcargo_shipper_name' ),
				'value'   => $text( 'search-shipper' ),
				'compare' => '=',
			);
		}
		if ( '' !== $text( 'wpcargo_status' ) ) {
			$meta_query[] = array(
				'key'     => 'wpcargo_status',
				'value'   => $text( 'wpcargo_status' ),
				'compare' => '=',
			);
		}
		if ( absint( $text( 'registered_shipper' ) ) ) {
			$meta_query[] = array(
				'key'     => 'registered_shipper',
				'value'   => absint( $text( 'registered_shipper' ) ),
				'compare' => '=',
			);
		}
		$meta_query = apply_filters( 'wpc_ie_meta_query', $meta_query, $request );

		$date_query = array( 'inclusive' => true );
		$date_from  = strtotime( $text( 'date-from' ) );
		$date_to    = strtotime( $text( 'date-to' ) );
		if ( $date_from ) {
			$date_query['after'] = gmdate( 'Y-m-d', $date_from );
		}
		if ( $date_to ) {
			$date_query['before'] = array(
				'year'  => (int) gmdate( 'Y', $date_to ),
				'month' => (int) gmdate( 'n', $date_to ),
				'day'   => (int) gmdate( 'j', $date_to ),
			);
		}
		$args = array(
			'post_type'              => $this->post_type,
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'meta_query'             => $meta_query,
			'date_query'             => array( $date_query ),
		);
		$categories = isset( $request['tax_input'][ $this->post_taxonomy ] ) ? (array) $request['tax_input'][ $this->post_taxonomy ] : array();
		$categories = array_filter( array_map( 'absint', $categories ) );
		if ( ! empty( $categories ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $this->post_taxonomy,
					'field'    => 'term_id',
					'terms'    => $categories,
					'operator' => 'IN',
				),
			);
		}
		return $args;
	}
	/**
	 * Stream the report straight to the browser as a CSV download.
	 *
	 * The old code wrote the CSV into the web root with a guessable name and never
	 * deleted it, so anyone could download customer data later.
	 */
	public function stream_export() {
		if ( ! isset( $_POST['wpc_ie_nonce'] ) || ! isset( $_GET['page'] ) || 'wpc-report-export' !== $_GET['page'] ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to export shipments.', 'wpcargo' ), 403 );
		}
		check_admin_referer( 'wpc_import_ie_results_callback', 'wpc_ie_nonce' );

		$request           = $_POST;
		$form_fields       = $this->form_fields();
		$meta_fields_key   = ( isset( $request['meta-fields'] ) && is_array( $request['meta-fields'] ) ) ? array_map( 'sanitize_text_field', wp_unslash( $request['meta-fields'] ) ) : array();
		$meta_fields_label = array();
		foreach ( $form_fields as $field ) {
			if ( in_array( $field['meta_key'], $meta_fields_key, true ) ) {
				$meta_fields_label[ $field['meta_key'] ] = wp_strip_all_tags( $field['label'] );
			}
		}
		$meta_label = array_merge( array( 'ShipmentID', 'Shipment Title', 'Shipment Category' ), $meta_fields_label );

		$shipment_ids = get_posts( $this->export_query_args( $request ) );
		if ( empty( $shipment_ids ) ) {
			wp_safe_redirect( add_query_arg( 'wpc_export_empty', 1, admin_url( 'edit.php?post_type=wpcargo_shipment&page=wpc-report-export' ) ) );
			exit;
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="shipment-export-' . gmdate( 'Y-m-d-His' ) . '.csv"' );
		header( 'X-Content-Type-Options: nosniff' );
		$csv_file = fopen( 'php://output', 'w' );
		// Streaming to php://output: WP_Filesystem cannot write to the response stream.
		fwrite( $csv_file, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- UTF-8 BOM for Excel.

		$wpc_hook_merge_header = apply_filters( 'wpc_hook_merge_export_header', array() );
		$header_labels         = array_merge( $meta_label, ! empty( $wpc_hook_merge_header ) ? (array) $wpc_hook_merge_header : array() );
		fputcsv( $csv_file, array_map( array( $this, 'csv_cell' ), $header_labels ), ',', '"', '' );

		// Load meta and terms in batches instead of one query per field per shipment.
		foreach ( array_chunk( $shipment_ids, 200 ) as $chunk ) {
			update_meta_cache( 'post', $chunk );
			update_object_term_cache( $chunk, $this->post_type );
			foreach ( $chunk as $shipment_id ) {
				$terms      = get_the_terms( $shipment_id, $this->post_taxonomy );
				$excel_data = array(
					$shipment_id,
					get_the_title( $shipment_id ),
					( $terms && ! is_wp_error( $terms ) ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '',
				);
				foreach ( $meta_fields_label as $meta_field_key => $meta_field ) {
					$meta = maybe_unserialize( get_post_meta( $shipment_id, $meta_field_key, true ) );
					if ( 'wpcargo_shipments_update' === $meta_field_key && is_array( $meta ) ) {
						$rows = array();
						foreach ( $meta as $field_data ) {
							if ( is_array( $field_data ) && ! empty( $field_data['date'] ) ) {
								$rows[] = implode( ', ', array(
									$field_data['date'] ?? '',
									$field_data['time'] ?? '',
									$field_data['location'] ?? '',
									$field_data['status'] ?? '',
									$field_data['remarks'] ?? '',
								) );
							}
						}
						$excel_data[] = implode( ' | ', $rows );
					} else {
						$excel_data[] = $this->flatten( $meta );
					}
				}
				$wpc_hook_merge_fields = apply_filters( 'wpc_hook_merge_export_fields', array(), $shipment_id );
				$row = array_merge( $excel_data, ! empty( $wpc_hook_merge_fields ) ? (array) $wpc_hook_merge_fields : array() );
				fputcsv( $csv_file, array_map( array( $this, 'csv_cell' ), $row ), ',', '"', '' );
			}
			// Free memory between batches on large exports.
			wp_cache_flush_runtime();
		}
		fclose( $csv_file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- php://output stream.
		exit;
	}
}
