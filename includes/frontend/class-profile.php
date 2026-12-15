<?php
/**
 * Class um_ext\um_optimize\frontend\Profile
 *
 * Features to speed up profiles.
 *
 * @package um_ext\um_optimize\frontend
 */

namespace um_ext\um_optimize\frontend;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\frontend\Profile' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\frontend\Profile
 *
 * Get an instance this way: UM()->Optimize()->frontend()->profile()
 *
 * @package um_ext\um_optimize\frontend
 */
class Profile {


	/**
	 * Class constructor.
	 */
	public function __construct() {

		// Profile Menu caching.
		if ( UM()->options()->get( 'um_optimize_profile_tabs' ) ) {
			add_filter( 'um_profile_tabs', array( $this, 'um_profile_tabs' ), 10001, 1 );
			add_filter( 'um_user_profile_tabs', array( $this, 'um_profile_tabs_active' ), 10000001, 1 );
		}
	}

	/**
	 * Cache profile tabs.
	 *
	 * Hooked: um_profile_tabs - 10001
	 *
	 * @param array $tabs Profile tabs.
	 * @return array
	 */
	public function um_profile_tabs( $tabs ) {
		wp_cache_add( 'profile_tabs', $tabs, 'ultimate-member' );
		remove_all_filters( 'um_profile_tabs' );
		add_filter( 'um_profile_tabs', array( $this, 'um_profile_tabs_cache' ), 10, 1 );
		return $tabs;
	}

	/**
	 * Apply cacheded profile tabs.
	 *
	 * Hooked: um_profile_tabs - 10
	 *
	 * @param array $tabs Profile tabs.
	 * @return array
	 */
	public function um_profile_tabs_cache( $tabs ) {
		$cache = wp_cache_get( 'profile_tabs', 'ultimate-member' );
		if ( $cache && is_array( $cache ) ) {
			$tabs = array_merge( $tabs, $cache );
		}
		return $tabs;
	}

	/**
	 * Cache active profile tabs.
	 *
	 * Hooked: um_user_profile_tabs - 10000001
	 *
	 * @param array $tabs Profile tabs.
	 * @return array
	 */
	public function um_profile_tabs_active( $tabs ) {
		wp_cache_add( 'profile_tabs_active', $tabs, 'ultimate-member' );
		remove_all_filters( 'um_user_profile_tabs' );
		add_filter( 'um_user_profile_tabs', array( $this, 'um_profile_tabs_active_cache' ), 10, 1 );
		return $tabs;
	}

	/**
	 * Apply cacheded active profile tabs.
	 *
	 * Hooked: um_user_profile_tabs - 10
	 *
	 * @param array $tabs Profile tabs.
	 * @return array
	 */
	public function um_profile_tabs_active_cache( $tabs ) {
		$cache = wp_cache_get( 'profile_tabs_active', 'ultimate-member' );
		if ( $cache && is_array( $cache ) ) {
			$tabs = $cache;
		}
		return $tabs;
	}
}
