<?php
/** Shared start of the build scripts: loads WordPress for the local site at http://localhost/silverlake. */
if ( PHP_SAPI !== 'cli' ) {
	exit;
}
define( 'SL_SITE', dirname( __DIR__ ) );
define( 'SL_URL', 'http://localhost/silverlake' );
$_SERVER['HTTP_HOST']       = 'localhost';
$_SERVER['REQUEST_URI']     = '/silverlake/';
$_SERVER['SERVER_PROTOCOL'] = 'HTTP/1.1';
$_SERVER['REQUEST_METHOD']  = 'GET';
