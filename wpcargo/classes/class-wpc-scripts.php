<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
class WPCargo_Scripts {
	/**
	 * Shortcodes that need the WPCargo front-end assets.
	 */
	const SHORTCODES = array( 'wpcargo_trackform', 'wpcargo_trackresults', 'wpcargo_multi_track', 'wpcargo_multi_track_result', 'wpcargo_account', 'wpc-ca-account' );

	function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_scripts' ), 5 );
		add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts' ) );
		add_action( 'wp_print_styles', array( $this, 'dequeue_scripts' ), 100 );
		add_action( 'wp_head', array( $this, 'base_color_css' ) );
	}

	/**
	 * Register every front-end asset once. Nothing is loaded until it is enqueued.
	 */
	function register_scripts() {
		global $wpcargo;
		// Styles
		wp_register_style( 'wpcargo-custom-bootstrap-styles', WPCARGO_PLUGIN_URL . 'assets/css/main.min.css', array(), WPCARGO_VERSION );
		wp_register_style( 'wpcargo-fontawesome-styles', WPCARGO_PLUGIN_URL . 'assets/css/fontawesome.min.css', array(), WPCARGO_VERSION );
		wp_register_style( 'wpcargo-styles', WPCARGO_PLUGIN_URL . 'assets/css/wpcargo-style.css', array(), WPCARGO_VERSION );
		wp_register_style( 'wpcargo-datetimepicker', WPCARGO_PLUGIN_URL . 'admin/assets/css/jquery.datetimepicker.min.css', array(), WPCARGO_VERSION );
		wp_register_style( 'wpcargo-bootstrap-style', WPCARGO_PLUGIN_URL . 'assets/css/bootstrap.min.css', array(), WPCARGO_VERSION );

		// Scripts
		wp_register_script( 'wpcargo-datetimepicker', WPCARGO_PLUGIN_URL . 'admin/assets/js/jquery.datetimepicker.full.min.js', array( 'jquery' ), WPCARGO_VERSION, true );
		wp_register_script( 'wpcargo-js', WPCARGO_PLUGIN_URL . 'assets/js/wpcargo.js', array( 'jquery', 'wpcargo-datetimepicker' ), WPCARGO_VERSION, true );
		// bootstrap.min.js already contains every Bootstrap component (collapse, etc.),
		// so the separate assets/js/dist/* modules that used to be loaded on top of it are gone.
		wp_register_script( 'wpcargo-bootstrap-script', WPCARGO_PLUGIN_URL . 'assets/js/bootstrap.min.js', array(), WPCARGO_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		// Old per-module handles kept as aliases so add-ons that depend on them still load.
		foreach ( array( 'wpcargo-util-index', 'wpcargo-event-handler', 'wpcargo-selector-engine', 'wpcargo-dom-data', 'wpcargo-dom-manipulator', 'wpcargo-util-config', 'wpcargo-base-component', 'wpcargo-collapse' ) as $legacy_handle ) {
			wp_register_script( $legacy_handle, false, array( 'wpcargo-bootstrap-script' ), WPCARGO_VERSION, true );
		}

		$page_url = is_singular() ? get_permalink() : home_url( '/' );
		wp_localize_script( 'wpcargo-js', 'wpcargoAJAXHandler', array(
			'ajax_url'        => admin_url( 'admin-ajax.php' ),
			'pageURL'         => $page_url,
			'date_format'     => $wpcargo->date_format,
			'time_format'     => $wpcargo->time_format,
			'datetime_format' => $wpcargo->datetime_format,
			'nonce'           => wp_create_nonce( 'wpcargo_view_shipment' ),
			'errorMessage'    => __( 'Unable to load the shipment details. Please try again.', 'wpcargo' ),
			'loadingText'     => __( 'Loading...', 'wpcargo' ),
		) );
	}

	/**
	 * Does the current page contain a WPCargo (or WPCargo add-on) shortcode?
	 *
	 * The old check used shortcode_exists(), which is always true once the plugin is
	 * active, so ~600 KB of CSS/JS was loaded on every page of the site.
	 */
	public static function page_needs_assets() {
		static $needs = null;
		if ( null !== $needs ) {
			return $needs;
		}
		$needs = false;
		$post  = get_queried_object();
		if ( $post instanceof WP_Post && ! empty( $post->post_content ) ) {
			foreach ( self::SHORTCODES as $tag ) {
				if ( has_shortcode( $post->post_content, $tag ) ) {
					$needs = true;
					break;
				}
			}
			// Add-on shortcodes (wpcfe_*, wpc_*, wpc-*, wpcargo_*) relied on these assets too.
			if ( ! $needs && preg_match( '/\[(wpcargo|wpcfe|wpc)[\w-]*/', $post->post_content ) ) {
				$needs = true;
			}
		}
		$needs = (bool) apply_filters( 'wpcargo_load_frontend_assets', $needs, $post );
		return $needs;
	}

	/**
	 * Enqueue the shared front-end assets. Also called from the shortcode callbacks so
	 * pages built with page builders (content stored outside post_content) still work.
	 */
	public static function enqueue_assets( $with_bootstrap_js = false ) {
		wp_enqueue_style( 'wpcargo-bootstrap-style' );
		wp_enqueue_style( 'wpcargo-custom-bootstrap-styles' );
		wp_enqueue_style( 'wpcargo-styles' );
		wp_enqueue_style( 'wpcargo-datetimepicker' );
		if ( apply_filters( 'wpcargo_enqueue_fontawesome', false ) ) {
			// No WPCargo core template uses Font Awesome; re-enable with this filter if a custom template does.
			wp_enqueue_style( 'wpcargo-fontawesome-styles' );
		}
		wp_enqueue_script( 'wpcargo-js' );
		if ( $with_bootstrap_js ) {
			wp_enqueue_script( 'wpcargo-bootstrap-script' );
		}
	}

	function frontend_scripts() {
		if ( ! self::page_needs_assets() ) {
			return;
		}
		$post            = get_queried_object();
		$needs_bootstrap = $post instanceof WP_Post && ( has_shortcode( $post->post_content, 'wpcargo_multi_track' ) || has_shortcode( $post->post_content, 'wpcargo_multi_track_result' ) || false !== strpos( $post->post_content, '[wpcfe' ) );
		self::enqueue_assets( $needs_bootstrap );
	}

	function dequeue_scripts() {
		// Dequeue Import / Export Add on Style
		wp_dequeue_style( 'wpc_import_export_css' );
	}

	function base_color_css() {
		// Tiny, and add-on templates use var(--wpcargo) too, so it is printed on every page.
		?>
		<style id="wpcargo-base-color">:root{--wpcargo:<?php echo esc_html( wpcargo_base_color() ); ?>;}</style>
		<?php
	}
}
new WPCargo_Scripts();
