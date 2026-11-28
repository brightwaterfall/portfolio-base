<?php
/**
 * Builds the landing page: Elementor site settings, the Home page (all sections), the header menu and the front page.
 * Safe to run again: the Home page is overwritten with the content below.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\build.php"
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
$kit['custom_colors']     = [ $color( 'augold', 'Gold', '#AB8965' ), $color( 'audark1', 'Dark 1', '#181818' ), $color( 'audark2', 'Dark 2', '#232323' ), $color( 'aualt', 'Sand', '#F4F1EC' ), $color( 'auwhite', 'White', '#FFFFFF' ) ];
$kit['system_typography'] = [ $font( 'primary', 'Primary', 'Marcellus', '400' ), $font( 'secondary', 'Secondary', 'Marcellus', '400' ), $font( 'text', 'Text', 'Jost', '400' ), $font( 'accent', 'Accent', 'Jost', '500' ) ];
$kit['container_width']       = au_px( 1320 );
$kit['container_padding']     = au_box( 0 );
$kit['space_between_widgets'] = au_gap( 16 );
$kit['site_name']             = 'Aurelia';
update_post_meta( $kit_id, '_elementor_page_settings', $kit );
echo "site settings: kit $kit_id\n";

/* 3. Content. */
au_begin( 'home' );
$buy = '#pricing';

// Hero
$hero = au_section(
	'intro',
	'au-hero au-dark',
	[
		au_w( 'image', [
			'image'                 => au_media( 'hero-shot-left' ),
			'image_size'            => 'large',
			'_position'             => 'absolute',
			'_element_width'        => 'initial',
			'_element_custom_width' => [ 'unit' => '%', 'size' => 34, 'sizes' => [] ],
			'_offset_orientation_h' => 'start',
			'_offset_x'             => [ 'unit' => '%', 'size' => -5, 'sizes' => [] ],
			'_offset_orientation_v' => 'end',
			'_offset_y_end'         => au_px( 0 ),
		], 'au-shot au-shot-left' ),
		au_w( 'image', [
			'image'                 => au_media( 'hero-shot-right' ),
			'image_size'            => 'large',
			'_position'             => 'absolute',
			'_element_width'        => 'initial',
			'_element_custom_width' => [ 'unit' => '%', 'size' => 34, 'sizes' => [] ],
			'_offset_orientation_h' => 'end',
			'_offset_x_end'         => [ 'unit' => '%', 'size' => -5, 'sizes' => [] ],
			'_offset_orientation_v' => 'end',
			'_offset_y_end'         => au_px( 0 ),
		], 'au-shot au-shot-right' ),
		au_stagger(
			au_stack(
				[
					au_eyebrow( 'Made by Elite Author' ),
					au_h( 'Luxury Hotel and Booking WordPress Theme', 'h1', '', [ 'align' => 'center' ] ),
					au_btn( 'View Demo', '#demos', 'au-btn-primary', 'center' ),
					au_list( [ 'Trusted by 10,000+', 'Made by Elite Author', 'Lifetime Free Updates' ], 'au-trust', 'fas fa-star', 'inline' ),
				],
				'au-hero-content',
				24,
				[ 'flex_align_items' => 'center', 'width' => [ 'unit' => '%', 'size' => 100, 'sizes' => [] ], 'max_width' => au_px( 980 ) ]
			),
			'fadeInUp',
			180,
			200
		),
	],
	au_bg( au_media( 'hero-bg' ), .8 ) + [
		'min_height'           => [ 'unit' => 'vh', 'size' => 100, 'sizes' => [] ],
		'flex_justify_content' => 'center',
		'flex_align_items'     => 'center',
		'padding'              => au_box( 190, 24, 170, 24 ),
		'padding_mobile'       => au_box( 150, 16, 120, 16 ),
	]
);
// The list's last item gets a gap above it from the stack; give the trust strip more room like the original.
$hero['elements'][2]['elements'][3]['settings']['_margin'] = au_box( 70, 0, 0, 0 );

// Highlights
$highlights = au_section(
	'highlights',
	'au-dark au-dark-2',
	[
		au_head( 'Powerful Features', 'Effortlessly Create a Hotel Website' ),
		au_stagger( au_grid( 3, [
			au_imgbox( au_media( 'feature-1' ), 'Booking Form', 'A built-in reservation form lets guests pick dates, rooms and preferences in a few clicks.', 'au-card' ),
			au_imgbox( au_media( 'feature-2' ), 'Elementor Page Builder', 'Fast, intuitive drag-and-drop editing. Your layout is ready to publish in minutes.', 'au-card' ),
			au_imgbox( au_media( 'feature-3' ), 'Pre-designed Templates', 'Twenty elegant homepage designs for hotels, resorts and vacation rentals.', 'au-card' ),
		], '', 30, 1, 1 ), 'fadeInUp', 180 ),
	],
	[ 'padding' => au_box( 60, 24, 110, 24 ) ]
);

// Demo grid (20 homepages)
$demos = [
	'Homepage Main', 'Sidebar Demo', 'Safari Resort', 'Homepage Modern', 'Homepage Simple', 'Glamping Hotel', 'Room Slider 1', 'Room Slider 2',
	'Lake Side 2', 'Lake Side', 'City Apartment', 'Mountain Hotel', 'Ski Resort', 'Minimal', 'Holiday Demo', 'Elegant Demo',
	'Homepage Bold', 'Homepage Bold 2', 'Homepage Modern 2', 'Beach Resort',
];
$new   = [ 'Homepage Bold', 'Homepage Bold 2', 'Homepage Modern 2', 'Beach Resort' ];
$cards = [];
foreach ( $demos as $i => $name ) {
	$cards[] = au_imgbox( au_media( 'demo-' . ( $i + 1 ) ), $name, '', 'au-demo' . ( in_array( $name, $new, true ) ? ' au-new' : '' ), '#', 'center' );
}
$demo_section = au_section( 'demos', 'au-light', [
	au_head( 'All demos are included', 'Demo Preview' ),
	au_stagger( au_grid( 4, $cards, '', 40, 2, 1 ), 'fadeInUp', 120 ),
] );

// Reviews
$reviews = [
	[ 'Customer Support', 'Fast, friendly help. They fixed my booking setup the same day.', 'Mauricio M.' ],
	[ 'Design Quality', 'The most elegant hotel theme I have used. Clients love it.', 'Aruna L.' ],
	[ 'Customer Support', 'Clear answers and real patience with a beginner like me.', 'Rhea B.' ],
	[ 'Customizability', 'Every section is editable in Elementor. Rebranding took an afternoon.', 'Neeraj K.' ],
	[ 'Design Quality', 'Beautiful typography and spacing out of the box.', 'Nora M.' ],
	[ 'Code Quality', 'Clean, fast and well organised. Easy to extend in a child theme.', 'Sameer A.' ],
	[ 'Customer Support', 'Support went above and beyond to help with WooCommerce payments.', 'Kofi D.' ],
	[ 'Feature Availability', 'Room booking, extras, emails: everything a small hotel needs.', 'Lina C.' ],
];
$rcards = [];
foreach ( $reviews as [ $cat, $quote, $who ] ) {
	$rcards[] = au_stack( [
		au_h( $cat, 'div', 'au-review-cat' ),
		au_stars( 5 ),
		au_h( '“' . $quote . '”', 'h4', 'au-review-quote' ),
		au_h( $who, 'div', 'au-review-author' ),
	], 'au-review', 10 );
}
$review_section = au_section( 'reviews', 'au-alt', [
	au_head( 'Real Reviews', 'What Our Customers Are Saying' ),
	au_anim( au_stack( [
		au_con( [ 'flex_direction' => 'row', 'flex_wrap' => 'nowrap', 'flex_gap' => au_gap( 30 ), 'flex_align_items' => 'stretch', 'css_classes' => 'au-review-track' ], $rcards ),
	], 'au-reviews', 0 ), 'fadeInUp' ),
] );

// Booking features (dark rounded panel)
$booking = [
	[ 'Room Management', 'Add rooms with prices, capacity, amenities and galleries from one screen.' ],
	[ 'Room Reservation', 'Guests book and pay online; availability updates instantly.' ],
	[ 'Room Search & Filter', 'Search by date, guests and price so visitors find the right room fast.' ],
	[ 'Extra Services', 'Sell breakfast, airport transfers or spa sessions with each booking.' ],
	[ 'Room List', 'Grid and list layouts show your rooms with prices and key details.' ],
	[ 'Email Notification', 'Automatic confirmation emails go to guests and to the hotel.' ],
];
$bcards = [];
foreach ( $booking as $i => [ $t, $d ] ) {
	$bcards[] = au_imgbox( au_media( 'booking-' . ( $i + 1 ) ), $t, $d, 'au-bfeature' );
}
$booking_section = au_section( 'features', 'au-light', [
	au_stack( [
		au_head( 'Booking Features', 'Room Management & Booking', 'Room booking is built in, with WooCommerce checkout for secure online payments.' ),
		au_stagger( au_grid( 3, $bcards, '', 30, 2, 1 ), 'fadeInUp', 150, 0, 3 ),
	], 'au-panel au-dark', 0, [
		'padding'        => au_box( 90, 60 ),
		'padding_tablet' => au_box( 70, 30 ),
		'padding_mobile' => au_box( 56, 18 ),
	] ),
], [ 'padding' => au_box( 0, 24, 0, 24 ), 'padding_mobile' => au_box( 0, 12, 0, 12 ) ] );

// Inner pages
$inner = [ 'Rooms', 'Room Single', 'Special Offers', 'About', 'Facilities', 'Gallery', 'Gallery Carousel', 'News', 'News Single', 'Contact' ];
$icards = [];
foreach ( $inner as $i => $name ) {
	$icards[] = au_imgbox( au_media( 'inner-' . ( $i + 1 ) ), $name, '', 'au-inner', '#', 'center' );
}
$inner_section = au_section( 'inner-pages', 'au-light', [
	au_head( 'Ready-made Layouts', 'Inner Pages Preview' ),
	au_stagger( au_grid( 5, $icards, '', 30, 3, 2 ), 'fadeInUp', 110, 0, 5 ),
] );

// Pricing
$plans = [
	[ '1 Site License', '$59', '$39', [ '1 site', 'All demos included', '1 year support', 'Lifetime updates', '30-day money-back guarantee' ], false ],
	[ '10 Sites License', '$129', '$99', [ '10 sites', 'All demos included', '1 year support', 'Lifetime updates', '30-day money-back guarantee' ], true ],
	[ 'Unlimited Sites License', '$199', '$159', [ 'Unlimited sites', 'All demos included', '1 year support', 'Lifetime updates', '30-day money-back guarantee' ], false ],
	[ 'Marketplace License', '', '$69', [ '1 site', 'All demos included', '6 months support', 'Lifetime updates', 'Bought through a marketplace' ], false ],
];
$pcards = [];
foreach ( $plans as [ $name, $old, $price, $items, $featured ] ) {
	$pcards[] = au_stack( [
		au_h( $name, 'h3' ),
		au_h( ( $old ? "<del>$old</del>" : '' ) . $price . '<small>one-time</small>', 'div', 'au-price' ),
		au_t( '<p>Pay once, use it forever.</p>', 'au-plan-note' ),
		au_list( $items, 'au-plan-list' ),
		au_btn( 'Purchase Now', '#', $featured ? 'au-btn-primary au-btn-block' : 'au-btn-dark au-btn-block' ),
	], 'au-plan' . ( $featured ? ' au-plan-featured' : '' ), 14 );
}
$pricing_section = au_section( 'pricing', 'au-alt', [
	au_head( 'Simple Pricing', 'Choose Your Plan' ),
	au_stagger( au_grid( 4, $pcards, '', 30, 2, 1, [ 'grid_align_items' => 'stretch' ] ), 'fadeInUp', 140 ),
] );

// Final call to action
$cta = au_section( 'get', 'au-cta au-dark', [
	au_stagger( au_stack( [
		au_eyebrow( 'Get Aurelia Now' ),
		au_h( 'Build a stunning, powerful hotel website in no time!', 'h2', '', [ 'align' => 'center' ] ),
		au_t( '<p style="text-align:center">One-time purchase only. No additional fees required.</p>' ),
		au_row( [ au_btn( '$39 – Purchase Now', $buy, 'au-btn-primary' ), au_btn( 'Compare plans', $buy, 'au-btn-outline' ) ], '', 14, [ 'flex_justify_content' => 'center', 'margin' => au_box( 16, 0, 0, 0 ) ] ),
	], '', 14, [ 'max_width' => au_px( 860 ), 'flex_align_items' => 'center', 'margin' => [ 'unit' => 'px', 'top' => '0', 'right' => 'auto', 'bottom' => '0', 'left' => 'auto', 'isLinked' => false ] ] ), 'fadeInUp', 150 ),
], au_bg( au_media( 'cta-bg' ), .72 ) + [
	'padding'                  => au_box( 170, 24 ),
	'padding_mobile'           => au_box( 110, 16 ),
	'background_attachment'    => 'fixed',
] );

$data = [ $hero, $highlights, $demo_section, $review_section, $booking_section, $inner_section, $pricing_section, $cta ];
$home = au_save_page( 'home', 'Home', $data );
echo "page: home ($home)\n";

/* 4. Front page and header menu. */
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

$menu_name = 'Main';
$menu      = wp_get_nav_menu_object( $menu_name );
$menu_id   = $menu ? $menu->term_id : wp_create_nav_menu( $menu_name );
foreach ( wp_get_nav_menu_items( $menu_id ) ?: [] as $item ) {
	wp_delete_post( $item->ID, true );
}
foreach ( [ 'Intro' => '#intro', 'Demos' => '#demos', 'Features' => '#features', 'Reviews' => '#reviews', 'Pricing' => '#pricing' ] as $title => $url ) {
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
echo "done: " . AU_URL . "/\n";
