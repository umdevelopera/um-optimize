<?php
/**
 * Class um_ext\um_optimize\frontend\Init
 *
 * Front-end features.
 *
 * @package um_ext\um_optimize\frontend
 */

namespace um_ext\um_optimize\frontend;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\frontend\Init' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\frontend\Init
 *
 * Get an instance this way: UM()->Optimize()->frontend()
 *
 * @package um_ext\um_optimize\frontend
 */
class Init {

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->assets();
		$this->color();
		$this->profile();
	}

	/**
	 * Optimize assets.
	 *
	 * @return Assets
	 */
	public function assets() {
		if ( empty( UM()->classes['um_ext\um_optimize\frontend\Assets'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/frontend/class-assets.php';
			UM()->classes['um_ext\um_optimize\frontend\Assets'] = new Assets();
		}
		return UM()->classes['um_ext\um_optimize\frontend\Assets'];
	}

	/**
	 * Customize colors.
	 *
	 * @return Color
	 */
	public function color() {
		if ( empty( UM()->classes['um_ext\um_optimize\frontend\Color'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/frontend/class-color.php';
			UM()->classes['um_ext\um_optimize\frontend\Color'] = new Color();
		}
		return UM()->classes['um_ext\um_optimize\frontend\Color'];
	}

	/**
	 * Speed up profiles.
	 *
	 * @return Profile
	 */
	public function profile() {
		if ( empty( UM()->classes['um_ext\um_optimize\frontend\Profile'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/frontend/class-profile.php';
			UM()->classes['um_ext\um_optimize\frontend\Profile'] = new Profile();
		}
		return UM()->classes['um_ext\um_optimize\frontend\Profile'];
	}
}
