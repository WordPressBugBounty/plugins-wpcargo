<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
class WPC_Admin {
	public static function add_user_role() {
		add_role( 'cargo_agent', 'WPCargo Agent', array( 'read' => true ) );
		add_role( 'wpcargo_employee', 'WPCargo Employee', array( 'read' => true ) );
		add_role( 'wpcargo_client', 'WPCargo Client', array( 'read' => true ) );
	}
	public static function remove_user_role() {
		remove_role( 'cargo_agent' );
		remove_role( 'wpcargo_employee' );
		remove_role( 'wpcargo_client' );
	}
	public static function add_wpc_custom_pages() {
		if ( ! function_exists( 'post_exists' ) ) {
			require_once ABSPATH . 'wp-admin/includes/post.php';
		}
		$pages = array(
			'Track'   => array( 'slug' => 'track-form', 'content' => '[wpcargo_trackform]' ),
			'Account' => array( 'slug' => 'my-account', 'content' => '[wpcargo_account]' ),
		);
		foreach ( $pages as $title => $page ) {
			if ( post_exists( $title, '', '', 'page' ) ) {
				continue;
			}
			wp_insert_post(
				array(
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
					'post_author'    => get_current_user_id() ? get_current_user_id() : 1,
					'post_name'      => $page['slug'],
					'post_status'    => 'publish',
					'post_title'     => $title,
					'post_type'      => 'page',
					'post_content'   => $page['content'],
				),
				false
			);
		}
	}
	public static function wpcargo_load_textdomain() {
		load_plugin_textdomain( 'wpcargo', false, dirname( plugin_basename( WPCARGO_FILE_DIR ) ) . '/languages' );
	}
}
