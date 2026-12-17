<?php get_header(); ?>

<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <a class="title" href="<?php the_permalink() ?>">
            <h2 style="float: inherit" dir="auto"><?php the_title(); ?></h2>
        </a>
<small class="date" style="position: absolute;top: 50px;left: 100px;"><?php edit_post_link( __( 'Edit', 'notepad' ) ); ?></small>
        <?php the_content(__( 'Continue reading', 'notepad' )); ?>
        <div style="display:block; margin: 12px 0 15px; font-size:0.9em;" class="date">
            <section><?php the_author(); ?><br><?php echo esc_html( notepad_post_date() ); ?></section>
        </div>
        <div class="tags">
            <?php the_tags('',' '); ?> | <a href="<?php the_permalink() ?>"><?= notepad_digits(get_comments_number_text( __( 'Comments', 'notepad' ), __( 'One comment', 'notepad' ))); ?></a>
        </div>
<?php

        comments_template();
        ?>


    <?php endwhile; ?>
    <div class="navigation clearfix">
        <?php
            previous_post_link( '%link', is_rtl() ? '&rarr; %title' : '&larr; %title' );
            next_post_link( '%link', is_rtl() ? '%title &larr;' : '%title &rarr;' );
        ?>
    </div>
<?php else : ?>
    <h2><?php esc_html_e( '404 — Page not found.', 'notepad' ); ?></h2>
    <p ><?php esc_html_e( 'The content you’re looking for is missing.', 'notepad' ); ?></p>
<?php endif; ?>
<?php get_footer(); ?>
