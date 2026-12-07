<?php
/**
 * Plugin Name: Wugweb media hold
 * Description: No media is deleted on this site until the owner decides (owner, 8 Dec 2026). Every attachment delete is refused, from wp-admin, plugins, cron and WP-CLI alike, so the files in the library and their R2 copies stay. To delete on purpose later, define WUGWEB_ALLOW_MEDIA_DELETE as true in wp-config.php for that one job, or remove this file.
 */
defined('ABSPATH') || exit;

add_filter('pre_delete_attachment', function ($delete, $post) {
	if (defined('WUGWEB_ALLOW_MEDIA_DELETE') && WUGWEB_ALLOW_MEDIA_DELETE) {
		return $delete;
	}
	return false; // a non-null value stops wp_delete_attachment() before anything is removed
}, 1, 2);

// Hide the delete links in the media library so nobody is offered an action that will not run.
add_filter('media_row_actions', function ($actions) {
	if (!(defined('WUGWEB_ALLOW_MEDIA_DELETE') && WUGWEB_ALLOW_MEDIA_DELETE)) {
		unset($actions['delete'], $actions['trash']);
	}
	return $actions;
}, 99);
