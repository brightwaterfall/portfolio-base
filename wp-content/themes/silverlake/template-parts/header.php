<?php
/** Header: transparent over the hero, navy and compact once the page scrolls. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="sl-header" id="sl-header">
	<div class="sl-header-inner">
		<a class="sl-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo sl_logo_svg(); // phpcs:ignore -- static SVG ?>
			<span class="sl-logo-text"><b>Silverlake</b><small>Management Consulting</small></span>
		</a>
		<nav class="sl-nav" id="sl-nav" aria-label="Main">
			<?php sl_menu(); ?>
			<a class="sl-nav-cta" href="<?php echo esc_url( sl_opt( 'sl_cta_url', '#contact' ) ); ?>"><?php echo esc_html( sl_opt( 'sl_cta_text', 'Contact Us' ) ); ?></a>
		</nav>
		<button type="button" class="sl-burger" aria-label="Menu" aria-expanded="false" aria-controls="sl-nav"><span></span><span></span><span></span></button>
	</div>
</header>
<div id="sl-content"></div>
