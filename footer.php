</article>
<img src="<?php echo get_template_directory_uri(); ?>/assets/img/nazar-amulet.png" alt="Nazar Amulet" class="amulet">
</div>
<div class="minimals" style="background: url(https://arazgholami.com/wp-content/themes/notepad/assets/img/paper-light.png); box-shadow: 0 0 10px 1px black; border-radius: 5px; padding: 20px 40px 15px 0; color: #4d4d4d; z-index: 1; position: relative; margin: 60px -15px 0 0;">
	<a class="title" style="margin-bottom: 10px" href="https://arazgholami.com/tag/underground/"><h2 style="display: inline-block; background: #7d4933; color: white; padding: 5px 50px 5px 10px; margin-bottom: 10px; margin-right: -30px; font-size: 22px;">مینیمال‌ها</h2></a>
		<?php
			$query = new WP_Query(array(
			    'tag' => 'مینیمال',
			    'posts_per_page' => -1,
			));

			if ($query->have_posts()) {
			    echo '<ul>';
			    while ($query->have_posts()) {
			        $query->the_post();
			        echo '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
			    }
			    echo '</ul>';
			    wp_reset_postdata();
			} else {
			    echo 'No posts found with the tag: ' . esc_html($tag);
			}
		?>
</div>
<div class="underground" style="margin-top:10px">
	<a class="title" href="https://arazgholami.com/tag/underground/"><h2>زیرزمین</h2></a>
	<ul>
		<li><a href="https://arazgholami.com/underground-job-suggestions-for-turkish-womens-in-1937/"><img src="https://arazgholami.com/wp-content/uploads/2020/08/underground-job-suggestions-for-turkish-womens-in-1937.jpg"></a></li>
	</ul>
</div>
</div>
<aside class="col-lg-3 col-md-4 col-sm-12">
	<div style="display: block;
    text-align: center;
    margin: -25px 0 -5px 0;
    padding: 10px 0 15px 0;
    background: url(https://arazgholami.com/wp-content/themes/notepad/assets/img/paper-dark.png);
    box-shadow: 0 0 10px 1px #000;
	font-family: monospace;
    border-radius: 10px 10px 0 0;">
		<a target="_blank" href="https://en.arazgholami.com">English Blog <small style="color: gray; font-size: 10px;">(80% Translated)</small></a>
	</div>
    <div class="bio">
		<img class="paperclip" src="<?php echo get_template_directory_uri(); ?>/assets/img/paperclip-cropped.png" alt="Paperclip">
		<a href="/about"><img class="avatar" src="https://arazgholami.com/wp-content/uploads/2025/06/arazgholami.jpg" alt="Araz Gholami"></a>
		<p style="padding-left:42px;"><a href="<?php bloginfo('home'); ?>/about">آراز غلامی</a> هستم. نرم‌افزار می‌سازم. طراحی می‌کنم. می‌خونم، می‌نویسم و ترجمه می‌کنم. سفر می‌کنم و کشف می‌کنم. <a href="https://arazgholami.com/now" target="_blank">در حال حاضر</a> در تبریز <a href="https://arazgholami.com/manifest/">زندگی</a> می‌کنم.</p></div>
    <div class="sidebar">
		<div class="item">
			<h3>از چی می‌نویسم؟</h3>
			<?php wp_tag_cloud( 'smallest=8&largest=23&number=50&orderby=count&order=DESC' ); ?>
		</div>
        <?php dynamic_sidebar( 'sidebar' ); ?>
    </div>
	<div class="sidebar copyright clearfix">
		<strong><?php echo status(); ?></strong><br>
		کپی‌رایت &copy; کریتیو کامنز ۲۰۰۶ ~ ۲۰۲۵
<ul class="legals">
			<li><a href="https://arazgholami.com/terms-of-services/">شرایط استفاده</a></li>
			<li><a href="https://arazgholami.com/privacy-policy/">حریم خصوصی</a></li>
			<li><a href="https://arazgholami.com/links/">پیوندها</a></li>
		</ul>
	</div>
	
</aside>

</div>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-152343649-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-152343649-1');
  
  const statisticsEl = document.getElementById('statistics');
statisticsEl && (statisticsEl.innerHTML = document.querySelector('.copyright strong').innerHTML);
</script>
<?php wp_footer() ?>
</body>
</html>