<?php
/**
 * Render bottom tablenav on wp-admin > Ultimate Member > Appearance > Colors
 *
 * @see um_ext\um_optimize\admin\Settings_Color_Table::extra_tablenav()
 *
 * @package um_ext\um_optimize\admin\templates
 *
 * @var bool   $um_optimize_color
 * @var string $reset_link
 */

defined( 'ABSPATH' ) || exit;

if ( ! UM()->options()->get( 'um_optimize_color' ) ) :

	$enable_link = add_query_arg(
		array(
			'action'   => 'um_color_enable',
			'_wpnonce' => wp_create_nonce( 'um_color_enable' ),
		),
		admin_url()
	);
	?>
	<div class="alignleft">
		<a class="button" id="um_color_enable"
			href="<?php echo esc_attr( $enable_link ); ?>"
			title="<?php esc_attr_e( 'Enable Ultimate Member colors customization', 'um-optimize' ); ?>">
			<?php esc_html_e( 'Enable custom colors', 'um-optimize' ); ?>
		</a>
	</div>
	<?php

else :

	$disable_link = add_query_arg(
		array(
			'action'   => 'um_color_disable',
			'_wpnonce' => wp_create_nonce( 'um_color_disable' ),
		),
		admin_url()
	);

	$reset_link = add_query_arg(
		array(
			'action'   => 'um_color_reset',
			'_wpnonce' => wp_create_nonce( 'um_color_reset' ),
		),
		admin_url()
	);

	$reset_confirm_text = __( 'Confirm the color reset.', 'um-optimize' )
		. "\n" . __( 'The current color settings will be replaced.', 'um-optimize' );
	?>
	<div class="alignleft">
		<a class="button" id="um_color_disable"
				href="<?php echo esc_attr( $disable_link ); ?>"
				title="<?php esc_attr_e( 'Disable Ultimate Member colors customization', 'um-optimize' ); ?>">
			<?php esc_html_e( 'Disable custom colors', 'um-optimize' ); ?>
		</a>

		<a class="button" id="um_color_reset"
				href="<?php echo esc_attr( $reset_link ); ?>"
				title="<?php esc_attr_e( 'Restore default color settings', 'um-optimize' ); ?>"
				data-confirm="<?php echo esc_attr( $reset_confirm_text ); ?>">
			<?php esc_html_e( 'Reset to default colors', 'um-optimize' ); ?>
		</a>

		<form action="<?php echo esc_url( admin_url() ); ?>" name="um_color_create"
				title="<?php esc_attr_e( 'Create a new color scheme based on the current settings', 'um-optimize' ); ?>">
			<button type="submit" class="button" name="action" value="um_color_create"><?php esc_html_e( 'Save current colors', 'um-optimize' ); ?></button>
			<input type="text" name="scheme_name" value="" required placeholder="<?php esc_attr_e( 'Color scheme name', 'um-optimize' ); ?>">
			<?php wp_nonce_field( 'um_color_create' ); ?>
		</form>
	</div>
	<?php

endif;
