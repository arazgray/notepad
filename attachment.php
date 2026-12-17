<?php get_header(); ?>
<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <a class="title" href="<?php the_permalink() ?>">
            <h2 dir="auto"><?php the_title(); ?></h2>
        </a>
        <a class="backLink" href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><?php esc_html_e( 'Back to gallery', 'notepad' ); ?></a>
        <?php echo wp_get_attachment_image( get_the_ID(), 'large' ); the_content(''); ?><br>
        <?php edit_post_link( __( 'Edit', 'notepad' ) ); ?>
    <?php endwhile; ?>
<?php else : ?>
    <h2><?php esc_html_e( '404 — Page not found.', 'notepad' ); ?></h2>
    <p ><?php esc_html_e( 'The content you’re looking for is missing.', 'notepad' ); ?></p>
<?php endif; ?>
<?php get_footer(); ?>
