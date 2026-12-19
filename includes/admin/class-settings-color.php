<?php
/**
 * Class um_ext\um_optimize\admin\Settings_Color
 *
 * Extends settings. Adds the "Color" tab to wp-admin > Ultimate Member > Settings > Appearance.
 *
 * @package um_ext\um_optimize\admin
 */

namespace um_ext\um_optimize\admin;
use \WP_Filesystem_Base;
use \um\admin\Enqueue;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\admin\Settings_Color' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\admin\Settings_Color
 *
 * Get an instance this way: UM()->Optimize()->admin()->settings_color()
 *
 * @package um_ext\um_optimize\admin
 */
class Settings_Color {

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

		// Register assets.
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );

		// Table "Color Scheme".
		add_action( 'um_settings_page_before_appearance_color_content', array( $this, 'render_table' ) );

		// Settings.
		add_filter( 'um_settings_structure', array( $this, 'settings_section' ) );
		add_filter( 'um_settings_map', array( $this, 'settings_map' ) );

		// Actions.
		add_action( 'admin_action_um_color_apply', array( $this, 'action_apply' ) );
		add_action( 'admin_action_um_color_create', array( $this, 'action_create' ) );
		add_action( 'admin_action_um_color_delete', array( $this, 'action_delete' ) );
		add_action( 'admin_action_um_color_disable', array( $this, 'action_disable' ) );
		add_action( 'admin_action_um_color_enable', array( $this, 'action_enable' ) );
		add_action( 'admin_action_um_color_export', array( $this, 'action_export' ) );
		add_action( 'admin_action_um_color_import', array( $this, 'action_import' ) );
		add_action( 'admin_action_um_color_reset', array( $this, 'action_reset' ) );

		// Notices.
		add_filter( 'um_adm_action_custom_update_notice', array( $this, 'admin_notices' ), 10, 2 );

		// Save handlers.
		add_filter( 'um_settings_save', array( $this, 'action_save' ) );
	}

	/**
	 * Admin scripts & styles.
	 */
	public function enqueue() {

		$suffix = Enqueue::get_suffix();

		wp_register_script(
			'um_color_admin',
			self::root()->common()->color()->get_plugin_url() . 'assets/js/um-color-admin' . $suffix . '.js',
			array(),
			self::root()->common()->color()->version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_register_style(
			'um_color_admin',
			self::root()->common()->color()->get_plugin_url() . 'assets/css/um-color-admin' . $suffix . '.css',
			array(),
			self::root()->common()->color()->version
		);

		$screen = get_current_screen();
		if ( is_object( $screen ) && 'ultimate-member_page_um_options' === $screen->id ) {
			wp_enqueue_script( 'um_color_admin' );
			wp_enqueue_style( 'um_color_admin' );
		}
	}

	/**
	 * Handle the "Apply" action.
	 */
	public function action_apply() {
		check_admin_referer( 'um_color_apply' );

		if ( empty( $_REQUEST['hash'] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_apply_err' ) );
			exit;
		}

		$hash = sanitize_key( wp_unslash( $_REQUEST['hash'] ) );
		if ( $hash && self::root()->common()->color()->set_scheme_colors( $hash ) ) {
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_apply' );
		} else {
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_apply_err' );
		}

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Handle the "Create" action.
	 *
	 * @global WP_Filesystem_Base $wp_filesystem WordPress Filesystem.
	 */
	public function action_create() {
		check_admin_referer( 'um_color_create' );

		if ( empty( $_REQUEST['scheme_name'] ) ) {
			set_transient( 'um_color_error', __( 'Color scheme name is required.', 'um-optimize' ), MINUTE_IN_SECONDS );
			wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_create_err' ) );
			exit;
		}

		$colors = array();
		foreach ( self::root()->common()->color()::COLORS as $option => $value ) {
			$colors[ $option ] = sanitize_hex_color( UM()->options()->get( $option ) );
		}

		$name = sanitize_text_field( wp_unslash( $_REQUEST['scheme_name'] ) );
		$time = time();
		$json = wp_json_encode( array(
			'name'    => $name,
			'site'    => get_bloginfo( 'name' ),
			'theme'   => wp_get_theme()->Name,
			'time'    => $time,
			'options' => $colors,
		) );

		$um_dir   = UM()->uploader()->get_upload_base_dir();
		$filename = sanitize_file_name( wp_unslash( $_REQUEST['scheme_name'] ) );
		$filepath = wp_normalize_path( "$um_dir/um_color/$filename $time.json" );

		global $wp_filesystem;

		$dirname = dirname( $filepath );
		if ( ! $wp_filesystem->is_dir( $dirname ) ) {
			$wp_filesystem->mkdir( $dirname );
		}

		if ( $wp_filesystem->put_contents( $filepath, $json ) ) {
			$message = sprintf(
				__( 'The color scheme "%s" has been created.', 'um-optimize' ),
				$name
			);
			set_transient( 'um_color_message', $message, MINUTE_IN_SECONDS );
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_create' );
		} else {
			set_transient( 'um_color_error', __( 'Failed to save the color scheme file.', 'um-optimize' ), MINUTE_IN_SECONDS );
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_create_err' );
		}

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Handle the "Delete" action.
	 */
	public function action_delete() {
		check_admin_referer( 'um_color_delete' );

		if ( empty( $_REQUEST['hash'] ) ) {
			wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_delete_err' ) );
			exit;
		}

		$hash = sanitize_key( wp_unslash( $_REQUEST['hash'] ) );
		$path = self::root()->common()->color()->get_color_scheme_path( $hash );

		global $wp_filesystem;
		if ( $path && $wp_filesystem->delete( $path ) ) {
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_delete' );
		} else {
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_delete_err' );
		}

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Handle the "Disable custom colors" action.
	 */
	public function action_disable() {
		check_admin_referer( 'um_color_disable' );

		UM()->options()->update( 'um_optimize_color', false );

		wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_disable' ) );
		exit;
	}

	/**
	 * Handle the "Enable custom colors" action.
	 */
	public function action_enable() {
		check_admin_referer( 'um_color_enable' );

		UM()->options()->update( 'um_optimize_color', true );
		self::root()->common()->color()->generate_variables_file();

		wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_enable' ) );
		exit;
	}

	/**
	 * Handle the "Download" action.
	 *
	 * @global WP_Filesystem_Base $wp_filesystem WordPress Filesystem.
	 */
	public function action_export() {
		check_admin_referer( 'um_color_export' );

		if ( ! empty( $_REQUEST['hash'] ) ) {
			$hash = sanitize_key( wp_unslash( $_REQUEST['hash'] ) );
			$path = self::root()->common()->color()->get_color_scheme_path( $hash );

			if ( ! empty( $path ) ) {
				global $wp_filesystem;

				header( 'Content-Description: File Transfer' );
				header( 'Content-Disposition: inline; filename="' . basename( $path ) . '"' );
				header( 'Content-Length: ' . $wp_filesystem->size( $path ) );
				header( 'Content-Transfer-Encoding: binary' );
				header( 'Content-Type: application/json' );
				header( 'Cache-Control: must-revalidate, no-cache, no-store' );

				echo $wp_filesystem->get_contents( $path );
				exit;
			}
		}

		wp_die( 'Cannot download the color scheme.', 'Not Found', 404 );
	}

	/**
	 * Handle the "Add color scheme" action.
	 *
	 * @global WP_Filesystem_Base $wp_filesystem WordPress Filesystem.
	 */
	public function action_import() {
		check_admin_referer( 'um_color_import' );

		if ( empty( $_FILES['colorsjson'] )
				|| empty( $_FILES['colorsjson']['tmp_name'] )
				|| empty( $_FILES['colorsjson']['type'] )
				|| 'application/json' !== $_FILES['colorsjson']['type'] ) {

			set_transient( 'um_color_error', __( 'The file is not uploaded. Please try again.', 'um-optimize' ), MINUTE_IN_SECONDS );
			wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_import_err' ) );
			exit;
		}

		$tmp_name = sanitize_text_field( $_FILES['colorsjson']['tmp_name'] );
		$json     = wp_json_file_decode( $tmp_name, array( 'associative' => true ) );

		$check = true;
		if ( ! is_array( $json ) || empty( $json['name'] ) || empty( $json['options'] ) ) {
			$check = false;
		} else {
			foreach ( self::root()->common()->color()::COLORS as $option => $value ) {
				if ( empty( $json['options'][ $option ] ) || empty( sanitize_hex_color( $json['options'][ $option ] ) ) ) {
					$check = false;
					break;
				}
			}
		}

		if ( ! $check ) {
			set_transient( 'um_color_error', __( 'The file data is incorrect.', 'um-optimize' ), MINUTE_IN_SECONDS );
			wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_import_err' ) );
			exit;
		}

		global $wp_filesystem;

		$um_dir   = UM()->uploader()->get_upload_base_dir();
		$filename = sanitize_file_name( $json['name'] );
		$filepath = wp_normalize_path( "$um_dir/um_color/$filename.json" );
		if ( $wp_filesystem->exists( $filepath ) ) {
			$time     = time();
			$filepath = wp_normalize_path( "$um_dir/um_color/$filename $time.json" );
		}

		$dirname = dirname( $filepath );
		if ( ! $wp_filesystem->is_dir( $dirname ) ) {
			$wp_filesystem->mkdir( $dirname );
		}

		if ( $wp_filesystem->move( $_FILES['colorsjson']['tmp_name'], $filepath ) ) {
			$message = sprintf(
				__( 'The color scheme "%s" has been imported', 'um-optimize' ),
				esc_html( $json['name'] )
			);
			set_transient( 'um_color_message', $message, MINUTE_IN_SECONDS );
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_import' );
		} else {
			set_transient( 'um_color_error', __( 'The uploaded color scheme file could not be saved to the target directory. Please check the access permissions for the `ultimatemember` directory.', 'um-optimize' ), MINUTE_IN_SECONDS );
			$redirect_url = admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_import_err' );
		}

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Handle the "Reset colors" action.
	 */
	public function action_reset() {
		check_admin_referer( 'um_color_reset' );

		self::root()->common()->color()->set_default_colors();

		wp_safe_redirect( admin_url( 'admin.php?page=um_options&tab=appearance&section=color&update=um_color_reset' ) );
		exit;
	}

	/**
	 * Execute on settings save.
	 *
	 * Hooked: um_settings_save - 10
	 */
	public function action_save() {
		check_admin_referer( 'um-settings-nonce', '__umnonce' );

		if ( isset( $_REQUEST['section'] ) && 'color' === sanitize_key( wp_unslash( $_REQUEST['section'] ) ) ) {
			self::root()->common()->color()->generate_variables_file();
		}
	}

	/**
	 * Add custom admin notice after the "Reset colors" action.
	 *
	 * @param array  $messages Admin notice messages.
	 * @param string $update   Update action key.
	 *
	 * @return array Admin notice messages.
	 */
	public function admin_notices( $messages, $update ) {

		if ( 'um_color_apply' === $update ) {
			$messages[0]['content'] = esc_html__( 'Colors from the color scheme were applied.', 'um-optimize' );
		}
		if ( 'um_color_apply_err' === $update ) {
			$messages[0]['err_content'] = esc_html__( 'Colors from the color scheme can not be applied.', 'um-optimize' );
		}

		if ( 'um_color_create' === $update ) {
			$message = get_transient( 'um_color_message' );
			if ( $message ) {
				delete_transient( 'um_color_message' );
				$messages[0]['content'] = esc_html( $message );
			} else {
				$messages[0]['content'] = esc_html__( 'The color scheme was created.', 'um-optimize' );
			}
		}
		if ( 'um_color_create_err' === $update ) {
			$error = get_transient( 'um_color_error' );
			if ( $error ) {
				delete_transient( 'um_color_error' );
				$messages[0]['err_content'] = esc_html( $error );
			} else {
				$messages[0]['err_content'] = esc_html__( 'The color scheme can not be created.', 'um-optimize' );
			}
		}

		if ( 'um_color_delete' === $update ) {
			$messages[0]['content'] = esc_html__( 'The color scheme was deleted.', 'um-optimize' );
		}
		if ( 'um_color_delete_err' === $update ) {
			$messages[0]['err_content'] = esc_html__( 'The color scheme can not be deleted.', 'um-optimize' );
		}

		if ( 'um_color_disable' === $update ) {
			$messages[0]['content'] = esc_html__( 'Color customization is disabled. Native styles are now applied.', 'um-optimize' );
		}
		if ( 'um_color_enable' === $update ) {
			$messages[0]['content'] = esc_html__( 'Color customization is enabled. Scroll down to see the color settings.', 'um-optimize' );
		}

		if ( 'um_color_import' === $update ) {
			$message = get_transient( 'um_color_message' );
			if ( $message ) {
				delete_transient( 'um_color_message' );
				$messages[0]['content'] = esc_html( $message );
			} else {
				$messages[0]['content'] = esc_html__( 'The color scheme was imported.', 'um-optimize' );
			}
		}
		if ( 'um_color_import_err' === $update ) {
			$error = get_transient( 'um_color_error' );
			if ( $error ) {
				delete_transient( 'um_color_error' );
				$messages[0]['err_content'] = esc_html( $error );
			} else {
				$messages[0]['err_content'] = esc_html__( 'The color scheme can not be imported.', 'um-optimize' );
			}
		}

		if ( 'um_color_reset' === $update ) {
			$messages[0]['content'] = __( 'Color settings have been reset to default values.', 'um-optimize' );
		}

		return $messages;
	}

	/**
	 * Render the "Color Scheme" table.
	 */
	public function render_table() {
		echo '<h2>' . esc_html__( 'Color Schemes', 'um-optimize' ) . '</h2>';
		include __DIR__ . '/templates/colors-uploader.php';

		echo '<div class="um-colors-table">';
		$this->table()->prepare_items();
		$this->table()->display();
		echo '</div>';

		if ( UM()->options()->get( 'um_optimize_color' ) ) {
			echo '<p>';
			esc_html_e( 'You can use tools above to export/import the color scheme, restore settings to the default color scheme or create a new color scheme based on the current settings.', 'um-optimize' );
			echo '</p>';
		}
	}

	/**
	 * Set sanitize rules for the settings fields.
	 *
	 * @param array $settings_map Ultimate Member sanitize rules for settings.
	 * @return array
	 */
	public function settings_map( $settings_map ) {
		return array_merge(
			$settings_map,
			array(
				'um_optimize_color_common_background'       => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_light_line'       => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_line'             => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_light_text'       => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_text'             => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_active'           => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_common_active_text'      => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_link'                    => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_link_hover'              => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_primary'          => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_primary_border'   => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_primary_hover'    => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_primary_text'     => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_secondary'        => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_secondary_border' => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_secondary_hover'  => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_secondary_text'   => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_field_background'        => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_field_border'            => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_field_label'             => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_field_placeholder'       => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_field_text'              => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_menu_active'             => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_menu_background'         => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_menu_hover'              => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_menu_text'               => array(
					'sanitize' => 'color',
				),
				'um_optimize_color_button_border_width'     => array(
					'sanitize' => 'text',
				),
				'um_optimize_color_button_border_radius'    => array(
					'sanitize' => 'text',
				),
				'um_optimize_color_avatar_radius'           => array(
					'sanitize' => 'text',
				),
				'um_optimize_color_dark_mode'               => array(
					'sanitize' => 'bool',
				),
			)
		);
	}

	/**
	 * Add fields to the page
	 *
	 * @param  array $settings UM Settings.
	 * @return array  UM Settings.
	 */
	public function settings_section( $settings ) {

		$description = esc_html__( 'Apply a color scheme or click the "Enable custom colors" button above to access the settings for changing colors.', 'um-optimize' );
		$sections    = array();

		if ( UM()->options()->get( 'um_optimize_color' ) ) {
			$description = esc_html__( 'Use the settings below to change the current color scheme and save changes.', 'um-optimize' );
			$sections    = array(
				$this->settings_section_common(),
				$this->settings_section_button(),
				$this->settings_section_field(),
				$this->settings_section_menu(),
				$this->settings_section_other(),
			);
		}
		$settings['appearance']['sections']['color'] = array(
			'title'         => __( 'Colors', 'um-optimize' ),
			'description'   => $description,
			'form_sections' => $sections,
		);

		return $settings;
	}

	/**
	 * Section "Links and buttons".
	 *
	 * @return array
	 */
	public function settings_section_button() {

		$fields = array(
			array(
				'id'    => 'um_optimize_color_button_primary',
				'type'  => 'color',
				'label' => __( 'Primary button', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_primary_border',
				'type'  => 'color',
				'label' => __( 'Primary button border', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_primary_hover',
				'type'  => 'color',
				'label' => __( 'Primary button hover', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_primary_text',
				'type'  => 'color',
				'label' => __( 'Primary button text', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_secondary',
				'type'  => 'color',
				'label' => __( 'Secondary button', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_secondary_border',
				'type'  => 'color',
				'label' => __( 'Secondary button border', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_secondary_hover',
				'type'  => 'color',
				'label' => __( 'Secondary button hover', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_button_secondary_text',
				'type'  => 'color',
				'label' => __( 'Secondary button text', 'um-optimize' ),
			),
		);

		return array(
			'title'  => __( 'Buttons', 'um-optimize' ),
			'fields' => $fields,
		);
	}

	/**
	 * Section "Common".
	 *
	 * @return array
	 */
	public function settings_section_common() {

		$fields = array(
			array(
				'id'    => 'um_optimize_color_common_background',
				'type'  => 'color',
				'label' => __( 'Background', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_light_line',
				'type'  => 'color',
				'label' => __( 'Background fill', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_line',
				'type'  => 'color',
				'label' => __( 'Border', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_light_text',
				'type'  => 'color',
				'label' => __( 'Text (details)', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_text',
				'type'  => 'color',
				'label' => __( 'Text (main)', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_active',
				'type'  => 'color',
				'label' => __( 'Active element', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_common_active_text',
				'type'  => 'color',
				'label' => __( 'Active element text', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_link',
				'type'  => 'color',
				'label' => __( 'Link', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_link_hover',
				'type'  => 'color',
				'label' => __( 'Link hover', 'um-optimize' ),
			),
		);

		return array(
			'title'  => __( 'Common', 'um-optimize' ),
			'fields' => $fields,
		);
	}

	/**
	 * Section "Fields and filters".
	 *
	 * @return array
	 */
	public function settings_section_field() {

		$fields = array(
			array(
				'id'    => 'um_optimize_color_field_background',
				'type'  => 'color',
				'label' => __( 'Background', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_field_border',
				'type'  => 'color',
				'label' => __( 'Border', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_field_placeholder',
				'type'  => 'color',
				'label' => __( 'Placeholder', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_field_text',
				'type'  => 'color',
				'label' => __( 'Text', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_field_label',
				'type'  => 'color',
				'label' => __( 'Label', 'um-optimize' ),
			),
		);

		return array(
			'title'  => __( 'Fields', 'um-optimize' ),
			'fields' => $fields,
		);
	}

	/**
	 * Section "Profile menu".
	 *
	 * @return array
	 */
	public function settings_section_menu() {

		$fields = array(
			array(
				'id'    => 'um_optimize_color_menu_background',
				'type'  => 'color',
				'label' => __( 'Background', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_menu_hover',
				'type'  => 'color',
				'label' => __( 'Hover', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_menu_active',
				'type'  => 'color',
				'label' => __( 'Active tab', 'um-optimize' ),
			),
			array(
				'id'    => 'um_optimize_color_menu_text',
				'type'  => 'color',
				'label' => __( 'Text', 'um-optimize' ),
			),
		);

		return array(
			'title'  => __( 'Profile menu', 'um-optimize' ),
			'fields' => $fields,
		);
	}

	/**
	 * Section "Non-color properties".
	 *
	 * @return array
	 */
	public function settings_section_other() {

		$fields = array(
			array(
				'id'          => 'um_optimize_color_button_border_width',
				'size'        => 'middle',
				'type'        => 'text',
				'label'       => __( 'Button border width', 'um-optimize' ),
				'description' => __( 'Available units: em, px, %. Example: 1px. Default value: 0. Set to 0 to disable the button border.', 'um-optimize' ),
			),
			array(
				'id'          => 'um_optimize_color_button_border_radius',
				'size'        => 'middle',
				'type'        => 'text',
				'label'       => __( 'Button rounding', 'um-optimize' ),
				'description' => __( 'Available units: em, px, %. Example: 10px. Default value: 4px. Set to 0 to make the buttons rectangular.', 'um-optimize' ),
			),
			array(
				'id'          => 'um_optimize_color_avatar_radius',
				'size'        => 'middle',
				'type'        => 'text',
				'label'       => __( 'Profile photo rounding', 'um-optimize' ),
				'description' => __( 'Available units: em, px, %. Example: 30%. Default value: 999px. Set to 0 to make the profile photo square.', 'um-optimize' ),
			),
			array(
				'id'             => 'um_optimize_color_dark_mode',
				'type'           => 'checkbox',
				'label'          => __( 'Dark mode', 'um-optimize' ),
				'checkbox_label' => __( 'Automatically invert colors in browser dark mode.', 'um-optimize' ),
			),
		);

		return array(
			'title'  => __( 'Non-color properties', 'um-optimize' ),
			'fields' => $fields,
		);
	}

	/**
	 * Get the "Color Scheme" table.
	 *
	 * @return Settings_Color_Table
	 */
	public function table() {
		if ( empty( UM()->classes['um_ext\um_optimize\admin\Settings_Color_Table'] ) ) {
			require_once UM_OPTIMIZE_PATH . 'includes/admin/class-settings-color-table.php';
			UM()->classes['um_ext\um_optimize\admin\Settings_Color_Table'] = new Settings_Color_Table();
		}
		return UM()->classes['um_ext\um_optimize\admin\Settings_Color_Table'];
	}
}
