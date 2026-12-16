<?php

function status($author = false) {
    global $wpdb;
$now = gmdate("Y-m-d H:i:s",time());

    if ($author) $query = "SELECT post_content FROM $wpdb->posts WHERE post_author = '$author' AND post_status= 'publish' AND post_date < '$now'";
        else $query = "SELECT post_content FROM $wpdb->posts WHERE post_status = 'publish' AND post_date < '$now'";

$words = $wpdb->get_results($query);
$oldcount=0;
if ($words) {
    foreach ($words as $word) {
        $post = strip_tags($word->post_content);
        $post = explode(' ', $post);
        $count = count($post);
        $totalcount = $count + $oldcount;
        $oldcount = $totalcount;
    }
} else {
    $totalcount=0;
}



    function numToPersian($input){
		
	  $en = array(",", "0", "1", "2", "3", "4", "5", "6", "7", "8", "9");
      $ar=array("٫", "۰", "۱", "٢", "۳", "٤", "٥", "٦", "۷", "۸", "۹");
      $pn=array("٫", "۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹");
        //English to Persian
        $output = str_replace($en,$pn, $input);
        //Arabic to Persian
        $output = str_replace($ar,$pn, $output);

        return $output;
    }
	
	
    function first_post_date($format = "Y") {
         $ax_args = array(
         'numberposts' => -1,
         'post_status' => 'publish',
         'order' => 'ASC'
         );

         $ax_get_all = get_posts($ax_args);
         $ax_first_post = $ax_get_all[0];
         $ax_first_post_date = $ax_first_post->post_date;
         return date($format, strtotime($ax_first_post_date));
    }
    //return numToPersian(number_format($totalcount)) . " کلمه از سال " . numToPersian(first_post_date()) . ".";
	return '۱۹ سال، ' . numToPersian(wp_count_posts('post')->publish) . ' نوشته، ' . numToPersian(number_format($totalcount)) . ' کلمه';
}







add_action( 'widgets_init', 'sydeberz_register_sidebar' );
function sydeberz_register_sidebar() {
    register_sidebar(
        array(
            'name' => 'Sidebar',
            'id' => 'sidebar',
            'before_widget' => '<div class="item">',
            'after_widget' => '</div>',
            'before_title' => '<h3>',
            'after_title' => '</h3>',
        ));
}

function neoMenu() {
    register_nav_menu('navigation',__( 'Navigation Menu' ));
}
add_action( 'init', 'neoMenu' );


  //Comments Template
  function format_comment($comment, $args, $depth) {

      $GLOBALS['comment'] = $comment; ?>

      <div class="commentitem" <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">

          <span class="author" dir="auto">
              <?php printf(__('%s'), get_comment_author()) ?>:
          </span>

          <div dir="auto">
              <?php comment_text(); ?>
              <?php if ($comment->comment_approved == '0') : ?>
                  <i style="font-size:0.8em;color:#888;">دیدگاه شما در انتظار تایید است. لطفا به‌دل نگیرید. این کنترل برای جلوگیری از ربات‌های اسپمر قرار داده شده. یک‌بار که کامنت‌تون تایید شد دفعه‌های بعدی بدون نیاز به تایید می‌توانید کامنت بگذارید.</i><br>
              <?php endif; ?>
              <!--  <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?> -->
          </div>

      </div>

  <?php } ?>