<?php
/**
 * Render top tablenav on wp-admin > Ultimate Member > Appearance > Colors
 *
 * @see um_ext\um_optimize\admin\Settings_Color_Table::extra_tablenav()
 *
 * @package um_ext\um_optimize\admin\templates
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="alignleft">
	<button class="button" id="um_color_add"
		title="<?php esc_attr_e( 'Load color scheme from a file', 'um-optimize' ); ?>">
		<?php esc_html_e( 'Add color scheme', 'um-optimize' ); ?>
	</button>
</div>