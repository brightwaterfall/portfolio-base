<?php
/**
 * Builds the landing page: Elementor site settings, the Home page (all sections), the header menu and the front page.
 * Safe to run again: the Home page is overwritten with the content below.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\build.php"
 * Layout and sizes follow the reference landing page (measured in the browser): full-width sections with 48px
 * side gutters, 140px vertical padding, 24px gaps, 4-column preview grids, 64/52px Marcellus titles.
 */
require __DIR__ . '/bootstrap.php';
require AU_SITE . '/wp-load.php';
require_once __DIR__ . '/lib.php';
wp_set_current_user( 1 );

/* 1. Elementor settings: fonts come from the theme, no tracking, containers on. */
update_option( 'elementor_google_font', '0' );
update_option( 'elementor_font_display', 'swap' );
update_option( 'elementor_allow_tracking', 'no' );
update_option( 'elementor_onboarded', true );
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'elementor_cpt_support', [ 'page', 'post' ] );
update_option( 'elementor_experiment-container', 'active' );

/* 2. Site settings (active kit): colours, fonts, widths. */
$kit_id = (int) get_option( 'elementor_active_kit' );
$kit    = get_post_meta( $kit_id, '_elementor_page_settings', true );
$kit    = is_array( $kit ) ? $kit : [];
$color  = fn( $id, $title, $hex ) => [ '_id' => $id, 'title' => $title, 'color' => $hex ];
$font   = fn( $id, $title, $family, $weight ) => [ '_id' => $id, 'title' => $title, 'typography_typography' => 'custom', 'typography_font_family' => $family, 'typography_font_weight' => $weight ];
$kit['system_colors']     = [ $color( 'primary', 'Primary', '#181818' ), $color( 'secondary', 'Secondary', '#232323' ), $color( 'text', 'Text', '#606060' ), $color( 'accent', 'Accent', '#AB8965' ) ];
$kit['custom_colors']     = [ $color( 'augold', 'Gold', '#AB8965' ), $color( 'audark1', 'Dark', '#181818' ), $color( 'aubar', 'Offer yellow', '#F5B73D' ), $color( 'auwhite', 'White', '#FFFFFF' ) ];
$kit['system_typography'] = [ $font( 'primary', 'Primary', 'Marcellus', '300' ), $font( 'secondary', 'Secondary', 'Marcellus', '300' ), $font( 'text', 'Text', 'Jost', '400' ), $font( 'accent', 'Accent', 'Jost', '500' ) ];
$kit['container_width']       = au_px( 1320 );
$kit['container_padding']     = au_box( 0 );
$kit['space_between_widgets'] = au_gap( 0 );
$kit['site_name']             = 'Aurelia';
update_post_meta( $kit_id, '_elementor_page_settings', $kit );
echo "site settings: kit $kit_id\n";

/* 3. Content. */
au_begin( 'home-v2' );
$buy = '#demos';

/** A full-width band with the reference's 48px side gutters (container-fluid px-lg-5). */
$band = function ( string $id, string $class, array $children, array $s = [] ) {
	return au_con(
		$s + [
			'content_width'  => 'full',
			'flex_direction' => 'column',
			'flex_gap'       => au_gap( 0 ),
			'padding'        => au_box( 140, 48 ),
			'padding_tablet' => au_box( 100, 32 ),
			'padding_mobile' => au_box( 80, 16 ),
			'css_classes'    => $class,
			'_element_id'    => $id,
			'html_tag'       => 'section',
		],
		$children,
		false
	);
};
/** Subtitle + title (+ lead), centred, as at the top of every section. */
$head = function ( string $sub, string $title, string $lead = '', int $after = 24 ) {
	return au_stagger(
		au_stack(
			[
				au_w( 'heading', [ 'title' => $sub, 'header_size' => 'div', 'align' => 'center', '_margin' => au_box( 0, 0, 16, 0 ) ], 'au-subtitle' ),
				au_h( $title, 'h2', '', [ 'align' => 'center', '_margin' => au_box( 0, 0, $lead ? 8 : $after, 0 ) ] ),
				$lead ? au_t( "<p>$lead</p>", 'au-lead' ) : null,
			],
			'au-head',
			0,
			[ 'flex_align_items' => 'center', 'max_width' => au_px( 880 ), 'margin' => [ 'unit' => 'px', 'top' => '0', 'right' => 'auto', 'bottom' => '0', 'left' => 'auto', 'isLinked' => false ] ]
		),
		'fadeInUp',
		200
	);
};
/** Preview card (demo or inner page): screenshot with shadow and lift on hover, title below, optional NEW badge. */

// Hero
$hero = au_con(
	[
		'content_width'        => 'full',
		'flex_direction'       => 'column',
		'flex_justify_content' => 'center',
		'flex_align_items'     => 'center',
		'min_height'           => [ 'unit' => 'vh', 'size' => 100, 'sizes' => [] ],
		'padding'              => au_box( 147, 24, 140, 24 ),
		'padding_mobile'       => au_box( 140, 16, 120, 16 ),
		'css_classes'          => 'au-hero au-dark',
		'_element_id'          => 'intro',
		'html_tag'             => 'section',
	] + au_bg( au_media( 'hero-bg' ), .55 ),
	[
		au_w( 'image', [ 'image' => au_media( 'hero-shot-left' ), 'image_size' => 'full' ], 'au-shot au-shot-left' ),
		au_w( 'image', [ 'image' => au_media( 'hero-shot-right' ), 'image_size' => 'full' ], 'au-shot au-shot-right' ),
		au_stagger(
			au_stack(
				[
					au_w( 'heading', [ 'title' => 'Made by Elite Author', 'header_size' => 'div', 'align' => 'center', '_margin' => au_box( 0, 0, 16, 0 ) ], 'au-subtitle' ),
					au_h( 'Luxury Hotel and Booking WordPress Theme', 'h1', '', [ 'align' => 'center', '_margin' => au_box( 0, 0, 20, 0 ) ] ),
					au_btn( 'View Demo', '#demos', 'au-btn-main', 'center' ),
					au_t( '<p><span>Trusted by 10,000+</span><span>Made By Elite Author</span><span>Lifetime Free Update</span></p>', 'au-trust' ),
				],
				'au-hero-content',
				0,
				[ 'flex_align_items' => 'center', 'max_width' => au_px( 1000 ) ]
			),
			'fadeInUp',
			200,
			400
		),
	],
	false
);
$hero['elements'][2]['elements'][3]['settings']['_margin'] = au_box( 60, 0, 0, 0 );

// Powerful features
$features = $band( 'highlights', 'au-dark', [
	$head( 'Powerful Features', 'Effortlessly Create a Hotel Website' ),
	au_stagger( au_grid( 3, [
		au_imgbox( au_media( 'feature-1' ), 'Booking Form', 'Our built-in booking form provides a quick and easy reservation, allowing guests to select dates, rooms, and preferences seamlessly.', 'au-feature' ),
		au_imgbox( au_media( 'feature-2' ), 'Elementor Page Builder', 'A fast, intuitive and smart page builder makes your customization quick and easy. Your layout will be ready for publishing in a minute!', 'au-feature' ),
		au_imgbox( au_media( 'feature-3' ), 'Pre-designed Templates', 'Includes 20 elegant homepage designs, tailored to showcase hotels, resorts and vacation rentals with style and ease.', 'au-feature' ),
	], '', 24, 1, 1 ), 'fadeInUp', 300, 300 ),
] );

// Portfolio: the projects in projects.json, with filter tabs by platform (screenshots by capture.mjs + make-portfolio.php).
$projects = json_decode( file_get_contents( __DIR__ . '/projects.json' ), true );
$groups   = [];
$pcards   = [];
foreach ( $projects as $p ) {
	$slug = preg_replace( '/^www\./', '', parse_url( $p['url'], PHP_URL_HOST ) ) . preg_replace( '/[^a-z0-9]+/i', '-', rtrim( parse_url( $p['url'], PHP_URL_PATH ) ?? '', '/' ) );
	if ( ! file_exists( __DIR__ . "/images/portfolio-$slug.jpg" ) ) {
		echo "  (no card image for $slug yet: skipped)\n";
		continue;
	}
	$g            = $p['group'];
	$key          = strtolower( preg_replace( '/[^a-z0-9]+/i', '', $g ) );
	$groups[ $g ] = ( $groups[ $g ] ?? 0 ) + 1;
	$pcards[]     = au_w( 'image-box', [
		'image'            => au_media( "portfolio-$slug", $p['title'] ),
		'thumbnail_size'   => 'large',
		'title_text'       => $p['title'],
		'description_text' => 'Next.js' === $g ? 'Next.js / Custom' : ( 'WordPress' === $g ? 'WordPress / WooCommerce' : $g ),
		'title_size'       => 'h5',
		'position'         => 'top',
		'text_align'       => 'center',
		'image_size'       => [ 'unit' => '%', 'size' => 100, 'sizes' => [] ],
		'link'             => [ 'url' => $p['url'], 'is_external' => 'on', 'nofollow' => '', 'custom_attributes' => '' ],
	], 'au-demo au-project au-g-' . $key . ( empty( $p['new'] ) ? '' : ' au-new' ) );
}
$tabs = '<button type="button" class="is-active" data-filter="all">All <span>' . count( $pcards ) . '</span></button>';
foreach ( $groups as $g => $n ) {
	$tabs .= '<button type="button" data-filter="' . esc_attr( strtolower( preg_replace( '/[^a-z0-9]+/i', '', $g ) ) ) . '">' . esc_html( $g ) . ' <span>' . $n . '</span></button>';
}
$demo_section = $band( 'demos', '', [
	$head( 'Selected Work', 'Portfolio' ),
	au_anim( au_w( 'html', [ 'html' => '<div class="au-filter" role="group" aria-label="Filter projects">' . $tabs . '</div>' ], 'au-filter-w' ), 'fadeInUp', 300 ),
	au_stagger( au_grid( 4, $pcards, 'au-portfolio', 24, 2, 1, [ 'grid_gaps' => au_gap( 30, 24 ) ] ), 'fadeIn', 150 ),
] );

// Reviews
$reviews = [
	[ 'Customer Support', 'The support was excellent: a quick reply and a working fix in less than a day. Thanks and congrats.', 'mendoza_m' ],
	[ 'Customer Support', 'Awesome support. My upload failed at first; they fixed it right away and helped me install the theme. Thanks a lot!', 'aruna.lis' ],
	[ 'Design Quality', 'A truly five-star product. The design and the booking features are both excellent, and support is quick and professional.', 'rh_business' ],
	[ 'Other', 'Thank you again for the great and quick support. Sensational!', 'compute_mobi' ],
	[ 'Design Quality', 'Very nice design!', 'nora_milena' ],
	[ 'Customer Support', 'Very good support. All my issues were solved fast. Highly recommended.', 'sameer.a' ],
	[ 'Customer Support', 'Top-notch support: the issue was fixed within a day, and the theme is beautiful and easy to customise.', 'kode_city' ],
	[ 'Customizability', 'Easy customization, error-free code, fast loading: everything is fantastic. Thank you, team.', 'neeraj_dev' ],
];
$leaf  = '<div class="au-avatar"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#8bb440" d="M19.5 3.5C11 3.6 5.3 7.6 5 14.6c-.1 1.6.3 3.1 1 4.3-1 .8-1.7 1.6-2 2.6l1.4.5c.3-.7.9-1.4 1.6-2 1.3 1.1 3 1.6 4.7 1.4 6.6-.9 8.3-8.2 7.8-17.9zM9.7 16.9c1.6-2.7 4-5.2 7-7-2.4 2.4-4.6 5-6 7.7-.4-.2-.7-.4-1-.7z"/></svg></div>';
$rcards = [];
foreach ( $reviews as [ $cat, $quote, $who ] ) {
	$rcards[] = au_stack( [
		au_t( "<p>For <b>$cat</b></p>", 'au-review-for' ),
		au_h( $quote, 'h3', 'au-review-quote' ),
		au_row( [
			au_w( 'html', [ 'html' => $leaf ] ),
			au_stack( [ au_h( $who, 'h4', 'au-author-name' ), au_stars( 5 ) ], '', 4 ),
		], 'au-author', 20, [ 'flex_wrap' => 'nowrap' ] ),
	], 'au-review', 24 );
}
$review_section = au_con( [
	'content_width'  => 'boxed',
	'boxed_width'    => au_px( 1200 ),
	'flex_direction' => 'column',
	'flex_gap'       => au_gap( 0 ),
	'padding'        => au_box( 140, 24 ),
	'padding_mobile' => au_box( 80, 16 ),
	'_element_id'    => 'reviews',
	'html_tag'       => 'section',
], [
	$head( 'Real Reviews', 'What Our Customers Are Saying' ),
	au_stagger( au_con( [ 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_justify_content' => 'center', 'flex_align_items' => 'stretch', 'flex_gap' => au_gap( 24 ), 'css_classes' => 'au-review-grid' ], $rcards ), 'fadeInUp', 0 ),
], false );

// Booking features: dark rounded panel with a carousel of the six feature cards.
$booking = [ 'Room Management', 'Room Reservation', 'Room Search & Filter', 'Extra Services', 'Room List', 'Email Notification' ];
$slides  = [];
foreach ( $booking as $i => $title ) {
	$m        = au_media( 'booking-' . ( $i + 1 ), $title );
	$slides[] = [ 'id' => $m['id'], 'url' => $m['url'] ];
}
$booking_section = $band( 'features', '', [
	au_anim( au_stack( [
		$head( 'Booking Features', 'Room Management & Booking', 'Aurelia makes a hotel website with booking simple. Its built-in room booking system, combined with WooCommerce payments, lets you accept secure online payments and manage bookings seamlessly.' ),
		au_w( 'image-carousel', [
			'carousel'               => $slides,
			'thumbnail_size'         => 'large',
			'slides_to_show'         => '3',
			'slides_to_show_tablet'  => '2',
			'slides_to_show_mobile'  => '1',
			'slides_to_scroll'       => '1',
			'navigation'             => 'arrows',
			'caption_type'           => 'title',
			'link_to'                => 'none',
			'image_stretch'          => 'yes',
			'autoplay'               => 'yes',
			'autoplay_speed'         => 5000,
			'pause_on_hover'         => 'yes',
			'infinite'               => 'yes',
			'speed'                  => 600,
			'image_spacing'          => 'custom',
			'image_spacing_custom'   => au_px( 30 ),
			'_margin'                => au_box( 40, 0, 0, 0 ),
		], 'au-rooms' ),
	], 'au-panel au-dark', 0, [
		'padding'        => au_box( 108, 0 ),
		'padding_mobile' => au_box( 64, 0 ),
	] ), 'fadeInUp' ),
], [ 'padding' => au_box( 0, 48 ), 'padding_tablet' => au_box( 0, 32 ), 'padding_mobile' => au_box( 0, 12 ) ] );

// Final call to action (full screen, like the hero)
$cta = au_con(
	[
		'content_width'        => 'full',
		'flex_direction'       => 'column',
		'flex_justify_content' => 'center',
		'flex_align_items'     => 'center',
		'min_height'           => [ 'unit' => 'vh', 'size' => 100, 'sizes' => [] ],
		'padding'              => au_box( 140, 24 ),
		'padding_mobile'       => au_box( 100, 16 ),
		'css_classes'          => 'au-cta au-dark',
		'_element_id'          => 'get',
		'html_tag'             => 'section',
	] + au_bg( au_media( 'cta-bg' ), .45 ),
	[
		au_stagger( au_stack( [
			au_w( 'heading', [ 'title' => 'Get Aurelia Now', 'header_size' => 'div', 'align' => 'center', '_margin' => au_box( 0, 0, 16, 0 ) ], 'au-subtitle' ),
			au_h( 'Build stunning and powerful hotel website in no time!', 'h1', '', [ 'align' => 'center', '_margin' => au_box( 0, 0, 20, 0 ) ] ),
			au_t( '<p style="text-align:center">One-time purchase only, no additional fee required!</p>', 'au-cta-text' ),
			au_btn( '$39 - Purchase Now', $buy, 'au-btn-main', 'center' ),
		], 'au-cta-content', 0, [ 'flex_align_items' => 'center', 'max_width' => au_px( 1000 ) ] ), 'fadeInUp', 200 ),
	],
	false
);

$data = [ $hero, $features, $demo_section, $review_section, $booking_section, $cta ];
$home = au_save_page( 'home', 'Home', $data );
echo "page: home ($home)\n";

/* 4. Front page and header menu (Intro, Demos, Features as on the reference). */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
$menu_name = 'Main';
$menu      = wp_get_nav_menu_object( $menu_name );
$menu_id   = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
foreach ( wp_get_nav_menu_items( $menu_id ) ?: [] as $item ) {
	wp_delete_post( $item->ID, true );
}
foreach ( [ 'Intro' => '#intro', 'Portfolio' => '#demos', 'Features' => '#highlights' ] as $title => $url ) {
	wp_update_nav_menu_item( $menu_id, 0, [ 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ] );
}
$locations           = get_theme_mod( 'nav_menu_locations', [] );
$locations['menu-1'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );
echo "menu: $menu_name\n";

/* 5. Regenerate Elementor CSS. */
if ( class_exists( '\Elementor\Plugin' ) ) {
	\Elementor\Plugin::$instance->files_manager->clear_cache();
	echo "elementor css cleared\n";
}
echo 'done: ' . AU_URL . "/\n";
