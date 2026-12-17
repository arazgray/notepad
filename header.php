<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>



<div class="container notepad-desk">
    <header class="col-lg-12">
        <form action="<?php echo esc_url( home_url() ); ?>" class="search" role="search">
            <input type="search" placeholder="<?php esc_attr_e( 'Search', 'notepad' ); ?>" name="s" aria-label="<?php esc_attr_e( 'Search', 'notepad' ); ?>">
        </form>
        <a class="mobile-rss" href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'notepad' ); ?> </a>
        <section class="intro">
            <a href="<?php echo esc_url( home_url() ); ?>">
                <h1 style="margin-bottom: 1.5rem;" class="glow"><?php bloginfo( 'name' ); ?></h1>
                <p><?php bloginfo('description'); ?></p>
            </a>
        </section>
        <section class="elements" style="width:390px;">
            <a class="polarid" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/polarid.png' ) ); ?>" alt="<?php esc_attr_e( 'Photo gallery', 'notepad' ); ?>" style="margin-left: -90px"></a>
            <a href="<?php echo esc_url( home_url( '/fall/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/leaf-rotated.png' ) ); ?>" alt="" class="logo"></a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/iphone.png' ) ); ?>" alt="<?php esc_attr_e( 'Contact us', 'notepad' ); ?>" class="phone"></a>
            <a href="<?php echo esc_url( get_feed_link() ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/coffee-cup.png' ) ); ?>" alt="<?php esc_attr_e( 'RSS feed', 'notepad' ); ?>" class="cup"></a>
        </section>
        <section style="
            color: #502918;
            font-size: 22px;
            margin: -10px 0 -20px;
        ">ᛁ ᚨᚱᚨᛉ ᚹᚱᚩᛏᛖ ᛏᚻᛁᛋ ᚱᚢᚾᛁᚳ ᛒᛚᚩᚷ <a style="font-family: serif;
    color: currentcolor;
    vertical-align: super;
    font-size: 15px;
    font-weight: bolder;" target="_blank" href="https://en.wikipedia.org/wiki/Einang_stone">(?)</a></section>
<span class="desk-year" style="z-index: 1000;position: relative;font-family: serif;font-size: 12px;color: #e1dbba;text-shadow: 0 0 8px #000;bottom: 0;margin: 20px 0 -22px 0;display: block;"><?php esc_html_e( 'Since 2006', 'notepad' ); ?></span>
    </header>
    <div class="col-lg-9 col-md-8 col-sm-12 content">
        <ul class="tabs">
            <li class="<?php echo is_home() || is_single() ? "active":"";  ?>"><a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Blog', 'notepad' ); ?></a></li>
            <?php
            $locations = get_nav_menu_locations();
            $items = isset( $locations['navigation'] ) ? wp_get_nav_menu_items( $locations['navigation'] ) : array();
            foreach ( $items ?: array() as $item ) {
                $current = is_singular() && (int) $item->object_id === get_queried_object_id();
                printf(
                    '<li%s><a href="%s"%s>%s</a></li>',
                    $current ? ' class="active"' : '',
                    esc_url( $item->url ),
                    $current ? ' aria-current="page"' : '',
                    esc_html( $item->title )
                );
            }
            ?>
        </ul>
        <div class="backbone">
            <div class="spring"></div>
            <article>
