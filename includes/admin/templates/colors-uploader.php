<?php
/**
 * Render a color scheme uploader on wp-admin > Ultimate Member > Appearance > Colors
 *
 * @see um_ext\um_optimize\admin\Settings_Color_Table::extra_tablenav()
 *
 * @package um_ext\um_optimize\admin\templates
 *
 * @var string $reset_link
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="upload-um-color-scheme-wrap">
	<div class="upload-um-color-scheme">
		<p class="install-help">
			<?php esc_html_e( 'If you have a color scheme in a .json format, you may add it by uploading it here.', 'um-optimize' ); ?>
		</p>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url() ); ?>"
				name="um_color_import" class="wp-upload-form">
			<label class="screen-reader-text" for="colorsjson"><?php esc_html_e( 'Color scheme json file', 'um-optimize' ); ?></label>
			<input id="colorsjson" name="colorsjson" type="file" accept="application/json"
					title="<?php esc_attr_e( 'Load color scheme from a file', 'um-optimize' ); ?>">
			<button type="submit" id="um_color_import" class="button" disabled="">
				<?php esc_html_e( 'Import now', 'um-optimize' ); ?>
			</button>
			<input type="hidden" name="action" value="um_color_import">
			<?php wp_nonce_field( 'um_color_import' ); ?>
		</form>
	</div>
</div>