<?php
/**
 * Styles lock (owner, 9 Dec 2026): Site Editor Styles (the wp_global_styles post) cannot be saved, reset or deleted,
 * from the editor, the REST API or code. theme.json is read-only on the server. To change either on purpose,
 * remove this file's require in functions.php and chmod theme.json back to 644, with the owner's yes.
 */
defined('ABSPATH') || exit;

add_filter('rest_pre_dispatch', function ($result, $server, $request) {
    if ('GET' !== $request->get_method() && 0 === strpos($request->get_route(), '/wp/v2/global-styles')) {
        return new WP_Error('wugweb_styles_locked', __('Styles are locked by the site owner.', 'wugweb-kits'), array('status' => 403));
    }
    return $result;
}, 10, 3);

add_filter('wp_insert_post_empty_content', function ($maybe_empty, $postarr) {
    return ('wp_global_styles' === ($postarr['post_type'] ?? '') && !empty($postarr['ID'])) ? true : $maybe_empty;
}, 10, 2);

add_filter('pre_delete_post', function ($delete, $post) {
    return ($post instanceof WP_Post && 'wp_global_styles' === $post->post_type) ? false : $delete;
}, 10, 2);
