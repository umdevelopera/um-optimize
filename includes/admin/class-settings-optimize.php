<?php
/**
 * Class um_ext\um_optimize\admin\Settings_Optimize
 *
 * Extends settings. Adds the "Optimize" tab to wp-admin > Ultimate Member > Settings > General.
 *
 * @package um_ext\um_optimize\admin
 */

namespace um_ext\um_optimize\admin;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\admin\Settings_Optimize' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\admin\Settings_Optimize
 *
 * Get an instance this way: UM()->Optimize()->admin()->settings_optimize()
 *
 * @package um_ext\um_optimize\admin
 */
class Settings_Optimize {

	/**
	 * Class constructor.
	 */
	public function __construct() {
		add_filter( 'um_settings_structure', array( $this, 'extend_settings' ) );
	}

	/**
	 * Add fields to the page
	 *
	 * @param  array $settings Ultimate Member settings.
	 * @return array
	 */
	public function extend_settings( $settings ) {

		$sections = array(
			$this->settings_section_assets(),
			$this->settings_section_images(),
			$this->settings_section_queries(),
		);

		$settings['']['sections']['optimize'] = array(
			'title'         => __( 'Optimize', 'um-optimize' ),
			'form_sections' => $sections,
		);

		return $settings;
	}

	/**
	 * Section "CSS and JS".
	 *
	 * @return array
	 */
	public function settings_section_assets() {

		$fields = array(
			array(
				'id'             => 'um_optimize_css_dequeue',
				'type'           => 'checkbox',
				'label'          => __( 'Dequeue unused styles', 'um-optimize' ),
				'checkbox_label' => __( 'Dequeue CSS files on pages that do not have Ultimate Member components.', 'um-optimize' ),
			),
			array(
				'id'             => 'um_optimize_js_dequeue',
				'type'           => 'checkbox',
				'label'          => __( 'Dequeue unused scripts', 'um-optimize' ),
				'checkbox_label' => __( 'Dequeue JS files on pages that do not have Ultimate Member components.', 'um-optimize' ),
			),
			array(
				'id'             => 'um_optimize_css_combine',
				'type'           => 'checkbox',
				'label'          => __( 'Combine styles', 'um-optimize' ),
				'checkbox_label' => __( 'Combine CSS files queued by the Ultimate Member plugin and its extensions.', 'um-optimize' ),
			),
			array(
				'id'             => 'um_optimize_js_combine',
				'type'           => 'checkbox',
				'label'          => __( 'Combine scripts', 'um-optimize' ),
				'checkbox_label' => __( 'Combine JS files queued by the Ultimate Member plugin and its extensions.', 'um-optimize' ),
			),
		);

		return array(
			'title'       => __( 'CSS and JS', 'um-optimize' ),
			'description' => __( 'Page loading times can be improved by disabling Ultimate Member scripts and styles on pages where they are not in use.', 'um-optimize' )
			. '<br>'
			. __( 'For pages where Ultimate Member scripts and styles are required, loading can be accelerated by combining the various separate script and style files.', 'um-optimize' ),
			'fields'      => $fields,
		);
	}

	/**
	 * Section "Images".
	 *
	 * @return array
	 */
	public function settings_section_images() {
		$sizes     = UM()->files()->get_profile_photo_size( 'cover_thumb_sizes' );
		$sizes[''] = __( 'Default', 'um-optimize' );

		$fields = array(
			array(
				'id'             => 'um_optimize_cover_photo_size',
				'type'           => 'select',
				'size'           => 'small',
				'label'          => __( 'Cover Photo size in directory', 'um-optimize' ),
				'default'        => UM()->options()->get( 'profile_coversize' ),
				'options'        => $sizes,
				'checkbox_label' => __( 'Select the size of the Cover Photo thumbnail for the member directory.', 'um-optimize' ),
			),
		);

		if ( defined( 'UM_VERSION' ) && 1 === version_compare( '2.15.0', UM_VERSION ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_cover_photo',
				'type'           => 'checkbox',
				'label'          => __( 'Cover Photo caching', 'um-optimize' ),
				'checkbox_label' => __( 'Allow using Cover Photo images from the browser cache.', 'um-optimize' ),
			);
			$fields[] = array(
				'id'             => 'um_optimize_profile_photo',
				'type'           => 'checkbox',
				'label'          => __( 'Profile Photo caching', 'um-optimize' ),
				'checkbox_label' => __( 'Allow using Profile Photo images from the browser cache.', 'um-optimize' ),
			);
		}

		// if the "Profile menu" setting is checked.
		if ( UM()->options()->get( 'profile_menu' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_profile_tabs',
				'type'           => 'checkbox',
				'label'          => __( 'Profile Menu caching', 'um-optimize' ),
				'checkbox_label' => __( 'Enable profile menu data caching.', 'um-optimize' ),
				'description'    => __( 'This helps avoid repeated database queries that occur when building the profile menu.', 'um-optimize' ),
			);
		}

		return array(
			'title'       => __( 'Images and caching', 'um-optimize' ),
			'description' => __( 'By default, the member directory uses the largest profile cover thumbnail. By choosing a smaller thumbnail, you can reduce data traffic and speed up the display of profile cards in the directory.', 'um-optimize' )
			. '<br>'
			. __( 'The profile photo and profile cover images are loaded from the server every time the page is refreshed. By allowing the use of images stored in the browser cache, you will reduce data traffic and speed up page rendering.', 'um-optimize' ),
			'fields'      => $fields,
		);
	}

	/**
	 * Section "SQL queries".
	 *
	 * @return array
	 */
	public function settings_section_queries() {

		$fields = array();

		if ( UM()->options()->get( 'members_page' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_members',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up member directories', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves users for the member directory.', 'um-optimize' ),
			);
		}
		if ( defined( 'um_activity_version' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_activity',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up Activity', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves posts for the Social Activity extension.', 'um-optimize' ),
			);
		}
		if ( defined( 'um_groups_version' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_groups',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up Groups', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves posts for the Groups extension.', 'um-optimize' ),
			);
		}
		if ( defined( 'um_user_notes_version' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_notes',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up Notes', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves notes for the User Notes extension.', 'um-optimize' ),
			);
		}
		if ( defined( 'um_user_photos_version' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_photos',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up Photos', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves albums for the User Photos extension.', 'um-optimize' ),
			);
		}
		if ( defined( 'um_reviews_version' ) ) {
			$fields[] = array(
				'id'             => 'um_optimize_reviews',
				'type'           => 'checkbox',
				'label'          => __( 'Speed up Reviews', 'um-optimize' ),
				'checkbox_label' => __( 'Optimize the SQL query that retrieves reviews for the User Reviews extension.', 'um-optimize' ),
			);
		}

		return empty( $fields ) ? null : array(
			'title'       => __( 'SQL queries', 'um-optimize' ),
			'description' => __( 'Ultimate Member uses the standard WP_Query and WP_User_Query classes to build database queries. These queries are reliable, but are not optimized for speed. This slows down retrieving users in the member directory and posts in extensions that use custom post type. By enabling SQL query optimization, you will retrieve posts and members faster.', 'um-optimize' ),
			'fields'      => $fields,
		);
	}
}
