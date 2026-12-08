<?php if(!defined('ABSPATH')) { exit; } ?>
<div id="wpcargo-track-header" class="wpcargo-col-md-12 text-center detail-section">
	<?php do_action( 'wpcargo_before_track_header', $shipment ); ?>
    <div class="comp_logo">
        <?php $options = wpcargo_general_settings(); ?>
        <?php if ( ! empty( $options['settings_shipment_ship_logo'] ) ) : ?>
        <img src="<?php echo esc_url( $options['settings_shipment_ship_logo'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" style="margin: 0 auto;">
        <?php endif; ?>
    </div><!-- comp_logo -->
	<?php
		$barcode_settings = !empty($options['settings_barcode_checkbox']) ? $options['settings_barcode_checkbox'] : '';
		if(!empty($barcode_settings)) {
			?>
		    <div class="b_code">
		        <img src="<?php echo esc_attr( $url_barcode ); ?>" alt="<?php echo esc_attr( $tracknumber ); ?>" style="margin: 0 auto;" />
		    </div><!-- b_code -->
			<?php
		}
	?>
	<?php do_action( 'wpcargo_after_track_barcode', $shipment ); ?>
	<div class="shipment-number">
        <span class="wpcargo-title" style="display: block; font-size: 18px!important;"><?php echo esc_html( apply_filters('wpcargo_track_result_shipment_number', $tracknumber ) ); ?></span>
    </div><!-- Track_Num -->
	<?php do_action( 'wpcargo_after_track_header', $shipment ); ?>
</div>