<?php
/**
 * Step 1: writes wp-config.php and installs WordPress. Safe to run again.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\install.php"
 * Database "portfolio_base" on XAMPP's MariaDB (root, no password, like the other local sites).
 * The admin password is generated here and saved to E:\xampp\portfolio-base-admin-login.txt (never printed).
 */
require __DIR__ . '/bootstrap.php';
$site = AU_SITE;
$url  = AU_URL;

if ( ! file_exists( "$site/wp-config.php" ) ) {
	$cfg = file_get_contents( "$site/wp-config-sample.php" );
	foreach ( [ 'DB_NAME' => 'portfolio_base', 'DB_USER' => 'root', 'DB_PASSWORD' => '', 'DB_HOST' => 'localhost' ] as $k => $v ) {
		$cfg = preg_replace( "/define\(\s*'$k',\s*'[^']*'\s*\);/", "define( '$k', '$v' );", $cfg );
	}
	foreach ( [ 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ] as $k ) {
		$salt = base64_encode( random_bytes( 48 ) );
		$cfg  = preg_replace( "/define\(\s*'$k',\s*'[^']*'\s*\);/", "define( '$k', '$salt' );", $cfg );
	}
	$extra = "define( 'WP_ENVIRONMENT_TYPE', 'local' );\n" .
		"define( 'WP_HOME', '$url' );\ndefine( 'WP_SITEURL', '$url' );\n" .
		"define( 'FS_METHOD', 'direct' );\ndefine( 'AUTOMATIC_UPDATER_DISABLED', true );\ndefine( 'WP_MEMORY_LIMIT', '256M' );\n\n";
	$cfg = preg_replace( "/^(if \( ! defined\( 'ABSPATH' \) \) \{)/m", $extra . '$1', $cfg, 1, $n );
	if ( ! $n || strpos( $cfg, "'portfolio_base'" ) === false ) {
		exit( "wp-config.php could not be filled in\n" );
	}
	file_put_contents( "$site/wp-config.php", $cfg );
	echo "wp-config.php written\n";
}

define( 'WP_INSTALLING', true );
$_SERVER['REQUEST_URI'] = '/portfolio-base/wp-admin/install.php';
require "$site/wp-load.php";
require_once ABSPATH . 'wp-admin/includes/upgrade.php';

if ( is_blog_installed() ) {
	echo "WordPress already installed\n";
	exit;
}
$password = wp_generate_password( 20, false );
$result   = wp_install( 'Aurelia', 'aurelia-admin', 'admin@localhost.test', false, '', wp_slash( $password ) );
if ( empty( $result['user_id'] ) ) {
	exit( "install failed\n" );
}
file_put_contents(
	'E:/xampp/portfolio-base-admin-login.txt',
	"Aurelia landing (local WordPress + Elementor)\r\nSite:  $url/\r\nAdmin: $url/wp-admin/\r\nUser:  aurelia-admin\r\nPassword: $password\r\n"
);
echo "WordPress installed; admin login saved in E:\\xampp\\portfolio-base-admin-login.txt\n";
