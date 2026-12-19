<?php
/**
 * Class um_ext\um_optimize\common\Setup
 *
 * Actions on installation.
 *
 * @package um_ext\um_optimize\common
 */

namespace um_ext\um_optimize\common;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\common\Setup' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\common\Setup
 *
 * Get an instance this way: UM()->Optimize()->setup()
 *
 * @package um_ext\um_optimize\common
 */
class Setup {

	/**
	 * Default settings.
	 *
	 * @var array
	 */
	protected $settings_defaults = array(
		'um_optimize_css_dequeue'      => 1,
		'um_optimize_js_dequeue'       => 1,
		'um_optimize_css_combine'      => 0,
		'um_optimize_js_combine'       => 0,
		'um_optimize_profile_photo'    => 1,
		'um_optimize_cover_photo'      => 1,
		'um_optimize_cover_photo_size' => '',
		'um_optimize_members'          => 0,
		'um_optimize_activity'         => 0,
		'um_optimize_groups'           => 0,
		'um_optimize_notes'            => 0,
		'um_optimize_photos'           => 0,
		'um_optimize_reviews'          => 0,
		'um_optimize_profile_tabs'     => 0,
		'um_optimize_color'            => 0,
	);

	/**
	 * Set default colors.
	 */
	public function set_default_colors() {
		if ( ! class_exists( 'Color' ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-color.php';
		}
		$Color = new Color();
		$Color->set_default_colors( true );
	}

	/**
	 * Set default settings.
	 */
	public function set_default_settings() {
		$options = get_option( 'um_options', array() );
		foreach ( $this->settings_defaults as $key => $value ) {
			if ( ! isset( $options[ $key ] ) ) {
				$options[ $key ] = $value;
			}
		}
		update_option( 'um_options', $options );
	}

	/**
	 * Run on activation.
	 */
	public function run() {
		$this->set_default_settings();
		if ( ! get_option( 'um_optimize_color' ) ) {
			$this->set_default_colors();
		}
	}
}
