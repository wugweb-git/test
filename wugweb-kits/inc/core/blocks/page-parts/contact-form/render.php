<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Contact Form: the enquiry form and the offices / how-we-collaborate sidebar. Posts to admin-post.php, see includes/contact-submit.php. */
// Wording and options come from the Fluent Forms contact form (edit them there); pillars from the six Services pillars; the rest from this block's settings.
$opt = wugweb_contact_options();
$ff  = wugweb_ff_fields( wugweb_ff_form_id( 'contact' ) );
$a = $attributes;
// Object settings are merged over their block.json defaults, so a saved block that holds only some keys keeps the rest.
$cf_defaults = WP_Block_Type_Registry::get_instance()->get_registered( 'wugweb/contact-form' )->attributes;
$cf_obj = function ( $key ) use ( $a, $cf_defaults ) { return wp_parse_args( (array) ( $a[ $key ] ?? array() ), (array) ( $cf_defaults[ $key ]['default'] ?? array() ) ); };
$ft = $cf_obj( 'fieldText' ); // fallback labels and placeholders when Fluent Forms has none
$st = $cf_obj( 'sentenceText' ); // the words of the sentence layout
// Fluent Forms wording first; the block's fieldText setting when Fluent Forms has none.
$fl  = function ( $name, $key ) use ( $ff, $ft ) { $x = $ff[ $name ][ $key ] ?? ''; return '' !== $x ? $x : (string) ( $ft[ $name ][ $key ] ?? '' ); };
$req = function ( $name ) use ( $ff ) { return isset( $ff[ $name ]['required'] ) ? ! empty( $ff[ $name ]['required'] ) : in_array( $name, array( 'name', 'email', 'topic' ), true ); }; // Required flags sync from Fluent Forms editor.
$star = '<span class="cf-req" aria-hidden="true">*</span>';
$optlabel = function ( $name, $value ) use ( $ff ) { return $ff[ $name ]['options'][ $value ] ?? $value; };
$layout = 'sentence' === ( $a['layout'] ?? '' ) ? 'sentence' : 'sections';
$titles = array_values( (array) ( $a['sectionTitles'] ?? array() ) ) + array( '', '', '', '' );
// Synced from Fluent Forms form settings and editor (Confirmation message, label/asterisk placement, submit button label).
$ffs = function_exists( 'wugweb_ff_form_settings' ) ? wugweb_ff_form_settings( wugweb_ff_form_id( 'contact' ) ) : array();
$ff_ui = function_exists( 'wugweb_ff_submit_ui' ) ? wugweb_ff_submit_ui( wugweb_ff_form_id( 'contact' ) ) : array();
$conf = (array) ( $ffs['confirmation'] ?? array() );
$conf_msg = trim( (string) ( $conf['messageToShow'] ?? '' ) );
$ff_lay = (array) ( $ffs['layout'] ?? array() );
$label_place = (string) ( $ff_lay['labelPlacement'] ?? 'top' );
$ast_place = (string) ( $ff_lay['asteriskPlacement'] ?? 'asterisk-right' );
$ff_btn_text = (string) ( $ff_ui['buttonText'] ?? '' );
// Fluent Forms' untouched factory default is 'Submit Form'; keep the block's label until the owner sets a custom one in FF.
$submit_text = ( '' !== $ff_btn_text && 0 !== strcasecmp( 'Submit Form', $ff_btn_text ) ) ? $ff_btn_text : (string) ( $a['submitLabel'] ?? '' );
$slabel = function ( $name, $for ) use ( $fl, $req, $star, $ast_place ) {
	$txt = esc_html( $fl( $name, 'label' ) );
	$st  = $req( $name ) ? $star : '';
	$inner = ( 'asterisk-left' === $ast_place ) ? ( $st ? $st . ' ' . $txt : $txt ) : ( $txt . ( $st ? ' ' . $st : '' ) );
	return '<label for="' . esc_attr( $for ) . '">' . $inner . '</label>';
};

$pillar_text = (array) ( $a['pillarText'] ?? array() );
$pillar_icons = (array) ( $a['pillarIcons'] ?? array() ); // slug => Lucide icon name, set in this block's settings
$picon = array(); // pillar name => icon name
// Decorative Lucide icon from the shared sprite (wugweb_icon_svg in includes/icons.php); hidden from screen readers.
$ico = function ( $n ) { return wugweb_icon_svg( $n, 16, 'cf-icon' ); };
$pillars = array(); // value (the Services pillar name) => description
foreach ( wugweb_contact_pillars() as $slug => $name ) {
	$t = get_term_by( 'slug', $slug, 'services' );
	$picon[ $name ] = (string) ( $pillar_icons[ $slug ] ?? '' );
	$pillars[ $name ] = ! empty( $pillar_text[ $slug ] ) ? $pillar_text[ $slug ] : ( $t ? wp_strip_all_tags( $t->description ) : '' );
}
// A failed server check sends the visitor back with their answers (kept 15 minutes) and what to fix.
$v = array( 'name' => '', 'company' => '', 'email' => '', 'phone' => '', 'topic' => '', 'budget' => '', 'timeline' => '', 'interests' => array(), 'newsletter' => false );
$token = isset( $_GET['cft'] ) ? sanitize_key( wp_unslash( $_GET['cft'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
if ( $token ) { $saved = get_transient( 'wg_cfv_' . $token ); if ( is_array( $saved ) ) { $v = array_merge( $v, $saved ); } }
$flags = isset( $_GET['cf'] ) ? array_filter( explode( ',', sanitize_text_field( wp_unslash( $_GET['cf'] ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
// Every message the form shows is in this block's `messages` setting (block.json defaults), not typed here.
$m = $cf_obj( 'messages' );
$cmail = (string) ( $a['contactEmail'] ?? '' );
$msgs = array(
	'missing-name' => array( 'name', $m['missing-name'] ), 'invalid-email' => array( 'email', $m['invalid-email'] ),
	'message-too-short' => array( 'topic', sprintf( $m['message-too-short'], WUGWEB_CONTACT_MIN_MESSAGE ) ),
);
$rate_msg = sprintf( $m['rateText'], $cmail );
// Scope character counter (owner, 18 Dec 2026): wording from `messages`, the minimum from the field's data-min.
$tlen = mb_strlen( trim( (string) $v['topic'] ) );
$count_text = $tlen >= WUGWEB_CONTACT_MIN_MESSAGE ? (string) $m['countMet'] : strtr( (string) $m['countBelow'], array( '{count}' => (string) $tlen, '{min}' => (string) WUGWEB_CONTACT_MIN_MESSAGE ) );
$errs = array();
foreach ( $flags as $f1 ) {
	if ( isset( $msgs[ $f1 ] ) ) { $errs[ $msgs[ $f1 ][0] ] = $msgs[ $f1 ][1]; }
	elseif ( 0 === strpos( $f1, 'missing-' ) && isset( $ff[ substr( $f1, 8 ) ] ) ) { $errs[ substr( $f1, 8 ) ] = $m['required']; } // other fields marked required in Fluent Forms
}
$rate = in_array( 'rate', $flags, true );
// After a send without JavaScript the server returns here with cf=sent or cf=failed: the panel replaces the form, as it does in place.
$shown = in_array( 'sent', $flags, true ) ? 'success' : ( in_array( 'failed', $flags, true ) ? 'error' : '' );
// All fields stay visible and expanded (owner, 29 Dec 2026): no collapsible disclosure, no 'add more detail' option.
$e = function ( $k ) use ( $errs ) { return isset( $errs[ $k ] ) ? ' aria-invalid="true" aria-describedby="err-' . esc_attr( $k ) . '"' : ''; };
$err = function ( $k ) use ( $errs ) { return isset( $errs[ $k ] ) ? '<p class="field-error wb-icon-before wb-i-circle-alert" id="err-' . esc_attr( $k ) . '">' . esc_html( $errs[ $k ] ) . '</p>' : ''; };
$map = function ( $q ) { return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $q ); };
$pin = wugweb_icon_svg( 'map-pin', 16, 'item-icon' );
// Privacy link: the permalink of the page whose slug is set in privacySlug.
$privacy_slug = (string) ( $a['privacySlug'] ?? '' );
$privacy_page = '' !== $privacy_slug ? get_page_by_path( $privacy_slug ) : null;
$privacy_url = $privacy_page ? get_permalink( $privacy_page ) : home_url( '/' . $privacy_slug . '/' );
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core
?><div <?php echo get_block_wrapper_attributes( array( 'class' => 'contact-v2-body wrap is-' . $layout, 'id' => 'enquiry' ) ); ?>><div class="contact-v2-grid">
<div class="form-card">
<h2 class="sr-only" id="enquiry-heading"><?php echo esc_html( $a['formHeading'] ?? '' ); ?></h2>
<?php if ( $errs || $rate ) : ?><div class="form-alert" role="alert" tabindex="-1" data-form-alert><p><strong><?php echo esc_html( $rate ? $m['rateTitle'] : $m['alertTitle'] ); ?></strong> <?php echo esc_html( $rate ? $rate_msg : $m['alertText'] ); ?></p></div><?php endif; ?>
<form aria-labelledby="enquiry-heading" class="contact-form-v2<?php echo in_array( $label_place, array( 'left', 'right' ), true ) ? ' is-label-inline' : ''; ?>" data-ff-style="<?php echo esc_attr( (string) ( $ff_ui['selectedStyle'] ?? '' ) ); ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate<?php echo $shown ? ' hidden' : ''; ?> data-contact-form data-min="<?php echo (int) WUGWEB_CONTACT_MIN_MESSAGE; ?>" data-messages="<?php echo esc_attr( wp_json_encode( array_merge( array_map( function ( $m ) { return $m[1]; }, $msgs ), array( 'required' => $m['required'], 'rate' => $m['rateTitle'] . ' ' . $rate_msg, 'sending' => $m['sending'], 'countBelow' => $m['countBelow'], 'countMet' => $m['countMet'], 'offline' => $m['offline'], 'timeout' => $m['timeout'], 'online' => $m['online'] ) ) ) ); ?>">
<input type="hidden" name="action" value="wugweb_contact"><input type="hidden" name="wg_ts" value="" data-ts>
<label class="hp-field" aria-hidden="true"><?php echo esc_html( $a['honeypotLabel'] ?? '' ); ?><input type="text" name="website" tabindex="-1" autocomplete="off"></label>

<?php if ( 'sentence' === $layout ) : // As wugweb.com/contact-us (owner, 8 Dec 2026): the enquiry reads as one sentence. Same fields and checks as the sectioned form. ?>
<div class="cf-sentence">
<p class="cf-line"><label for="cf-name"><?php echo esc_html( $st['name'] ); ?></label> <span class="cf-field cf-field-wide"><input type="text" id="cf-name" name="name" required autocomplete="name" placeholder="<?php echo esc_attr( $st['namePlaceholder'] ); ?>" value="<?php echo esc_attr( $v['name'] ); ?>"<?php echo $e( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo $err( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span> <label for="cf-company"><?php echo esc_html( $st['company'] ); ?></label> <span class="cf-field"><input type="text" id="cf-company" name="company" autocomplete="organization" placeholder="<?php echo esc_attr( $st['companyPlaceholder'] ); ?>" value="<?php echo esc_attr( $v['company'] ); ?>"></span></p>
<fieldset class="cf-line"><legend class="cf-legend"><?php echo esc_html( $st['interests'] ); ?></legend><span class="chips-row">
<?php foreach ( $pillars as $n => $d ) : ?><label class="radio-chip"><input type="checkbox" name="interests[]" value="<?php echo esc_attr( $n ); ?>"<?php checked( in_array( $n, $v['interests'], true ) ); ?>><span><?php echo esc_html( $n ); ?></span></label><?php endforeach; ?>
</span></fieldset>
<p class="cf-line"><label for="cf-topic"><?php echo esc_html( $st['topic'] ); ?></label> <span class="cf-field cf-field-full"><textarea id="cf-topic" name="topic" rows="1" required minlength="<?php echo (int) WUGWEB_CONTACT_MIN_MESSAGE; ?>" placeholder="<?php echo esc_attr( $st['topicPlaceholder'] ); ?>"<?php echo $e( 'topic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( $v['topic'] ); ?></textarea><?php echo $err( 'topic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></p>
<fieldset class="cf-line"><legend class="cf-legend"><?php echo esc_html( $st['budget'] ); ?></legend><span class="chips-row" role="radiogroup">
<?php foreach ( $opt['budget'] as $bv ) : ?><label class="radio-chip"><input type="radio" name="budget" value="<?php echo esc_attr( $bv ); ?>"<?php checked( $v['budget'], $bv ); ?>><span><?php echo esc_html( $optlabel( 'budget', $bv ) ); ?></span></label><?php endforeach; ?>
</span></fieldset>
<p class="cf-line"><label for="cf-email"><?php echo esc_html( $st['email'] ); ?></label> <span class="cf-field"><input type="email" id="cf-email" name="email" required autocomplete="email" placeholder="<?php echo esc_attr( $st['emailPlaceholder'] ); ?>" value="<?php echo esc_attr( $v['email'] ); ?>"<?php echo $e( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo $err( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span> <label for="cf-phone"><?php echo esc_html( $st['phone'] ); ?></label> <span class="cf-field"><input type="tel" id="cf-phone" name="phone" autocomplete="tel" placeholder="<?php echo esc_attr( $st['phonePlaceholder'] ); ?>" value="<?php echo esc_attr( $v['phone'] ); ?>"></span></p>
</div>
<?php else : ?>

<fieldset class="form-section"><legend class="section-title"><?php echo esc_html( $titles[0] ); ?></legend>
<div class="inputs-row">
<div class="field-group"><?php echo $slabel( 'name', 'cf-name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="text" id="cf-name" name="name" required autocomplete="name" placeholder="<?php echo esc_attr( $fl( 'name', 'placeholder' ) ); ?>" value="<?php echo esc_attr( $v['name'] ); ?>"<?php echo $e( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo $err( 'name' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<div class="field-group"><?php echo $slabel( 'email', 'cf-email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="email" id="cf-email" name="email" required autocomplete="email" placeholder="<?php echo esc_attr( $fl( 'email', 'placeholder' ) ); ?>" value="<?php echo esc_attr( $v['email'] ); ?>"<?php echo $e( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo $err( 'email' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
</div>
<div class="inputs-row">
<div class="field-group"><?php echo $slabel( 'company', 'cf-company' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="text" id="cf-company" name="company"<?php echo $req( 'company' ) ? ' required' : ''; ?> autocomplete="organization" placeholder="<?php echo esc_attr( $fl( 'company', 'placeholder' ) ); ?>" value="<?php echo esc_attr( $v['company'] ); ?>"><?php echo $err( 'company' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<div class="field-group"><?php echo $slabel( 'phone', 'cf-phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><input type="tel" id="cf-phone" name="phone"<?php echo $req( 'phone' ) ? ' required' : ''; ?> autocomplete="tel" placeholder="<?php echo esc_attr( $fl( 'phone', 'placeholder' ) ); ?>" value="<?php echo esc_attr( $v['phone'] ); ?>"><?php echo $err( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
</div></fieldset>

<fieldset class="form-section"><legend class="section-title"><?php echo esc_html( $titles[1] ); ?></legend>
<div class="field-group"><?php echo $slabel( 'topic', 'cf-topic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><textarea id="cf-topic" name="topic" rows="5" required minlength="<?php echo (int) WUGWEB_CONTACT_MIN_MESSAGE; ?>" data-min="<?php echo (int) WUGWEB_CONTACT_MIN_MESSAGE; ?>" placeholder="<?php echo esc_attr( $fl( 'topic', 'placeholder' ) ); ?>"<?php echo $e( 'topic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_textarea( $v['topic'] ); ?></textarea><p class="cf-count" data-cf-count><?php echo esc_html( $count_text ); ?></p><span class="sr-only" aria-live="polite" data-cf-count-live></span><?php echo $err( 'topic' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></fieldset>

<fieldset class="form-section"><legend class="section-title"><?php echo esc_html( $titles[2] ); ?></legend>
<div class="pillar-grid">
<?php foreach ( $pillars as $n => $d ) : ?><label class="pillar-selector"><input type="checkbox" name="interests[]" value="<?php echo esc_attr( $n ); ?>"<?php checked( in_array( $n, $v['interests'], true ) ); ?>><span class="selector-content"><span class="pillar-name"><?php echo $ico( $picon[ $n ] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup, icon name escaped in wugweb_icon_use() ?><?php echo esc_html( $n ); ?></span><span class="pillar-desc"><?php echo esc_html( $d ); ?></span></span></label>
<?php endforeach; ?>
</div></fieldset>

<fieldset class="form-section"><legend class="section-title"><?php echo esc_html( $titles[3] ); ?></legend>
<div class="range-group"><p class="group-label" id="cf-budget-l"><?php echo esc_html( $fl( 'budget', 'label' ) ); ?></p><div class="chips-row" role="radiogroup" aria-labelledby="cf-budget-l">
<?php foreach ( $opt['budget'] as $b ) : ?><label class="radio-chip"><input type="radio" name="budget" value="<?php echo esc_attr( $b ); ?>"<?php checked( $v['budget'], $b ); ?>><span><?php echo esc_html( $optlabel( 'budget', $b ) ); ?></span></label><?php endforeach; ?>
</div></div>
<div class="range-group"><p class="group-label" id="cf-timeline-l"><?php echo esc_html( $fl( 'timeline', 'label' ) ); ?></p><div class="chips-row" role="radiogroup" aria-labelledby="cf-timeline-l">
<?php foreach ( $opt['timeline'] as $t ) : ?><label class="radio-chip"><input type="radio" name="timeline" value="<?php echo esc_attr( $t ); ?>"<?php checked( $v['timeline'], $t ); ?>><span><?php echo esc_html( $optlabel( 'timeline', $t ) ); ?></span></label><?php endforeach; ?>
</div></div></fieldset>
<?php endif; ?>
<div class="form-footer">
<label class="checkbox-optin"><input type="checkbox" name="newsletter" value="yes"<?php checked( $v['newsletter'] ); ?>><span><?php echo esc_html( $a['optinText'] ?? '' ); ?> <a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $a['optinLinkLabel'] ?? '' ); ?></a>.</span></label>
<button type="submit" class="submit-btn"><span><?php echo esc_html( $submit_text ); ?></span><?php echo wugweb_icon_svg( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG markup, icon name escaped in wugweb_icon_use() ?></button>
<p class="cf-reassure"><?php echo esc_html__( 'We reply within one business day. No sales pressure.', 'wugweb-kits' ); ?></p>
</div>
</form>
<div data-cf-result="success"<?php echo 'success' === $shown ? '' : ' hidden'; ?>><?php $init_summary = array_filter( array( 'replyTo' => trim( (string) $v['email'] ), 'budget' => (string) $v['budget'], 'timeline' => (string) $v['timeline'], 'interests' => implode( ', ', (array) $v['interests'] ) ), function ( $s ) { return '' !== (string) $s; } ); echo render_block( array( 'blockName' => 'wugweb/form-status', 'attrs' => array( 'state' => 'success', 'inline' => true, 'email' => $cmail, 'confirmHtml' => $conf_msg, 'summary' => $init_summary ), 'innerBlocks' => array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<div data-cf-result="error"<?php echo 'error' === $shown ? '' : ' hidden'; ?>><?php echo render_block( array( 'blockName' => 'wugweb/form-status', 'attrs' => array( 'state' => 'error', 'inline' => true, 'email' => $cmail, 'errorRetryUrl' => '/contact-us/' . ( $token ? '?cft=' . rawurlencode( $token ) : '' ) . '#enquiry' ), 'innerBlocks' => array() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div></div>

<?php if ( 'sentence' !== $layout ) : ?><aside class="sidebar-cards" aria-label="Offices and how we work">
<?php if ( ! empty( $a['offices'] ) ) : ?><div class="info-card glass-panel"><h2 class="card-title"><?php echo esc_html( $a['officesHeading'] ?? '' ); ?></h2><div class="info-list"><div class="info-addresses">
<?php foreach ( (array) $a['offices'] as $o ) : $addr = (string) ( $o['address'] ?? '' ); if ( '' === $addr ) { continue; } ?><div class="info-item"><span class="item-label"><?php echo esc_html( $o['label'] ?? '' ); ?></span><a href="<?php echo esc_url( $map( $addr ) ); ?>" target="_blank" rel="noopener noreferrer" class="item-value item-value-linked"><?php echo $pin; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $addr ); ?></a></div>
<?php endforeach; ?></div></div></div><?php endif; ?>
<?php if ( ! empty( $a['steps'] ) ) : ?><div class="info-card glass-panel"><h2 class="card-title"><?php echo esc_html( $a['stepsHeading'] ?? '' ); ?></h2><ol class="collab-steps">
<?php foreach ( array_values( (array) $a['steps'] ) as $i => $st ) : ?><li><span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><strong class="collab-step-title"><?php echo $ico( $st['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $st['title'] ?? '' ); ?></strong><p><?php echo esc_html( $st['text'] ?? '' ); ?></p></div></li>
<?php endforeach; ?></ol></div><?php endif; ?>
</aside><?php endif; ?></div></div>
