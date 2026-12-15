<?php
/**
 * Class um_ext\um_optimize\admin\Init
 *
 * Admin features.
 *
 * @package um_ext\um_optimize\admin
 */

namespace um_ext\um_optimize\admin;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\admin\Init' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\admin\Init
 *
 * Get an instance this way: UM()->Optimize()->admin()
 *
 * @package um_ext\um_optimize\admin
 */
class Init {

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->settings_color();
		$this->settings_optimize();
	}

	/**
	 * Extends settings.
	 * Adds the "Color" tab.
	 *
	 * @return Settings_Color
	 */
	public function settings_color() {
		if ( empty( UM()->classes['um_ext\um_optimize\admin\Settings_Color'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/admin/class-settings-color.php';
			UM()->classes['um_ext\um_optimize\admin\Settings_Color'] = new Settings_Color();
		}
		return UM()->classes['um_ext\um_optimize\admin\Settings_Color'];
	}

	/**
	 * Extends settings.
	 * Adds the "Optimize" tab.
	 *
	 * @return Settings_Optimize
	 */
	public function settings_optimize() {
		if ( empty( UM()->classes['um_ext\um_optimize\admin\Settings_Optimizee'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/admin/class-settings-optimize.php';
			UM()->classes['um_ext\um_optimize\admin\Settings_Optimizee'] = new Settings_Optimize();
		}
		return UM()->classes['um_ext\um_optimize\admin\Settings_Optimizee'];
	}
}
