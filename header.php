<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'notepad' ); ?></a>
<header class="masthead">
<div class="shell brand">
	<div class="desk-decoration" aria-hidden="true">
		<span class="polaroids"></span><span class="coffee"></span><span class="phone"></span><span class="leaf"></span>
	</div>
	<?php the_custom_logo(); ?>
	<?php if ( is_home() && is_front_page() ) : ?>
		<h1 class="site-name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
	<?php else : ?>
		<p class="site-name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
	<?php endif; ?>
	<?php if ( get_bloginfo( 'description' ) ) : ?>
		<p class="tagline" dir="auto"><?php bloginfo( 'description' ); ?></p>
	<?php endif; ?>
	<div class="header-search"><?php get_search_form(); ?></div>
</div>
<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'notepad' ); ?>">
	<div class="shell">
		<a class="nav-home" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Home', 'notepad' ); ?></a>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => has_nav_menu( 'primary' ) ? 'primary' : 'navigation',
				'container'      => false,
				'depth'          => 2,
			)
		);
		?>
		<a class="nav-extra" href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS', 'notepad' ); ?></a>
	</div>
</nav>
</header>
