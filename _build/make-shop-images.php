<?php
/**
 * E-commerce visuals for the page, made from the portfolio screenshots in _build/shots/ (capture.mjs):
 *   hero-bg / cta-bg        blurred, darkened store pages (abstract warm backgrounds)
 *   shop-shot-left/right    the hero's two stacks of store screenshots (transparent PNG)
 *   service-1..3            the three "What I do" images (3:2)
 *   shop-feature-1..6       the gold split cards of the features carousel (3:2)
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\make-shop-images.php"
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
ini_set( 'memory_limit', '-1' );
$SHOTS = __DIR__ . '/shots';
$OUT   = __DIR__ . '/images';
$SERIF = __DIR__ . '/fonts/Marcellus-Regular.ttf';
$SANS  = __DIR__ . '/fonts/Jost.ttf';

/* ---------- GD helpers ---------- */
function shot( string $slug, string $kind = 'desktop' ) {
	global $SHOTS;
	$f = "$SHOTS/$slug-$kind.png";
	if ( ! file_exists( $f ) ) {
		throw new RuntimeException( "missing screenshot $f (run capture.mjs)" );
	}
	return imagecreatefrompng( $f );
}
function rgba( $im, string $hex, float $alpha = 1 ) {
	[ $r, $g, $b ] = sscanf( ltrim( $hex, '#' ), '%02x%02x%02x' );
	return imagecolorallocatealpha( $im, $r, $g, $b, (int) round( 127 * ( 1 - $alpha ) ) );
}
function rect( $im, $x, $y, $w, $h, string $hex, float $alpha = 1 ) {
	imagefilledrectangle( $im, (int) $x, (int) $y, (int) ( $x + $w - 1 ), (int) ( $y + $h - 1 ), rgba( $im, $hex, $alpha ) );
}
function stroke( $im, $x, $y, $w, $h, string $hex, float $a = 1 ) {
	imagerectangle( $im, (int) $x, (int) $y, (int) ( $x + $w ), (int) ( $y + $h ), rgba( $im, $hex, $a ) );
}
function text( $im, string $s, float $size, $x, $y, string $hex, string $font, string $align = 'l' ) {
	$box = imagettfbbox( $size, 0, $font, $s );
	$w   = $box[2] - $box[0];
	$px  = 'c' === $align ? $x - $w / 2 : ( 'r' === $align ? $x - $w : $x );
	imagettftext( $im, $size, 0, (int) $px, (int) $y, rgba( $im, $hex ), $font, $s );
}
function lines( $im, $x, $y, $w, int $n, string $hex, $gap, $h ) {
	for ( $i = 0; $i < $n; $i++ ) {
		rect( $im, $x, $y + $i * $gap, $i === $n - 1 ? $w * .6 : $w * ( .9 + ( ( $i * 37 ) % 9 ) / 100 ), $h, $hex );
	}
}
function check( $im, $x, $y, $s, string $hex ) {
	imagesetthickness( $im, max( 2, (int) ( $s / 5 ) ) );
	imageline( $im, (int) $x, (int) ( $y + $s * .5 ), (int) ( $x + $s * .35 ), (int) ( $y + $s * .85 ), rgba( $im, $hex ) );
	imageline( $im, (int) ( $x + $s * .35 ), (int) ( $y + $s * .85 ), (int) ( $x + $s ), (int) ( $y + $s * .1 ), rgba( $im, $hex ) );
	imagesetthickness( $im, 1 );
}
/** Crop of $src (fx, fy, fw, fh as fractions of the source) drawn to cover the box. */
function crop( $dst, $src, $x, $y, $w, $h, $fx = 0, $fy = 0, $fw = 1, $fh = null ) {
	$sw = imagesx( $src );
	$sh = imagesy( $src );
	$cw = $sw * $fw;
	$ch = null === $fh ? $cw * $h / $w : $sh * $fh;
	if ( $cw / $ch > $w / $h ) {
		$cw = $ch * $w / $h;
	} else {
		$ch = $cw * $h / $w;
	}
	imagecopyresampled( $dst, $src, (int) $x, (int) $y, (int) ( $sw * $fx ), (int) ( $sh * $fy ), (int) $w, (int) $h, (int) $cw, (int) min( $ch, $sh ) );
}
/** Soft shadow then the top of $src at width $w (clipped to $maxH), rounded top corners. */
function place( $dst, $src, $x, $y, $w, $maxH, int $r = 8, bool $shadow = true ) {
	$x = (int) $x; $y = (int) $y; $w = (int) $w;
	$sw = imagesx( $src );
	$h  = (int) min( $maxH, round( imagesy( $src ) * $w / $sw ) );
	$tile = imagecreatetruecolor( $w, $h );
	imagecopyresampled( $tile, $src, 0, 0, 0, 0, $w, $h, $sw, (int) round( $h * $sw / $w ) );
	if ( $shadow ) {
		for ( $i = 16; $i > 0; $i -= 2 ) {
			imagefilledrectangle( $dst, $x - $i + 4, $y - $i + 12, $x + $w + $i, $y + $h + $i + 8, imagecolorallocatealpha( $dst, 0, 0, 0, 124 ) );
		}
	}
	for ( $ty = 0; $ty < $h; $ty++ ) {
		$skip = 0;
		if ( $ty < $r ) {
			$dy   = $r - $ty;
			$skip = (int) ceil( $r - sqrt( max( 0, $r * $r - $dy * $dy ) ) );
		}
		imagecopy( $dst, $tile, $x + $skip, $y + $ty, $skip, $ty, $w - 2 * $skip, 1 );
	}
	imagedestroy( $tile );
}
/** Heavily blurred, darkened, warm-tinted version of a screenshot (smooth: upscaled in 2x steps with blur). */
function blurred( $src, int $w, int $h, float $dark = .55 ) {
	$small = imagecreatetruecolor( (int) ( $w / 16 ), (int) ( $h / 16 ) );
	crop( $small, $src, 0, 0, imagesx( $small ), imagesy( $small ), 0, 0, 1, .7 );
	for ( $i = 0; $i < 4; $i++ ) {
		imagefilter( $small, IMG_FILTER_GAUSSIAN_BLUR );
	}
	while ( imagesx( $small ) < $w ) {
		$nw   = min( $w, imagesx( $small ) * 2 );
		$nh   = min( $h, imagesy( $small ) * 2 );
		$next = imagecreatetruecolor( $nw, $nh );
		imagecopyresampled( $next, $small, 0, 0, 0, 0, $nw, $nh, imagesx( $small ), imagesy( $small ) );
		imagedestroy( $small );
		for ( $i = 0; $i < 3; $i++ ) {
			imagefilter( $next, IMG_FILTER_GAUSSIAN_BLUR );
		}
		$small = $next;
	}
	rect( $small, 0, 0, $w, $h, '#1a140e', $dark );
	return $small;
}
function save( $im, string $name ) {
	global $OUT;
	imageinterlace( $im, true );
	imagejpeg( $im, "$OUT/$name.jpg", 84 );
	imagedestroy( $im );
	echo "  $name.jpg\n";
}
/** A product tile: image crop from a store screenshot, name and price. */
function product( $im, $src, $x, $y, $w, string $name, string $price, string $ink = '#181818' ) {
	global $SANS;
	crop( $im, $src, $x, $y, $w, $w * 1.1, .1, .25, .3 );
	text( $im, $name, 13, $x, $y + $w * 1.1 + 24, $ink, $SANS );
	text( $im, $price, 13, $x, $y + $w * 1.1 + 46, '#ab8965', $SANS );
}

/* ---------- Backgrounds ---------- */
echo "backgrounds:\n";
// Hero: a boutique interior photo (Unsplash, free licence), downloaded once to images/src/.
$heroPhoto = __DIR__ . '/images/src/1441986300917-64674bd600d8.jpg';
if ( ! file_exists( $heroPhoto ) ) {
	file_put_contents( $heroPhoto, file_get_contents( 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1920&h=1200&fit=crop&q=80&fm=jpg' ) );
}
$bg = imagecreatetruecolor( 1920, 1200 );
imagecopyresampled( $bg, imagecreatefromjpeg( $heroPhoto ), 0, 0, 0, 0, 1920, 1200, 1920, 1200 );
save( $bg, 'shop-hero-bg' );
save( blurred( shot( 'balmoralrunning.com' ), 1920, 1200, .55 ), 'shop-cta-bg' );

/* ---------- Hero stacks: store screenshots, like the reference's two collages ---------- */
echo "hero stacks:\n";
$stacks = [
	'left'  => [ 'vraigarcon.com', 'heydear.it', 'fashionnova.com', 'parachutehome.com' ],
	'right' => [ 'xrocker.co.uk', 'botanicapaper.com', 'shop.bodybuilding.com', 'getloume.com' ],
];
foreach ( $stacks as $side => $set ) {
	$W  = 1532;
	$H  = 1474;
	$im = imagecreatetruecolor( $W, $H );
	imagealphablending( $im, false );
	imagefill( $im, 0, 0, imagecolorallocatealpha( $im, 0, 0, 0, 127 ) );
	imagesavealpha( $im, true );
	imagealphablending( $im, true );
	$boxes = [ [ -100, 60, 560, 300 ], [ -10, 420, 560, 430 ], [ -10, 880, 560, 594 ], [ 626, 1100, 640, 374 ] ];
	foreach ( $boxes as $n => [ $x, $y, $w, $h ] ) {
		if ( 'right' === $side ) {
			$x = $W - $x - $w;
		}
		$src  = shot( $set[ $n ] );
		$tile = imagecreatetruecolor( $w, $h );
		crop( $tile, $src, 0, 0, $w, $h, 0, 0, 1, null );
		imagecopy( $im, $tile, (int) $x, $y, 0, 0, $w, $h );
		imagedestroy( $tile );
		imagedestroy( $src );
	}
	imagepng( $im, "$OUT/shop-shot-$side.png", 6 );
	imagedestroy( $im );
	echo "  shop-shot-$side.png\n";
}

/* ---------- "What I do" images (3:2) ---------- */
echo "services:\n";
$W = 1200;
$H = 800;
// 1. Shopify store: desktop + phone of a real build on a warm backdrop.
$im = imagecreatetruecolor( $W, $H );
rect( $im, 0, 0, $W, $H, '#c9ae8f' );
place( $im, shot( 'vraigarcon.com' ), 60, 60, 820, $H - 60 );
place( $im, shot( 'vraigarcon.com', 'mobile' ), 920, 110, 230, 700, 16 );
save( $im, 'service-1' );

// 2. Cart and checkout: a cart drawer over a blurred store.
$store = shot( 'heydear.it' );
$im    = blurred( $store, $W, $H, .35 );
rect( $im, 640, 0, 560, $H, '#ffffff' );
text( $im, 'Your cart (2)', 24, 680, 70, '#181818', $SERIF );
rect( $im, 680, 95, 480, 1, '#e5e0d8' );
foreach ( [ [ 'Gift box Rose', '€34.00' ], [ 'Scented candle', '€22.00' ] ] as $n => [ $nm, $pr ] ) {
	$y = 125 + $n * 150;
	crop( $im, $store, 680, $y, 110, 120, .15 + $n * .3, .3, .2 );
	text( $im, $nm, 16, 815, $y + 30, '#181818', $SANS );
	text( $im, $pr, 16, 815, $y + 58, '#ab8965', $SANS );
	stroke( $im, 815, $y + 78, 90, 32, '#cfc9c0' );
	text( $im, '–   1   +', 13, 860, $y + 100, '#181818', $SANS, 'c' );
}
rect( $im, 680, 440, 480, 70, '#f6f2ec' );
check( $im, 700, 465, 16, '#ab8965' );
text( $im, 'Free shipping unlocked', 15, 730, 482, '#181818', $SANS );
text( $im, 'Subtotal', 17, 680, 570, '#606060', $SANS );
text( $im, '€56.00', 17, 1160, 570, '#181818', $SANS, 'r' );
rect( $im, 680, 600, 480, 62, '#181818' );
text( $im, 'CHECKOUT', 15, 920, 639, '#ffffff', $SANS, 'c' );
foreach ( [ 'Pay', 'G Pay', 'PayPal', 'Klarna' ] as $n => $l ) {
	stroke( $im, 680 + $n * 122, 690, 112, 44, '#d6d0c7' );
	text( $im, $l, 14, 736 + $n * 122, 718, '#181818', $SANS, 'c' );
}
save( $im, 'service-2' );

// 3. Every platform: a fan of builds on Shopify, WordPress, Webflow, Framer and Next.js.
$im = imagecreatetruecolor( $W, $H );
rect( $im, 0, 0, $W, $H, '#a78a6a' );
$spots = [ [ -60, 180, 300, 'kinfolk.com' ], [ 170, 120, 300, 'dropship.io' ], [ 860, 120, 300, 'altina.co' ], [ 1020, 200, 300, 'hungryroot.com' ], [ 380, 70, 440, 'parachutehome.com' ] ];
foreach ( $spots as [ $x, $y, $w, $slug ] ) {
	$src = shot( $slug );
	place( $im, $src, $x, $y, $w, $H - $y );
	imagedestroy( $src );
}
save( $im, 'service-3' );

/* ---------- Feature cards (gold split cards of the carousel, 3:2) ---------- */
echo "feature cards:\n";
$cards = [
	[ 'Product Pages', 'shot', 'botanicapaper.com', [ 'Galleries, variants and swatches', 'Reviews and trust badges', 'Fast-loading media' ] ],
	[ 'Cart & Checkout', 'cart', 'heydear.it', [ 'Slide-out cart with upsells', 'Express payments', 'Shipping and discount rules' ] ],
	[ 'Search & Filters', 'filters', 'shop.bodybuilding.com', [ 'Instant predictive search', 'Filters by size, price, colour', 'Sorting and collections' ] ],
	[ 'Upsells & Bundles', 'shot', 'fashionnova.com', [ 'Bundles and volume discounts', 'Frequently bought together', 'Post-purchase offers' ] ],
	[ 'Speed & SEO', 'speed', 'parachutehome.com', [ 'Core Web Vitals in the green', 'Clean, structured data', 'Optimised images and fonts' ] ],
	[ 'Orders & Emails', 'mail', 'vraigarcon.com', [ 'Branded order confirmations', 'Abandoned-cart flows', 'Klaviyo and Mailchimp set-up' ] ],
];
foreach ( $cards as $n => [ $title, $kind, $slug, $items ] ) {
	$W    = 1104;
	$H    = 736;
	$half = 450;
	$im   = imagecreatetruecolor( $W, $H );
	rect( $im, 0, 0, $W, $H, '#9c7c5b' );
	$src = shot( $slug );
	switch ( $kind ) {
		case 'cart':
			rect( $im, 0, 0, $half, $H, '#ffffff' );
			text( $im, 'CART', 12, 24, 40, '#181818', $SANS );
			foreach ( range( 0, 1 ) as $r ) {
				$y = 70 + $r * 190;
				crop( $im, $src, 24, $y, 120, 140, .1 + $r * .35, .3, .22 );
				text( $im, [ 'Gift box Rose', 'Scented candle' ][ $r ], 15, 165, $y + 26, '#181818', $SANS );
				text( $im, [ '€34.00', '€22.00' ][ $r ], 15, 165, $y + 54, '#ab8965', $SANS );
				stroke( $im, 165, $y + 80, 90, 32, '#c9c4bc' );
				text( $im, '1', 14, 210, $y + 102, '#181818', $SANS, 'c' );
			}
			text( $im, 'Subtotal', 15, 24, 520, '#606060', $SANS );
			text( $im, '€56.00', 15, $half - 24, 520, '#181818', $SANS, 'r' );
			rect( $im, 24, 548, $half - 48, 52, '#181818' );
			text( $im, 'CHECKOUT', 13, $half / 2, 580, '#ffffff', $SANS, 'c' );
			rect( $im, 24, 616, $half - 48, 52, '#5a31f4' );
			text( $im, 'Express pay', 13, $half / 2, 648, '#ffffff', $SANS, 'c' );
			break;
		case 'filters':
			rect( $im, 0, 0, $half, $H, '#ffffff' );
			stroke( $im, 24, 24, $half - 48, 46, '#d6d0c7' );
			text( $im, 'Search products…', 14, 44, 54, '#9a948b', $SANS );
			foreach ( [ 'Category', 'Price', 'Size', 'Colour' ] as $r => $l ) {
				$y = 110 + $r * 140;
				text( $im, $l, 15, 24, $y, '#181818', $SANS );
				foreach ( range( 0, 2 ) as $c ) {
					stroke( $im, 24, $y + 18 + $c * 34, 18, 18, '#b9b2a8' );
					if ( 0 === $c ) {
						rect( $im, 28, $y + 22, 11, 11, '#ab8965' );
					}
					lines( $im, 54, $y + 25 + $c * 34, 160, 1, '#d9d3ca', 10, 6 );
				}
			}
			crop( $im, $src, 250, 110, 176, 560, .05, .2, .25 );
			break;
		case 'speed':
			rect( $im, 0, 0, $half, $H, '#ffffff' );
			foreach ( [ [ 'Performance', 98 ], [ 'Accessibility', 96 ], [ 'Best Practices', 100 ], [ 'SEO', 100 ] ] as $r => [ $l, $v ] ) {
				$cx = 115 + ( $r % 2 ) * 220;
				$cy = 170 + intdiv( $r, 2 ) * 260;
				imagesetthickness( $im, 10 );
				imagearc( $im, $cx, $cy, 150, 150, 0, 360, rgba( $im, '#e6f4ea' ) );
				imagearc( $im, $cx, $cy, 150, 150, -90, (int) ( -90 + 3.6 * $v ), rgba( $im, '#0c9a4c' ) );
				imagesetthickness( $im, 1 );
				text( $im, (string) $v, 34, $cx, $cy + 13, '#0c7a3c', $SANS, 'c' );
				text( $im, $l, 14, $cx, $cy + 110, '#181818', $SANS, 'c' );
			}
			break;
		case 'mail':
			rect( $im, 0, 0, $half, $H, '#efece7' );
			rect( $im, 30, 40, $half - 60, $H - 80, '#ffffff' );
			rect( $im, 30, 40, $half - 60, 90, '#181818' );
			text( $im, 'YOUR STORE', 18, $half / 2, 95, '#ffffff', $GLOBALS['SERIF'], 'c' );
			text( $im, 'Order confirmed', 20, 60, 180, '#181818', $GLOBALS['SERIF'] );
			lines( $im, 60, 205, $half - 120, 3, '#e0dbd3', 20, 7 );
			crop( $im, $src, 60, 280, 100, 110, .2, .3, .2 );
			text( $im, 'Order #1042', 14, 180, 310, '#181818', $SANS );
			text( $im, '2 items · €56.00', 13, 180, 338, '#7b7b7b', $SANS );
			rect( $im, 60, 430, 190, 46, '#ab8965' );
			text( $im, 'TRACK ORDER', 11, 155, 458, '#ffffff', $SANS, 'c' );
			break;
		default:
			crop( $im, $src, 0, 0, $half, $H, 0, 0, .45 );
	}
	imagedestroy( $src );
	$tx = $half + 50;
	text( $im, $title, 26, $tx, 250, '#ffffff', $SERIF );
	foreach ( $items as $r => $l ) {
		check( $im, $tx, 280 + $r * 40, 15, '#ffffff' );
		text( $im, $l, 15, $tx + 28, 295 + $r * 40, '#f6efe6', $SANS );
	}
	save( $im, 'shop-feature-' . ( $n + 1 ) );
}
echo "done\n";
