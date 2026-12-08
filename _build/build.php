<?php
/**
 * Step 4: Elementor site settings, the Home page (all sections), the header menu and the front page.
 * Safe to run again: the Home page is overwritten with the content below.
 *   C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\build.php"
 * Content: Silverlake.docx, in a concise form (each service keeps its intro and the names of its three offerings).
 */
require __DIR__ . '/bootstrap.php';
require SL_SITE . '/wp-load.php';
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
$kit['system_colors']     = [ $color( 'primary', 'Primary', '#0D2236' ), $color( 'secondary', 'Secondary', '#2B6E99' ), $color( 'text', 'Text', '#4A5A6B' ), $color( 'accent', 'Accent', '#8FB8D6' ) ];
$kit['custom_colors']     = [ $color( 'slsilver', 'Silver', '#C9D2DC' ), $color( 'slmist', 'Mist', '#F3F6F9' ), $color( 'slwhite', 'White', '#FFFFFF' ) ];
$kit['system_typography'] = [ $font( 'primary', 'Primary', 'DM Serif Display', '400' ), $font( 'secondary', 'Secondary', 'DM Serif Display', '400' ), $font( 'text', 'Text', 'Inter', '400' ), $font( 'accent', 'Accent', 'Inter', '600' ) ];
$kit['container_width']       = sl_px( 1200 );
$kit['container_padding']     = sl_box( 0 );
$kit['space_between_widgets'] = sl_gap( 0 );
$kit['site_name']             = get_bloginfo( 'name' );
update_post_meta( $kit_id, '_elementor_page_settings', $kit );
echo "site settings: kit $kit_id\n";

/* 3. Content. */
sl_begin( 'silverlake-home' );
$email   = get_theme_mod( 'sl_email', '' );
$contact = $email ? "mailto:$email" : '#contact'; // set the email in Appearance > Customize > Silverlake contact, then rebuild

/** Boxed section with the site's vertical rhythm. */
$section = function ( string $id, string $class, array $children, array $s = [] ) {
	return sl_con(
		$s + [
			'content_width'  => 'boxed',
			'boxed_width'    => sl_px( 1200 ),
			'flex_direction' => 'column',
			'flex_gap'       => sl_gap( 0 ),
			'padding'        => sl_box( 110, 24 ),
			'padding_tablet' => sl_box( 90, 24 ),
			'padding_mobile' => sl_box( 72, 20 ),
			'css_classes'    => trim( "sl-section $class" ),
			'_element_id'    => $id,
			'html_tag'       => 'section',
		],
		$children,
		false
	);
};
/** Eyebrow + title (+ lead). */
$head = function ( string $eyebrow, string $title, string $lead = '', string $align = 'center' ) {
	return sl_stagger(
		sl_stack(
			[
				sl_eyebrow( $eyebrow, $align ),
				sl_h( $title, 'h2', '', [ 'align' => $align ] ),
				$lead ? sl_t( "<p>$lead</p>", 'sl-lead' ) : null,
			],
			"sl-head sl-head-$align",
			14,
			[ 'max_width' => sl_px( 'center' === $align ? 760 : 620 ), 'margin' => 'center' === $align ? [ 'unit' => 'px', 'top' => '0', 'right' => 'auto', 'bottom' => '56', 'left' => 'auto', 'isLinked' => false ] : sl_box( 0, 0, 28, 0 ), 'margin_mobile' => [ 'unit' => 'px', 'top' => '0', 'right' => 'auto', 'bottom' => '36', 'left' => 'auto', 'isLinked' => false ] ]
		),
		'fadeInUp',
		120
	);
};

// Hero
$hero = sl_con(
	[
		'content_width'        => 'boxed',
		'boxed_width'          => sl_px( 1200 ),
		'flex_direction'       => 'column',
		'flex_justify_content' => 'center',
		'flex_align_items'     => 'flex-start',
		'min_height'           => [ 'unit' => 'vh', 'size' => 92, 'sizes' => [] ],
		'min_height_mobile'    => [ 'unit' => 'vh', 'size' => 88, 'sizes' => [] ],
		'padding'              => sl_box( 160, 24, 120, 24 ),
		'padding_mobile'       => sl_box( 130, 20, 80, 20 ),
		'css_classes'          => 'sl-hero sl-dark',
		'_element_id'          => 'home',
		'html_tag'             => 'section',
	] + sl_bg( sl_media( 'hero', 'Kuala Lumpur skyline' ), .7, '#0D2236' ),
	[
		sl_stagger(
			sl_stack(
				[
					sl_eyebrow( 'Headquartered in Malaysia &middot; Global Reach', 'left' ),
					sl_h( 'Global Advisory, Capability Building, and Strategic Policy Intelligence', 'h1' ),
					sl_t( '<p>We partner with enterprises, educational institutions, and international organisations to drive sustainable growth, develop future-ready talent, and navigate complex regulatory landscapes.</p>', 'sl-hero-text' ),
					sl_row(
						[
							sl_btn( 'Explore Our Services', '#services', 'sl-btn-primary' ),
							sl_btn( 'Talk to Us', $contact, 'sl-btn-ghost' ),
						],
						'sl-btns',
						14
					),
				],
				'sl-hero-content',
				22,
				[ 'max_width' => sl_px( 820 ) ]
			),
			'fadeInUp',
			150
		),
		sl_t( '<p><span>Business Consulting</span><span>Educational Consulting</span><span>Training Consulting</span><span>Malaysia Policy Insights</span></p>', 'sl-pillars' ),
	],
	false
);

// About
$about = $section( 'about', 'sl-about', [
	sl_grid( 2, [
		sl_anim( sl_stack( [
			sl_image( sl_media( 'about', 'Silverlake advisory team at work' ), 'sl-about-img' ),
			sl_t( '<p><strong>Southeast Asian hub</strong><span>Bridging global best practice with grounded regional execution</span></p>', 'sl-about-badge' ),
		], 'sl-about-media', 0 ), 'fadeInLeft' ),
		sl_stagger( sl_stack( [
			sl_eyebrow( 'About Us', 'left' ),
			sl_h( 'An international advisory firm with a Malaysian home base' ),
			sl_t( '<p>Silverlake Management Consulting specialises in business consulting, educational development, workforce training, and Malaysian policy intelligence. We work across borders with corporations, higher education institutions, and public-sector stakeholders to solve complex strategic challenges and build enduring organisational capability.</p><p>We combine analytical rigour with collaborative delivery to achieve measurable impact worldwide.</p>' ),
			sl_list( [ 'Enterprises &amp; investors', 'Higher education institutions', 'Public-sector &amp; international organisations' ], 'sl-audience', 'fas fa-check' ),
		], 'sl-about-text', 18 ), 'fadeInUp', 110 ),
	], 'sl-about-grid', 72, 1, 1, [ 'grid_columns_grid' => sl_cols( '0.9fr 1.1fr' ), 'grid_gaps_tablet' => sl_gap( 48 ) ] + [ 'flex_align_items' => 'center' ] ),
] );

// Services: the four practices, each with its three offerings (titles only in this concise version).
$services = [
	[ 'service-business', '01', 'Business Consulting', 'Guiding enterprises, investors and institutions through growth, operational transformation and cross-border expansion.',
		[ 'Corporate Strategy &amp; Cross-Border Expansion', 'Organisational Design &amp; Governance', 'Strategic Partnership Structuring' ] ],
	[ 'service-education', '02', 'Educational Consulting', 'Helping universities and education providers elevate quality, expand global reach and build pathways for learner success.',
		[ 'Institutional Development &amp; Quality Readiness', 'Cross-Border Academic Partnerships', 'Global Student Pathway Advisory' ] ],
	[ 'service-training', '03', 'Training Consulting', 'Designing and scaling targeted training that strengthens leadership and workforce readiness across global teams.',
		[ 'Training Needs Analysis &amp; Capability Frameworks', 'Educator &amp; Professional Development Programmes', 'Programme Localisation &amp; Delivery' ] ],
	[ 'service-policy', '04', 'Malaysia Policy Insights &amp; Regulatory Advisory', 'Evidence-based policy intelligence that helps global clients anticipate regulatory shifts and align with national priorities.',
		[ 'Regulatory &amp; Policy Monitoring <em>(NIMP 2030, MADANI Economy)</em>', 'Stakeholder &amp; Institutional Navigation <em>(MITI, MIDA, MOHE, MQA)</em>', 'Compliance &amp; Strategic Impact Assessments' ] ],
];
$cards = [];
foreach ( $services as [ $img, $num, $title, $intro, $items ] ) {
	$cards[] = sl_con(
		[ 'flex_direction' => 'column', 'flex_gap' => sl_gap( 0 ), 'css_classes' => 'sl-card' ],
		[
			sl_image( sl_media( $img, wp_strip_all_tags( html_entity_decode( $title ) ) ), 'sl-card-img' ),
			sl_stack( [
				sl_w( 'heading', [ 'title' => $num, 'header_size' => 'div' ], 'sl-card-num' ),
				sl_h( $title, 'h3' ),
				sl_t( "<p>$intro</p>" ),
				sl_list( $items, 'sl-card-list', 'fas fa-arrow-right' ),
			], 'sl-card-body', 14, [ 'padding' => sl_box( 32, 32, 36, 32 ), 'padding_mobile' => sl_box( 26, 22, 28, 22 ) ] ),
		]
	);
}
$services_section = $section( 'services', 'sl-services', [
	$head( 'What We Do', 'Four practices, one integrated partner', 'Practical, commercially grounded advice for an interconnected global economy.' ),
	sl_stagger( sl_grid( 2, $cards, 'sl-cards', 28, 2, 1 ), 'fadeInUp', 120, 0, 2 ),
] );

// Approach: a slim dark band with how Silverlake works (from the About text).
$principle = fn( $icon, $title, $text ) => sl_w( 'icon-box', [
	'selected_icon'    => [ 'value' => $icon, 'library' => 'fa-solid' ],
	'title_text'       => $title,
	'description_text' => $text,
	'title_size'       => 'h4',
	'position'         => 'top',
	'text_align'       => 'left',
], 'sl-principle' );
$approach = $section( 'approach', 'sl-approach sl-dark', [
	$head( 'Our Approach', 'Global perspective, grounded execution' ),
	sl_stagger( sl_grid( 4, [
		$principle( 'fas fa-globe-asia', 'Global reach', 'Best practices from around the world, applied to your market.' ),
		$principle( 'fas fa-map-marker-alt', 'Regional depth', 'A strategic Southeast Asian hub with on-the-ground insight.' ),
		$principle( 'fas fa-chart-line', 'Analytical rigour', 'Evidence-based recommendations you can act on with confidence.' ),
		$principle( 'fas fa-handshake', 'Collaborative delivery', 'We work alongside your teams to build lasting capability.' ),
	], 'sl-principles', 28, 2, 1 ), 'fadeInUp', 110 ),
], [ 'background_background' => 'classic', 'background_color' => '#0D2236' ] );

// Contact call to action.
$cta = sl_con(
	[
		'content_width'        => 'boxed',
		'boxed_width'          => sl_px( 900 ),
		'flex_direction'       => 'column',
		'flex_align_items'     => 'center',
		'flex_gap'             => sl_gap( 22 ),
		'padding'              => sl_box( 120, 24 ),
		'padding_mobile'       => sl_box( 84, 20 ),
		'css_classes'          => 'sl-cta sl-dark',
		'_element_id'          => 'contact',
		'html_tag'             => 'section',
	] + sl_bg( sl_media( 'cta', 'Kuala Lumpur at night' ), .8, '#0D2236' ),
	array_map( fn( $el ) => sl_anim( $el, 'fadeInUp' ), [
		sl_eyebrow( "Let's Talk" ),
		sl_h( 'Ready to take your next strategic step?', 'h2', '', [ 'align' => 'center' ] ),
		sl_t( '<p>Whether you are expanding into Southeast Asia, strengthening an institution or building workforce capability, we would be glad to help.</p>', 'sl-cta-text' ),
		sl_btn( 'Start a Conversation', $contact, 'sl-btn-primary', 'center' ),
	] ),
	false
);

$data = [ $hero, $about, $services_section, $approach, $cta ];
$home = sl_save_page( 'home', 'Home', $data );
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
foreach ( [ 'About' => '#about', 'Services' => '#services', 'Approach' => '#approach', 'Contact' => '#contact' ] as $title => $url ) {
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
echo 'done: ' . SL_URL . "/\n";
