<?php
/**
 * Class um_ext\um_optimize\common\AJAX
 *
 * AJAX handlers.
 *
 * @package um_ext\um_optimize\common
 */

namespace um_ext\um_optimize\common;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\common\AJAX' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\common\AJAX
 *
 * Get an instance this way: UM()->Optimize()->ajax()
 *
 * @package um_ext\um_optimize\common
 */
class AJAX {

	/**
	 * Class constructor.
	 */
	public function __construct() {
		$this->member_directory();
	}

	/**
	 * Optimize member directories.
	 *
	 * @return Member_Directory
	 */
	public function member_directory() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Member_Directory'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-member-directory.php';
			UM()->classes['um_ext\um_optimize\common\Member_Directory'] = new Member_Directory();
		}
		return UM()->classes['um_ext\um_optimize\common\Member_Directory'];
	}
}
