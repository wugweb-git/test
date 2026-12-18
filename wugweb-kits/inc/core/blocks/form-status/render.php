<?php
/** Form Status: what happens after the enquiry form is sent. state = success | error. */
$ok = ( $attributes['state'] ?? 'success' ) !== 'error';
$inline = ! empty( $attributes['inline'] ); // inside the contact form: shown in place after a send, no page change
$a = $attributes; // all wording is in this block's settings (block.json defaults), edited in the editor
$mail = (string) ( $a['email'] ?? 'hello@wugweb.com' );
$icon = $ok
	? '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . wugweb_icon_use('check') . '</svg>'
	: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . wugweb_icon_use('circle-alert') . '</svg>';
// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() output is escaped by core
?><<?php echo $inline ? 'div' : 'section'; ?> <?php echo $inline ? 'class="form-status is-inline ' . ( $ok ? 'is-success' : 'is-error' ) . '"' : get_block_wrapper_attributes( array( 'class' => 'form-status wrap ' . ( $ok ? 'is-success' : 'is-error' ) ) ); ?>>
<div class="form-status-card" role="<?php echo $ok ? 'status' : 'alert'; ?>" tabindex="-1" <?php echo $inline ? 'data-form-result' : 'data-form-status'; ?>>
<span class="form-status-icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
<?php if ( $ok ) : ?>
<h2 class="form-status-title"><?php echo esc_html( $a['successTitle'] ?? '' ); ?></h2>
<p class="form-status-lede"><?php echo esc_html( $a['successLede'] ?? '' ); ?></p>
<?php if ( ! empty( $a['successSteps'] ) ) : ?><ol class="form-status-steps">
<?php foreach ( array_values( (array) $a['successSteps'] ) as $i => $st ) : ?><li><span class="step-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><strong><?php echo esc_html( $st['title'] ?? '' ); ?></strong><p><?php echo esc_html( $st['text'] ?? '' ); ?></p></div></li>
<?php endforeach; ?></ol><?php endif; ?>

<p class="form-status-note"><?php echo esc_html( $a['successNote'] ?? '' ); ?> <a href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $mail ); ?></a>.</p>
<div class="form-status-actions"><a class="btn btn-solid" href="<?php echo esc_url( home_url( (string) ( $a['successPrimaryUrl'] ?? '/work/' ) ) ); ?>"><?php echo esc_html( $a['successPrimaryLabel'] ?? '' ); ?></a><a class="btn btn-ghost" href="<?php echo esc_url( home_url( (string) ( $a['successSecondaryUrl'] ?? '/blog/' ) ) ); ?>"><?php echo esc_html( $a['successSecondaryLabel'] ?? '' ); ?></a></div>
<?php else : ?>
<h2 class="form-status-title"><?php echo esc_html( $a['errorTitle'] ?? '' ); ?></h2>
<p class="form-status-lede"><?php echo esc_html( $a['errorLede'] ?? '' ); ?></p>
<div class="form-status-actions"><?php if ( $inline ) : ?><button type="button" class="btn btn-solid" data-form-retry><?php echo esc_html( $a['errorRetryLabel'] ?? '' ); ?></button><?php else : ?><a class="btn btn-solid" href="<?php echo esc_url( home_url( (string) ( $a['errorRetryUrl'] ?? '/contact-us/#enquiry' ) ) ); ?>"><?php echo esc_html( $a['errorRetryLabel'] ?? '' ); ?></a><?php endif; ?><a class="btn btn-ghost" href="mailto:<?php echo esc_attr( $mail ); ?>"><?php echo esc_html( $a['errorEmailLabel'] ?? '' ); ?> <?php echo esc_html( $mail ); ?></a><a class="btn btn-ghost" href="<?php echo esc_url( (string) ( $a['whatsappUrl'] ?? '' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $a['whatsappLabel'] ?? '' ); ?></a></div>
<?php endif; ?>
</div></<?php echo $inline ? 'div' : 'section'; ?>>
