<?php
/**
 * Helpers that write Elementor page data (Elementor 4.3: flexbox/grid containers and classic widgets).
 * Layout (padding, gaps, columns, backgrounds) lives in Elementor settings so it can be changed in the editor;
 * the finer look (cards, hover effects, fonts) comes from the child theme's style.css through CSS classes.
 */

$GLOBALS['au_seed'] = 'site';
$GLOBALS['au_n']    = 0;

/** Element ids come from the page and the element's position, so a rebuild keeps them stable. */
function au_begin( string $seed ) {
	$GLOBALS['au_seed'] = $seed;
	$GLOBALS['au_n']    = 0;
}
function au_eid() {
	$GLOBALS['au_n']++;
	return substr( md5( $GLOBALS['au_seed'] . '#' . $GLOBALS['au_n'] ), 0, 7 );
}

function au_px( $n ) { return [ 'unit' => 'px', 'size' => $n, 'sizes' => [] ]; }
function au_box( $t, $r = null, $b = null, $l = null ) {
	$r = $r ?? $t;
	$b = $b ?? $t;
	$l = $l ?? $r;
	return [ 'unit' => 'px', 'top' => (string) $t, 'right' => (string) $r, 'bottom' => (string) $b, 'left' => (string) $l, 'isLinked' => ( $t == $r && $r == $b && $b == $l ) ];
}
function au_gap( $row, $col = null ) {
	$col = $col ?? $row;
	return [ 'unit' => 'px', 'size' => $row, 'column' => (string) $col, 'row' => (string) $row, 'isLinked' => $row == $col ];
}
function au_cols( $n ) {
	return is_string( $n ) ? [ 'unit' => 'custom', 'size' => $n, 'sizes' => [] ] : [ 'unit' => 'fr', 'size' => $n, 'sizes' => [] ];
}

/* ---------- Media ---------- */

/**
 * Imports _build/images/<name>.png or .jpg into the Media Library once; returns [ 'id' => …, 'url' => … ].
 * $title is the attachment title (the image carousel shows it as the caption).
 */
function au_media( string $name, string $title = '' ) {
	static $cache = [];
	if ( isset( $cache[ $name ] ) ) {
		return $cache[ $name ];
	}
	$ext = file_exists( __DIR__ . "/images/$name.png" ) ? 'png' : 'jpg';
	$src = __DIR__ . "/images/$name.$ext";
	if ( ! file_exists( $src ) ) {
		throw new RuntimeException( "missing image $src" );
	}
	$hash  = md5_file( $src );
	$found = get_posts( [ 'post_type' => 'attachment', 'meta_key' => '_au_source', 'meta_value' => $name, 'numberposts' => 1, 'post_status' => 'any' ] );
	// An image whose file changed since it was imported is replaced (same name, new attachment).
	if ( $found && get_post_meta( $found[0]->ID, '_au_hash', true ) !== $hash ) {
		wp_delete_attachment( $found[0]->ID, true );
		$found = [];
	}
	if ( $found ) {
		$id = $found[0]->ID;
	} else {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$tmp = wp_tempnam( $name );
		copy( $src, $tmp );
		$id = media_handle_sideload( [ 'name' => "aurelia-$name.$ext", 'tmp_name' => $tmp ], 0, $title ?: ucwords( str_replace( '-', ' ', $name ) ) );
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( "image $name: " . $id->get_error_message() );
		}
		update_post_meta( $id, '_au_source', $name );
		update_post_meta( $id, '_au_hash', $hash );
	}
	if ( $title && get_the_title( $id ) !== $title ) {
		wp_update_post( [ 'ID' => $id, 'post_title' => $title ] );
	}
	return $cache[ $name ] = [ 'id' => (int) $id, 'url' => wp_get_attachment_url( $id ), 'alt' => '', 'source' => 'library' ];
}

/* ---------- Containers ---------- */

function au_con( array $s, array $children = [], bool $inner = true ) {
	$s += [ 'content_width' => 'full' ];
	return [
		'id'       => au_eid(),
		'elType'   => 'container',
		'isInner'  => $inner,
		'settings' => $s,
		'elements' => array_values( array_filter( $children ) ),
	];
}
/** A page band: full width, content boxed to the site width. */
function au_section( string $id, string $class, array $children, array $s = [] ) {
	return au_con(
		$s + [
			'content_width'  => 'boxed',
			'boxed_width'    => au_px( 1320 ),
			'flex_direction' => 'column',
			'flex_gap'       => au_gap( 0 ),
			'padding'        => au_box( 110, 24 ),
			'padding_tablet' => au_box( 90, 24 ),
			'padding_mobile' => au_box( 70, 16 ),
			'css_classes'    => trim( "au-section $class" ),
			'_element_id'    => $id,
			'html_tag'       => 'section',
		],
		$children,
		false
	);
}
function au_stack( array $children, string $class = '', int $gap = 16, array $s = [] ) {
	return au_con( $s + [ 'flex_direction' => 'column', 'flex_gap' => au_gap( $gap ), 'css_classes' => $class ], $children );
}
function au_row( array $children, string $class = '', int $gap = 12, array $s = [] ) {
	return au_con( $s + [ 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => au_gap( $gap ), 'flex_align_items' => 'center', 'css_classes' => $class ], $children );
}
function au_grid( $cols, array $children, string $class = '', int $gap = 30, $tablet = 2, $mobile = 1, array $s = [] ) {
	$auto = [ 'unit' => 'custom', 'size' => 'auto', 'sizes' => [] ];
	return au_con(
		$s + [
			'container_type'           => 'grid',
			'grid_columns_grid'        => au_cols( $cols ),
			'grid_columns_grid_tablet' => au_cols( $tablet ),
			'grid_columns_grid_mobile' => au_cols( $mobile ),
			'grid_rows_grid'           => $auto,
			'grid_rows_grid_tablet'    => $auto,
			'grid_rows_grid_mobile'    => $auto,
			'grid_gaps'                => au_gap( $gap ),
			'grid_gaps_mobile'         => au_gap( min( $gap, 20 ) ),
			'grid_outline'             => 'no',
			'css_classes'              => $class,
		],
		$children
	);
}
/** Background image with a dark overlay (Elementor > Style > Background / Background Overlay). */
function au_bg( array $media, float $overlay = .75, string $color = '#181818' ) {
	return [
		'background_background'         => 'classic',
		'background_color'              => $color,
		'background_image'              => $media,
		'background_position'           => 'center center',
		'background_size'               => 'cover',
		'background_repeat'             => 'no-repeat',
		'background_overlay_background' => 'classic',
		'background_overlay_color'      => $color,
		'background_overlay_opacity'    => [ 'unit' => 'px', 'size' => $overlay, 'sizes' => [] ],
	];
}

/* ---------- Widgets ---------- */

function au_w( string $type, array $s, string $class = '' ) {
	if ( '' !== $class ) {
		$s['_css_classes'] = $class;
	}
	return [ 'id' => au_eid(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $s, 'elements' => [] ];
}
function au_h( string $text, string $tag = 'h2', string $class = '', array $s = [] ) {
	return au_w( 'heading', $s + [ 'title' => $text, 'header_size' => $tag ], $class );
}
function au_t( string $html, string $class = '' ) {
	return au_w( 'text-editor', [ 'editor' => $html ], $class );
}
function au_eyebrow( string $text, string $align = 'center' ) {
	return au_w( 'heading', [ 'title' => $text, 'header_size' => 'div', 'align' => $align ], 'au-eyebrow' );
}
function au_link( string $url ) {
	return [ 'url' => $url, 'is_external' => '', 'nofollow' => '', 'custom_attributes' => '' ];
}
function au_btn( string $text, string $url, string $class = 'au-btn-primary', string $align = '' ) {
	$s = [ 'text' => $text, 'link' => au_link( $url ) ];
	if ( $align ) {
		$s['align'] = $align;
	}
	return au_w( 'button', $s, "au-btn $class" );
}
function au_image( array $media, string $class = '' ) {
	return au_w( 'image', [ 'image' => $media, 'image_size' => 'large' ], $class );
}
/** Image box: image on top, title and text below (used for every card grid). */
function au_imgbox( array $media, string $title, string $desc, string $class, string $url = '', string $align = 'left' ) {
	$s = [
		'image'            => $media,
		'thumbnail_size'   => 'large',
		'title_text'       => $title,
		'description_text' => $desc,
		'title_size'       => 'h3',
		'position'         => 'top',
		'text_align'       => $align,
		'image_size'       => [ 'unit' => '%', 'size' => 100, 'sizes' => [] ],
		'image_space'      => au_px( 22 ),
	];
	if ( $url ) {
		$s['link'] = au_link( $url );
	}
	return au_w( 'image-box', $s, $class );
}
function au_list( array $items, string $class, string $icon = 'fas fa-check', string $layout = 'traditional' ) {
	$list = [];
	foreach ( $items as $text ) {
		$list[] = [ '_id' => au_eid(), 'text' => $text, 'selected_icon' => [ 'value' => $icon, 'library' => 'fa-solid' ] ];
	}
	return au_w( 'icon-list', [ 'icon_list' => $list, 'view' => $layout ], $class );
}
function au_stars( float $rating = 5 ) {
	return au_w( 'star-rating', [ 'rating_scale' => '5', 'rating' => $rating, 'star_style' => 'star_unicode' ], 'au-review-stars' );
}

/* ---------- Motion ---------- */

/** Entrance animation (Elementor > Advanced > Motion Effects): widgets use _animation, containers animation. */
function au_anim( array $el, string $name = 'fadeInUp', int $delay = 0 ) {
	$key = 'widget' === $el['elType'] ? '_animation' : 'animation';
	$el['settings'][ $key ] = $name;
	if ( $delay ) {
		$el['settings'][ $key . '_delay' ] = $delay;
	}
	return $el;
}
/** The children of a container come in one after another. */
function au_stagger( array $con, string $name = 'fadeInUp', int $step = 120, int $start = 0, int $cap = 4 ) {
	foreach ( $con['elements'] as $i => $child ) {
		$con['elements'][ $i ] = au_anim( $child, $name, $start + ( $i % $cap ) * $step );
	}
	return $con;
}

/** Section heading: eyebrow, title, optional lead, centred. */
function au_head( string $eyebrow, string $title, string $lead = '' ) {
	return au_stagger(
		au_stack(
			[
				au_eyebrow( $eyebrow ),
				au_h( $title, 'h2', '', [ 'align' => 'center' ] ),
				$lead ? au_t( "<p>$lead</p>", 'au-lead' ) : null,
			],
			'au-head',
			10,
			[ 'margin' => au_box( 0, 0, 50, 0 ), 'margin_mobile' => au_box( 0, 0, 36, 0 ) ]
		),
		'fadeInUp',
		120
	);
}

/** Saves a page built with Elementor (found by slug, created when missing). */
function au_save_page( string $slug, string $title, array $data ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	$args = [ 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => '' ];
	$id   = $page ? wp_update_post( [ 'ID' => $page->ID ] + $args ) : wp_insert_post( $args );
	if ( is_wp_error( $id ) || ! $id ) {
		throw new RuntimeException( "page $slug not saved" );
	}
	update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $id, '_elementor_page_settings', [ 'hide_title' => 'yes' ] );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	foreach ( [ '_elementor_css', '_elementor_element_cache', '_elementor_page_assets' ] as $k ) {
		delete_post_meta( $id, $k );
	}
	return (int) $id;
}
