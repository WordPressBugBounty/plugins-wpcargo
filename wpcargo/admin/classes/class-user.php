<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
class WPCargo_User{
	function __construct(){
		add_action( 'show_user_profile', array( $this, 'extra_profile_fields' ) );
		add_action( 'edit_user_profile', array( $this, 'extra_profile_fields' ) );
		add_action( 'personal_options_update', array( $this, 'save_extra_profile_fields' ) );
		add_action( 'edit_user_profile_update', array( $this, 'save_extra_profile_fields' ) );
	}
	function extra_profile_fields( $user ) {
		$current_offset = get_option('gmt_offset');
		$tzstring 		= get_option('timezone_string');
		$check_zone_info = true;
		// Remove old Etc mappings. Fallback to gmt_offset.
		if ( false !== strpos( (string) $tzstring,'Etc/GMT') )
			$tzstring = '';
		if ( empty($tzstring) ) { // Create a UTC+- zone if no timezone string exists
			$check_zone_info = false;
			if ( 0 == $current_offset )
				$tzstring = 'UTC+0';
			elseif ($current_offset < 0)
				$tzstring = 'UTC' . $current_offset;
			else
				$tzstring = 'UTC+' . $current_offset;
		}
		$user_timezone = get_user_meta( $user->ID, 'wpc_user_timezone', true );
		$tzstring = $user_timezone ? $user_timezone : $tzstring ;
		require_once( WPCARGO_PLUGIN_PATH.'admin/templates/user-profile.tpl.php');
	}	

	function save_extra_profile_fields( $user_id ) {
		// Core already verified the profile form nonce before these hooks run.
		if ( !current_user_can( 'edit_user', $user_id ) ){
			return false;
		}
		$text_fields = array( 'wpc_user_timezone', 'business_reg', 'gst_account', 'min_notification', 'wpcargo_phone' );
		foreach ( $text_fields as $field ) {
			if ( isset( $_POST[ $field ] ) && is_scalar( $_POST[ $field ] ) ) {
				update_user_meta( $user_id, $field, wp_slash( sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) ) );
			}
		}
		if( isset( $_POST['company_logo'] ) && is_scalar( $_POST['company_logo'] ) ){
			update_user_meta( $user_id, 'company_logo', wp_slash( esc_url_raw( wp_unslash( $_POST['company_logo'] ) ) ) );
		}
	}
}
new WPCargo_User;