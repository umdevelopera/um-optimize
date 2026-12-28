<?php
/**
 * Optimize the Real-time Notifications extension.
 *
 * @package um_ext\um_optimize\integrations
 */

defined( 'ABSPATH' ) || exit;
if ( ! defined( 'UM_NOTIFICATIONS_VERSION' ) ) {
	return;
}

/**
 * Add assets that should not be dequeued.
 *
 * @param array $not_dequeue An array of assets that should not be dequeued.
 * @return array
 */
function um_optimize_notifications_not_dequeue( $not_dequeue ) {
	if ( is_user_logged_in() ) {
		if ( class_exists( 'um_ext\um_notifications\core\Notifications_Main_API' ) ) {
			$count = UM()->Notifications_API()->api()->unread_count();
		} elseif ( class_exists( 'um_ext\um_notifications\common\Notifications' ) ) {
			$count = UM()->Notifications()->common()->notifications()->unread_count();
		}
		if ( ! empty( $count ) || UM()->options()->get( 'notification_icon_visibility' ) ) {
			array_push( $not_dequeue, 'um_notifications' );
		}
	}
	return $not_dequeue;
}
add_filter( 'um_optimize_not_dequeue', 'um_optimize_notifications_not_dequeue', 10 );
