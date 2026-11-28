<?php
/** Shared start of the build scripts: loads WordPress for the local site at http://localhost/portfolio-base. */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
define( 'AU_SITE', dirname( __DIR__ ) );
define( 'AU_URL', 'http://localhost/portfolio-base' );
$_SERVER['HTTP_HOST']       = 'localhost';
$_SERVER['REQUEST_URI']     = '/portfolio-base/';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REQUEST_METHOD']  = 'GET';
