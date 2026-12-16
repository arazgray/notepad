<?php get_header(); ?>
	<?php function numToPersianPosts($input){
	  $en = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9");
      $ar=array("۰", "۱", "٢", "۳", "٤", "٥", "٦", "۷", "۸", "۹");
      $pn=array("۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹");
        //English to Persian
        $output = str_replace($en,$pn, $input);
        //Arabic to Persian
        $output = str_replace($ar,$pn, $output);

        return $output;
    } ?>	
<?php if ( have_posts() ) : ?>
    <?php while ( have_posts() ) : the_post(); ?>
        <a class="title" href="<?php the_permalink() ?>">
			<h2 style="float: inherit" dir="auto"><?php the_title(); ?></h2>
        </a>
<small class="date" style="position: absolute;top: 50px;left: 100px;"><?php if(get_edit_post_link()){echo "<a href='" . get_edit_post_link() . "'>ویرایش</a>";} ?></small>
        <?php the_content('ادامه‌ش را بخوانید'); ?>
		<div style="display:block; margin: 12px 0 15px; font-size:0.9em;" class="date">
			<section>آراز غلامی <br> <?= numToPersianPosts(get_the_time('l، j F Y')); ?></section>
		</div>
		<div class="tags">
			<?php the_tags('',' '); ?> | <a href="<?php the_permalink() ?>"><?= numToPersianPosts(get_comments_number_text( 'دیدگاه‌ها', 'یک دیدگاه')); ?></a>
		</div>
<?php 
		
        comments_template();
 		?>


    <?php endwhile; ?>
    <div class="navigation clearfix">
        <?php
            previous_post_link('%link', '&rarr; %title');
            next_post_link('%link', ' %title &larr;');
        ?>
    </div>
<?php else : ?>
    <h2>خطا ۴۰۴</h2>
    <p >محتوایی که بدنبال آن هستید پاک‌شده یا وجود ندارد.</p>
<?php endif; ?>
<?php get_footer(); ?>