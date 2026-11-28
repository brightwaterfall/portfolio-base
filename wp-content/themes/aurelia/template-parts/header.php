<?php
/** Promo bar with countdown and coupon, then the sticky header (transparent over the hero, dark once scrolled). */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$coupon = au_opt( 'au_promo_coupon', 'WINTER20' );
if ( au_opt( 'au_promo_show', 1 ) ) : ?>
<div class="au-promo" id="au-promo">
	<div class="au-promo-inner">
		<div class="au-promo-text">
			<strong><?php echo esc_html( au_opt( 'au_promo_title', 'Winter Sale' ) ); ?></strong>
			<span><?php echo wp_kses( au_opt( 'au_promo_text', 'Up to <b>20% OFF</b> on every theme &amp; bundle, lifetime updates included' ), [ 'b' => [] ] ); ?></span>
		</div>
		<div class="au-countdown" aria-label="Sale ends in">
			<div><span data-unit="d">00</span><small>days</small></div>
			<div><span data-unit="h">00</span><small>hrs</small></div>
			<div><span data-unit="m">00</span><small>min</small></div>
			<div><span data-unit="s">00</span><small>sec</small></div>
		</div>
		<div class="au-promo-actions">
			<?php if ( $coupon ) : ?>
				<button type="button" class="au-coupon" data-code="<?php echo esc_attr( $coupon ); ?>">
					<span><?php echo esc_html( $coupon ); ?></span><em>Copy</em>
				</button>
			<?php endif; ?>
			<a class="au-btn au-btn-light au-btn-sm" href="<?php echo esc_url( au_opt( 'au_promo_url', '#pricing' ) ); ?>">Grab the deal</a>
		</div>
		<button type="button" class="au-promo-close" aria-label="Close the promo bar">&times;</button>
	</div>
</div>
<?php endif; ?>
<header class="au-header" id="au-header">
	<div class="au-header-inner">
		<a class="au-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo au_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		</a>
		<nav class="au-nav" id="au-nav" aria-label="Main">
			<?php
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu( [ 'theme_location' => 'menu-1', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] );
			} else {
				echo '<ul><li><a href="#intro">Intro</a></li><li><a href="#demos">Demos</a></li><li><a href="#features">Features</a></li><li><a href="#pricing">Pricing</a></li></ul>';
			}
			?>
		</nav>
		<a class="au-btn au-btn-primary au-btn-sm au-header-cta" href="#pricing">Purchase Now</a>
		<button type="button" class="au-burger" aria-label="Menu" aria-expanded="false" aria-controls="au-nav"><span></span><span></span><span></span></button>
	</div>
</header>
<div id="au-content"></div>
