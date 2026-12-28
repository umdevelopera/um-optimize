<?php
/**
 * Class um_ext\um_optimize\common\Color
 *
 * Customize colors functionality.
 *
 * @package um_ext\um_optimize\common
 */

namespace um_ext\um_optimize\common;

use WP_Filesystem_Base;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\common\Color' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\common\Color
 *
 * Get an instance this way: UM()->Optimize()->common()->color()
 *
 * @package um_ext\um_optimize\common
 */
class Color {

	const COLORS = array(
		'um_optimize_color_common_background'       => '#ffffff',
		'um_optimize_color_common_light_line'       => '#eeeeee',
		'um_optimize_color_common_line'             => '#dddddd',
		'um_optimize_color_common_light_text'       => '#999999',
		'um_optimize_color_common_text'             => '#444444',
		'um_optimize_color_common_active'           => '#3ba1da',
		'um_optimize_color_common_active_text'      => '#ffffff',
		'um_optimize_color_link'                    => '#3ba1da',
		'um_optimize_color_link_hover'              => '#44b0ec',
		'um_optimize_color_button_primary'          => '#3ba1da',
		'um_optimize_color_button_primary_border'   => '#3ba1da',
		'um_optimize_color_button_primary_hover'    => '#44b0ec',
		'um_optimize_color_button_primary_text'     => '#ffffff',
		'um_optimize_color_button_secondary'        => '#eeeeee',
		'um_optimize_color_button_secondary_border' => '#eeeeee',
		'um_optimize_color_button_secondary_hover'  => '#e5e5e5',
		'um_optimize_color_button_secondary_text'   => '#666666',
		'um_optimize_color_field_background'        => '#ffffff',
		'um_optimize_color_field_border'            => '#dddddd',
		'um_optimize_color_field_label'             => '#555555',
		'um_optimize_color_field_placeholder'       => '#999999',
		'um_optimize_color_field_text'              => '#666666',
		'um_optimize_color_menu_active'             => '#3ba1da',
		'um_optimize_color_menu_background'         => '#444444',
		'um_optimize_color_menu_hover'              => '#555555',
		'um_optimize_color_menu_text'               => '#ffffff',
	);

	const NON_COLORS = array(
		'um_optimize_color_button_border_width'  => '0',
		'um_optimize_color_button_border_radius' => '4px',
		'um_optimize_color_avatar_radius'        => '999px',
		'um_optimize_color_dark_mode'            => false,
	);

	const FILENAME = 'um-optimize-color-variables.css';

	/**
	 * CSS selectors used as a scope for the color variables.
	 *
	 * @var array
	 */
	protected $scopes = array(
		'.um',
		'.um-modal',
		'.um-popup',
		'.um-is-loaded',
		'.um-new-dropdown',
		'.um-activity-confirm',
		'.um-groups-widget',
		'.um-notes-holder',
		'.um-notification-shortcode',
		'.um-profile-body',
		'.um-reviews-widget',
		'.um-search-form',
		'.um-user-bookmarks-modal',
		'.um-user-photos-add',
		'.um-user-photos-albums',
		'.um-user-photos-modal',
		'.um-user-photos-widget',
		'.um-user-tags-wdgt',
	);

	/**
	 * Plugin version.
	 *
	 * @var string
	 */
	public $version = UM_OPTIMIZE_VERSION;

	/**
	 * Generate a CSS variable name based on the option name.
	 *
	 * @param string $option Option name.
	 * @return string
	 */
	public static function filter_var_name( $option ) {
		return strtr(
			$option,
			array(
				'um_optimize_color' => 'color',
				'common_'           => '',
				'button'            => 'btn',
				'primary'           => 'pr',
				'secondary'         => 'sc',
				'_'                 => '-',
			)
		);
	}

	/**
	 * Generate CSS file with variables.
	 *
	 * @return boolean This function returns the path to the file, or FALSE on failure.
	 */
	public function generate_variables_file() {

		$content = '';

		// Colors.
		foreach ( self::COLORS as $option => $value ) {
			if ( '' !== UM()->options()->get( $option ) ) {
				$val = sanitize_hex_color( UM()->options()->get( $option ) );
				$var = self::filter_var_name( $option );

				$content .= "--{$var}: {$val};" . PHP_EOL;
			}
		}

		// Non-color properties.
		foreach ( self::NON_COLORS as $option => $value ) {
			if ( ! is_string( $value ) ) {
				continue;
			}
			if ( '' !== UM()->options()->get( $option ) ) {
				$val = esc_attr( UM()->options()->get( $option ) );
				$var = self::filter_var_name( $option );

				$content .= "--{$var}: {$val};" . PHP_EOL;
			}
		}

		// Dark mode.
		if ( UM()->options()->get( 'um_optimize_color_dark_mode' ) ) {
			$content .= PHP_EOL . 'color-scheme: light dark;' . PHP_EOL;
			$content .= '@supports (color: light-dark(black, white)) {' . PHP_EOL;
			foreach ( self::COLORS as $option => $value ) {
				if ( '' !== UM()->options()->get( $option ) ) {
					$val = sanitize_hex_color( UM()->options()->get( $option ) );
					$var = self::filter_var_name( $option );

					$content .= "--{$var}: light-dark( {$val}, rgb( from {$val} calc(255 - r) calc(255 - g) calc(255 - b) ) );" . PHP_EOL;
				}
			}
			$content .= '}' . PHP_EOL;
		}

		// UM scope.
		$scopes = apply_filters( 'um_color_scopes', $this->scopes );
		if ( $scopes ) {
			$content = implode( ', ', $scopes ) . '{' . PHP_EOL . $content . '}';
		}

		$path    = UM()->uploader()->get_upload_base_dir() . 'um_color/' . self::FILENAME;
		$dirname = dirname( $path );
		if ( ! is_dir( $dirname ) ) {
			wp_mkdir_p( $dirname );
		}
		if ( ! file_put_contents( $path, $content ) ) {
			return false;
		}

		return $path;
	}

	/**
	 * Get a color scheme fole path by its hash.
	 *
	 * @global WP_Filesystem_Base $wp_filesystem WordPress Filesystem.
	 *
	 * @param string $hash MD5 hash of the color scheme path.
	 * @return bool|string Returns a path to the file or `false` if not found.
	 */
	public function get_color_scheme_path( $hash ) {
		global $wp_filesystem;

		$path1  = $this->get_plugin_path() . 'palettes';
		$files1 = $wp_filesystem->dirlist( $path1 );
		if ( $files1 ) {
			foreach ( $files1 as $file ) {
				$filepath = wp_normalize_path( $path1 . '/' . $file['name'] );
				if ( 'f' === $file['type'] && md5( $filepath ) === $hash ) {
					return $filepath;
				}
			}
		}

		$path2  = UM()->uploader()->get_upload_base_dir() . 'um_color';
		$files2 = $wp_filesystem->dirlist( $path2 );
		if ( $files2 ) {
			foreach ( $files2 as $file ) {
				$filepath = wp_normalize_path( $path2 . '/' . $file['name'] );
				if ( 'f' === $file['type'] && md5( $filepath ) === $hash ) {
					return $filepath;
				}
			}
		}

		return false;
	}

	/**
	 * Get files with the colour scheme.
	 *
	 * @global WP_Filesystem_Base $wp_filesystem WordPress Filesystem.
	 *
	 * @return array
	 */
	public function get_color_schemes() {
		global $wp_filesystem;

		$path1 = $this->get_plugin_path() . 'palettes';
		$path2 = UM()->uploader()->get_upload_base_dir() . 'um_color';

		$files1 = $wp_filesystem->dirlist( $path1 );
		$files2 = $wp_filesystem->dirlist( $path2 );

		$files = array();
		if ( $files1 ) {
			foreach ( $files1 as $file ) {
				$ext = array_last( explode( '.', $file['name'] ) );
				if ( 'json' !== $ext || 'f' !== $file['type'] || empty( $file['size'] ) ) {
					continue;
				}
				$files[] = array(
					'name' => $file['name'],
					'path' => wp_normalize_path( $path1 . '/' . $file['name'] ),
					'time' => $file['lastmodunix'],
					'type' => 'predefined',
				);
			}
		}
		if ( $files2 ) {
			foreach ( $files2 as $file ) {
				$ext = array_last( explode( '.', $file['name'] ) );
				if ( 'json' !== $ext || 'f' !== $file['type'] || empty( $file['size'] ) ) {
					continue;
				}
				$files[] = array(
					'name' => $file['name'],
					'path' => wp_normalize_path( $path2 . '/' . $file['name'] ),
					'time' => $file['lastmodunix'],
					'type' => 'custom',
				);
			}
		}

		$palettes = array();
		foreach ( $files as $file ) {
			$json = wp_json_file_decode(
				$file['path'],
				array(
					'associative' => true,
				)
			);

			if ( ! is_array( $json ) || ! array_key_exists( 'options', $json ) ) {
				continue;
			}

			$palettes[] = array_merge( $json, array( 'file' => $file ) );
		}

		return $palettes;
	}

	/**
	 * Get plugin root directory path.
	 *
	 * @return string Plugin root path.
	 */
	public function get_plugin_path() {
		return plugin_dir_path( dirname( __DIR__ ) );
	}

	/**
	 * Get plugin root URL.
	 *
	 * @return string Plugin root URL.
	 */
	public function get_plugin_url() {
		return plugin_dir_url( dirname( __DIR__ ) );
	}

	/**
	 * Get an URL to the CSS file with variables.
	 *
	 * @return string This function returns an URL to the file.
	 */
	public function get_variables_file_url() {
		$this->get_variables_file_path();
		return UM()->uploader()->get_upload_base_url() . 'um_color/' . self::FILENAME;
	}

	/**
	 * Get a path to the CSS file with variables.
	 *
	 * @return string This function returns a path to the file.
	 */
	public function get_variables_file_path() {
		$path = UM()->uploader()->get_upload_base_dir() . 'um_color/' . self::FILENAME;
		if ( ! file_exists( $path ) ) {
			$this->generate_variables_file();
		}
		return $path;
	}

	/**
	 * Set default colors.
	 *
	 * @param bool $set_other_settings Whether to set non-color settings.
	 */
	public function set_default_colors( $set_other_settings = false ) {
		$options_old = get_option( 'um_options', array() );
		$options_new = array_replace( $options_old, self::COLORS );

		if ( $set_other_settings ) {
			$options_new = array_replace( $options_new, self::NON_COLORS );
		}

		update_option( 'um_options', $options_new );
		update_option( 'um_color', wp_date( 'Y-m-d' ) );
		$this->generate_variables_file();
	}

	/**
	 * Set colors from the color scheme.
	 *
	 * @param string $hash MD5 hash of the color scheme file.
	 * @return bool Returns `true` on success, or `false` on failure.
	 */
	public function set_scheme_colors( $hash ) {

		$path = $this->get_color_scheme_path( $hash );
		if ( empty( $path ) ) {
			return false;
		}

		$json = wp_json_file_decode( $path, array( 'associative' => true ) );
		if ( ! is_array( $json ) || ! array_key_exists( 'options', $json ) ) {
			return false;
		}

		$options = get_option( 'um_options', array() );
		foreach ( self::COLORS as $option => $value ) {
			if ( array_key_exists( $option, $json['options'] ) ) {
				$options[ $option ] = sanitize_hex_color( $json['options'][ $option ] );
			}
		}
		update_option( 'um_options', $options );
		update_option( 'um_color', wp_date( 'Y-m-d' ) );
		$this->generate_variables_file();

		return true;
	}
}
