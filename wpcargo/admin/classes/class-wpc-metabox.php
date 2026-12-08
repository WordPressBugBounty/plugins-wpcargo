<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
* Register a meta box using a class.
*/
class WPCargo_Metabox {
	public $text_domain = 'wpcargo';
	public function __construct() {
		// Previously every e-mail sent by the site was forced to text/html, which broke
		// WordPress core plain-text mails (e.g. password reset links). Now only messages
		// that actually contain HTML and have no explicit Content-Type are sent as HTML.
		add_filter( 'wp_mail', array( $this, 'wpcargo_maybe_html_mail' ) );
		if ( is_admin() ) {
			add_action( 'wpcargo_shipper_meta_section', array( $this, 'wpc_shipper_meta_template' ), 10 );
			add_action( 'wpcargo_receiver_meta_section', array( $this, 'wpc_receiver_meta_template' ), 10 );
			add_action( 'wpcargo_shipment_meta_section', array( $this, 'wpc_shipment_meta_template' ), 10 );
			add_filter( 'wpcargo_after_reciever_meta_section_sep', array( $this, 'wpc_after_reciever_meta_sep' ), 10 );
			add_action( 'save_post_wpcargo_shipment', array( $this, 'save_metabox' ), 10 );
			add_action( 'add_meta_boxes', array( $this, 'add_metabox'  ) );
			add_action( 'post_submitbox_misc_actions', array( $this, 'shipment_status_display_callback' ) );
		}
		add_filter( 'login_redirect', array( $this, 'wpc_custom_login_redirect' ), 50, 3 );
		add_filter( 'wpcargo_shipment_details_mb', array( $this, 'wpc_shipment_details_mb' ) );
		add_action( 'after_setup_theme', array( $this, 'wpc_remove_admin_bar' ) );
		add_action( 'admin_init',  array( $this, 'wpc_blockusers_init' ) );
	}
	/**
	* Adds the meta box.
	*/
	public function shipment_status_display_callback( $post ){
		global $wpcargo;
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if( ! $screen || $screen->post_type != 'wpcargo_shipment' ){
			return false;
		}
		$current_status 	= get_post_meta( $post->ID, 'wpcargo_status', TRUE);
		?>
		<div class="misc-pub-section wpc-status-section" style="background-color: #d4d4d4; border-top: 1px solid #757575;border-bottom: 1px solid #757575;">
			<h3 style="border-bottom: 1px solid #757575; padding-bottom: 6px;"><?php esc_html_e( 'Current Status', 'wpcargo' ); ?>: <?php echo wp_kses_post(wpcargo_html_value( $current_status )); ?></h3>
			<?php foreach( wpcargo_history_fields() as $history_name => $history_value ): ?>
				<p>
					<?php
						$picker_class = '';
						$value = '';
						if( $history_name == 'date' ){
							$picker_class = 'wpcargo-datepicker';
							$value = esc_html( current_time( $wpcargo->date_format ) );
						}elseif( $history_name == 'time' ){
							$picker_class = 'wpcargo-timepicker';
							$value = esc_html( current_time( $wpcargo->time_format ) );
						}
						if( $history_name != 'updated-name' ){
							echo '<label for="'.esc_attr($history_name).'">'.esc_html($history_value['label']).'</label>';
							echo wp_kses(wpcargo_field_generator( $history_value, $history_name, $value, 'history-update '.$picker_class.' status_'.$history_name ), array(
								'p' => array(
									'class' => array(),
									'id' => array()
								),
								'label' => array(
									'for' => array(),
									'class' => array()
								),
								'input' => array(
									'id' => array(),
									'class' => array(),
									'type' => array(),
									'name' => array(),
									'value' => array(),
									'autocomplete' => array(),
									'required' => array(),
									'multiple' => array(),
								),
								'select' => array(
									'id' => array(),
									'class' => array(),
									'name' => array(),
									'required' => array(),
									'multiple' => array(),
								),
								'option' => array(
									'id' => array(),
									'class' => array(),
									'value' => array(),
									'selected' => array(),
								),
								'textarea' => array(
									'id' => array(),
									'class' => array(),
									'name' => array(),
									'required' => array(),
								),
							));
						}
					?>
				</p>
			<?php endforeach; ?>
			<?php do_action('wpcargo_shipment_misc_actions_form', $post ); ?>
		</div>
		<?php
	}
	public function add_metabox() {
		$current_user    = wp_get_current_user();
		$wpc_mp_settings = get_option('wpc_mp_settings');
		add_meta_box(
			'wpc_add_meta_box',
			wpcargo_shipment_details_label(),
			array( $this, 'render_metabox' ),
			'wpcargo_shipment'
		);
		add_meta_box(
			'wpcargo_shipment_history',
			apply_filters( 'wpc_shipment_history_header', esc_html__( 'Shipment History', 'wpcargo' ) ),
			array( $this, 'wpc_sh_metabox_callback' ),
			'wpcargo_shipment'
		);
		if ( array_intersect( (array) $current_user->roles, array( 'administrator', 'wpcargo_employee' ) ) ) {
			add_meta_box(
				'wpcargo_shipment_designation',
				apply_filters( 'wpc_shipment_history_header', esc_html__( 'Assign shipment to', 'wpcargo' ) ),
				array( $this, 'wpc_sd_metabox_callback' ),
				'wpcargo_shipment',
				'side',
				'high'
			);
		}
		if(!empty($wpc_mp_settings['wpc_mp_enable_admin'])) {
			add_meta_box( 'wpcargo-multiple-package',
				apply_filters( 'wpc_multiple_package_header', esc_html__('Packages', 'wpcargo') ),
				array($this, 'wpc_mp_metabox_callback'),
				'wpcargo_shipment'
			);
		}
	}
	/**
	* Renders the meta box.
	*/
	public function render_metabox( $post ) {
		// Add nonce for security and authentication.
		wp_nonce_field( 'wpc_metabox_action', 'wpc_metabox_nonce' );
		$this->wpc_title_autogenerate();
		?>
		<div id="wrap">
			<?php
				do_action('wpcargo_before_metabox_section', 10);
				do_action('wpcargo_shipper_meta_section', 10);
				do_action('wpcargo_receiver_meta_section', 10);
				apply_filters('wpcargo_after_reciever_meta_section_sep', 10 );
				do_action('wpcargo_shipment_meta_section', 10);
				do_action('wpcargo_after_metabox_section', 10);
			?>
		</div>
		<?php
	}
	public function wpc_shipper_meta_template() {
		global $post;
		require_once( WPCARGO_PLUGIN_PATH.'admin/templates/shipper-metabox.tpl.php' );
	}
	public function wpc_receiver_meta_template(){
		global $post;
		require_once( WPCARGO_PLUGIN_PATH.'admin/templates/receiver-metabox.tpl.php' );
	}
	public function wpc_shipment_meta_template(){
		global $post, $wpcargo;
		$options 			= get_option('wpcargo_option_settings');
		$options 			= is_array( $options ) ? $options : array();

		$wpc_date_format 	= $wpcargo->date_format;
		$wpcargo_expected_delivery_date_picker 	= esc_html( get_post_meta($post->ID, 'wpcargo_expected_delivery_date_picker', true));
		$wpcargo_pickup_date_picker 			= esc_html( get_post_meta($post->ID, 'wpcargo_pickup_date_picker', true) );
		$shipment_status   		= isset( $options['settings_shipment_status'] ) ? (string) $options['settings_shipment_status'] : '';
		$shipment_status_list 	= explode(",", $shipment_status);
		$shipment_status_list 	= array_filter( $shipment_status_list );
		$shipment_status_list 	= apply_filters( 'wpcargo_status_option', $shipment_status_list  );
		$shipment_country_des 	= array_key_exists( 'settings_shipment_country', $options ) ? $options['settings_shipment_country'] : '' ;
		$shipment_country_des_list 	= explode(",", $shipment_country_des);
		$shipment_country_des_list 	= array_filter( $shipment_country_des_list );
		$shipment_country_org 		= array_key_exists( 'settings_shipment_country', $options ) ? $options['settings_shipment_country'] : '';
		$shipment_country_org_list 	= explode(",", $shipment_country_org);
		$shipment_country_org_list 	= array_filter( $shipment_country_org_list );
		$shipment_carrier 			= array_key_exists( 'settings_shipment_wpcargo_carrier', $options ) ? $options['settings_shipment_wpcargo_carrier'] : '';
		$shipment_carrier_list 	= explode(",", $shipment_carrier);
		$shipment_carrier_list 	= array_filter( $shipment_carrier_list );
		$payment_mode 			= array_key_exists( 'settings_shipment_wpcargo_payment_mode', $options ) ? $options['settings_shipment_wpcargo_payment_mode'] : '';
		$payment_mode_list 		= explode(",", $payment_mode);
		$payment_mode_list 		= array_filter( $payment_mode_list );
		$shipment_mode 		= array_key_exists( 'settings_shipment_wpcargo_mode', $options ) ? $options['settings_shipment_wpcargo_mode'] : '';
		$shipment_mode_list = explode(",", $shipment_mode);
		$shipment_mode_list = array_filter( $shipment_mode_list );
		$shipment_type 		= array_key_exists( 'settings_shipment_type', $options ) ? $options['settings_shipment_type'] : '';
		$shipment_type_list = explode(",", $shipment_type);
		$shipment_type_list = array_filter( $shipment_type_list );
		require_once( WPCARGO_PLUGIN_PATH.'admin/templates/shipment-metabox.tpl.php' );
	}
	public function wpc_after_reciever_meta_sep(){
		echo '<div class="clear-line"></div>';
	}
	public function wpc_title_autogenerate(){
		global $post, $wpcargo;
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if( $screen && $screen->action == 'add' && $wpcargo->autogenerate_title ){
			$number = wp_specialchars_decode( $wpcargo->create_shipment_number(), ENT_QUOTES );
			?>
				<script>
					jQuery(document).ready(function($) {
						$( "#titlewrap #title" ).val( <?php echo wp_json_encode( $number, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?> );
					});
				</script>
			<?php
		}
	}
	public function excluded_meta_keys(){
		$excluded_meta_keys = array(
			'wpc_metabox_nonce',
			'save',
			'_wpnonce',
			'_wp_http_referer',
			'user_ID',
			'action',
			'originalaction',
			'post_author',
			'post_type',
			'original_post_status',
			'referredby',
			'_wp_original_http_referer',
			'post_ID',
			'meta-box-order-nonce',
			'closedpostboxesnonce',
			'post_title',
			'hidden_post_status',
			'post_status',
			'hidden_post_password',
			'hidden_post_visibility',
			'visibility',
			'post_password',
			'original_publish',
			'original_publish',
			'status_date',
			'status_time',
			'status_location',
			'status_remarks',
			'wpcargo_status',
			'wpcargo_shipments_update',
			'wpc-multiple-package',
			// Core edit-screen fields that must never become post meta.
			'post_content',
			'content',
			'excerpt',
			'post_excerpt',
			'post_name',
			'post_parent',
			'menu_order',
			'comment_status',
			'ping_status',
			'tax_input',
			'newtag',
			'post_category',
			'metakeyselect',
			'metakeyinput',
			'metavalue',
			'meta',
			'sticky',
			'mm',
			'jj',
			'aa',
			'hh',
			'mn',
			'ss',
			'hidden_mm',
			'hidden_jj',
			'hidden_aa',
			'hidden_hh',
			'hidden_mn',
			'cur_mm',
			'cur_jj',
			'cur_aa',
			'cur_hh',
			'cur_mn',
			'samplepermalinknonce',
			'auto_draft',
			'advanced_view',
			'reg_shipper_bulk_update_nonce',
			'wpcargo_bulk_update_nonce',
			'wpc_mp_inner_custom_box_nonce',
			'track_shipment_nonce',
			'publish',
			'trackback_url',
			'post_mime_type',
			'post_author_override',
			'post_view',
			'screen',
			'ID',
			'edit_date',
			'_thumbnail_id',
			'thumbnail_id',
		);
		return apply_filters( 'wpcargo_excluded_meta_keys', $excluded_meta_keys );
	}
	/**
	* Handles saving the meta box.
	* @param int     $post_id Post ID.
	* @param WP_Post $post    Post object.
	* @return null
	*/
	public function save_metabox( $post_id ) {
		global $wpcargo;
		// Check if nonce is set and valid.
		if ( empty( $_POST['wpc_metabox_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpc_metabox_nonce'] ) ), 'wpc_metabox_action' ) ) {
			return;
		}
		// Check if user has permissions to save data.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// Check if not an autosave / revision.
		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		// Note: values stay slashed when passed to update_post_meta(), which unslashes them itself.
		$excluded_meta_keys = $this->excluded_meta_keys();

		if( isset( $_POST['wpcargo_employee'] ) && is_scalar( $_POST['wpcargo_employee'] ) ){
			$employee_id = absint( $_POST['wpcargo_employee'] );
			if( wpc_can_send_email_employee() && $employee_id && (int) get_post_meta( $post_id, 'wpcargo_employee', true ) !== $employee_id ){
				wpcargo_assign_shipment_email( $post_id, $employee_id, 'Employee' );
			}
			update_post_meta( $post_id, 'wpcargo_employee', $employee_id ? $employee_id : '' );
		}
		if( isset( $_POST['agent_fields'] ) && is_scalar( $_POST['agent_fields'] ) && wpc_can_send_email_agent() ){
			$agent_id = absint( $_POST['agent_fields'] );
			if( $agent_id && (int) get_post_meta( $post_id, 'agent_fields', true ) !== $agent_id ){
				wpcargo_assign_shipment_email( $post_id, $agent_id, 'Agent' );
			}
		}
		if( isset( $_POST['registered_shipper'] ) && is_scalar( $_POST['registered_shipper'] ) && wpc_can_send_email_client() ){
			$client_id = absint( $_POST['registered_shipper'] );
			if( $client_id && (int) get_post_meta( $post_id, 'registered_shipper', true ) !== $client_id ){
				wpcargo_assign_shipment_email( $post_id, $client_id, 'Client' );
			}
		}
		foreach( $_POST as $key => $value ) {
			$key = (string) $key;
			if( in_array( $key, $excluded_meta_keys, true ) ) {
				continue;
			}
			// Never let a form post write protected ("_"-prefixed) or oddly named meta keys.
			if( '' === $key || is_protected_meta( $key, 'post' ) || ! preg_match( '/^[A-Za-z0-9_\-]+$/', $key ) ) {
				continue;
			}
			if( ! current_user_can( 'edit_post_meta', $post_id, $key ) ) {
				continue;
			}
			$meta_value = is_array( $value ) ? map_deep( $value, 'sanitize_text_field' ) : sanitize_text_field( $value );
			update_post_meta( $post_id, $key, $meta_value );
		}
		$current_user 		= wp_get_current_user();
		$history_array = array();
		foreach( wpcargo_history_fields() as $field_name => $field_value ){
			if( $field_name != 'updated-name' ){
				$history_array[$field_name] = ( isset( $_POST[$field_name] ) && is_scalar( $_POST[$field_name] ) ) ? sanitize_text_field( wp_unslash( $_POST[$field_name] ) ) : '';
			}
		}
		$history_array['updated-name'] = sanitize_text_field( $wpcargo->user_fullname( $current_user->ID ) );
		// Make sure that it is set.
		$new_history = apply_filters( 'wpcargo_shipment_history_before_save', $history_array, $_POST );

		// Only users allowed to edit the history table (General Settings → "Edit history role")
		// may replace existing history rows. Everyone else can only append a new status.
		$gen_settings      = is_array( $wpcargo->settings ) ? $wpcargo->settings : array();
		$edit_history_role = ! empty( $gen_settings['wpcargo_edit_history_role'] ) ? (array) $gen_settings['wpcargo_edit_history_role'] : array();
		$can_edit_history  = current_user_can( 'manage_options' ) || array_intersect( (array) $current_user->roles, $edit_history_role );
		$can_edit_history  = (bool) apply_filters( 'wpcargo_user_can_edit_history', $can_edit_history, $post_id, $current_user );

		$posted_history = null;
		if( $can_edit_history && array_key_exists( 'wpcargo_shipments_update', $_POST ) ){
			$posted_history = array();
			if( is_array( $_POST['wpcargo_shipments_update'] ) ){
				foreach ( wp_unslash( $_POST['wpcargo_shipments_update'] ) as $row ) {
					if ( is_array( $row ) ) {
						$posted_history[] = map_deep( $row, 'sanitize_text_field' );
					}
				}
			}
		}

		$status_posted = isset( $_POST['status'] ) && is_scalar( $_POST['status'] ) && '' !== trim( (string) $_POST['status'] );
		$wpcargo_shipments_update 	= array();
		$history_changed            = false;
		if( $status_posted ){
			$wpcargo_shipments_update   = ( null !== $posted_history ) ? $posted_history : $wpcargo->history( $post_id );
			$wpcargo_shipments_update[] = $new_history;
			$history_changed            = true;
		}elseif( null !== $posted_history ){
			$wpcargo_shipments_update   = $posted_history;
			$history_changed            = true;
		}

		if( $history_changed && ! empty( $wpcargo_shipments_update ) ){
			// wp_slash() because update_post_meta() unslashes its input (keeps backslashes intact).
			update_post_meta( $post_id, 'wpcargo_shipments_update', wp_slash( $wpcargo_shipments_update ) );
		}

		if( $status_posted ){
			$new_status 	= sanitize_text_field( wp_unslash( $_POST['status'] ) );
			$location       = ( isset( $_POST['location'] ) && is_scalar( $_POST['location'] ) ) ? sanitize_text_field( wp_unslash( $_POST['location'] ) ) : '';
			$old_status     = get_post_meta($post_id, 'wpcargo_status', true);
			update_post_meta( $post_id, 'status', wp_slash( $new_status ) );
			update_post_meta( $post_id, 'wpcargo_status', wp_slash( $new_status ) );
			update_post_meta( $post_id, 'location', wp_slash( $location ) );
			// Dashboard Record and Notification
			if( $new_status != $old_status ){
				if( function_exists('wpcfe_save_report') ){
					wpcfe_save_report( $post_id, $old_status, $new_status );
				}
				wpcargo_send_email_notificatio( $post_id, $new_status );
				do_action( 'wpcargo_extra_send_email_notification', $post_id, $new_status );
				do_action( 'wpc_add_sms_shipment_history', $post_id );
			}
		}
		$shipment_type = get_post_meta( $post_id, '__shipment_type', true );
		if( empty( $shipment_type ) ){
			update_post_meta( $post_id, '__shipment_type', 'wpcargo_default' );
		}
		do_action( 'wpcargo_after_save_shipment', $post_id, $_POST );
	}
	public function wpc_mp_metabox_callback($post) {
		wp_nonce_field( 'wpc_mp_inner_custom_box', 'wpc_mp_inner_custom_box_nonce' );
		wpcargo_admin_include_template( 'package-metabox.tpl', $post );
	}
	public function wpc_sh_metabox_callback($post){
		global $wpdb, $wpcargo;
		$current_user 			= wp_get_current_user();
		$shipments 				= $wpcargo->history( $post->ID );
		$gen_settings 			= is_array( $wpcargo->settings ) ? $wpcargo->settings : array();
		$edit_history_role 		= ! empty( $gen_settings['wpcargo_edit_history_role'] ) ? (array) $gen_settings['wpcargo_edit_history_role'] : array();
		$role_intersected 		= array_intersect( (array) $current_user->roles, $edit_history_role );
		if ( empty( $role_intersected ) && current_user_can( 'manage_options' ) && empty( $edit_history_role ) ) {
			$role_intersected = array( 'administrator' );
		}
		$shmap_active 			= get_option('shmap_active');
		$shmap_api      		= trim( (string) get_option('shmap_api') );
		if( $shmap_active && !empty( $shmap_api ) ){
			?>
			<div id="shmap-wrapper" style="margin: 12px 0;">
			<div id="wpcargo-shmap" style="height: 320px;"></div>
			</div>
			<?php
		}
		if( !empty( $role_intersected ) ){
			require_once( WPCARGO_PLUGIN_PATH.'admin/templates/shipment-history-editable.tpl.php' );
		}else{
			require_once( WPCARGO_PLUGIN_PATH.'admin/templates/shipment-history.tpl.php' );
		}
	}
	public function wpc_sd_metabox_callback($post) {
		wpcargo_admin_include_template( 'assign-metabox.tpl', $post );
	}
	/**
	 * Kept for backwards compatibility (add-ons may call it directly).
	 */
	public function wpcargo_set_content_type( $content_type ) {
		return 'text/html';
	}
	/**
	 * Send a mail as HTML when its body contains HTML and no Content-Type header was given.
	 */
	public function wpcargo_maybe_html_mail( $args ) {
		if ( ! apply_filters( 'wpcargo_auto_html_mail', true, $args ) || empty( $args['message'] ) || ! is_string( $args['message'] ) ) {
			return $args;
		}
		$headers = isset( $args['headers'] ) ? $args['headers'] : array();
		$headers_text = is_array( $headers ) ? implode( "\n", $headers ) : (string) $headers;
		if ( false !== stripos( $headers_text, 'content-type' ) ) {
			return $args;
		}
		if ( ! preg_match( '#</(p|div|a|table|td|tr|span|strong|b|h[1-6]|li|ul|html|body)>|<br\s*/?>#i', $args['message'] ) ) {
			return $args;
		}
		if ( is_array( $headers ) ) {
			$headers[] = 'Content-Type: text/html; charset=UTF-8';
		} else {
			$headers = trim( $headers ) . ( trim( $headers ) ? "\r\n" : '' ) . 'Content-Type: text/html; charset=UTF-8';
		}
		$args['headers'] = $headers;
		return $args;
	}
	public function wpc_custom_login_redirect( $redirect_to, $requested_redirect_to = '', $user = null ) {
		$current_user = ( $user instanceof WP_User ) ? $user : wp_get_current_user();
		if ( in_array( 'wpcargo_client', (array) $current_user->roles, true ) ) {
			$account_page = get_page_by_path( 'my-account' );
			if ( $account_page ) {
				$redirect_to = get_permalink( $account_page );
			}
		}
		return $redirect_to;
	}
	function wpc_remove_admin_bar() { 
		if (!current_user_can('edit_posts')) { 
			show_admin_bar(false);
		}
	}
	function wpc_blockusers_init() {
		if ( ! current_user_can( 'edit_posts' ) && ( ! wp_doing_ajax() ) ) {
			wp_safe_redirect( site_url() ); 
			exit;
		}
	}
}
$wpcargo_metabox = new WPCargo_Metabox();