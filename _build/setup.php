<?php
/**
 * Step 2: theme, plugin and settings. Safe to run again.
 *   C:\xampp\php\php.exe "E:\Freelancer project\2026\12\SilerLake\_build\setup.php"
 */
require __DIR__ . '/bootstrap.php';
require SL_SITE . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/theme.php';
wp_set_current_user( 1 ); // Elementor syncs the tagline into its site settings, which needs an admin

if ( get_stylesheet() !== 'silverlake' ) {
	switch_theme( 'silverlake' );
	echo "theme: silverlake (child of Hello Elementor)\n";
}
if ( ! is_plugin_active( 'elementor/elementor.php' ) ) {
	$r = activate_plugin( 'elementor/elementor.php' );
	echo is_wp_error( $r ) ? 'elementor: ' . $r->get_error_message() . "\n" : "elementor: active\n";
}

foreach ( [
	'blogname'               => 'Silverlake Management Consulting',
	'blogdescription'        => 'Global Advisory, Capability Building & Strategic Policy Intelligence',
	'blog_public'            => 0,
	'default_comment_status' => 'closed',
	'default_ping_status'    => 'closed',
	'permalink_structure'    => '/%postname%/',
	'timezone_string'        => 'Asia/Kuala_Lumpur',
] as $k => $v ) {
	update_option( $k, $v );
}

if ( ! get_option( 'sl_sample_removed' ) ) {
	foreach ( get_posts( [ 'post_type' => [ 'post', 'page' ], 'post_status' => 'any', 'numberposts' => -1 ] ) as $p ) {
		wp_delete_post( $p->ID, true );
	}
	foreach ( get_comments() as $c ) {
		wp_delete_comment( $c->comment_ID, true );
	}
	update_option( 'sl_sample_removed', 1 );
	echo "sample content removed\n";
}

// Rewrite rules, plus: the build folder, the brief (.docx) and the editor folders are never served.
file_put_contents( ABSPATH . '.htaccess', "<FilesMatch \"\\.(docx|md)$\">\nRequire all denied\n</FilesMatch>\nRedirectMatch 404 /\\.cursor\n\n" .
	"# BEGIN WordPress\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteBase /silverlake/\n" .
	"RewriteRule ^index\\.php$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\n" .
	"RewriteRule . /silverlake/index.php [L]\n</IfModule>\n# END WordPress\n" );
flush_rewrite_rules( false );
echo "settings done\n";
