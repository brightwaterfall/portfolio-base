<?php
/**
 * Makes the landing page's images in _build/images/ (then build.php imports them into the Media Library).
 * - Photos: hotel and resort photos from Unsplash (free licence, https://unsplash.com/license), downloaded once to images/src/.
 * - Demo and inner-page previews: website mock-ups drawn with GD from those photos (fake homepage screenshots),
 *   in Marcellus and Jost like the site. Replace them with real screenshots of your demos when you have them.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\make-images.php"
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$OUT  = __DIR__ . '/images';
$SRC  = "$OUT/src";
$SERIF = __DIR__ . '/fonts/Marcellus-Regular.ttf';
$SANS  = __DIR__ . '/fonts/Jost.ttf';
@mkdir( $SRC, 0777, true );

/** Unsplash photo by id, cached locally. */
function photo( string $id ) {
	global $SRC;
	$f = "$SRC/$id.jpg";
	if ( ! file_exists( $f ) || filesize( $f ) < 5000 ) {
		$data = file_get_contents( "https://images.unsplash.com/photo-$id?w=1600&q=80&fm=jpg" );
		if ( ! $data ) {
			throw new RuntimeException( "download failed: $id" );
		}
		file_put_contents( $f, $data );
	}
	return imagecreatefromjpeg( $f );
}
/** Draws $src into the box, cropped to cover it. */
function cover( $dst, $src, int $x, int $y, int $w, int $h, float $focusY = .5 ) {
	$sw = imagesx( $src );
	$sh = imagesy( $src );
	$scale = max( $w / $sw, $h / $sh );
	$cw = (int) round( $w / $scale );
	$ch = (int) round( $h / $scale );
	$cx = (int) ( ( $sw - $cw ) / 2 );
	$cy = (int) ( ( $sh - $ch ) * $focusY );
	imagecopyresampled( $dst, $src, $x, $y, $cx, $cy, $w, $h, $cw, $ch );
}
function rgba( $im, string $hex, float $alpha = 1 ) {
	[ $r, $g, $b ] = sscanf( ltrim( $hex, '#' ), '%02x%02x%02x' );
	return imagecolorallocatealpha( $im, $r, $g, $b, (int) round( 127 * ( 1 - $alpha ) ) );
}
function rect( $im, $x, $y, $w, $h, string $hex, float $alpha = 1 ) {
	imagefilledrectangle( $im, (int) $x, (int) $y, (int) ( $x + $w - 1 ), (int) ( $y + $h - 1 ), rgba( $im, $hex, $alpha ) );
}
/** Text; $align: l, c (centred on $x) or r. Returns the text width. */
function text( $im, string $s, float $size, $x, $y, string $hex, string $font, string $align = 'l', float $spacing = 0 ) {
	if ( $spacing ) {
		$s = implode( str_repeat( ' ', 1 ), mb_str_split( $s ) );
	}
	$box = imagettfbbox( $size, 0, $font, $s );
	$w   = $box[2] - $box[0];
	$px  = 'c' === $align ? $x - $w / 2 : ( 'r' === $align ? $x - $w : $x );
	imagettftext( $im, $size, 0, (int) $px, (int) $y, rgba( $im, $hex ), $font, $s );
	return $w;
}
/** Grey placeholder lines of body text. */
function lines( $im, $x, $y, $w, int $n, string $hex = '#d9d4cc', $gap = 14, $h = 6, $align = 'l' ) {
	for ( $i = 0; $i < $n; $i++ ) {
		$lw = $i === $n - 1 ? $w * .6 : $w * ( .92 + ( ( $i * 37 ) % 9 ) / 100 );
		$lx = 'c' === $align ? $x + ( $w - $lw ) / 2 : $x;
		rect( $im, $lx, $y + $i * $gap, $lw, $h, $hex );
	}
}
function save( $im, string $name, int $q = 82 ) {
	global $OUT;
	imageinterlace( $im, true );
	imagejpeg( $im, "$OUT/$name.jpg", $q );
	imagedestroy( $im );
	echo "  $name.jpg\n";
}
function plain_photo( string $id, string $name, int $w, int $h, float $focusY = .5 ) {
	$im = imagecreatetruecolor( $w, $h );
	cover( $im, photo( $id ), 0, 0, $w, $h, $focusY );
	save( $im, $name );
}

/* ---------- Homepage mock-up (demo previews and hero screenshots) ---------- */
function homepage( string $name, string $hero, array $cards, string $title, string $eyebrow, string $variant = 'light', string $align = 'c', int $W = 800, int $H = 1000 ) {
	global $SERIF, $SANS;
	$k    = $W / 800;
	$im   = imagecreatetruecolor( $W, $H );
	$dark = 'dark' === $variant;
	$bg   = $dark ? '#181818' : ( 'sand' === $variant ? '#f4f1ec' : '#ffffff' );
	rect( $im, 0, 0, $W, $H, $bg );

	// Hero photo with overlay
	$hh = (int) ( 560 * $k );
	cover( $im, photo( $hero ), 0, 0, $W, $hh );
	rect( $im, 0, 0, $W, $hh, '#000000', .42 );
	rect( $im, 0, 0, $W, 70 * $k, '#000000', .25 );

	// Nav
	text( $im, 'AURELIA', 17 * $k, 40 * $k, 44 * $k, '#ffffff', $SERIF );
	foreach ( [ 0, 1, 2, 3, 4 ] as $i ) {
		rect( $im, ( 360 + $i * 58 ) * $k, 37 * $k, 40 * $k, 5 * $k, '#ffffff', .8 );
	}
	rect( $im, 660 * $k, 24 * $k, 100 * $k, 30 * $k, '#ab8965' );
	rect( $im, 680 * $k, 37 * $k, 60 * $k, 4 * $k, '#ffffff' );

	// Hero text
	$cx  = 'c' === $align ? $W / 2 : 60 * $k;
	$ty  = 230 * $k;
	text( $im, strtoupper( $eyebrow ), 11 * $k, $cx, $ty, '#d8bf9f', $SANS, $align, 1 );
	$words = explode( ' ', $title );
	$half  = (int) ceil( count( $words ) / 2 );
	text( $im, implode( ' ', array_slice( $words, 0, $half ) ), 44 * $k, $cx, $ty + 64 * $k, '#ffffff', $SERIF, $align );
	text( $im, implode( ' ', array_slice( $words, $half ) ), 44 * $k, $cx, $ty + 130 * $k, '#ffffff', $SERIF, $align );
	$bx = 'c' === $align ? $W / 2 - 70 * $k : 60 * $k;
	rect( $im, $bx, $ty + 168 * $k, 140 * $k, 40 * $k, '#ab8965' );
	rect( $im, $bx + 35 * $k, $ty + 186 * $k, 70 * $k, 4 * $k, '#ffffff' );

	// Booking bar
	$by = 500 * $k;
	rect( $im, 50 * $k, $by, 700 * $k, 100 * $k, $dark ? '#232323' : '#ffffff' );
	foreach ( [ 'Check in', 'Check out', 'Guests' ] as $i => $label ) {
		$fx = ( 80 + $i * 160 ) * $k;
		text( $im, $label, 11 * $k, $fx, $by + 38 * $k, $dark ? '#bbbbbb' : '#888888', $SANS );
		rect( $im, $fx, $by + 55 * $k, 120 * $k, 22 * $k, $dark ? '#303030' : '#f2efea' );
	}
	rect( $im, 570 * $k, $by + 28 * $k, 150 * $k, 46 * $k, '#ab8965' );
	text( $im, 'CHECK AVAILABILITY', 9 * $k, 645 * $k, $by + 56 * $k, '#ffffff', $SANS, 'c' );

	// Rooms section
	$sy  = 660 * $k;
	$tc  = $dark ? '#ffffff' : '#181818';
	text( $im, 'L U X U R Y   R O O M S', 10 * $k, $W / 2, $sy, '#ab8965', $SANS, 'c' );
	text( $im, 'Rooms & Suites', 30 * $k, $W / 2, $sy + 46 * $k, $tc, $SERIF, 'c' );
	$cw = 220 * $k;
	foreach ( array_slice( $cards, 0, 3 ) as $i => $id ) {
		$x = ( 50 + $i * 240 ) * $k;
		cover( $im, photo( $id ), (int) $x, (int) ( $sy + 80 * $k ), (int) $cw, (int) ( 170 * $k ) );
		text( $im, [ 'Deluxe Room', 'Junior Suite', 'Family Suite' ][ $i ], 15 * $k, $x, $sy + 285 * $k, $tc, $SERIF );
		lines( $im, $x, $sy + 300 * $k, $cw * .8, 2, $dark ? '#3a3a3a' : '#e3ded6', 12 * $k, 5 * $k );
	}
	save( $im, $name );
}

/* ---------- Inner page mock-up ---------- */
function inner_page( string $name, string $title, string $hero, array $pics, string $layout, int $W = 600, int $H = 800 ) {
	global $SERIF, $SANS;
	$k  = $W / 600;
	$im = imagecreatetruecolor( $W, $H );
	rect( $im, 0, 0, $W, $H, '#ffffff' );
	$hh = (int) ( 250 * $k );
	cover( $im, photo( $hero ), 0, 0, $W, $hh );
	rect( $im, 0, 0, $W, $hh, '#000000', .5 );
	text( $im, 'AURELIA', 13 * $k, 28 * $k, 34 * $k, '#ffffff', $SERIF );
	foreach ( [ 0, 1, 2, 3 ] as $i ) {
		rect( $im, ( 300 + $i * 46 ) * $k, 28 * $k, 32 * $k, 4 * $k, '#ffffff', .8 );
	}
	rect( $im, 495 * $k, 18 * $k, 80 * $k, 24 * $k, '#ab8965' );
	text( $im, $title, 34 * $k, $W / 2, 150 * $k, '#ffffff', $SERIF, 'c' );
	text( $im, 'Home  /  ' . $title, 10 * $k, $W / 2, 182 * $k, '#e0d2bf', $SANS, 'c' );

	$y0 = 290 * $k;
	$m  = 36 * $k;
	$cw = $W - 2 * $m;
	switch ( $layout ) {
		case 'grid':
			foreach ( range( 0, 3 ) as $i ) {
				$x = $m + ( $i % 2 ) * ( $cw / 2 + 8 * $k );
				$y = $y0 + intdiv( $i, 2 ) * 250 * $k;
				cover( $im, photo( $pics[ $i % count( $pics ) ] ), (int) $x, (int) $y, (int) ( $cw / 2 - 8 * $k ), (int) ( 160 * $k ) );
				text( $im, [ 'Deluxe Room', 'Junior Suite', 'Family Suite', 'Penthouse' ][ $i ], 14 * $k, $x, $y + 190 * $k, '#181818', $SERIF );
				text( $im, '$' . [ 180, 240, 320, 560 ][ $i ] . ' / night', 10 * $k, $x, $y + 212 * $k, '#ab8965', $SANS );
			}
			break;
		case 'single':
			cover( $im, photo( $pics[0] ), (int) $m, (int) $y0, (int) ( $cw * .62 ), (int) ( 260 * $k ) );
			cover( $im, photo( $pics[1] ), (int) ( $m + $cw * .62 + 10 * $k ), (int) $y0, (int) ( $cw * .38 - 10 * $k ), (int) ( 125 * $k ) );
			cover( $im, photo( $pics[2] ), (int) ( $m + $cw * .62 + 10 * $k ), (int) ( $y0 + 135 * $k ), (int) ( $cw * .38 - 10 * $k ), (int) ( 125 * $k ) );
			text( $im, 'Deluxe Room', 22 * $k, $m, $y0 + 310 * $k, '#181818', $SERIF );
			lines( $im, $m, $y0 + 330 * $k, $cw * .6, 6, '#e3ded6', 16 * $k, 6 * $k );
			rect( $im, $m + $cw * .68, $y0 + 290 * $k, $cw * .32, 170 * $k, '#f4f1ec' );
			rect( $im, $m + $cw * .72, $y0 + 400 * $k, $cw * .24, 34 * $k, '#ab8965' );
			break;
		case 'gallery':
			$cols = [ [ 170, 120, 150 ], [ 120, 180, 140 ], [ 150, 140, 130 ] ];
			foreach ( $cols as $c => $heights ) {
				$y = $y0;
				foreach ( $heights as $r => $h ) {
					$id = $pics[ ( $c * 3 + $r ) % count( $pics ) ];
					cover( $im, photo( $id ), (int) ( $m + $c * ( $cw / 3 + 4 * $k ) ), (int) $y, (int) ( $cw / 3 - 8 * $k ), (int) ( $h * $k ) );
					$y += ( $h + 10 ) * $k;
				}
			}
			break;
		case 'carousel':
			cover( $im, photo( $pics[0] ), (int) ( -60 * $k ), (int) $y0, (int) ( 160 * $k ), (int) ( 300 * $k ) );
			cover( $im, photo( $pics[1] ), (int) ( 115 * $k ), (int) ( $y0 - 10 * $k ), (int) ( 370 * $k ), (int) ( 320 * $k ) );
			cover( $im, photo( $pics[2] ), (int) ( 500 * $k ), (int) $y0, (int) ( 160 * $k ), (int) ( 300 * $k ) );
			foreach ( range( 0, 4 ) as $i ) {
				rect( $im, ( 250 + $i * 22 ) * $k, $y0 + 340 * $k, 12 * $k, 4 * $k, 2 === $i ? '#ab8965' : '#d9d4cc' );
			}
			lines( $im, $m + 60 * $k, $y0 + 380 * $k, $cw - 120 * $k, 3, '#e3ded6', 16 * $k, 6 * $k, 'c' );
			break;
		case 'list':
			foreach ( range( 0, 2 ) as $i ) {
				$y = $y0 + $i * 160 * $k;
				cover( $im, photo( $pics[ $i % count( $pics ) ] ), (int) $m, (int) $y, (int) ( 200 * $k ), (int) ( 135 * $k ) );
				text( $im, 'J U N E  1 2 ,  2 0 2 6', 8 * $k, $m + 220 * $k, $y + 22 * $k, '#ab8965', $SANS );
				text( $im, [ 'A weekend by the lake', 'Our new spa opens', 'Chef\'s seasonal menu' ][ $i ], 16 * $k, $m + 220 * $k, $y + 52 * $k, '#181818', $SERIF );
				lines( $im, $m + 220 * $k, $y + 70 * $k, $cw - 220 * $k, 3, '#e3ded6', 14 * $k, 5 * $k );
			}
			break;
		case 'article':
			text( $im, 'A weekend by the lake', 22 * $k, $m, $y0 + 10 * $k, '#181818', $SERIF );
			lines( $im, $m, $y0 + 34 * $k, $cw, 4, '#e3ded6', 15 * $k, 6 * $k );
			cover( $im, photo( $pics[0] ), (int) $m, (int) ( $y0 + 105 * $k ), (int) $cw, (int) ( 220 * $k ) );
			lines( $im, $m, $y0 + 350 * $k, $cw, 6, '#e3ded6', 15 * $k, 6 * $k );
			break;
		case 'offers':
			foreach ( range( 0, 2 ) as $i ) {
				$y = $y0 + $i * 160 * $k;
				rect( $im, $m, $y, $cw, 145 * $k, '#f4f1ec' );
				cover( $im, photo( $pics[ $i % count( $pics ) ] ), (int) $m, (int) $y, (int) ( 230 * $k ), (int) ( 145 * $k ) );
				text( $im, [ '-20%', '-15%', '-30%' ][ $i ], 26 * $k, $m + 250 * $k, $y + 50 * $k, '#ab8965', $SERIF );
				text( $im, [ 'Early booking', 'Romantic escape', 'Stay 3, pay 2' ][ $i ], 15 * $k, $m + 250 * $k, $y + 82 * $k, '#181818', $SERIF );
				lines( $im, $m + 250 * $k, $y + 98 * $k, $cw - 280 * $k, 2, '#ddd6cb', 13 * $k, 5 * $k );
			}
			break;
		case 'contact':
			foreach ( range( 0, 3 ) as $i ) {
				rect( $im, $m, $y0 + $i * 52 * $k, $cw * .55, 38 * $k, '#f4f1ec' );
			}
			rect( $im, $m, $y0 + 212 * $k, $cw * .55, 90 * $k, '#f4f1ec' );
			rect( $im, $m, $y0 + 318 * $k, 140 * $k, 40 * $k, '#ab8965' );
			$mx = $m + $cw * .6;
			rect( $im, $mx, $y0, $cw * .4, 360 * $k, '#e7e2da' );
			for ( $i = 1; $i < 6; $i++ ) {
				imageline( $im, (int) $mx, (int) ( $y0 + $i * 60 * $k ), (int) ( $mx + $cw * .4 ), (int) ( $y0 + ( $i * 60 - 30 ) * $k ), rgba( $im, '#ffffff' ) );
			}
			imagefilledellipse( $im, (int) ( $mx + $cw * .2 ), (int) ( $y0 + 170 * $k ), (int) ( 22 * $k ), (int) ( 22 * $k ), rgba( $im, '#ab8965' ) );
			break;
		default: // about / facilities: text + image rows
			text( $im, 'W E L C O M E', 9 * $k, $m, $y0 + 10 * $k, '#ab8965', $SANS );
			text( $im, 'Our Story', 24 * $k, $m, $y0 + 48 * $k, '#181818', $SERIF );
			lines( $im, $m, $y0 + 70 * $k, $cw * .45, 7, '#e3ded6', 16 * $k, 6 * $k );
			cover( $im, photo( $pics[0] ), (int) ( $m + $cw * .52 ), (int) $y0, (int) ( $cw * .48 ), (int) ( 230 * $k ) );
			foreach ( range( 0, 2 ) as $i ) {
				cover( $im, photo( $pics[ ( $i + 1 ) % count( $pics ) ] ), (int) ( $m + $i * ( $cw / 3 + 4 * $k ) ), (int) ( $y0 + 260 * $k ), (int) ( $cw / 3 - 8 * $k ), (int) ( 130 * $k ) );
			}
	}
	// Footer strip
	rect( $im, 0, $H - 70 * $k, $W, 70 * $k, '#181818' );
	text( $im, 'AURELIA', 12 * $k, $m, $H - 30 * $k, '#ffffff', $SERIF );
	save( $im, $name );
}

/* ---------- The set ---------- */
// Unsplash photo ids (all hotel / resort / room photos).
$P = [
	'dinner'      => '1414235077428-338989a2e8c0',
	'loungers'    => '1445019980597-93fa8acb246c',
	'courtyard'   => '1455587734955-081b22074882',
	'beachhut'    => '1499793983690-e29da59ef1c2',
	'livingplant' => '1502672260266-1c1ef2d93688',
	'bedtufted'   => '1505693416388-ac5ce068fe85',
	'beach'       => '1507525428034-b723cf961d3e',
	'bedbright'   => '1512918728675-ed5a9ecdebfd',
	'hotelsign'   => '1517840901100-8179e982acb7',
	'junglepool'  => '1520250497591-112f2f40a3f4',
	'apartment'   => '1522708323590-d24dbb6b0267',
	'indoorpool'  => '1529290130-4ca3753253ae',
	'cliffpool'   => '1540541338287-41700207dee6',
	'nightresort' => '1542314831-068cd1dbfeeb',
	'restaurant'  => '1544148103-0773bf10d330',
	'palms'       => '1549294413-26f195200c16',
	'duskpool'    => '1551882547-ff40c63fe5fa',
	'bedmirror'   => '1559599238-308793637427',
	'livingroom'  => '1560448204-e02f11c3d0e2',
	'seaterrace'  => '1561501900-3701fa6a0864',
	'tropicpool'  => '1563911302283-d2bc129e7570',
	'loft'        => '1564078516393-cf04bd966897',
	'whitehotel'  => '1564501049412-61c2a3083791',
	'deckpool'    => '1566073771259-6a8506099945',
	'tower'       => '1568084680786-a84f91d1153c',
	'cabanas'     => '1571003123894-1f0594d2b5d9',
	'nightpool'   => '1571896349842-33c89424de2d',
	'glassroom'   => '1578683010236-d716f9a3f461',
	'villa'       => '1580587771525-78b9dba3b914',
	'woodroom'    => '1582719478250-c89cae4dc85b',
	'woodroom2'   => '1584132915807-fd1f5fbc078f',
	'infinity'    => '1584132967334-10e028bd69f7',
	'bathroom'    => '1584622650111-993a426fbf0a',
	'yellowchair' => '1586023492125-27b2c045efd7',
	'classicroom' => '1590490360182-c33d57733427',
	'twinroom'    => '1595576508898-0ad5c879a061',
	'mountainbed' => '1596394516093-501ba68a0ba6',
	'sunsetpool'  => '1600011689032-8b628b8a8747',
	'lounge'      => '1600210492486-724fe5c67fb0',
	'modernhouse' => '1600585154340-be6161a56a0c',
	'whitevilla'  => '1600596542815-ffad4c1539a9',
	'oceanview'   => '1602002418082-a4443e081dd1',
	'poolumbrell' => '1606046604972-77cc76aee944',
	'warmroom'    => '1611892440504-42a792e24d32',
	'cubevilla'   => '1613490493576-7fde63acd811',
	'resortpool'  => '1615460549969-36fa19521a4f',
	'elegantbed'  => '1618773928121-c32242e63f39',
	'lobby'       => '1621293954908-907159247fc8',
	'greybed'     => '1631049307264-da0ec9d70304',
	'suite'       => '1631049552057-403cdb8f0658',
];
$rooms = [ $P['bedtufted'], $P['elegantbed'], $P['classicroom'], $P['greybed'], $P['warmroom'], $P['suite'], $P['bedmirror'], $P['twinroom'] ];
$room  = fn( $i ) => [ $rooms[ $i % 8 ], $rooms[ ( $i + 3 ) % 8 ], $rooms[ ( $i + 5 ) % 8 ] ];

echo "photos:\n";
plain_photo( $P['nightresort'], 'hero-bg', 1920, 1200 );
plain_photo( $P['seaterrace'], 'cta-bg', 1920, 1100 );
plain_photo( $P['bedtufted'], 'feature-1', 900, 630 );
plain_photo( $P['lounge'], 'feature-2', 900, 630 );
plain_photo( $P['cliffpool'], 'feature-3', 900, 630 );
foreach ( [ 'bedmirror', 'lobby', 'loungers', 'dinner', 'suite', 'livingplant' ] as $i => $key ) {
	plain_photo( $P[ $key ], 'booking-' . ( $i + 1 ), 800, 500 );
}

echo "homepage mock-ups:\n";
$demos = [
	// [ hero photo, title, eyebrow, variant, align ]
	[ 'nightpool', 'Experience Luxury Living', 'Welcome to Aurelia', 'light', 'c' ],
	[ 'classicroom', 'Classic Rooms Timeless Stay', 'Sidebar layout', 'sand', 'l' ],
	[ 'deckpool', 'Wild Safari Resort & Lodge', 'Into the wild', 'dark', 'c' ],
	[ 'villa', 'Modern Comfort Redefined', 'Stay modern', 'light', 'l' ],
	[ 'greybed', 'Simply Beautiful Rooms', 'Simple & calm', 'light', 'c' ],
	[ 'tropicpool', 'Glamping Under the Stars', 'Nature retreat', 'sand', 'c' ],
	[ 'woodroom', 'Rooms Made For You', 'Room slider', 'light', 'c' ],
	[ 'warmroom', 'Warm Nights Cosy Suites', 'Room slider', 'dark', 'l' ],
	[ 'mountainbed', 'Wake Up To The Lake', 'Lake side', 'light', 'c' ],
	[ 'loungers', 'Quiet Days By The Water', 'Lake side', 'sand', 'l' ],
	[ 'livingroom', 'City Apartments Downtown', 'Urban living', 'light', 'l' ],
	[ 'junglepool', 'Mountain Hotel & Spa', 'Fresh air', 'light', 'c' ],
	[ 'loft', 'Ski Lodge Fireside Suites', 'Winter season', 'dark', 'c' ],
	[ 'yellowchair', 'Less Is More', 'Minimal', 'light', 'l' ],
	[ 'cabanas', 'Holidays Worth Remembering', 'Holiday', 'sand', 'c' ],
	[ 'elegantbed', 'Elegance In Every Detail', 'Elegant', 'light', 'c' ],
	[ 'sunsetpool', 'Bold Stays Big Views', 'Bold', 'dark', 'l' ],
	[ 'poolumbrell', 'Sun Pool & Good Times', 'Bold', 'dark', 'c' ],
	[ 'cubevilla', 'Design Villas By The Sea', 'Modern', 'light', 'l' ],
	[ 'beachhut', 'Beach Resort Paradise', 'Island life', 'sand', 'c' ],
];
foreach ( $demos as $i => [ $hero, $title, $eyebrow, $variant, $align ] ) {
	homepage( 'demo-' . ( $i + 1 ), $P[ $hero ], $room( $i ), $title, $eyebrow, $variant, $align );
}
// Hero side screenshots: two bigger homepage mock-ups.
homepage( 'hero-shot-left', $P['infinity'], $room( 2 ), 'Experience Luxury Living', 'Welcome to Aurelia', 'light', 'c', 900, 1100 );
homepage( 'hero-shot-right', $P['oceanview'], $room( 5 ), 'Beach Resort Paradise', 'Island life', 'dark', 'c', 900, 1100 );

echo "inner page mock-ups:\n";
$inner = [
	[ 'Rooms', 'woodroom2', $rooms, 'grid' ],
	[ 'Room Single', 'suite', [ $P['suite'], $P['bathroom'], $P['lounge'] ], 'single' ],
	[ 'Special Offers', 'infinity', [ $P['cabanas'], $P['elegantbed'], $P['dinner'] ], 'offers' ],
	[ 'About', 'hotelsign', [ $P['whitehotel'], $P['lobby'], $P['restaurant'], $P['courtyard'] ], 'about' ],
	[ 'Facilities', 'indoorpool', [ $P['indoorpool'], $P['restaurant'], $P['bathroom'], $P['lounge'] ], 'about' ],
	[ 'Gallery', 'palms', [ $P['palms'], $P['bedtufted'], $P['resortpool'], $P['dinner'], $P['beach'], $P['lobby'], $P['suite'], $P['tower'], $P['courtyard'] ], 'gallery' ],
	[ 'Gallery Carousel', 'tower', [ $P['beach'], $P['resortpool'], $P['whitevilla'] ], 'carousel' ],
	[ 'News', 'restaurant', [ $P['mountainbed'], $P['bathroom'], $P['dinner'] ], 'list' ],
	[ 'News Single', 'bathroom', [ $P['mountainbed'] ], 'article' ],
	[ 'Contact', 'duskpool', [], 'contact' ],
];
foreach ( $inner as $i => [ $title, $hero, $pics, $layout ] ) {
	inner_page( 'inner-' . ( $i + 1 ), $title, $P[ $hero ], $pics, $layout );
}
echo "done\n";
