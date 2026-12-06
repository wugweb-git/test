<?php
/**
 * Wugweb error page for test.wugweb.com (wp-content/php-error.php): shown instead of WordPress's default page
 * when PHP stops with a fatal error. Replaces the Animal Writes copy (owner, 6 Dec 2026).
 *
 * Source: test repo dropins/php-error.php; deployed by hand over SSH. WordPress may be half-loaded when this runs,
 * so the page is self-contained: no WordPress functions, no scripts, no tracking; only the theme's own static
 * font file and logo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// wp-admin and the login page keep WordPress's own page (it tells administrators about recovery mode), and API,
// Ajax and JSON requests keep WordPress's own error response.
$ww_core_page = ( function_exists( 'is_protected_endpoint' ) && is_protected_endpoint() )
	|| ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() )
	|| ( defined( 'REST_REQUEST' ) && REST_REQUEST )
	|| ( function_exists( 'wp_is_json_request' ) && wp_is_json_request() )
	|| ( function_exists( 'wp_is_jsonp_request' ) && wp_is_jsonp_request() )
	|| ( function_exists( 'wp_is_xml_request' ) && wp_is_xml_request() );
if ( $ww_core_page && isset( $this, $error, $handled ) && $this instanceof WP_Fatal_Error_Handler ) {
	$this->display_default_error_template( $error, $handled );
	return;
}

// Drop whatever part of the page was already buffered.
while ( ob_get_level() > 0 ) {
	$ww_ob = ob_get_status();
	if ( empty( $ww_ob['flags'] ) || ! ( $ww_ob['flags'] & PHP_OUTPUT_HANDLER_REMOVABLE ) || ! ob_end_clean() ) {
		break;
	}
}

if ( ! headers_sent() ) {
	http_response_code( 500 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'Cache-Control: no-cache, no-store, must-revalidate, max-age=0' );
	header( 'Expires: Wed, 11 Jan 1984 05:00:00 GMT' );
	header( 'X-LiteSpeed-Cache-Control: no-cache' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	header_remove( 'Last-Modified' );
	header_remove( 'ETag' );
}
?>
<!DOCTYPE html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="dark">
<title>Something went wrong | Wugweb</title>
<style>
/* Copied from the wugweb-kits theme tokens: this page loads before WordPress, so it cannot read them. */
:root{color-scheme:dark;--bg:#050505;--surface:#1A1A1A;--fg:#FFFFFF;--fg-muted:rgba(255,255,255,.7);--line:rgba(255,255,255,.12);--accent:#FFBE1A;--on-accent:#050505;--radius:12px;--radius-full:9999px;--gap:16px}
@font-face{font-family:"Inter Tight";font-style:normal;font-weight:400 700;font-display:swap;src:url("/wp-content/themes/wugweb-kits/assets/fonts/inter-tight-normal-latin.woff2") format("woff2")}
*{box-sizing:border-box}
html,body{height:100%}
body{margin:0;background:var(--bg);color:var(--fg);font:400 1rem/1.6 "Inter Tight",system-ui,-apple-system,"Segoe UI",sans-serif;display:flex;flex-direction:column}
a{color:inherit}
header{padding:calc(var(--gap)*1.5) var(--gap)}
header img{display:block;width:120px;height:auto}
main{flex:1;display:flex;align-items:center;padding:var(--gap)}
.wrap{width:100%;max-width:720px;margin:0 auto;position:relative;isolation:isolate}
.code{position:absolute;inset:-.35em auto auto -.05em;z-index:-1;margin:0;font-size:clamp(7rem,30vw,16rem);font-weight:700;line-height:1;color:transparent;-webkit-text-stroke:1px var(--line);pointer-events:none}
h1{margin:0 0 calc(var(--gap)*.75);font-size:clamp(2rem,1.5rem + 2vw,3rem);font-weight:700;line-height:1.08;letter-spacing:-.03em}
.lede{margin:0 0 calc(var(--gap)*2);max-width:52ch;color:var(--fg-muted);font-size:1.0625rem}
.actions{display:flex;flex-wrap:wrap;gap:calc(var(--gap)*.75)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:0 24px;border-radius:var(--radius-full);font-weight:600;text-decoration:none;transition:background-color .15s ease-out}
.btn-primary{background:var(--accent);color:var(--on-accent)}
.btn-primary:hover{background:color-mix(in srgb,var(--accent) 85%,#fff)}
.btn-ghost{background:var(--surface);color:var(--fg);box-shadow:inset 0 0 0 1px var(--line)}
.btn-ghost:hover{background:color-mix(in srgb,var(--surface) 85%,#fff)}
.btn:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
.note{margin:calc(var(--gap)*2) 0 0;color:var(--fg-muted);font-size:.875rem}
@media (max-width:479px){.actions .btn{flex:1 1 100%}}
@media (prefers-reduced-motion:reduce){.btn{transition:none}}
</style>
</head>
<body>
<header><a href="/" aria-label="Wugweb home"><img src="/wp-content/themes/wugweb-kits/assets/brand/logo-large.svg" alt="Wugweb" width="149" height="54"></a></header>
<main>
<div class="wrap">
<p class="code" aria-hidden="true">500</p>
<h1>Something went wrong on our end.</h1>
<p class="lede">The page could not load. It is a problem on our side, not with anything you did. Try again in a moment.</p>
<div class="actions">
<a class="btn btn-primary" href="">Try again</a>
<a class="btn btn-ghost" href="/">Back to Home</a>
</div>
<p class="note">If it keeps happening, email us at <a href="mailto:hello@wugweb.com">hello@wugweb.com</a>.</p>
</div>
</main>
</body>
</html>
