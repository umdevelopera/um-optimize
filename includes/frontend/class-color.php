<?php
/**
 * Class um_ext\um_optimize\frontend\Color
 *
 * Customize Ultimate Member colors.
 *
 * @package um_ext\um_optimize\frontend
 */

namespace um_ext\um_optimize\frontend;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\frontend\Color' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\frontend\Color
 *
 * Get an instance this way: UM()->Optimize()->frontend()->color()
 *
 * @package um_ext\um_optimize\frontend
 */
class Color {

	/**
	 * The plugin root object
	 *
	 * @return \UM_Optimize
	 */
	static function root() {
		return UM()->classes[ 'Optimize' ];
	}

	/**
	 * Class constructor.
	 */
	public function __construct() {

		// scripts & styles.
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 5 );
	}

	/**
	 * Enqueue styles.
	 */
	public function enqueue() {
		if ( ! UM()->options()->get( 'um_optimize_color' ) ) {
			return;
		}

		$enqueue = UM()->frontend()->enqueue();
		$suffix  = $enqueue::get_suffix();

		$path = self::root()->common()->color()->get_variables_file_path();
		$src  = self::root()->common()->color()->get_variables_file_url();

		wp_register_style(
			'um-optimize-color-variables',
			$src,
			array(),
			self::root()->common()->color()->version . '.' . filemtime( $path )
		);

		wp_register_style(
			'um-optimize-color',
			self::root()->common()->color()->get_plugin_url() . 'assets/css/um-optimize-color' . $suffix . '.css',
			array( 'um-optimize-color-variables' ),
			self::root()->common()->color()->version
		);

		wp_enqueue_style( 'um-optimize-color' );
	}
}
