<?php
/**
 * Lightweight PSR-4 autoloader for the bundled barcode/QR libraries.
 *
 * Replaces the Composer-generated autoloader (and its platform_check.php,
 * which used trigger_error( E_USER_ERROR ) – deprecated since PHP 8.4).
 *
 * Bundled versions:
 *  - picqer/php-barcode-generator        v3.3.1
 *  - chillerlan/php-qrcode               5.0.5
 *  - chillerlan/php-settings-container   3.3.0
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'wpcargo_vendor_autoload' ) ) {
	function wpcargo_vendor_autoload( $class ) {
		static $map = null;
		if ( null === $map ) {
			$base = __DIR__ . '/';
			$map  = array(
				'Picqer\\Barcode\\'    => $base . 'picqer/php-barcode-generator/src/',
				'chillerlan\\QRCode\\' => $base . 'chillerlan/php-qrcode/src/',
				'chillerlan\\Settings\\' => $base . 'chillerlan/php-settings-container/src/',
			);
		}
		foreach ( $map as $prefix => $dir ) {
			if ( 0 === strncmp( $class, $prefix, strlen( $prefix ) ) ) {
				$file = $dir . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
				if ( is_file( $file ) ) {
					require $file;
				}
				return;
			}
		}
	}
	spl_autoload_register( 'wpcargo_vendor_autoload' );
}
