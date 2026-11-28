<?php
/**
 * Step 2: theme, plugins and settings. Safe to run again.
 *   C:\xampp\php\php.exe "E:\xampp\portfolio base\_build\setup.php"
 */
require __DIR__ . '/bootstrap.php';
require AU_SITE . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/theme.php';
wp_set_current_user( 1 ); // Elementor syncs the tagline into its site settings, which needs an admin

if ( get_stylesheet() !== 'aurelia' ) {
	switch_theme( 'aurelia' );
	echo "theme: aurelia (child of Hello Elementor)\n";
}
if ( ! is_plugin_active( 'elementor/elementor.php' ) ) {
	$r = activate_plugin( 'elementor/elementor.php' );
	echo is_wp_error( $r ) ? 'elementor: ' . $r->get_error_message() . "\n" : "elementor: active\n";
}

foreach ( [
	'blogdescription'        => 'E-commerce website development',
	'blog_public'            => 0,
	'default_comment_status' => 'closed',
	'default_ping_status'    => 'closed',
	'permalink_structure'    => '/%postname%/',
] as $k => $v ) {
	update_option( $k, $v );
}

if ( ! get_option( 'au_sample_removed' ) ) {
	foreach ( get_posts( [ 'post_type' => [ 'post', 'page' ], 'post_status' => 'any', 'numberposts' => -1 ] ) as $p ) {
		wp_delete_post( $p->ID, true );
	}
	foreach ( get_comments() as $c ) {
		wp_delete_comment( $c->comment_ID, true );
	}
	update_option( 'au_sample_removed', 1 );
	echo "sample content removed\n";
}

file_put_contents( ABSPATH . '.htaccess', "# BEGIN WordPress\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteBase /portfolio-base/\n" .
	"RewriteRule ^index\\.php$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\n" .
	"RewriteRule . /portfolio-base/index.php [L]\n</IfModule>\n# END WordPress\n" );
flush_rewrite_rules( false );
echo "settings done\n";
