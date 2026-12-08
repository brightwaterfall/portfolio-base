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
		'padding'              => sl_box( 170, 24, 130, 24 ),
		'padding_mobile'       => sl_box( 130, 20, 90, 20 ),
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
	],
	false
);

// About: photo with a stack of business cards; the clients as luggage tags.
$tag = fn( $icon, $text ) => sl_w( 'icon-box', [
	'selected_icon' => [ 'value' => $icon, 'library' => 'fa-solid' ],
	'title_text'    => $text,
	'description_text' => '',
	'title_size'    => 'div',
	'position'      => 'left',
], 'sl-luggage' );
$about = $section( 'about', 'sl-about', [
	sl_grid( 2, [
		sl_anim( sl_stack( [
			sl_image( sl_media( 'about', 'Silverlake advisory team at work' ), 'sl-about-img' ),
			sl_t( '<p class="sl-bc-name">Silverlake</p><p class="sl-bc-sub">Management Consulting</p><p class="sl-bc-meta"><span>Southeast Asian hub</span><span>Global reach</span></p>', 'sl-bizcard' ),
		], 'sl-about-media', 0 ), 'fadeInLeft' ),
		sl_stagger( sl_stack( [
			sl_eyebrow( 'About Us', 'left' ),
			sl_h( 'An international advisory firm with a Malaysian home base' ),
			sl_t( '<p>Silverlake Management Consulting specialises in business consulting, educational development, workforce training, and Malaysian policy intelligence. We work across borders with corporations, higher education institutions, and public-sector stakeholders to solve complex strategic challenges and build enduring organisational capability.</p><p>We combine analytical rigour with collaborative delivery to achieve measurable impact worldwide.</p>' ),
			sl_row( [
				$tag( 'fas fa-briefcase', 'Enterprises &amp; investors' ),
				$tag( 'fas fa-graduation-cap', 'Higher education' ),
				$tag( 'fas fa-landmark', 'Public sector' ),
			], 'sl-tags', 18, [ 'margin' => sl_box( 10, 0, 0, 0 ) ] ),
		], 'sl-about-text', 18 ), 'fadeInUp', 110 ),
	], 'sl-about-grid', 80, 1, 1, [ 'grid_columns_grid' => sl_cols( '0.9fr 1.1fr' ), 'grid_gaps_tablet' => sl_gap( 56 ) ] ),
] );

// Services: each practice is drawn as an object: notebook, certificate, clipboard, policy dossier.
$services = [
	[ 'sl-notebook', sl_box( 18, 18, 0, 58 ), sl_box( 14, 14, 0, 46 ), 'service-business', '01', 'Business Consulting', 'Guiding enterprises, investors and institutions through growth, operational transformation and cross-border expansion.',
		[ 'Corporate Strategy &amp; Cross-Border Expansion', 'Organisational Design &amp; Governance', 'Strategic Partnership Structuring' ] ],
	[ 'sl-diploma', sl_box( 22 ), sl_box( 16 ), 'service-education', '02', 'Educational Consulting', 'Helping universities and education providers elevate quality, expand global reach and build pathways for learner success.',
		[ 'Institutional Development &amp; Quality Readiness', 'Cross-Border Academic Partnerships', 'Global Student Pathway Advisory' ] ],
	[ 'sl-clipboard', sl_box( 54, 16, 16, 16 ), sl_box( 50, 12, 12, 12 ), 'service-training', '03', 'Training Consulting', 'Designing and scaling targeted training that strengthens leadership and workforce readiness across global teams.',
		[ 'Training Needs Analysis &amp; Capability Frameworks', 'Educator &amp; Professional Development Programmes', 'Programme Localisation &amp; Delivery' ] ],
	[ 'sl-dossier', sl_box( 16 ), sl_box( 12 ), 'service-policy', '04', 'Malaysia Policy Insights &amp; Regulatory Advisory', 'Evidence-based policy intelligence that helps global clients anticipate regulatory shifts and align with national priorities.',
		[ 'Regulatory &amp; Policy Monitoring <em>(NIMP 2030, MADANI Economy)</em>', 'Stakeholder &amp; Institutional Navigation <em>(MITI, MIDA, MOHE, MQA)</em>', 'Compliance &amp; Strategic Impact Assessments' ] ],
];
$cards = [];
foreach ( $services as [ $object, $pad, $pad_m, $img, $num, $title, $intro, $items ] ) {
	$cards[] = sl_con(
		[ 'flex_direction' => 'column', 'flex_gap' => sl_gap( 0 ), 'padding' => $pad, 'padding_mobile' => $pad_m, 'css_classes' => "sl-card $object" ],
		[
			sl_image( sl_media( $img, wp_strip_all_tags( html_entity_decode( $title ) ) ), 'sl-card-img' ),
			sl_stack( [
				sl_w( 'heading', [ 'title' => $num, 'header_size' => 'div' ], 'sl-card-num' ),
				sl_h( $title, 'h3' ),
				sl_t( "<p>$intro</p>" ),
				sl_list( $items, 'sl-card-list', 'fas fa-arrow-right' ),
			], 'sl-card-body', 14, [ 'padding' => sl_box( 30, 30, 34, 30 ), 'padding_mobile' => sl_box( 24, 20, 26, 20 ) ] ),
		]
	);
}
$services_section = $section( 'services', 'sl-services', [
	$head( 'What We Do', 'Four practices, one integrated partner', 'Practical, commercially grounded advice for an interconnected global economy.' ),
	sl_stagger( sl_grid( 2, $cards, 'sl-cards', 48, 2, 1, [ 'grid_gaps_mobile' => sl_gap( 40 ) ] ), 'fadeInUp', 120, 0, 2 ),
] );

// Contact: a letter in an open envelope, with a stamp, a postmark and a wax seal.
$cta = sl_con(
	[
		'content_width'        => 'boxed',
		'boxed_width'          => sl_px( 860 ),
		'flex_direction'       => 'column',
		'flex_align_items'     => 'stretch',
		'padding'              => sl_box( 110, 24 ),
		'padding_mobile'       => sl_box( 80, 14 ),
		'css_classes'          => 'sl-cta sl-dark',
		'_element_id'          => 'contact',
		'html_tag'             => 'section',
	] + sl_bg( sl_media( 'cta', 'Kuala Lumpur at night' ), .82, '#0D2236' ),
	[
		sl_anim( sl_con( [ 'flex_direction' => 'column', 'flex_gap' => sl_gap( 0 ), 'css_classes' => 'sl-envelope' ], [
			sl_con( [ 'flex_direction' => 'column', 'flex_align_items' => 'center', 'flex_gap' => sl_gap( 18 ), 'padding' => sl_box( 64, 56, 170, 56 ), 'padding_mobile' => sl_box( 96, 22, 150, 22 ), 'css_classes' => 'sl-letter' ], [
				sl_eyebrow( "Let's Talk" ),
				sl_h( 'Ready to take your next strategic step?', 'h2', '', [ 'align' => 'center' ] ),
				sl_t( '<p>Whether you are expanding into Southeast Asia, strengthening an institution or building workforce capability, we would be glad to help.</p>', 'sl-cta-text' ),
				sl_btn( 'Start a Conversation', $contact, 'sl-btn-primary', 'center' ),
			] ),
			sl_w( 'html', [ 'html' => '<span class="sl-seal" aria-hidden="true">S</span>' ], 'sl-seal-wrap' ),
		] ), 'fadeInUp' ),
	],
	false
);

$data = [ $hero, $about, $services_section, $cta ];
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
foreach ( [ 'About' => '#about', 'Services' => '#services', 'Contact' => '#contact' ] as $title => $url ) {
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
