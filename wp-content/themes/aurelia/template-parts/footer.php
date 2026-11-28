<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="au-footer">
	<div class="au-footer-inner">
		<a class="au-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo au_logo_svg(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		</a>
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. All rights reserved.</p>
	</div>
</footer>
<a href="#intro" class="au-to-top" aria-label="Back to top"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg></a>
