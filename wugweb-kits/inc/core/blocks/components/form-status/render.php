<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Form Status: what happens after the enquiry form is sent. state = success | error. Success confirmation text syncs from Fluent Forms Confirmation settings via contact-form/render.php. */
$ok = ( $attributes['state'] ?? 'success' ) !== 'error';
$inline = ! empty( $attributes['inline'] );
$a = $attributes;
$mail = (string) ( $a['email'] ?? 'hello@wugweb.com' );
$ico_svg = function ( $n, $size = 16, $cls = '' ) {
	$n = preg_replace( '/[^a-z0-9-]/', '', (string) $n );
	if ( '' === $n || ! file_exists( get_theme_file_path( 'assets/icons/' . $n . '.svg' ) ) ) { return ''; }
	return wugweb_icon_svg( $n, $size, $cls );
};
$icon = $ok ? $ico_svg( 'check', 22, 'status-svg' ) : $ico_svg( 'circle-alert', 22, 'status-svg' );
$eyebrow = trim( (string) ( $ok ? ( $a['successEyebrow'] ?? '' ) : ( $a['errorEyebrow'] ?? '' ) ) );
$sum = (array) ( $a['summary'] ?? array() );
$sl = wp_parse_args( (array) ( $a['summaryLabels'] ?? array() ), array( 'replyTo' => 'Reply to', 'budget' => 'Budget', 'timeline' => 'Timeline', 'interests' => 'Pillars' ) );
$sum_icons = array( 'replyTo' => 'mail', 'budget' => 'wallet', 'timeline' => 'clock', 'interests' => 'compass' );
$any_sum = false;
foreach ( $sl as $k => $l ) { if ( isset( $sum[ $k ] ) && '' !== trim( (string) $sum[ $k ] ) ) { $any_sum = true; break; } }
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core
?><<?php echo $inline ? 'div' : 'section'; ?> <?php echo $inline ? 'class="form-status is-inline ' . ( $ok ? 'is-success' : 'is-error' ) . '"' : get_block_wrapper_attributes( array( 'class' => 'form-status wrap ' . ( $ok ? 'is-success' : 'is-error' ) ) ); ?>>
<div class="form-status-card" role="<?php echo $ok ? 'status' : 'alert'; ?>" tabindex="-1" <?php echo $inline ? 'data-form-result' : 'data-form-status'; ?>>
<div class="status-head"><span class="form-status-icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><div class="status-head-txt"><?php if ( '' !== $eyebrow ) : ?><p class="form-status-eyebrow"><span class="status-dot" aria-hidden="true"></span><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?><h2 class="form-status-title"><?php echo esc_html( $ok ? ( $a['successTitle'] ?? '' ) : ( $a['errorTitle'] ?? '' ) ); ?></h2></div></div>
<?php if ( $ok ) : ?>
<?php if ( ! empty( $a['confirmHtml'] ) ) : ?><div class="form-status-confirm"><?php echo wp_kses_post( (string) $a['confirmHtml'] ); ?></div><?php endif; ?>
<p class="form-status-lede"><?php echo esc_html( $a['successLede'] ?? '' ); ?></p>
<div class="form-status-summary" data-cf-summary<?php echo $any_sum ? '' : ' hidden'; ?>><?php foreach ( $sl as $k => $label ) : $val = isset( $sum[ $k ] ) ? trim( (string) $sum[ $k ] ) : ''; ?>
<div class="summary-row" data-cf-summary-key="<?php echo esc_attr( $k ); ?>"<?php echo '' !== $val ? '' : ' hidden'; ?>><span class="summary-label"><?php echo $ico_svg( $sum_icons[ $k ] ?? '', 14, 'sum-ico' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $label ); ?></span><span class="summary-val"><?php echo esc_html( $val ); ?></span></div>
<?php endforeach; ?></div>
<?php if ( ! empty( $a['successSteps'] ) ) : ?><ol class="form-status-steps">
<?php foreach ( array_values( (array) $a['successSteps'] ) as $i => $st ) : ?><li style="--index:<?php echo (int) $i; ?>"><span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><strong><?php echo $ico_svg( $st['icon'] ?? '', 16, 'step-ico' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $st['title'] ?? '' ); ?></span></strong><p><?php echo esc_html( $st['text'] ?? '' ); ?></p></div></li>
<?php endforeach; ?></ol><?php endif; ?>

<p class="form-status-note"><?php echo esc_html( $a['successNote'] ?? '' ); ?> <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a>.</p>
<div class="form-status-actions"><a class="btn btn-solid" href="<?php echo esc_url( home_url( (string) ( $a['successPrimaryUrl'] ?? '/work/' ) ) ); ?>"><?php echo esc_html( $a['successPrimaryLabel'] ?? '' ); ?></a><a class="btn btn-ghost" href="<?php echo esc_url( home_url( (string) ( $a['successSecondaryUrl'] ?? '/blog/' ) ) ); ?>"><?php echo esc_html( $a['successSecondaryLabel'] ?? '' ); ?></a></div>
<?php else : ?>
<p class="form-status-lede"><?php echo esc_html( $a['errorLede'] ?? '' ); ?></p>
<div class="form-status-actions"><a class="btn btn-solid status-retry" href="<?php echo esc_url( home_url( (string) ( $a['errorRetryUrl'] ?? '/contact-us/#enquiry' ) ) ); ?>"<?php echo $inline ? ' data-form-retry' : ''; ?>><?php echo esc_html( $a['errorRetryLabel'] ?? '' ); ?></a><a class="btn btn-ghost no-external-icon" href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo $ico_svg( 'mail', 16, 'btn-ico' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $a['errorEmailLabel'] ?? '' ); ?> <?php echo esc_html( $mail ); ?></span></a><a class="btn btn-ghost no-external-icon" href="<?php echo esc_url( (string) ( $a['whatsappUrl'] ?? '' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo $ico_svg( 'whatsapp', 16, 'btn-ico' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $a['whatsappLabel'] ?? '' ); ?></span></a></div>
<?php endif; ?>
</div></<?php echo $inline ? 'div' : 'section'; ?>>
