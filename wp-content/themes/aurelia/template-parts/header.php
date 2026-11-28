<?php
/** Offer bar (countdown, coupon) and the header: transparent over the hero, dark and fixed once the page scrolls. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coupon = au_opt( 'au_promo_coupon', 'BLACK20' );
if ( au_opt( 'au_promo_show', 1 ) ) : ?>
<div class="au-stripe" id="au-promo" role="region" aria-label="Offer">
	<div class="au-stripe-inner">
		<span class="au-stripe-badge">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 4.5 13.5H11l-1 8.5 8.5-11.5H12z"/></svg>
			<?php echo esc_html( au_opt( 'au_promo_title', 'Black Friday' ) ); ?>
		</span>
		<p class="au-stripe-msg"><?php echo wp_kses( au_opt( 'au_promo_text', 'Up to <strong>20% OFF</strong> on every theme &amp; bundle <span class="au-sep">·</span> <span class="au-tail">lifetime updates included</span>' ), [ 'strong' => [], 'b' => [], 'span' => [ 'class' => [] ] ] ); ?></p>
		<div class="au-countdown" aria-label="Offer ends in">
			<span class="au-unit"><b data-unit="d">00</b><span>days</span></span>
			<span class="au-unit"><b data-unit="h">00</b><span>hrs</span></span>
			<span class="au-unit"><b data-unit="m">00</b><span>min</span></span>
			<span class="au-unit"><b data-unit="s">00</b><span>sec</span></span>
		</div>
		<?php if ( $coupon ) : ?>
			<div class="au-coupon">
				<span class="au-coupon-code"><?php echo esc_html( $coupon ); ?></span>
				<button type="button" class="au-coupon-btn" data-code="<?php echo esc_attr( $coupon ); ?>">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
					<span class="au-copy-label" aria-live="polite">Copy</span>
				</button>
			</div>
		<?php endif; ?>
		<a class="au-stripe-cta" href="<?php echo esc_url( au_opt( 'au_promo_url', '#demos' ) ); ?>">
			Grab the deal
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h13M12 5l7 7-7 7"/></svg>
		</a>
		<button type="button" class="au-stripe-close" aria-label="Dismiss offer">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
		</button>
	</div>
</div>
<?php endif; ?>
<header class="au-header" id="au-header">
	<div class="au-header-inner">
		<a class="au-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="au-logo-name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<span class="au-logo-stars" aria-hidden="true">★★★★★</span>
		</a>
		<nav class="au-nav" id="au-nav" aria-label="Main">
			<?php
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu( [ 'theme_location' => 'menu-1', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] );
			} else {
				echo '<ul><li><a href="#intro">Intro</a></li><li><a href="#demos">Demos</a></li><li><a href="#features">Features</a></li></ul>';
			}
			?>
		</nav>
		<div class="au-header-side">
			<a class="au-btn-line" href="<?php echo esc_url( au_opt( 'au_buy_url', '#demos' ) ); ?>">Purchase Now</a>
			<button type="button" class="au-burger" aria-label="Menu" aria-expanded="false" aria-controls="au-nav"><span></span><span></span><span></span></button>
		</div>
	</div>
</header>
<div id="au-content"></div>
