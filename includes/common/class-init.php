<?php
/**
 * Class um_ext\um_optimize\common\Init
 *
 * Common functionslity.
 *
 * @package um_ext\um_optimize\common
 */

namespace um_ext\um_optimize\common;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\common\Init' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\common\Init
 *
 * Get an instance this way: UM()->Optimize()->common()
 *
 * @package um_ext\um_optimize\common
 */
class Init {

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->color();
		$this->images();
		$this->query();
	}

	/**
	 * Customize colors.
	 *
	 * @return Color
	 */
	public function color() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Color'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-color.php';
			UM()->classes['um_ext\um_optimize\common\Color'] = new Color();
		}
		return UM()->classes['um_ext\um_optimize\common\Color'];
	}

	/**
	 * Optimize images.
	 *
	 * @return Images
	 */
	public function images() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Images'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-images.php';
			UM()->classes['um_ext\um_optimize\common\Images'] = new Images();
		}
		return UM()->classes['um_ext\um_optimize\common\Images'];
	}

	/**
	 * Optimize queries.
	 *
	 * @return Query
	 */
	public function query() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Query'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-query.php';
			UM()->classes['um_ext\um_optimize\common\Query'] = new Query();
		}
		return UM()->classes['um_ext\um_optimize\common\Query'];
	}
}
