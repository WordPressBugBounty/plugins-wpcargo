<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once( WPCARGO_PLUGIN_PATH.'admin/classes/class-wpc-export.php');
class WPC_Export_Admin extends WPC_Export{
	protected $post_type 		= 'wpcargo_shipment';
	protected $post_taxonomy 	= 'wpcargo_shipment_cat';
	function __construct(){
		add_action('admin_menu', array($this,'wpc_import_export_submenu_page') );
		add_action('admin_init', array($this,'stream_export') );
		add_action( 'wp_ajax_update_import_option_ajax_request',  array($this,'update_import_option_ajax_request') );
		add_action( 'wp_ajax_search_shipper',  array($this,'wpc_import_export_search_shipper') );
	}
	function wpc_import_export_submenu_page() {
		//** Import Submenu
		add_submenu_page(
			'edit.php?post_type=wpcargo_shipment',
			wpcargo_report_settings_label(),
			wpcargo_report_settings_label(),
			'manage_options',
			'wpc-report-export',
			array($this,'wpc_import_export_submenu_page_callback') );
		//** Exmport Submenu
		add_submenu_page(
			'wpc-ie-import',
			wpcargo_report_settings_label(),
			wpcargo_report_settings_label(),
			'manage_options',
			'wpc-ie-import',
			array($this,'wpc_import_export_submenu_page_callback') );
	}
	function wpc_import_export_submenu_page_callback() {
		global $wpdb;
		$table_name 		= $wpdb->prefix.'wpcargo_custom_fields';
		$field_selection 	= $this->form_fields();
		$page 				= isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		$tax_args       	= array(
			'orderby' => 'name',
			'order' => 'ASC',
			'taxonomy' => $this->post_taxonomy,
			'hide_empty' => 0
		);
		$cat_taxonomy = get_categories($tax_args);
		?>
		<div class="wrap"><div id="icon-tools" class="icon32"></div>
            <?php $this->wpc_ie_header_tab();  ?>
            <div style="clear: both;"></div>
            <div id="form-block">
            	<?php
					if( $page == 'wpc-report-export' ){
						$this->wpc_export_form( $field_selection, $cat_taxonomy, $page);
					}
				?>
            </div>
            <div id="ads">
		    	<a href="http://www.wpcargo.com/product/wpcargo-importexport-add-ons/" target="_blank" class="wpc-documentation">
				    <div class="wpc-img"> <img src="<?php echo esc_url(WPCARGO_PLUGIN_URL); ?>/admin/assets/images/documentation.png"> </div>
				    <div class="wpc-desc">
				      <h3><?php esc_html_e('Purchase', 'wpcargo'); ?> WPCargo Import Export Add-ons</h3>
				      <p><?php esc_html_e('If you want a more comprehensive and customizable report, purchase', 'wpcargo'); ?> WPCargo Import Export Add-ons.</p>
				    </div>
				</a>
		    </div>
		</div>
        <?php
	}
	function update_import_option_ajax_request() {
		check_ajax_referer( 'wpc_report_export', 'security' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( null, 403 );
		}
		$settings = array();
		if ( isset( $_POST['multiselect_settings'] ) && is_array( $_POST['multiselect_settings'] ) ) {
			foreach ( wp_unslash( $_POST['multiselect_settings'] ) as $key => $label ) {
				if ( is_scalar( $label ) ) {
					$settings[ sanitize_text_field( (string) $key ) ] = sanitize_text_field( (string) $label );
				}
			}
		}
		update_option( 'multiselect_settings', $settings, false );
		wp_send_json_success();
	}
	function wpc_export_form( $fields = array(), $taxonomy = array(), $page ='') {
		global $wpcargo;
		$options 					= get_option( 'multiselect_settings' );
		if( ! is_array( $options ) || array_key_exists( 0, $options ) ){
			$options = array();
		}
		$user_args 	= array(
					'meta_key' => 'first_name',
					'orderby'  => 'meta_value',
					'role__in' => array( 'wpcargo_client' ),
				);
		$users 		= get_users( $user_args );
		$registered_shipper = isset( $_POST['shipment_author'] ) ? absint( $_POST['shipment_author'] ) : '';
			include_once( wpcargo_include_template( 'report.tpl' ) );
		?>        
		<script type="text/javascript">
		jQuery(document).ready(function($) {
			$('#multi-select-export button.btn.btn-block').on('click', function(e){
				e.preventDefault();
				$("#multiselect_to, #multiselect").trigger('change');
			});
			$('#multiselect').multiselect({
				sort: false,
				autoSort: false,
				autoSortAvailable: false,
			});
			$("#multiselect_to, #multiselect").on('change',function() {
				setTimeout(function(){
					var selectoptions= {};
					$.each($("#multiselect option"), function( ) {
						var metaKey = $(this).attr("value");
						var metaValue = $(this).text();
						selectoptions[metaKey] = metaValue;
					});
					$.each($("#multiselect_to option"), function( ) {
						var metaKey = $(this).attr("value");
						var metaValue = $(this).text();
						selectoptions[metaKey] = metaValue;
					});

					jQuery.ajax({
						url : ajaxurl,
						type : 'post',
						data : {
							action : 'update_import_option_ajax_request',
							security : <?php echo wp_json_encode( wp_create_nonce( 'wpc_report_export' ) ); ?>,
							multiselect_settings: selectoptions
						},
						success : function( response ) {
							//alert(response)
						}
					});
				}, 1000);
			});
		});
		</script>
	    <?php
	}
	function wpc_import_export_search_shipper(){
		global $wpdb;
		// Shipper names are customer data: only users who can run reports may search them.
		check_ajax_referer( 'wpc_report_export', 'security' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json( array(), 403 );
		}
		$term 			= isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';
		if ( strlen( $term ) < 2 ) {
			wp_send_json( array() );
		}
		$metakey 		= apply_filters( 'wpc_report_search_shipper_name_metakey', 'wpcargo_shipper_name' );
		$results 		= $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT tbl2.meta_value AS meta_value FROM `$wpdb->posts` AS tbl1 INNER JOIN `$wpdb->postmeta` AS tbl2 ON tbl1.ID = tbl2.post_id WHERE tbl1.post_type = 'wpcargo_shipment' AND tbl2.meta_key = %s AND tbl2.meta_value LIKE %s LIMIT 50", $metakey, '%' . $wpdb->esc_like( $term ) . '%' ) );
		wp_send_json( $results );
	}
	function wpc_ie_header_tab(){
		$view = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
		?>
		<div class="wpc-ie-tab">
			<h2 class="nav-tab-wrapper">
            <a href="<?php echo esc_url(admin_url( 'edit.php?post_type=wpcargo_shipment&page=wpc-report-export' )); ?>" class="nav-tab<?php if($view == 'wpc-report-export') { ?> nav-tab-active<?php } ?>"><?php esc_html_e("Shipment Reports", 'wpcargo'); ?> </a>
			</h2>
		</div>
		<?php
		if( $view == 'wpc-report-export' ){
			$this->wpc_export_request( );
		}
	}
}
$wpc_export_admin = new WPC_Export_Admin();