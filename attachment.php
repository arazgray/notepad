<?php get_header(); ?>
<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <a class="title" href="<?php the_permalink() ?>">
            <h2 dir="auto"><?php the_title(); ?></h2>
        </a>
		<a class="backLink" href="https://arazgholami.com/gallery/">برگشت &larr;</a>
        <?php echo wp_get_attachment_image( get_the_ID(), 'large' ); the_content(''); ?><br>
        <?php if(get_edit_post_link()){echo "<br><a href='" . get_edit_post_link() . "'>ویرایش</a><br><br>";} ?>
    <?php endwhile; ?>
<?php else : ?>
    <h2>خطا ۴۰۴</h2>
    <p >محتوایی که بدنبال آن هستید پاک‌شده یا وجود ندارد.</p>
<?php endif; ?>
<?php get_footer(); ?>