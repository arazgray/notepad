</article>
<img src="<?php echo get_template_directory_uri(); ?>/assets/img/nazar-amulet.png" alt="<?php esc_attr_e( 'Nazar amulet', 'notepad' ); ?>" class="amulet">
</div>
<?php
$notes = new WP_Query( array(
    'tag'                    => 'مینیمال',
    'posts_per_page'         => 12,
    'no_found_rows'          => true,
    'ignore_sticky_posts'    => true,
    'update_post_meta_cache' => false,
    'update_post_term_cache' => false,
) );
?>
<?php if ( $notes->have_posts() ) : ?>
<div class="minimals" style="background: url(<?php echo esc_url( get_theme_file_uri( 'assets/img/paper-light.png' ) ); ?>); box-shadow: 0 0 10px 1px black; border-radius: 5px; padding: 20px 40px 15px 0; color: #4d4d4d; z-index: 1; position: relative; margin-top: 10px;">
    <h2><?php esc_html_e( 'Minimal notes', 'notepad' ); ?></h2>
    <ul>
        <?php while ( $notes->have_posts() ) : $notes->the_post(); ?>
            <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
        <?php endwhile; ?>
    </ul>
</div>
<?php wp_reset_postdata(); ?>
<?php endif; ?>
<?php
$underground = get_term_by( 'slug', 'underground', 'post_tag' );
if ( $underground ) :
    $featured = get_posts( array( 'tag_id' => $underground->term_id, 'numberposts' => 1, 'has_password' => false ) );
    ?>
    <div class="underground" style="margin-top:10px">
        <a class="title" href="<?php echo esc_url( get_tag_link( $underground ) ); ?>"><h2><?php esc_html_e( 'Underground', 'notepad' ); ?></h2></a>
        <?php if ( $featured && has_post_thumbnail( $featured[0] ) ) : ?>
            <ul><li><a href="<?php echo esc_url( get_permalink( $featured[0] ) ); ?>"><?php echo get_the_post_thumbnail( $featured[0], 'large' ); ?></a></li></ul>
        <?php endif; ?>
    </div>
<?php endif; ?>
</div>
<aside class="col-lg-3 col-md-4 col-sm-12">
    <div style="display: block;
    text-align: center;
    margin: -25px 0 -5px 0;
    padding: 10px 0 15px 0;
    background: url(<?php echo esc_url( get_theme_file_uri( 'assets/img/paper-dark.png' ) ); ?>);
    box-shadow: 0 0 10px 1px #000;
    font-family: monospace;
    border-radius: 10px 10px 0 0;">
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About the author', 'notepad' ); ?></a>
    </div>
    <div class="bio">
        <img class="paperclip" src="<?php echo get_template_directory_uri(); ?>/assets/img/paperclip-cropped.png" alt="">
        <?php
        $portrait = (int) get_theme_mod( 'custom_logo' );
        if ( $portrait ) :
        ?>
            <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php echo wp_get_attachment_image( $portrait, 'large', false, array( 'class' => 'avatar' ) ); ?></a>
        <?php elseif ( is_file( get_theme_file_path( 'assets/img/avatar.jpg' ) ) ) : ?>
            <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><img class="avatar" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/avatar.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Portrait', 'notepad' ); ?>"></a>
        <?php endif; ?>
        <p><?php
        /* translators: %1$s: Author name and profile link, %2$s: Link to the author's now page, %3$s: Link to the author's manifesto. */
        $bio = esc_html__( 'I’m %1$s. I make software and design things. I read, write, translate, and travel. I %2$s %3$s in Tabriz.', 'notepad' );
        printf(
            $bio,
            '<a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'Araz Gray', 'notepad' ) . '</a>',
            '<a href="https://arazgholami.com/now">' . esc_html__( 'currently', 'notepad' ) . '</a>',
            '<a href="https://arazgholami.com/manifest/">' . esc_html__( 'live', 'notepad' ) . '</a>'
        );
        ?></p></div>
    <div class="sidebar">
        <div class="item">
            <h3><?php esc_html_e( 'What do I write about?', 'notepad' ); ?></h3>
            <?php wp_tag_cloud( 'smallest=8&largest=23&number=50&orderby=count&order=DESC' ); ?>
        </div>
        <?php dynamic_sidebar( 'sidebar' ); ?>
    </div>
    <div class="sidebar copyright clearfix">
        <strong><?php echo esc_html( notepad_statistics() ); ?></strong><br>
        <?php
        /* translators: %s: The copyright year range. */
        printf( esc_html__( 'Copyright © Creative Commons %s', 'notepad' ), esc_html( notepad_digits( '2006–2025' ) ) );
        ?>
<ul class="legals">
            <li><a href="<?php echo esc_url( home_url( '/terms-of-services/' ) ); ?>"><?php esc_html_e( 'Terms of use', 'notepad' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'notepad' ); ?></a></li>
            <li><a href="<?php echo esc_url( home_url( '/links/' ) ); ?>"><?php esc_html_e( 'Links', 'notepad' ); ?></a></li>
        </ul>
    </div>

</aside>

</div>




<?php wp_footer(); ?>
</body>
</html>
