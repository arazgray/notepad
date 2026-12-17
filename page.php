<?php get_header(); ?>

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <a class="title" href="<?php the_permalink() ?>">
            <h2 dir="auto"><?php the_title(); ?></h2>
        </a>
        <small class="date" style="position: absolute;top: 50px;left: 100px;"><?php edit_post_link( __( 'Edit', 'notepad' ) ); ?></small>
        <?php the_content(__( 'Continue reading', 'notepad' )); ?>
        <br><small>
            <?php esc_html_e( 'Last updated:', 'notepad' ); ?> <?php echo esc_html( notepad_post_date( true ) ); ?>
        </small>
        <?php the_tags( '<div class="tags">' . esc_html__( 'Tags:', 'notepad' ) . ' ', ' ', '</div>' ); ?><br>
    <?php endwhile; ?>
<?php else : ?>
    <h2><?php esc_html_e( '404 — Page not found.', 'notepad' ); ?></h2>
    <p ><?php esc_html_e( 'The content you’re looking for is missing.', 'notepad' ); ?></p>
<?php endif; ?>
<?php get_footer(); ?>
