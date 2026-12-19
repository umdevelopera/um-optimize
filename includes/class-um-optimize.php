<?php
/**
 * Class UM_Optimize
 *
 * The main class of the "Ultimate Member - Optimize and Color" plugin.
 *
 * @package um_ext\um_optimize
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class UM_Optimize
 *
 * Get an instance this way: UM()->Optimize()
 *
 * @package um_ext\um_optimize
 */
class UM_Optimize {

	/**
	 * An instance of the class.
	 *
	 * @var UM_Optimize
	 */
	private static $instance;

	/**
	 * Creates an instance of the class.
	 *
	 * @return UM_Optimize
	 */
	static public function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Class constructor.
	 */
	public function __construct() {

		$this->common();
		$this->integrations();

		if ( wp_doing_ajax() ) {
			$this->ajax();
		} elseif ( is_admin() ) {
			$this->admin();
		} elseif ( ! is_login() ) {
			$this->frontend();
		}

		// Scheduled_events.
		add_action( 'um_twicedaily_scheduled_events', array( $this, 'clear_files' ), 20 );
	}

	/**
	 * Admin features.
	 *
	 * @return um_ext\um_optimize\admin\Init
	 */
	public function admin() {
		if ( empty( UM()->classes['um_ext\um_optimize\admin\Init'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/admin/class-init.php';
			UM()->classes['um_ext\um_optimize\admin\Init'] = new um_ext\um_optimize\admin\Init();
		}
		return UM()->classes['um_ext\um_optimize\admin\Init'];
	}

	/**
	 * AJAX handlers.
	 *
	 * @return um_ext\um_optimize\common\AJAX
	 */
	public function ajax() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\AJAX'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-ajax.php';
			UM()->classes['um_ext\um_optimize\common\AJAX'] = new um_ext\um_optimize\common\AJAX();
		}
		return UM()->classes['um_ext\um_optimize\common\AJAX'];
	}

	/**
	 * Common functionslity.
	 *
	 * @return um_ext\um_optimize\common\Init
	 */
	public function common() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Init'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-init.php';
			UM()->classes['um_ext\um_optimize\common\Init'] = new um_ext\um_optimize\common\Init();
		}
		return UM()->classes['um_ext\um_optimize\common\Init'];
	}

	/**
	 * Front-end features.
	 *
	 * @return um_ext\um_optimize\frontend\Init
	 */
	public function frontend() {
		if ( empty( UM()->classes['um_ext\um_optimize\frontend\Init'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/frontend/class-init.php';
			UM()->classes['um_ext\um_optimize\frontend\Init'] = new um_ext\um_optimize\frontend\Init();
		}
		return UM()->classes['um_ext\um_optimize\frontend\Init'];
	}

	/**
	 * Optimize images.
	 *
	 * @return um_ext\um_optimize\common\Images
	 */
	public function images() {
		return $this->common()->images();
	}

	/**
	 * Integration with other extensions.
	 *
	 * @return um_ext\um_optimize\integrations\Init
	 */
	public function integrations() {
		if ( empty( UM()->classes['um_ext\um_optimize\integrations\Init'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/integrations/class-init.php';
			UM()->classes['um_ext\um_optimize\integrations\Init'] = new um_ext\um_optimize\integrations\Init();
		}
		return UM()->classes['um_ext\um_optimize\integrations\Init'];
	}

	/**
	 * Optimize queries.
	 *
	 * @return um_ext\um_optimize\common\Query
	 */
	public function query() {
		return $this->common()->query();
	}

	/**
	 * Actions on installation.
	 *
	 * @return um_ext\um_optimize\common\Setup
	 */
	public function setup() {
		if ( empty( UM()->classes['um_ext\um_optimize\common\Setup'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/common/class-setup.php';
			UM()->classes['um_ext\um_optimize\common\Setup'] = new um_ext\um_optimize\common\Setup();
		}
		return UM()->classes['um_ext\um_optimize\common\Setup'];
	}

	/**
	 * Remove outdated combined files.
	 *
	 * @return int Number of removed files.
	 */
	public function clear_files() {
		$i   = 0;
		$dir = wp_normalize_path( UM()->uploader()->get_upload_base_dir() . 'um_optimize/' );

		if ( is_dir( $dir ) ) {
			$files = scandir( $dir );
			foreach( $files as $file ) {
				if ( is_file( "$dir/$file" ) && FALSE !== filemtime( "$dir/$file" ) && ( time() - filemtime( "$dir/$file" ) > DAY_IN_SECONDS ) ) {
					unlink( "$dir/$file" );
					$i++;
				}
			}
		}
		return $i;
	}
}
