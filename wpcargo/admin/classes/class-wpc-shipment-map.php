<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
class WPC_Shipment_History_Map{
	function __construct(){
		add_action( 'admin_enqueue_scripts', array( $this,'admin_scripts' ) );
		//** Settings
		add_action( 'admin_menu', array($this, 'admin_menu') );
		add_action( 'admin_init', array($this, 'plugin_init') );
		add_action( 'wpc_add_settings_nav', array( $this, 'settings_navigation' ) );
	}
	function admin_menu(){
		add_submenu_page(
			'wpcargo-settings',
			wpcargo_map_settings_label(),
			wpcargo_map_settings_label(),
			'manage_options',
			'admin.php?page=wpc-shmap-settings'
		);
		add_submenu_page(
			'wpc-shmap-settings',
			wpcargo_map_settings_label(),
			wpcargo_map_settings_label(),
			'manage_options',
			'wpc-shmap-settings',
			array( $this, 'map_settings_callback' )
		);
	}
	function plugin_init(){
		$group = 'wpc_shmap_option_group';
		register_setting( $group, 'shmap_api', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'shmap_active', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'shmap_type', array( 'sanitize_callback' => 'sanitize_key' ) );
		register_setting( $group, 'shmap_zoom', array( 'sanitize_callback' => 'absint' ) );
		register_setting( $group, 'shmap_result', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'shmap_label_color', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
		register_setting( $group, 'shmap_label_size', array( 'sanitize_callback' => 'absint' ) );
		register_setting( $group, 'shmap_marker', array( 'sanitize_callback' => 'esc_url_raw' ) );
		register_setting( $group, 'shmap_country_restrict', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( $group, 'shmap_longitude', array( 'sanitize_callback' => 'wpcargo_sanitize_number_setting' ) );
		register_setting( $group, 'shmap_latitude', array( 'sanitize_callback' => 'wpcargo_sanitize_number_setting' ) );
		register_setting( $group, 'shmap_origin_marker', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	}
	function settings_navigation(){
		$view = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		?>
		<a class="nav-tab <?php echo ( $view == 'wpc-shmap-settings') ? 'nav-tab-active' : '' ;  ?>" href="<?php echo esc_url(admin_url().'admin.php?page=wpc-shmap-settings'); ?>" ><?php echo esc_html(wpcargo_map_settings_label()); ?></a>
		<?php
	}
	function map_settings_callback(){
		$shmap_api 		= get_option('shmap_api');
		$shmap_active 	= get_option('shmap_active');
		$shmap_type 	= get_option('shmap_type');
		$shmap_zoom 	= get_option('shmap_zoom');
		$shmap_result 	= get_option('shmap_result');
		$shmap_label_color 	= get_option('shmap_label_color');
		$shmap_label_size 	= get_option('shmap_label_size');
		$shmap_marker 	= get_option('shmap_marker');
		$shmap_country_restrict 	= get_option('shmap_country_restrict');
		$shmap_longitude 	= !empty(get_option('shmap_longitude') ) ? get_option('shmap_longitude') : -87.65;
		$shmap_latitude 	= !empty(get_option('shmap_latitude') )  ? get_option('shmap_latitude') : 41.85;
		$shmap_origin_marker = !empty(get_option('shmap_origin_marker') )  ? get_option('shmap_origin_marker') : '';
		?>
		<div class="wrap">
        	<h1><?php echo esc_html(wpcargo_map_settings_label()); ?></h1>
            <?php require_once( WPCARGO_PLUGIN_PATH.'admin/templates/admin-navigation.tpl.php' ); ?>
			<div class="postbox">
				<div class="inside">
					<?php require_once( WPCARGO_PLUGIN_PATH.'admin/templates/history-map-settings.tpl.php' ); ?>
				</div>
			</div>
		</div>
        <?php
	}
	function admin_scripts(){
		$screen 		= function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$shmap_active 	= get_option('shmap_active');
		if( $screen && $screen->post_type == 'wpcargo_shipment' && $screen->base == 'post' && $shmap_active ){
			wp_enqueue_style( 'wpc-shmap-styles', WPCARGO_PLUGIN_URL.'admin/assets/css/shmap-style.css', array(), WPCARGO_VERSION );
		}
	}
}
new WPC_Shipment_History_Map;