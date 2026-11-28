<?php
/**
 * Builds the portfolio preview cards (_build/images/portfolio-<slug>.jpg, 864 x 648) from the screenshots that
 * capture.mjs saved in _build/shots/: the desktop page on the left, running off the bottom edge, and the phone view on the
 * right, on a soft tinted backdrop (the same composition as the demo previews of the reference design).
 * A card whose screenshots are missing is skipped (and listed), so the page build can show a fallback.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\make-portfolio.php"
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
ini_set( 'memory_limit', '-1' );
$SHOTS = __DIR__ . '/shots';
$OUT   = __DIR__ . '/images';

/** Same slug as capture.mjs: host without www, then the path with every non-alphanumeric run turned into "-". */
function au_slug( string $url ) {
	$p    = parse_url( $url );
	$host = preg_replace( '/^www\./', '', $p['host'] );
	$path = preg_replace( '/[^a-z0-9]+/i', '-', rtrim( $p['path'] ?? '', '/' ) );
	return $host . $path;
}
function hexcol( $im, string $hex, int $alpha = 0 ) {
	[ $r, $g, $b ] = sscanf( ltrim( $hex, '#' ), '%02x%02x%02x' );
	return imagecolorallocatealpha( $im, $r, $g, $b, $alpha );
}
/** Soft drop shadow: stacked translucent rectangles, offset down like the reference's 5px 20px 40px shadow. */
function shadow( $im, int $x, int $y, int $w, int $h ) {
	for ( $i = 16; $i > 0; $i -= 2 ) {
		imagefilledrectangle( $im, $x - $i + 4, $y - $i + 12, $x + $w + $i, $y + $h + $i + 8, imagecolorallocatealpha( $im, 0, 0, 0, 124 ) );
	}
}
/** Copies the top of $src, scaled to width $w, into $dst at (x, y), clipped at the canvas edge, with rounded top corners. */
function put( $dst, $src, int $x, int $y, int $w, int $maxH, int $r ) {
	$sw = imagesx( $src );
	$sh = imagesy( $src );
	$h  = (int) min( $maxH, round( $sh * $w / $sw ) );
	$srcH = (int) round( $h * $sw / $w );
	$tile = imagecreatetruecolor( $w, $h );
	imagecopyresampled( $tile, $src, 0, 0, 0, 0, $w, $h, $sw, $srcH );
	shadow( $dst, $x, $y, $w, $h );
	for ( $ty = 0; $ty < $h; $ty++ ) {
		$skip = 0;
		if ( $ty < $r ) {
			$dy   = $r - $ty;
			$skip = (int) ceil( $r - sqrt( max( 0, $r * $r - $dy * $dy ) ) );
		}
		imagecopy( $dst, $tile, $x + $skip, $y + $ty, $skip, $ty, $w - 2 * $skip, 1 );
	}
	imagedestroy( $tile );
	return $h;
}

/**
 * How much is on a screenshot: the spread (standard deviation) of brightness over a grid of samples in its top part.
 * A white "verifying your connection" page or a page that had not rendered yet scores very low.
 */
function busy( $im, float $part = .6 ) {
	$w = imagesx( $im );
	$h = (int) ( imagesy( $im ) * $part );
	$v = [];
	for ( $y = 5; $y < $h; $y += max( 1, (int) ( $h / 60 ) ) ) {
		for ( $x = 5; $x < $w; $x += max( 1, (int) ( $w / 40 ) ) ) {
			$c   = imagecolorat( $im, $x, $y );
			$v[] = 0.3 * ( ( $c >> 16 ) & 255 ) + 0.59 * ( ( $c >> 8 ) & 255 ) + 0.11 * ( $c & 255 );
		}
	}
	$mean = array_sum( $v ) / count( $v );
	return sqrt( array_sum( array_map( fn( $x ) => ( $x - $mean ) ** 2, $v ) ) / count( $v ) );
}

$projects = json_decode( file_get_contents( __DIR__ . '/projects.json' ), true );
$tints    = [ '#e9e4de', '#c9ae8f', '#dcd6cf', '#c4a888', '#ece7e1', '#cdb497' ];
$missing  = [];
$wide     = [];
$warn     = [];
foreach ( $projects as $i => $p ) {
	$slug = au_slug( $p['url'] );
	$d    = "$SHOTS/$slug-desktop.png";
	$m    = "$SHOTS/$slug-mobile.png";
	if ( ! file_exists( $d ) || ! file_exists( $m ) ) {
		$missing[] = $slug;
		continue;
	}
	$W  = 864;
	$H  = 648;
	$im = imagecreatetruecolor( $W, $H );
	imagealphablending( $im, true );
	imagefilledrectangle( $im, 0, 0, $W, $H, hexcol( $im, $tints[ $i % count( $tints ) ] ) );
	$desk = imagecreatefrompng( $d );
	$mob  = imagecreatefrompng( $m );
	$bd = busy( $desk );
	$bm = busy( $mob );
	if ( $bd < 12 ) {
		// Nothing usable on the desktop shot: no card (the page leaves the project out until a screenshot is supplied).
		$warn[] = "$slug (desktop shot is empty: card not made)";
		@unlink( "$OUT/portfolio-$slug.jpg" );
		imagedestroy( $im );
		imagedestroy( $desk );
		imagedestroy( $mob );
		continue;
	}
	if ( $bm < 22 ) {
		// The phone shot is empty or a verification page: one wide desktop screen instead.
		put( $im, $desk, 40, 48, 784, $H - 48, 8 );
		$wide[] = $slug;
	} else {
		put( $im, $desk, 36, 40, 612, $H - 40, 8 );   // desktop: runs off the bottom
		put( $im, $mob, 660, 72, 172, 560, 14 );      // phone: 390 x 1200 view, scaled
	}
	imagedestroy( $desk );
	imagedestroy( $mob );
	imageinterlace( $im, true );
	imagejpeg( $im, "$OUT/portfolio-$slug.jpg", 84 );
	imagedestroy( $im );
	echo "  portfolio-$slug.jpg\n";
}
echo $wide ? "\ndesktop-only (phone shot empty): " . implode( ', ', $wide ) . "\n" : '';
echo $warn ? "\ncheck: " . implode( ', ', $warn ) . "\n" : '';
echo $missing ? "\nno screenshots yet for: " . implode( ', ', $missing ) . "\n" : "\nall cards made\n";
