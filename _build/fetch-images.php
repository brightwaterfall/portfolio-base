<?php
/**
 * Step 3: downloads the photos (Unsplash, free licence) into _build/images. Skips files already there.
 *   C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\fetch-images.php"
 * To change a photo: replace the id below (the part after "photo-" in an images.unsplash.com address),
 * delete the old file in images/ and run this again, then build.php.
 */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$photos = [
	// name            => [ unsplash photo id, width, height ]
	'hero'             => [ '1596422846543-75c6fc197f07', 2000, 1200 ], // Kuala Lumpur skyline
	'about'            => [ '1600880292203-757bb62b4baf', 1200, 1400 ], // advisory meeting
	'service-business' => [ '1460925895917-afdab827c52f', 1000, 680 ],  // strategy & analytics
	'service-education'=> [ '1523240795612-9a054b0db644', 1000, 680 ],  // students on campus
	'service-training' => [ '1524178232363-1fb2b075b655', 1000, 680 ],  // workshop
	'service-policy'   => [ '1450101499163-c8848c66ca85', 1000, 680 ],  // documents & signing
	'cta'              => [ '1508062878650-88b52897f298', 2000, 1100 ], // Kuala Lumpur at dusk
];
$dir = __DIR__ . '/images';
if ( ! is_dir( $dir ) ) {
	mkdir( $dir, 0777, true );
}
foreach ( $photos as $name => [ $id, $w, $h ] ) {
	$file = "$dir/$name.jpg";
	if ( file_exists( $file ) ) {
		echo "$name: kept\n";
		continue;
	}
	$url = "https://images.unsplash.com/photo-$id?w=$w&h=$h&fit=crop&crop=entropy&q=78&fm=jpg";
	$ch  = curl_init( $url );
	curl_setopt_array( $ch, [ CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 60, CURLOPT_USERAGENT => 'Mozilla/5.0' ] );
	$body = curl_exec( $ch );
	$code = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
	$type = (string) curl_getinfo( $ch, CURLINFO_CONTENT_TYPE );
	curl_close( $ch );
	if ( 200 !== $code || 0 !== strpos( $type, 'image/' ) ) {
		echo "$name: FAILED ($code $type)\n";
		continue;
	}
	file_put_contents( $file, $body );
	printf( "%s: %d KB\n", $name, strlen( $body ) / 1024 );
}
