<?php
/**
 * Aurelia: child theme of Hello Elementor for the hotel-theme landing page.
 * - The page content is built with Elementor (edit it in Pages > Home > Edit with Elementor).
 * - This theme adds the promo bar, the sticky header, the footer, the look (style.css) and the small scripts (assets/site.js).
 * - The promo bar's coupon and end date are in Appearance > Customize > Promo bar.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	// File times as versions, so browsers pick up every change to the CSS and JS.
	$v = filemtime( get_stylesheet_directory() . '/style.css' ) . '.' . filemtime( get_stylesheet_directory() . '/assets/site.js' );
	wp_enqueue_style( 'aurelia-fonts', 'https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Marcellus&display=swap', [], null );
	wp_enqueue_style( 'aurelia', get_stylesheet_uri(), [ 'hello-elementor' ], $v );
	wp_enqueue_script( 'aurelia', get_stylesheet_directory_uri() . '/assets/site.js', [], $v, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_localize_script( 'aurelia', 'AU', [ 'saleEnds' => au_sale_end() ] );
	wp_dequeue_style( 'hello-elementor-header-footer' );
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/assets/favicon.svg' ) );
}, 1 );

// Marcellus and Jost are loaded above; Elementor must not add a second Google Fonts link.
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
add_filter( 'hello_elementor_skip_link_url', fn() => '#au-content' );

/* Promo bar settings (Customizer). */
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'au_promo', [ 'title' => 'Offer bar & header', 'priority' => 30 ] );
	$fields = [
		'au_promo_show'    => [ 'Show the offer bar', 'checkbox', 1 ],
		'au_promo_title'   => [ 'Badge', 'text', 'Available' ],
		'au_promo_text'    => [ 'Text (HTML allowed: <strong>)', 'text', 'Now booking <strong>new e-commerce projects</strong> <span class="au-sep">·</span> <span class="au-tail">Shopify, WooCommerce, Webflow, Framer &amp; Next.js</span>' ],
		'au_promo_timer'   => [ 'Show the countdown', 'checkbox', 0 ],
		'au_promo_end'     => [ 'Countdown ends (YYYY-MM-DD HH:MM, site time)', 'text', '' ],
		'au_promo_coupon'  => [ 'Coupon code (empty = hidden)', 'text', '' ],
		'au_promo_cta'     => [ 'Button text', 'text', 'Get a quote' ],
		'au_promo_url'     => [ 'Button link', 'url', '#get' ],
		'au_buy_text'      => [ 'Header button text', 'text', 'Start a Project' ],
		'au_buy_url'       => [ 'Header button link', 'url', '#get' ],
	];
	foreach ( $fields as $id => [ $label, $type, $default ] ) {
		$wp->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'checkbox' === $type ? 'absint' : ( 'url' === $type ? 'esc_url_raw' : 'wp_kses_post' ) ] );
		$wp->add_control( $id, [ 'label' => $label, 'section' => 'au_promo', 'type' => $type ] );
	}
} );

function au_opt( $id, $default = '' ) {
	return get_theme_mod( $id, $default );
}

/** End of the sale as a UNIX time in ms; when not set, the end of the current week, so the counter always runs. */
function au_sale_end() {
	$end = trim( (string) au_opt( 'au_promo_end' ) );
	$t   = $end ? strtotime( get_gmt_from_date( $end ) . ' UTC' ) : false;
	if ( ! $t ) {
		$t = strtotime( 'next monday 00:00', current_time( 'timestamp' ) ) - (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS );
	}
	return $t * 1000;
}

function au_logo_svg() {
	return '<svg class="au-logo-mark" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3 6 36h5.2l3-7.6h11.6l3 7.6H34L20 3Zm-4 21.2L20 13.8l4 10.4h-8Z" fill="currentColor"/><path d="M4 36h32" stroke="currentColor" stroke-width="1.2"/></svg>';
}
