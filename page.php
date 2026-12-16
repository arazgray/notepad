<?php get_header(); ?>
	<?php function numToPersianPages($input){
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
            <h2 dir="auto"><?php the_title(); ?></h2>
        </a>
		<small class="date" style="position: absolute;top: 50px;left: 100px;"><?php if(get_edit_post_link()){echo "<a href='" . get_edit_post_link() . "'>ویرایش</a>";} ?></small>
        <?php the_content('ادامه‌ش را بخوانید'); ?>
		<br><small>
			آخرین بروزرسانی: <?= numToPersianPages(get_the_modified_time('l، j F Y')); ?>
		</small>
        <div class="tags"><?php the_tags('برچسب‌ها: ',' '); ?></div><br>
    <?php endwhile; ?>
<?php else : ?>
    <h2>خطا ۴۰۴</h2>
    <p >محتوایی که بدنبال آن هستید پاک‌شده یا وجود ندارد.</p>
<?php endif; ?>
<?php get_footer(); ?>