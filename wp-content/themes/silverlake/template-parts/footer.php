<?php
/** Footer: brand, quick links, practices, contact; then the copyright line. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$email = sl_opt( 'sl_email', '' );
$phone = sl_opt( 'sl_phone', '' );
?>
<footer class="sl-footer">
	<div class="sl-footer-inner">
		<div class="sl-footer-brand">
			<a class="sl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo sl_logo_svg(); // phpcs:ignore -- static SVG ?>
				<span class="sl-logo-text"><b>Silverlake</b><small>Management Consulting</small></span>
			</a>
			<p>Global advisory, capability building and strategic policy intelligence, from a Southeast Asian hub.</p>
		</div>
		<div class="sl-footer-col">
			<h4>Explore</h4>
			<?php sl_menu(); ?>
		</div>
		<div class="sl-footer-col">
			<h4>Practices</h4>
			<ul>
				<li><a href="#services">Business Consulting</a></li>
				<li><a href="#services">Educational Consulting</a></li>
				<li><a href="#services">Training Consulting</a></li>
				<li><a href="#services">Malaysia Policy Insights</a></li>
			</ul>
		</div>
		<div class="sl-footer-col">
			<h4>Contact</h4>
			<ul>
				<li><?php echo esc_html( sl_opt( 'sl_location', 'Headquartered in Malaysia' ) ); ?></li>
				<?php if ( $email ) : ?><li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li><?php endif; ?>
				<?php if ( $phone ) : ?><li><a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li><?php endif; ?>
				<li>Serving clients worldwide</li>
			</ul>
		</div>
	</div>
	<div class="sl-footer-base">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Silverlake Management Consulting. All rights reserved.</span>
		<a href="#home" class="sl-to-top">Back to top &uarr;</a>
	</div>
</footer>
