<?php if(!defined('ABSPATH')) { exit; } ?>
<div class="wpc-mp-wrap">
	<?php $packages = wpcargo_get_package_data( $shipment->ID ); ?>
	<table id="wpcargo-package-table" class="wpc-multiple-package wpc-repeater">
		<thead>
			<tr>
				<?php foreach ( wpcargo_package_fields() as $key => $value): ?>
					<?php 
					if( in_array( $key, wpcargo_package_dim_meta() ) && !wpcargo_package_settings()->dim_unit_enable ){
						continue;
					}
					?>
					<th><?php echo esc_html($value['label']); ?></th>
				<?php endforeach; ?>
				<th>&nbsp;</th>
			</tr>
		</thead>
		<tbody data-repeater-list="<?php echo esc_attr(WPCARGO_PACKAGE_POSTMETA); ?>">
			<?php if( !empty( $packages ) && is_array($packages) ): ?>
				<?php foreach ( $packages as $data_key => $data_value): ?>
				<tr data-repeater-item class="wpc-mp-tr">
					<?php foreach ( wpcargo_package_fields() as $field_key => $field_value): ?>
						<?php
						if( in_array( $field_key, wpcargo_package_dim_meta() ) && !wpcargo_package_settings()->dim_unit_enable ){
							continue;
						}
						?>
						<td>
							<?php
							$package_data = ( is_array( $data_value ) && array_key_exists( $field_key, $data_value ) ) ? $data_value[$field_key] : '' ;
							$package_data = is_array( $package_data ) ? implode(',', $package_data ) : $package_data;
							echo wp_kses(wpcargo_field_generator( $field_value, $field_key, $package_data ), array(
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
							?>
						</td>
					<?php endforeach; ?>
					<td><input data-repeater-delete type="button" class="wpc-delete" value="<?php esc_html_e('Delete','wpcargo'); ?>"/></td>
				</tr>
				<?php endforeach; ?>
			<?php else: ?>
				<tr data-repeater-item class="wpc-mp-tr">
					<?php foreach ( wpcargo_package_fields() as $field_key => $field_value): ?>
						<?php 
						if( in_array( $field_key, wpcargo_package_dim_meta() ) && !wpcargo_package_settings()->dim_unit_enable ){
							continue;
						}
						?>
					<td>
						<?php echo wp_kses(wpcargo_field_generator( $field_value, $field_key ), array(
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
					<td><input data-repeater-delete type="button" class="wpc-delete" value="<?php esc_html_e('Delete','wpcargo'); ?>"/></td>
				</tr>
			<?php endif; ?>
		</tbody>
		<tfoot>
			<?php do_action('wpcargo_after_package_table_row', $shipment); ?>
			<tr class="wpc-computation">
				<td colspan="6"><input data-repeater-create type="button" class="wpc-add" value="<?php esc_html_e('Add Package','wpcargo'); ?>"/></td>
			</tr>
		</tfoot>
	</table>
	<?php do_action('wpcargo_after_package_totals', $shipment ); ?>
</div>
<script>
jQuery(document).ready(function ($) {
	'use strict';
	$('#wpcargo-package-table').repeater({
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