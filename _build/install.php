<?php
/**
 * Step 1: writes wp-config.php and installs WordPress. Safe to run again.
 *   C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\install.php"
 * Database "silverlake" on XAMPP's MariaDB (root, no password, like the other local sites).
 * The admin password is generated here and saved to E:\xampp\silverlake-admin-login.txt (never printed).
 */
require __DIR__ . '/bootstrap.php';
$site = SL_SITE;
$url  = SL_URL;

if ( ! file_exists( "$site/wp-config.php" ) ) {
	$cfg = file_get_contents( "$site/wp-config-sample.php" );
	foreach ( [ 'DB_NAME' => 'silverlake', 'DB_USER' => 'root', 'DB_PASSWORD' => '', 'DB_HOST' => 'localhost' ] as $k => $v ) {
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
	if ( ! $n || strpos( $cfg, "'silverlake'" ) === false ) {
		exit( "wp-config.php could not be filled in\n" );
	}
	file_put_contents( "$site/wp-config.php", $cfg );
	echo "wp-config.php written\n";
}

define( 'WP_INSTALLING', true );
$_SERVER['REQUEST_URI'] = '/silverlake/wp-admin/install.php';
require "$site/wp-load.php";
require_once ABSPATH . 'wp-admin/includes/upgrade.php';

if ( is_blog_installed() ) {
	echo "WordPress already installed\n";
	exit;
}
$password = wp_generate_password( 20, false );
$result   = wp_install( 'Silverlake Management Consulting', 'silverlake-admin', 'admin@localhost.test', false, '', wp_slash( $password ) );
if ( empty( $result['user_id'] ) ) {
	exit( "install failed\n" );
}
file_put_contents(
	'E:/xampp/silverlake-admin-login.txt',
	"Silverlake Management Consulting (local WordPress + Elementor)\r\nSite:  $url/\r\nAdmin: $url/wp-admin/\r\nUser:  silverlake-admin\r\nPassword: $password\r\n"
);
echo "WordPress installed; admin login saved in E:\\xampp\\silverlake-admin-login.txt\n";
