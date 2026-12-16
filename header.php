<!doctype html>
<!--
    And now, the end is near
    And so I face the final curtain
    My friend, I'll say it clear
    I'll state my case, of which I'm certain
    I've lived a life that's full
    I've traveled each and every highway
    But more, much more than this
    I did it my way
    Regrets, I've had a few
    But then again, too few to mention
    I did what I had to do
    And saw it through without exemption
    I planned each charted course
    Each careful step along the byway
    And more, much more than this
    I did it my way
    Yes, there were times, I'm sure you knew
    When I bit off more than I could chew
    But through it all, when there was doubt
    I ate it up and spit it out
    I faced it all and I stood tall
    And did it my way
    I've loved, I've laughed and cried
    I've had my fill my share of losing
    And now, as tears subside
    I find it all so amusing
    To think I did all that
    And may I say - not in a shy way
    Oh no, oh no, not me
    I did it my way
    For what is a man, what has he got
    If not himself, then he has naught
    To say the things he truly feels
    And not the words of one who kneels
    The record shows I took the blows
    And did it my way
    Yes, it was my way
-->
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="robots" content="index,follow">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="keywords" content="Designer, Programmer, Developer">
    <meta name="author" content="Araz Gholami">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/icon.png">
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendor/normalize.css">
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/vendor/bootstrap.css">
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css?ver=399">
    <link rel="alternate" type="application/rss+xml" title="فید RSS" href="https://arazgholami.com/feed/">
		<?php if (is_home()) : ?>
		<!-- Facebook Open Graph -->
		<meta property="og:type" content="website">
		<meta property="og:title" content="<?php bloginfo('title'); ?>">
		<meta property="og:description" content="<?php bloginfo('description'); ?>">
		<meta property="og:url" content="https://arazgholami.com">
		<meta property="og:image" content="https://arazgholami.com/wp-content/uploads/2025/06/arazgholami.jpg">
		<!-- Twitter Cards -->
		<meta name="twitter:card" content="summary">
		<meta name="twitter:site" content="@arazgholami">
		<meta name="twitter:title" content="<?php bloginfo('title'); ?>">
		<meta name="twitter:description" content="<?php bloginfo('description'); ?>">
		<meta name="twitter:url" content="https://arazgholami.com">
		<meta name="twitter:image" content="https://arazgholami.com/wp-content/uploads/2025/06/arazgholami.jpg">
	<?php else : ?>
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<!-- Facebook Open Graph -->
		<meta property="og:type" content="website">
		<meta property="og:title" content="<?php the_title(); ?>">
		<meta property="og:description" content="<?php echo strip_tags(get_the_excerpt('')); ?>">
		<meta property="og:url" content="<?php the_permalink() ?>">
		<meta property="og:image" content="https://arazgholami.com/wp-content/uploads/2019/12/avatar.png">
		<!-- Twitter Cards -->
		<meta name="twitter:card" content="summary">
		<meta name="twitter:site" content="@arazgholami">
		<meta name="twitter:title" content="<?php the_title(); ?>">
		<meta name="twitter:description" content="<?php echo strip_tags(get_the_excerpt('')); ?>">
		<meta name="twitter:url" content="<?php the_permalink() ?>">
		<meta name="twitter:image" content="https://arazgholami.com/wp-content/uploads/2019/12/avatar.png">
	<?php endwhile; endif; endif; ?>
	<meta name="flattr:id" content="5q7zw7">
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
	<script>
	  (adsbygoogle = window.adsbygoogle || []).push({
		google_ad_client: "ca-pub-9253408506772774",
		enable_page_level_ads: true
	  });
	</script>
	<!-- Google Tag Manager -->
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
		new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
		j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
		'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
		})(window,document,'script','dataLayer','GTM-WW9P4PJ');</script>
	<!-- End Google Tag Manager -->
	<?php wp_head() ?>
    <title>
        <?php
        global $page, $paged;
        wp_title( '|', true, 'right' );
        bloginfo( 'name' );
        $site_description = get_bloginfo( 'description', 'display' );
        if ( $site_description && ( is_home() || is_front_page() ) )
            echo "";
        if ( $paged >= 2 || $page >= 2 )
            echo ' | ' . sprintf( __( 'Page %s' ), max( $paged, $page ) );
        ?>
    </title>
</head>
<body>
	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-WW9P4PJ"
	height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->
<div class="container">
    <header class="col-lg-12">
        <form action="<?php bloginfo('home'); ?>" class="search">
            <input type="text" placeholder=" جستجو " name="s">
        </form>
        <a class="mobile-rss" href="<?php bloginfo('home'); ?>/feed"><img src="https://arazgholami.com/wp-content/uploads/2019/09/feed32x32.png"> </a>
        <section class="intro">
            <a href="<?php bloginfo('home'); ?>">
                <h1 style="margin-bottom: 1.5rem;" class="glow">آراز غلامی</h1>
                <p><?php bloginfo('description'); ?></p>
            </a>
        </section>
        <section class="elements" style="width:390px;">
            <a class="polarid" target="_blank" href="https://instagram.com/arazonearth"><img src="https://arazgholami.com/wp-content/uploads/2024/07/photo.png" alt="Gallery" style="margin-left: -90px"></a>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/leaf-rotated.png" alt="Logo" class="logo" onclick="window.location='https://arazgholami.com/fall'" style="cursor:pointer;">
            <a href="<?php bloginfo('home'); ?>/contact"><img src="https://arazgholami.com/wp-content/uploads/2023/10/my-iphone-15-pro.png" alt="iPhone" class="phone"></a>
			<img src="https://arazgholami.com/wp-content/uploads/2019/08/pen-1.png?ver=2" alt="Pen" class="pen" style="position: relative; z-index: 4;margin: -50px 0 0 -115px;width:50px;">
            <a href="<?php bloginfo('home'); ?>/feed"><img src="https://arazgholami.com/wp-content/uploads/2021/03/rss-cup.png" alt="RSS" class="cup"><small style="
    position: absolute;
    left: 15px;
    top: 100px;
    z-index: 200;
    text-shadow: -1px -1px 0 #502918, 1px -1px 0 #502918, -1px 1px 0 #502918, 1px 1px 0 #502918;
    font-size: x-small;
				direction: rtl;
">۲۴۸۸ مشترک</small></a>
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
<span style="z-index: 1000;position: relative;font-family: serif;font-size: 12px;color: #e1dbba;text-shadow: 0 0 8px #000;bottom: 0;margin: 20px 0 -22px 0;display: block;">SINCE 2006</span>
    </header>
    <div class="col-lg-9 col-md-8 col-sm-12 content">
        <ul class="tabs">
            <li class="<?php echo is_home() || is_single() ? "active":"";  ?>"><a href="<?php bloginfo('home'); ?>">وبلاگ</a></li>
            <?php
            $navigation = wp_get_nav_menu_items(get_nav_menu_locations()['navigation']);
            foreach ($navigation as $item){
                if(isset($post) && $post->ID==$item->object_id)
                { $status = " active"; }
                else{ $status = ""; }
                echo "<li class=\"$status\"><a href=\"$item->url\">$item->title </a></li>";
            }
            ?>
        </ul>
        <div class="backbone">
            <div class="spring"></div>
            <article>