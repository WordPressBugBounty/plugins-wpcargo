<?php if(!defined('ABSPATH')) { exit; } ?>
<div  class="wpc-sh-wrap">
	<table id="shipment-history" class="wpc-shipment-history" style="width:100%">
		<thead>
			<tr>
				<?php foreach( wpcargo_history_fields() as $history_name => $history_fields ): ?>
					<th class="tbl-sh-<?php echo esc_attr($history_name); ?>"><?php echo esc_html($history_fields['label']); ?></th>
				<?php endforeach; ?>
				<?php do_action('wpcargo_shipment_history_header'); ?>
				<th class="tbl-sh-action">&nbsp;</th>
			</tr>
		</thead>
		<tbody data-repeater-list="wpcargo_shipments_update">
			<?php $shipment_history = wpcargo_history_order($shipments); 
			?>
			<?php if( !empty( $shipment_history ) ):
				foreach ( $shipment_history as $shipment ) :
					?>
					<tr data-repeater-item class="history-data">
						<?php foreach( wpcargo_history_fields() as $history_name => $history_value ): ?>
							<?php 
								$value = ( isset( $shipment[$history_name] ) && is_scalar( $shipment[$history_name] ) ) ? (string) $shipment[$history_name] : '';
								$picker_class = '';
								if( $history_name == 'date' ){
									$picker_class = 'wpcargo-datepicker';
								}elseif( $history_name == 'time' ){
									$picker_class = 'wpcargo-timepicker';
								}
							?>
							<td class="tbl-sh-<?php echo esc_attr($history_name); ?>">
								<?php echo wp_kses(wpcargo_field_generator( $history_value, $history_name, $value, $picker_class.' status_'.$history_name ), array(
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
								)); ?>
							</td>
						<?php endforeach; ?>
						<?php do_action('wpcargo_shipment_history_data_editable', $shipment ); ?>
						<td class="tbl-sh-action">
							<input data-repeater-delete type="button" class="wpc-delete" value="<?php esc_attr_e('Delete', 'wpcargo')?>"/>
						</td>
					</tr>
					<?php
				endforeach;
			endif; ?>
		</tbody>
	</table>
</div>
<?php do_action('before_wpcargo_shipment_history', $post->ID); ?>
<script>
jQuery(document).ready(function ($) {
	'use strict';
	$('#shipment-history').repeater({
		defaultValues: <?php echo wp_json_encode( array(
			'date'         => wp_specialchars_decode( $wpcargo->user_date( get_current_user_id() ), ENT_QUOTES ),
			'time'         => wp_specialchars_decode( $wpcargo->user_time( get_current_user_id() ), ENT_QUOTES ),
			'location'     => '',
			'remarks'      => '',
			'updated-name' => trim( $current_user->user_firstname . ' ' . $current_user->user_lastname ),
			'updated-by'   => (int) $current_user->ID,
		), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>,
		show: function () {
			$(this).slideDown();
		},
		hide: function (deleteElement) {
			if( confirm( <?php echo wp_json_encode( __( 'Are you sure you want to delete this element?', 'wpcargo' ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?> ) ) {
				$(this).slideUp(deleteElement);
			}
		}
	});
});
</script>