<footer class="site-footer">
	<div class="shell">

		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			<span aria-hidden="true"> · </span><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'notepad' ); ?></a></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
