<?php
/**
 * Contact enquiry: receives the contact-form block's POST, checks it and hands it to Fluent Forms (entries, emails),
 * then sends the visitor on.
 * Mirrors the Astro /api/contact route: name, valid email and a message of 20+ characters are required,
 * a hidden "website" field catches bots, and a failed save shows the failure panel on Contact instead of a false thank-you.
 */
defined( 'ABSPATH' ) || exit;

const WUGWEB_CONTACT_MIN_MESSAGE = 20;

/**
 * The Fluent Forms contact form is the source for the form's wording and options (edit it in Fluent Forms):
 * per field name: label, placeholder, required, options (value => label). Empty when Fluent Forms is missing.
 */
function wugweb_ff_fields( $form_id ) {
	static $cache = array();
	if ( isset( $cache[ $form_id ] ) ) { return $cache[ $form_id ]; }
	global $wpdb;
	$out = array();
	$table = $wpdb->prefix . 'fluentform_forms';
	$json = $form_id ? $wpdb->get_var( $wpdb->prepare( "SELECT form_fields FROM {$table} WHERE id = %d", $form_id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery,WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$data = $json ? json_decode( $json, true ) : null;
	$walk = function ( $fields ) use ( &$walk, &$out ) {
		foreach ( (array) $fields as $f ) {
			if ( ! empty( $f['columns'] ) ) { foreach ( $f['columns'] as $c ) { $walk( $c['fields'] ?? array() ); } continue; }
			$name = $f['attributes']['name'] ?? '';
			if ( '' === $name ) { continue; }
			$opts = array();
			foreach ( (array) ( $f['settings']['advanced_options'] ?? array() ) as $o ) { if ( isset( $o['value'] ) ) { $opts[ (string) $o['value'] ] = (string) ( $o['label'] ?? $o['value'] ); } }
			$out[ $name ] = array(
				'label'       => wp_strip_all_tags( (string) ( $f['settings']['label'] ?? '' ) ),
				'placeholder' => (string) ( $f['attributes']['placeholder'] ?? '' ),
				'required'    => ! empty( $f['settings']['validation_rules']['required']['value'] ),
				'options'     => $opts,
			);
		}
	};
	if ( is_array( $data ) ) { $walk( $data['fields'] ?? array() ); }
	return $cache[ $form_id ] = $out;
}

/** The six pillars (top-level Services terms, in pillar order) as slug => name. The contact form maps its pillar choices to these. */
function wugweb_contact_pillars() {
	$out = array();
	foreach ( (array) get_terms( array( 'taxonomy' => 'services', 'parent' => 0, 'hide_empty' => false, 'orderby' => 'term_id', 'order' => 'ASC' ) ) as $t ) {
		if ( $t instanceof WP_Term ) { $out[ $t->slug ] = html_entity_decode( $t->name, ENT_QUOTES ); }
	}
	return $out ? $out : array( 'strategy' => 'Strategy', 'brand' => 'Brand', 'experience' => 'Experience', 'engineering' => 'Engineering', 'growth' => 'Growth', 'operations' => 'Operations' );
}

/** Allowed values: pillars from Services; budget and timeline from the Fluent Forms contact form (the values it stores). */
function wugweb_contact_options() {
	$ff = wugweb_ff_fields( wugweb_ff_form_id( 'contact' ) );
	$keys = function ( $name, $fallback ) use ( $ff ) { return ! empty( $ff[ $name ]['options'] ) ? array_keys( $ff[ $name ]['options'] ) : $fallback; };
	return array(
		'interests' => array_values( wugweb_contact_pillars() ),
		'budget'    => $keys( 'budget', array( '<$5K', '$5K - $15K', '$15K - $35K', '$35K+' ) ),
		'timeline'  => $keys( 'timeline', array( 'ASAP (< 1 month)', '1 - 3 months', '3 - 6 months', 'Exploring / Planning' ) ),
	);
}

/** The contact block's settings as saved on the contact page (offices, steps), with the block defaults. Used by the schema too. */
function wugweb_contact_settings() {
	static $s = null;
	if ( null !== $s ) { return $s; }
	$type = WP_Block_Type_Registry::get_instance()->get_registered( 'wugweb/contact-form' );
	$s = array();
	foreach ( (array) ( $type ? $type->attributes : array() ) as $k => $a ) { if ( array_key_exists( 'default', $a ) ) { $s[ $k ] = $a['default']; } }
	$page = get_page_by_path( 'contact-us' );
	if ( $page ) {
		$find = function ( $blocks ) use ( &$find ) { foreach ( $blocks as $b ) { if ( 'wugweb/contact-form' === $b['blockName'] ) { return $b['attrs']; } $r = $find( $b['innerBlocks'] ?? array() ); if ( null !== $r ) { return $r; } } return null; };
		$attrs = $find( parse_blocks( $page->post_content ) );
		if ( is_array( $attrs ) ) { $s = array_merge( $s, $attrs ); }
	}
	return $s;
}

/** Read and validate the POST. Returns array( fields, problems ). */
function wugweb_contact_read( array $src ) {
	$opt = wugweb_contact_options();
	$pick = function ( $v, $allowed ) { $raw = trim( (string) $v ); return in_array( $raw, $allowed, true ) ? $raw : ''; }; // Whitelist on raw value: sanitize_text_field() turns '<$5K' into '&lt;$5K' and breaks exact match.
	$interests = array();
	foreach ( (array) ( $src['interests'] ?? array() ) as $i ) { $i = $pick( wp_unslash( (string) $i ), $opt['interests'] ); if ( $i ) { $interests[] = $i; } }
	$f = array(
		'name'       => trim( sanitize_text_field( wp_unslash( $src['name'] ?? '' ) ) ),
		'company'    => sanitize_text_field( wp_unslash( $src['company'] ?? '' ) ),
		'email'      => trim( sanitize_email( wp_unslash( $src['email'] ?? '' ) ) ),
		'phone'      => sanitize_text_field( wp_unslash( $src['phone'] ?? '' ) ),
		'topic'      => trim( sanitize_textarea_field( wp_unslash( $src['topic'] ?? '' ) ) ),
		'budget'     => $pick( wp_unslash( $src['budget'] ?? '' ), $opt['budget'] ),
		'timeline'   => $pick( wp_unslash( $src['timeline'] ?? '' ), $opt['timeline'] ),
		'interests'  => array_values( array_unique( $interests ) ),
		'newsletter' => ( 'yes' === ( $src['newsletter'] ?? '' ) ),
	);
	$problems = array();
	if ( '' === $f['name'] ) { $problems[] = 'missing-name'; }
	if ( ! is_email( $f['email'] ) ) { $problems[] = 'invalid-email'; }
	if ( mb_strlen( $f['topic'] ) < WUGWEB_CONTACT_MIN_MESSAGE ) { $problems[] = 'message-too-short'; }
	// Any other field marked required in the Fluent Forms contact form.
	foreach ( wugweb_ff_fields( wugweb_ff_form_id( 'contact' ) ) as $name => $fd ) {
		if ( empty( $fd['required'] ) || in_array( $name, array( 'name', 'email', 'topic', 'newsletter' ), true ) || ! array_key_exists( $name, $f ) ) { continue; }
		if ( array() === $f[ $name ] || '' === $f[ $name ] ) { $problems[] = 'missing-' . $name; }
	}
	return array( $f, $problems );
}

/**
 * Fluent Forms is where every enquiry and signup lands (entries, notifications, integrations).
 * The page markup and this handler's checks stay as they are; the validated fields are handed to Fluent Forms'
 * own submit endpoint, so its full pipeline runs. Form ids: option wugweb_ff_{contact|newsletter}, default 3 and 2.
 */
function wugweb_ff_form_id( $which ) {
	$defaults = array( 'contact' => 3, 'newsletter' => 2 );
	return (int) get_option( 'wugweb_ff_' . $which, $defaults[ $which ] ?? 0 );
}
function wugweb_ff_submit( $form_id, array $data ) {
	if ( ! $form_id ) { return false; }
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$res = wp_remote_post( admin_url( 'admin-ajax.php' ), array(
		'timeout' => 20,
		'headers' => array( 'X-Wugweb-Client-IP' => $ip, 'X-Wugweb-Client-Sig' => hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ) ),
		'body'    => array( 'action' => 'fluentform_submit', 'form_id' => $form_id, 'data' => http_build_query( $data ) ),
	) );
	if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		error_log( 'fluent forms submit failed: ' . ( is_wp_error( $res ) ? $res->get_error_message() : wp_remote_retrieve_response_code( $res ) . ' ' . substr( wp_remote_retrieve_body( $res ), 0, 200 ) ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		return false;
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	return is_array( $body ) && ! empty( $body['success'] );
}

/**
 * The loopback to Fluent Forms arrives from the server itself, so Fluent Forms would record the server's address.
 * Restore the visitor's address for that one request, only when the signature (made with the site's own salt) checks out.
 */
add_action( 'init', function () {
	if ( empty( $_SERVER['HTTP_X_WUGWEB_CLIENT_IP'] ) || empty( $_SERVER['HTTP_X_WUGWEB_CLIENT_SIG'] ) ) { return; }
	$ip  = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WUGWEB_CLIENT_IP'] ) );
	$sig = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_WUGWEB_CLIENT_SIG'] ) );
	if ( filter_var( $ip, FILTER_VALIDATE_IP ) && hash_equals( hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) ), $sig ) ) {
		$_SERVER['REMOTE_ADDR'] = $ip;
	}
}, 0 );

function wugweb_contact_handle() {
	// Sent in the background by the form's script (wg_inline=1): answer with JSON and the block shows the result in place.
	$inline = ! empty( $_POST['wg_inline'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$done = function ( $state, $redirect, $extra = array() ) use ( $inline ) { if ( $inline ) { wp_send_json( array_merge( array( 'state' => $state ), $extra ), 200 ); } wp_safe_redirect( $redirect ); exit; };
	$home = home_url( '/' );
	$back = home_url( '/contact-us/' );
	// Success and failure are states of the form, not pages (owner, 18 Dec 2026): without JavaScript the visitor comes back to Contact and the form shows its panel.
	$sent = add_query_arg( 'cf', 'sent', $back ) . '#enquiry';
	// Bots fill the hidden field; answer as if it worked so they learn nothing.
	if ( ! empty( $_POST['website'] ) ) { $done( 'success', $sent ); }
	// Fast scripted posts (the page stamps the load time; no stamp = no JS, allowed).
	$ts = isset( $_POST['wg_ts'] ) ? (int) $_POST['wg_ts'] : 0;
	if ( $ts && ( time() * 1000 - $ts ) < 2500 ) { $done( 'success', $sent ); }
	// Five a day per address is plenty for a real person.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'wg_cf_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) { $done( 'rate', add_query_arg( 'cf', 'rate', $back ) . '#enquiry' ); }

	list( $f, $problems ) = wugweb_contact_read( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification -- public form on a cached page; honeypot, timing and rate limit instead
	if ( $problems ) {
		if ( $inline ) { wp_send_json( array( 'state' => 'invalid', 'problems' => $problems ), 200 ); }
		$token = wp_generate_password( 12, false );
		set_transient( 'wg_cfv_' . $token, $f, 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( array( 'cf' => implode( ',', $problems ), 'cft' => $token ), $back ) . '#enquiry' );
		exit;
	}

	set_transient( $key, $n + 1, DAY_IN_SECONDS );
	$ok = wugweb_ff_submit( wugweb_ff_form_id( 'contact' ), array(
		'name' => $f['name'], 'company' => $f['company'], 'email' => $f['email'], 'phone' => $f['phone'], 'topic' => $f['topic'],
		'budget' => $f['budget'], 'timeline' => $f['timeline'], 'interests' => $f['interests'], 'newsletter' => $f['newsletter'] ? array( 'yes' ) : array(),
	) );
	if ( ! $ok ) { $ftoken = wp_generate_password( 12, false ); set_transient( 'wg_cfv_' . $ftoken, $f, 15 * MINUTE_IN_SECONDS ); $done( 'error', add_query_arg( array( 'cf' => 'failed', 'cft' => $ftoken ), $back ) . '#enquiry' ); }
	do_action( 'wugweb_contact_submitted', $f, 0 );
	$done( 'success', $sent );
}
add_action( 'admin_post_nopriv_wugweb_contact', 'wugweb_contact_handle' );
add_action( 'admin_post_wugweb_contact', 'wugweb_contact_handle' );

/** Newsletter signup (the "nl-form" forms): validate the address, then Fluent Forms stores it. Back to the page with ?nl=ok|fail. */
function wugweb_subscribe_handle() {
	$back = wp_get_referer() ?: home_url( '/' );
	$back = remove_query_arg( 'nl', $back );
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'wg_nl_' . md5( $ip );
	$n    = (int) get_transient( $key );
	$mail = trim( sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification -- public form on a cached page; rate limit instead
	if ( ! is_email( $mail ) || $n >= 10 ) { wp_safe_redirect( add_query_arg( 'nl', 'fail', $back ) ); exit; }
	set_transient( $key, $n + 1, DAY_IN_SECONDS );
	$ok = wugweb_ff_submit( wugweb_ff_form_id( 'newsletter' ), array( 'email' => $mail ) );
	wp_safe_redirect( add_query_arg( 'nl', $ok ? 'ok' : 'fail', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_wugweb_subscribe', 'wugweb_subscribe_handle' );
add_action( 'admin_post_wugweb_subscribe', 'wugweb_subscribe_handle' );
/** Contact page JSON-LD: Rank Math maps slug 'contact' to ContactPage, so 'contact-us' falls back to WebPage. Type it ContactPage here (theme filter, no vendor edit). */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( is_admin() || ! is_page( 'contact-us' ) || ! is_array( $data ) ) { return $data; }
	$fix = function ( array $node ) {
		if ( ( $node['@type'] ?? '' ) === 'WebPage' ) { $node['@type'] = 'ContactPage'; }
		return $node;
	};
	foreach ( $data as $k => $node ) {
		if ( is_array( $node ) && isset( $node['@type'] ) ) { $data[ $k ] = $fix( $node ); }
	}
	if ( isset( $data['@graph'] ) && is_array( $data['@graph'] ) ) {
		$data['@graph'] = array_map( function ( $n ) use ( $fix ) { return is_array( $n ) ? $fix( $n ) : $n; }, $data['@graph'] );
	}
	return $data;
}, 1000 );

/** Status line for the nl-form forms after the redirect. Success copy comes from Fluent Forms Confirmation settings (Form 2 by default). */
function wugweb_subscribe_status() {
	$v = isset( $_GET['nl'] ) ? sanitize_key( wp_unslash( $_GET['nl'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	if ( 'ok' === $v ) {
		$s = function_exists( 'wugweb_ff_form_settings' ) ? wugweb_ff_form_settings( wugweb_ff_form_id( 'newsletter' ) ) : array();
		$msg = trim( wp_strip_all_tags( (string) ( $s['confirmation']['messageToShow'] ?? '' ) ) );
		if ( '' === $msg ) { $msg = 'Thanks, you are subscribed.'; }
		return '<p class="nl-status" role="status">' . esc_html( $msg ) . '</p>';
	}
	if ( 'fail' === $v ) { return '<p class="nl-status" role="alert">' . esc_html( 'That did not go through. Check the address and try again.' ) . '</p>'; }
	return '';
}

/** The newsletter signup form shared by blog-cards and article-share-newsletter: field placeholder/required and button label sync from Fluent Forms newsletter form. */
function wugweb_nl_form_html( $form_class = 'nl-form' ) {
	$fid = wugweb_ff_form_id( 'newsletter' );
	$ff  = function_exists( 'wugweb_ff_fields' ) ? wugweb_ff_fields( $fid ) : array();
	$f   = (array) ( $ff['email'] ?? array() );
	$raw_ph = (string) ( $f['placeholder'] ?? '' );
	$ph = ( '' !== $raw_ph && 0 !== strcasecmp( 'Your Email Address', $raw_ph ) ) ? $raw_ph : 'you@company.com'; // FF's factory placeholder falls back to site wording
	$req_attr = ! isset( $f['required'] ) || ! empty( $f['required'] ) ? ' required' : '';
	$aria = ! empty( $f['label'] ) ? (string) $f['label'] : 'Email address';
	$ui = function_exists( 'wugweb_ff_submit_ui' ) ? wugweb_ff_submit_ui( $fid ) : array();
	$btn = (string) ( $ui['buttonText'] ?? '' );
	if ( '' === $btn || 0 === strcasecmp( 'Submit Form', $btn ) ) { $btn = 'Subscribe'; }
	$h = '<form class="' . esc_attr( $form_class ) . '" method="POST" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">'
		. '<input type="hidden" name="action" value="wugweb_subscribe">'
		. '<input type="email" name="email" aria-label="' . esc_attr( $aria ) . '" placeholder="' . esc_attr( $ph ) . '"' . $req_attr . ' autocomplete="email" class="nl-input">'
		. '<button type="submit" class="btn btn-solid">' . esc_html( $btn ) . '</button></form>';
	return $h . wugweb_subscribe_status();
}

/** Fluent Forms formSettings (confirmation, layout, restrictions) from Fluent Forms' own meta store via its Helper. Cached per form. */
function wugweb_ff_form_settings( $form_id ) {
    static $cache = array();
    $form_id = (int) $form_id;
    if ( isset( $cache[ $form_id ] ) ) { return $cache[ $form_id ]; }
    $val = class_exists( '\FluentForm\App\Helpers\Helper' ) ? \FluentForm\App\Helpers\Helper::getFormMeta( $form_id, 'formSettings', array() ) : array();
    if ( is_string( $val ) ) { $d = json_decode( $val, true ); $val = is_array( $d ) ? $d : array(); }
    return $cache[ $form_id ] = is_array( $val ) ? $val : array();
}

/** Fluent Forms editor submit-button settings and appearance settings, cached per form. */
function wugweb_ff_submit_ui( $form_id ) {
    static $cache = array();
    $form_id = (int) $form_id;
    if ( isset( $cache[ $form_id ] ) ) { return $cache[ $form_id ]; }
    $row = function_exists( 'wpFluent' ) ? wpFluent()->table( 'fluentform_forms' )->where( 'id', $form_id )->first() : null;
    $ff  = $row && ! empty( $row->form_fields ) ? json_decode( $row->form_fields, true ) : array();
    $btn = is_array( $ff ) ? (array) ( $ff['submitButton']['settings'] ?? array() ) : array();
    $ap  = $row && ! empty( $row->appearance_settings ) ? json_decode( $row->appearance_settings, true ) : array();
    $style = class_exists( '\FluentForm\App\Helpers\Helper' ) ? \FluentForm\App\Helpers\Helper::getFormMeta( $form_id, '_ff_selected_style', '' ) : '';
    return $cache[ $form_id ] = array(
        'buttonText'    => (string) ( $btn['button_ui']['text'] ?? '' ),
        'helpMessage'   => (string) ( $btn['help_message'] ?? '' ),
        'appearance'    => is_array( $ap ) ? $ap : array(),
        'selectedStyle' => is_string( $style ) ? $style : '',
    );
}
