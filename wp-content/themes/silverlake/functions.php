<?php
/**
 * Silverlake: child theme of Hello Elementor for the Silverlake Management Consulting site.
 * - The page content is built with Elementor (Pages > Home > Edit with Elementor).
 * - This theme adds the header, the footer, the look (style.css) and a small script (assets/site.js).
 * - Contact details shown in the footer and the header button are in Appearance > Customize > Silverlake contact.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_stylesheet_directory();
	$v   = filemtime( "$dir/style.css" ) . '.' . filemtime( "$dir/assets/site.js" );
	wp_enqueue_style( 'silverlake-fonts', 'https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=DM+Serif+Display&family=Inter:wght@400;500;600&family=Share+Tech+Mono&display=swap', [], null );
	wp_enqueue_style( 'silverlake', get_stylesheet_uri(), [ 'hello-elementor' ], $v );
	wp_enqueue_script( 'silverlake', get_stylesheet_directory_uri() . '/assets/site.js', [], $v, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_dequeue_style( 'hello-elementor-header-footer' );
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_stylesheet_directory_uri() . '/assets/favicon.svg' ) );
	echo '<meta name="theme-color" content="#0d2236">' . "\n";
}, 1 );

// Fonts are loaded above; Elementor must not add a second Google Fonts link.
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );
add_filter( 'hello_elementor_skip_link_url', fn() => '#sl-content' );

/* Contact details (Customizer). */
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sl_contact', [ 'title' => 'Silverlake contact', 'priority' => 30 ] );
	$fields = [
		'sl_email'    => [ 'Email (empty = hidden)', 'text', '' ],
		'sl_phone'    => [ 'Phone (empty = hidden)', 'text', '' ],
		'sl_location' => [ 'Location', 'text', 'Headquartered in Malaysia' ],
		'sl_cta_text' => [ 'Header button text', 'text', 'Contact Us' ],
		'sl_cta_url'  => [ 'Header button link', 'text', '#contact' ],
	];
	foreach ( $fields as $id => [ $label, $type, $default ] ) {
		$wp->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
		$wp->add_control( $id, [ 'label' => $label, 'section' => 'sl_contact', 'type' => $type ] );
	}
} );

function sl_opt( $id, $default = '' ) {
	return get_theme_mod( $id, $default );
}

/** Logo mark: a stylised "S" over lake waves. */
function sl_logo_svg() {
	return '<svg class="sl-logo-mark" viewBox="0 0 40 40" aria-hidden="true"><rect x="1" y="1" width="38" height="38" rx="9" fill="none" stroke="currentColor" stroke-width="1.6"/>' .
		'<path d="M26 11.5c-1.6-1.3-3.6-2-5.8-2-3.6 0-6 1.9-6 4.6 0 6.2 11.9 3.6 11.9 9.6 0 2.9-2.6 4.8-6.3 4.8-2.5 0-4.7-.9-6.3-2.4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>' .
		'<path d="M8 33c2-1.4 4-1.4 6 0s4 1.4 6 0 4-1.4 6 0 4 1.4 6 0" fill="none" stroke="#8fb8d6" stroke-width="1.6" stroke-linecap="round"/></svg>';
}

function sl_menu( $fallback_class = '' ) {
	if ( has_nav_menu( 'menu-1' ) ) {
		wp_nav_menu( [ 'theme_location' => 'menu-1', 'container' => false, 'depth' => 1, 'fallback_cb' => false ] );
	} else {
		echo '<ul><li><a href="#about">About</a></li><li><a href="#services">Services</a></li><li><a href="#contact">Contact</a></li></ul>';
	}
}
