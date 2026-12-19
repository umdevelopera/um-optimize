<?php
/**
 * Class um_ext\um_optimize\admin\Settings_Color_Table
 *
 * Extends settings. Adds the "Colour Scheme" table to wp-admin > Ultimate Member > Settings > Appearance > Color.
 *
 * @package um_ext\um_optimize\admin
 */

namespace um_ext\um_optimize\admin;

use WP_List_Table;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\admin\Settings_Color_Table' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\admin\Settings_Color_Table
 *
 * Get an instance this way: UM()->Optimize()->admin()->settings_color()->table()
 *
 * @package um_ext\um_optimize\admin
 */
class Settings_Color_Table extends WP_List_Table {

	/**
	 * How many to display per page?
	 *
	 * @var int
	 */
	public $perpage = 10;

	/**
	 * Search keyword
	 *
	 * @var string
	 */
	public $search = '';

	/**
	 * The plugin root object
	 *
	 * @return \UM_Optimize
	 */
	public static function root() {
		return UM()->classes['Optimize'];
	}

	/**
	 * Constructor, we override the parent to pass our own arguments
	 * We usually focus on three parameters: singular and plural labels, as well as whether the class supports AJAX.
	 */
	public function __construct() {

		parent::__construct(
			array(
				'singular' => esc_html__( 'Colour Scheme', 'um-optimize' ),
				'plural'   => esc_html__( 'Colour Schemes', 'um-optimize' ),
				'screen'   => 'um-optimize-color',
				'ajax'     => false,
			)
		);

		// Options.
		$this->search = filter_input( INPUT_GET, 's', FILTER_SANITIZE_STRING );
	}

	/**
	 * Display column
	 *
	 * @param array  $item        The current item.
	 * @param string $column_name Name of the column.
	 */
	public function column_default( $item, $column_name ) {
		return isset( $item[ $column_name ] ) ? $item[ $column_name ] : '';
	}

	/**
	 * Handles the "Scheme" column output.
	 *
	 * @param array $item The current item.
	 * @return string
	 */
	public function column_title( $item ) {
		$output  = '<strong>';
		$output .= isset( $item['name'] ) ? $item['name'] : '';
		$output .= '</strong>';

		$output .= '<div class="row-actions visible">';

		$apply_link = add_query_arg(
			array(
				'action'   => 'um_color_apply',
				'hash'     => md5( $item['file']['path'] ),
				'_wpnonce' => wp_create_nonce( 'um_color_apply' ),
			),
			admin_url()
		);

		$apply_confirm_text = sprintf(
			// translators: 1: Scheme name.
			__( 'Confirm the application of the "%1$s" color scheme.', 'um-optimize' ),
			$item['name']
		);
		$apply_confirm_text .= "\n" . __( 'The current color settings will be replaced.', 'um-optimize' );

		$output .= '<span class="apply">'
				. '<a href="' . esc_url( $apply_link ) . '" '
				. 'data-confirm="' . esc_attr( $apply_confirm_text ) . '">'
				. esc_html__( 'Apply', 'um-optimize' )
				. '</a>'
				. '</span>';

		$download_link = add_query_arg(
			array(
				'action'   => 'um_color_export',
				'hash'     => md5( $item['file']['path'] ),
				'_wpnonce' => wp_create_nonce( 'um_color_export' ),
			),
			admin_url()
		);

		$output .= ' | <span class="download">'
				. '<a href="' . esc_url( $download_link ) . '" download>'
				. esc_html__( 'Download', 'um-optimize' )
				. '</a>'
				. '</span>';

		if ( 'custom' === $item['file']['type'] ) {
			$delete_link = add_query_arg(
				array(
					'action'   => 'um_color_delete',
					'hash'     => md5( $item['file']['path'] ),
					'_wpnonce' => wp_create_nonce( 'um_color_delete' ),
				),
				admin_url()
			);

			$delete_confirm_text = sprintf(
				// translators: 1: Scheme name.
				__( 'Confirm the deletion of the "%s" color scheme.', 'um-optimize' ),
				$item['name']
			);
			$delete_confirm_text .= "\n" . __( 'A deleted scheme cannot be recovered.', 'um-optimize' );

			$output .= ' | <span class="delete">'
					. '<a href="' . esc_url( $delete_link ) . '"'
					. 'data-confirm="' . esc_attr( $delete_confirm_text ) . '">'
					. esc_html__( 'Delete', 'um-optimize' )
					. '</a>'
					. '</span>';
		}

		$output .= '</div>';

		return $output;
	}

	/**
	 * Handles the "Palette" column output.
	 *
	 * @param array $item The current item.
	 * @return string
	 */
	public function column_palette( $item ) {

		$settings = self::root()->admin()->settings_color();
		$sections = array(
			$settings->settings_section_common(),
			$settings->settings_section_button(),
			$settings->settings_section_field(),
			$settings->settings_section_menu(),
		);

		$output = '<div class="um-colors">';
		foreach ( $sections as $section ) {
			foreach ( $section['fields'] as $field ) {
				if ( 'color' !== $field['type'] ) {
					continue;
				}

				$title  = $section['title'] . ': ' . $field['label'];
				$option = $field['id'];
				$color  = empty( $item['options'][ $option ] ) ? 'transparent' : sanitize_hex_color( $item['options'][ $option ] );

				$output .= '<span '
						. 'class="um-color" '
						. 'style="background-color:' . esc_attr( $color ) . ';" '
						. 'title="' . esc_attr( $title ) . '">'
						. '</span>';
			}
		}
		$output .= '</div>';

		return $output;
	}

	/**
	 * Handles the "Date" column output.
	 *
	 * @param array $item The current item.
	 * @return string
	 */
	public function column_date( $item ) {
		$output = $item['time'];

		if ( is_numeric( $item['time'] ) ) {
			$time = (int) $item['time'];
		} elseif ( preg_match( '/(\d{4})-(\d{2})-(\d{2}) (\d{2})-(\d{2})/i', $item['time'], $matches ) ) {
			$time = mktime( $matches[4], $matches[5], 0, $matches[2], $matches[3], $matches[1] );
		} else {
			$time = strtotime( $item['time'] );
		}

		if ( ! empty( $time ) ) {
			$t_time = sprintf(
				// translators: 1: Scheme date, 2: Scheme time.
				__( '%1$s at %2$s' ),
				wp_date( __( 'Y/m/d' ), $time ),
				wp_date( __( 'g:i a' ), $time )
			);
			$output = __( 'Created', 'um-optimize' ) . '<br />' . $t_time;
		}

		return $output;
	}

	/**
	 * Generates the table navigation above or below the table.
	 *
	 * @param string $which The location of the navigation: Either 'top' or 'bottom'.
	 */
	protected function display_tablenav( $which ) {
		echo '<div class="tablenav ' . esc_attr( $which ) . '">';

		if ( 'top' === $which ) {
			include 'templates/colors-table-extra-tablenav-top.php';
			$this->pagination( $which );
			$this->search_box( esc_html__( 'Search colour scheme', 'um-optimize' ), 'name' );
		}

		if ( 'bottom' === $which ) {
			include 'templates/colors-table-extra-tablenav-bottom.php';
			$this->pagination( $which );
		}

		echo '<br class="clear" />';
		echo '</div>';
	}

	/**
	 * Add extra markup in the toolbars before or after the list.
	 *
	 * @param string $which The location: 'top' or 'bottom'.
	 */
	public function extra_tablenav( $which ) {
		if ( 'top' === $which ) {
			include 'templates/colors-table-extra-tablenav-top.php';
		}

		if ( 'bottom' === $which ) {
			if ( UM()->options()->get( 'um_optimize_color' ) ) {
				$reset_link = add_query_arg(
					array(
						'action'   => 'um_color_reset',
						'_wpnonce' => wp_create_nonce( 'um_color_reset' ),
					),
					admin_url()
				);
				include 'templates/colors-table-extra-tablenav-bottom.php';
			}
		}
	}

	/**
	 * Define the columns that are going to be used in the table
	 *
	 * @return array $columns The array of columns to use with the table.
	 */
	public function get_columns() {
		return array(
			'title'   => __( 'Scheme', 'um-optimize' ),
			'palette' => __( 'Palette', 'um-optimize' ),
			'site'    => __( 'Site', 'um-optimize' ),
			'theme'   => __( 'Theme', 'um-optimize' ),
			'date'    => __( 'Date', 'um-optimize' ),
		);
	}

	/**
	 * Decide which columns to activate the sorting functionality on
	 *
	 * @return array $sortable The array of columns that can be sorted by the user.
	 */
	public function get_sortable_columns() {
		return array(
			'title' => 'name',
			'date'  => 'time',
		);
	}

	/**
	 * Gets a list of CSS classes for the WP_List_Table table tag.
	 *
	 * @return string[] Array of CSS classes for the table tag.
	 */
	protected function get_table_classes() {
		return array( 'widefat', 'striped', 'table-view-list', sanitize_key( 'Colour Scheme' ) );
	}

	/**
	 * Prepare the table with different parameters, pagination, columns and table elements
	 */
	public function prepare_items() {

		$order   = filter_input( INPUT_GET, 'order', FILTER_SANITIZE_STRING );
		$orderby = filter_input( INPUT_GET, 'orderby', FILTER_SANITIZE_STRING );
		$paged   = filter_input( INPUT_GET, 'paged', FILTER_SANITIZE_NUMBER_INT );

		$sortable_columns = $this->get_sortable_columns();
		if ( isset( $sortable_columns[ $orderby ] ) ) {
			$orderby = $sortable_columns[ $orderby ];
		}
		if ( empty( $paged ) || $paged <= 0 ) {
			$paged = 1;
		}

		$args = array(
			'search'  => $this->search,
			'orderby' => $orderby ? $orderby : 'name',
			'order'   => $order ? $order : 'ASC',
			'offset'  => ( $paged - 1 ) * $this->perpage,
			'limit'   => (int) $this->perpage,
		);

		$items = self::root()->common()->color()->get_color_schemes();

		// Fetch the items.
		$this->items = $items;

		// Pagination parameters.
		$totalitems = count( $items );
		$totalpages = ceil( $totalitems / $this->perpage );

		// Register the pagination.
		$this->set_pagination_args(
			array(
				'total_items' => $totalitems,
				'total_pages' => $totalpages,
				'per_page'    => $this->perpage,
			)
		);
	}
}
