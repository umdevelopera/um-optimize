<?php
/**
 * Class um_ext\um_optimize\common\Member_Directory
 *
 * Optimize member directories.
 *
 * @package um_ext\um_optimize\common
 */

namespace um_ext\um_optimize\common;

defined( 'ABSPATH' ) || exit;
if ( class_exists( 'um_ext\um_optimize\common\Member_Directory' ) ) {
	return;
}

/**
 * Class um_ext\um_optimize\common\Member_Directory
 *
 * Get an instance this way: UM()->Optimize()->ajax()->member_directory()
 *
 * @package um_ext\um_optimize\common
 */
class Member_Directory {

	/**
	 * Class constructor
	 */
	public function __construct() {
		// Member directory with the default usermeta table.
		add_filter( 'get_meta_sql', array( $this, 'get_meta_sql' ), 10, 6 );

		// Member directory with the custom table for usermeta.
		add_filter( 'um_query_args_filter_global_meta', array( $this, 'handle_filter_meta_sql' ), 10, 6 );
	}

	/**
	 * Filters SQL clauses to be appended to a main query.
	 *
	 * @since 1.1.0
	 *
	 * @see \um_ext\um_optimize\common\Query::get_meta_sql()
	 *
	 * @param string[] $sql               Array containing the query's JOIN and WHERE clauses.
	 * @param array    $queries           Array of meta queries.
	 * @param string   $type              Type of meta.
	 * @param string   $primary_table     Primary table.
	 * @param string   $primary_id_column Primary column ID.
	 * @param object   $context           Optional. The main query object that corresponds to the type, for
	 *                                    example a `WP_Query`, `WP_User_Query`, or `WP_Site_Query`.
	 *                                    Default null.
	 *
	 * @return string[] {
	 *     Array containing JOIN and WHERE SQL clauses to append to the main query,
	 *     or false if no table exists for the requested meta type.
	 *
	 *     @type string $join  SQL fragment to append to the main JOIN clause.
	 *     @type string $where SQL fragment to append to the main WHERE clause.
	 * }
	 */
	public function get_meta_sql( $sql, $queries, $type, $primary_table, $primary_id_column, $context ) {
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX
			&& UM()->options()->get( 'members_page' )
			&& UM()->options()->get( 'um_optimize_members' )
			&& 'user' === $type
			&& isset( $_POST['directory_id'] )
			&& check_ajax_referer( 'um-directory-' . sanitize_key( $_POST['directory_id'] ), false, false ) ) {

			$sql_um = UM()->Optimize()->query()->get_meta_sql( $sql, $queries, $type, $primary_table, $primary_id_column, $context );

			return $sql_um;
		}
		return $sql;
	}

	/**
	 * Changes SQL clauses for filtering members in the Member Directory.
	 *
	 * @since 1.1.1
	 *
	 * @see \um\common\Member_Directory_Meta::handle_filter_query()
	 *
	 * @param bool   $skip_default Skip default JOIN for this field if TRUE.
	 * @param object $um_mdm       The \um\common\Member_Directory_Meta class.
	 * @param string $field        Meta Key of the field.
	 * @param mixed  $value        Value(s) of the field.
	 * @param string $filter_type  Filter type.
	 * @param bool   $is_default   Is default filter.
	 *
	 * @return bool
	 */
	public function handle_filter_meta_sql( $skip_default, $um_mdm, $field, $value, $filter_type, $is_default ) {
		global $wpdb;

		if ( defined( 'DOING_AJAX' ) && DOING_AJAX
			&& UM()->options()->get( 'members_page' )
			&& UM()->options()->get( 'um_optimize_members' )
			&& false === $skip_default
			&& isset( $_POST['directory_id'] )
			&& check_ajax_referer( 'um-directory-' . sanitize_key( $_POST['directory_id'] ), false, false ) ) {

			$alias        = 'umm_' . $field;
			$skip_default = true;

			switch ( $filter_type ) {

				default:
					$skip_default = false;
					break;

				case 'text':
					$compare = apply_filters( 'um_members_directory_filter_text', '=', $field );
					$value   = apply_filters( 'um_members_directory_filter_text_meta_value', trim( stripslashes( $value ) ), $field );

					$um_mdm->joins[] = $wpdb->prepare(
						'INNER JOIN %i AS %i ON ( %i.user_id = u.ID AND %i.um_key = %s )',
						$wpdb->prefix . 'um_metadata',
						$alias,
						$alias,
						$alias,
						$field
					);

					$um_mdm->where_clauses[] = $wpdb->prepare(
						"%i.um_key = %s AND %i.um_value {$compare} %s",
						$alias,
						$field,
						$alias,
						$value
					);

					if ( ! $is_default ) {
						$um_mdm->custom_filters_in_query[ $field ] = $value;
					}
					break;

				case 'select':
					if ( ! is_array( $value ) ) {
						$value = array( $value );
					}

					$values_array = array();
					foreach ( $value as $single_val ) {
						$single_val = trim( stripslashes( $single_val ) );

						$values_array[] = $wpdb->prepare(
							'%i.um_value = %s',
							$alias,
							$single_val
						);
						$values_array[] = $wpdb->prepare(
							'%i.um_value LIKE %s',
							$alias,
							'%' . $single_val . '%'
						);
						$values_array[] = $wpdb->prepare(
							'%i.um_value LIKE %s',
							$alias,
							'%' . serialize( (string) $single_val ) . '%'
						);

						if ( is_numeric( $single_val ) ) {
							$values_array[] = $wpdb->prepare(
								'%i.um_value LIKE %s',
								$alias,
								'%' . serialize( (int) $single_val ) . '%'
							);
						}
					}
					$values = implode( ' OR ', $values_array );

					$um_mdm->joins[] = $wpdb->prepare(
						'INNER JOIN %i AS %i ON ( %i.user_id = u.ID AND %i.um_key = %s )',
						$wpdb->prefix . 'um_metadata',
						$alias,
						$alias,
						$alias,
						$field
					);

					$um_mdm->where_clauses[] = $wpdb->prepare(
						"( %i.um_key = %s AND ( {$values} ) )",
						$alias,
						$field
					);

					if ( ! $is_default ) {
						$um_mdm->custom_filters_in_query[ $field ] = $value;
					}
					break;

				case 'slider':
					$min = min( $value );
					$max = max( $value );

					$um_mdm->joins[] = $wpdb->prepare(
						'INNER JOIN %i AS %i ON ( %i.user_id = u.ID AND %i.um_key = %s )',
						$wpdb->prefix . 'um_metadata',
						$alias,
						$alias,
						$alias,
						$field
					);

					$um_mdm->where_clauses[] = $wpdb->prepare(
						'( %i.um_key = %s AND %i.um_value BETWEEN %d AND %d )',
						$alias,
						$field,
						$alias,
						$min,
						$max
					);

					if ( ! $is_default ) {
						$um_mdm->custom_filters_in_query[ $field ] = $value;
					}
					break;

				case 'datepicker':
					$offset = 0;
					if ( ! $is_default ) {
						if ( isset( $_POST['gmt_offset'] ) && is_numeric( $_POST['gmt_offset'] ) ) {
							$offset = (int) $_POST['gmt_offset'];
						}
					} else {
						$gmt_offset = get_post_meta( $directory_data['form_id'], '_um_search_filters_gmt', true );
						if ( is_numeric( $gmt_offset ) ) {
							$offset = (int) $gmt_offset;
						}
					}

					$from_time = (int) min( $value ) + ( $offset * HOUR_IN_SECONDS );
					$to_time   = (int) max( $value ) + ( $offset * HOUR_IN_SECONDS ) + DAY_IN_SECONDS - 1;
					$from_date = gmdate( 'Y/m/d', $from_time );
					$to_date   = gmdate( 'Y/m/d', $to_time );

					$um_mdm->joins[] = $wpdb->prepare(
						'INNER JOIN %i AS %i ON ( %i.user_id = u.ID AND %i.um_key = %s )',
						$wpdb->prefix . 'um_metadata',
						$alias,
						$alias,
						$alias,
						$field
					);

					$um_mdm->where_clauses[] = $wpdb->prepare(
						'( %i.um_key = %s AND %i.um_value BETWEEN %s AND %s )',
						$alias,
						$field,
						$alias,
						$from_date,
						$to_date
					);

					if ( ! $is_default ) {
						$um_mdm->custom_filters_in_query[ $field ] = array( $from_date, $to_date );
					}
					break;

				case 'timepicker':
					$um_mdm->joins[] = $wpdb->prepare(
						'INNER JOIN %i AS %i ON ( %i.user_id = u.ID AND %i.um_key = %s )',
						$wpdb->prefix . 'um_metadata',
						$alias,
						$alias,
						$alias,
						$field
					);

					if ( $value[0] === $value[1] ) {
						$um_mdm->where_clauses[] = $wpdb->prepare(
							'( %i.um_key = %s AND %i.um_value = %s )',
							$alias,
							$field,
							$alias,
							$value[0]
						);
					} else {
						$um_mdm->where_clauses[] = $wpdb->prepare(
							'( %i.um_key = %s AND CAST( %i.um_value AS TIME ) BETWEEN %s AND %s )',
							$alias,
							$field,
							$alias,
							$value[0],
							$value[1]
						);
					}

					if ( ! $is_default ) {
						$um_mdm->custom_filters_in_query[ $field ] = $value;
					}
					break;
			}
		}

		return $skip_default;
	}
}
