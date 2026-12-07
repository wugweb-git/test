<?php
/**
 * Plugin Name: Wugweb media host: cdn.wugweb.com
 * Description: Serves R2 media from https://cdn.wugweb.com (R2 custom domain on the same bucket, wugweb-assets, connected 7 Dec 2026) instead of the rate-limited r2.dev address. Only the host changes; every object path stays the same, so every file maps one to one. The theme and stored content keep their r2.dev addresses; this rewrites them in the page sent to the browser, in REST and feed output too. Remove this file to go back.
 */
defined('ABSPATH') || exit;

if (!defined('WUGWEB_CDN_FROM')) { define('WUGWEB_CDN_FROM', 'https://pub-39ad1d03baec440faf48303be95c3782.r2.dev'); }
if (!defined('WUGWEB_CDN_TO')) { define('WUGWEB_CDN_TO', 'https://cdn.wugweb.com'); }

/** Rewrite the r2.dev host, plain and JSON-escaped (https:\/\/pub-...). */
function wugweb_cdn_rewrite($s) {
	if (!is_string($s) || $s === '' || strpos($s, 'r2.dev') === false) {
		return $s;
	}
	$from_json = str_replace('/', '\/', WUGWEB_CDN_FROM);
	$to_json   = str_replace('/', '\/', WUGWEB_CDN_TO);
	return str_replace(array(WUGWEB_CDN_FROM, $from_json), array(WUGWEB_CDN_TO, $to_json), $s);
}

// Front end pages and feeds: rewrite the finished output.
add_action('template_redirect', function () {
	if (is_admin()) {
		return;
	}
	ob_start('wugweb_cdn_rewrite');
}, 0);

// REST responses (block editor previews, headless reads).
add_filter('rest_post_dispatch', function ($response) {
	if ($response instanceof WP_REST_Response) {
		$data = $response->get_data();
		$json = wp_json_encode($data);
		if (is_string($json) && strpos($json, 'r2.dev') !== false) {
			$new = json_decode(wugweb_cdn_rewrite($json), true);
			if ($new !== null) {
				$response->set_data($new);
			}
		}
	}
	return $response;
}, 99);
