<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions/theme-language.php';
Araz_Gray_Theme_Language::register( 'notepad', __DIR__ );

function notepad_setup() {
    load_theme_textdomain( 'notepad', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'responsive-embeds' );
    register_nav_menu( 'navigation', __( 'Navigation Menu', 'notepad' ) );
    add_theme_support( 'custom-logo' );
}
add_action( 'after_setup_theme', 'notepad_setup' );

function notepad_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    $uri = get_template_directory_uri() . '/';
    $dependencies = array();
    wp_enqueue_style( 'notepad-normalize', $uri . 'assets/css/vendor/normalize.css', $dependencies, $version );
    $dependencies = array( 'notepad-normalize' );
    wp_enqueue_style( 'notepad-bootstrap', $uri . 'assets/css/vendor/bootstrap.css', $dependencies, $version );
    $dependencies = array( 'notepad-bootstrap' );
    wp_enqueue_style( 'notepad', $uri . 'style.css', $dependencies, $version );
    wp_enqueue_style( 'notepad-layout', $uri . 'assets/css/layout.css', array( 'notepad' ), $version );

    if ( is_child_theme() ) {
        wp_enqueue_style( 'notepad-child', get_stylesheet_uri(), array( 'notepad-layout' ), wp_get_theme()->get( 'Version' ) );
    }
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'notepad_assets' );

function notepad_head() {
    if ( ! has_site_icon() && is_file( get_theme_file_path( 'favicon.ico' ) ) ) {
        printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'favicon.ico' ) ) );
    }
    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }

    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'notepad_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'notepad_head', 5 );

function notepad_widgets() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'notepad' ),
        'id'            => 'sidebar',
        'before_widget' => '<div class="item">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'notepad_widgets' );


function notepad_digits( $text ) {
    return is_rtl() ? strtr( (string) $text, array(
        '0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
        '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹',
    ) ) : (string) $text;
}

function notepad_post_date( $modified = false ) {
    $format = is_rtl() ? 'l، j F Y' : 'l, j F Y';
    return notepad_digits( $modified ? get_the_modified_date( $format ) : get_the_date( $format ) );
}

function notepad_statistics() {
    $count = get_transient( 'notepad_word_count' );
    if ( false === $count ) {
        $count = 0;
        $posts = get_posts( array(
            'numberposts'            => -1,
            'has_password'           => false,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ) );
        foreach ( $posts as $post ) {
            $count += preg_match_all( '/[\p{L}\p{N}]+/u', wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
        }
        set_transient( 'notepad_word_count', $count, DAY_IN_SECONDS );
    }
    /* translators: 1: Years since the blog started, 2: Post count, 3: Word count. */
    $format = __( '%1$s years, %2$s posts, %3$s words', 'notepad' );
    return sprintf(
        $format,
        notepad_digits( (int) wp_date( 'Y' ) - 2006 ),
        notepad_digits( number_format_i18n( wp_count_posts()->publish ) ),
        notepad_digits( number_format_i18n( $count ) )
    );
}

function notepad_invalidate_statistics() {
    delete_transient( 'notepad_word_count' );
}
add_action( 'save_post_post', 'notepad_invalidate_statistics' );
add_action( 'deleted_post', 'notepad_invalidate_statistics' );

function notepad_comment( $comment, $args, $depth ) {
    ?>
    <div <?php comment_class( 'commentitem', $comment ); ?> id="comment-<?php comment_ID(); ?>">
        <span class="author" dir="auto"><?php echo esc_html( get_comment_author( $comment ) ); ?>:</span>
        <div dir="auto">
            <?php comment_text( $comment ); ?>
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <i><?php esc_html_e( 'Your comment is awaiting moderation', 'notepad' ); ?></i>
            <?php endif; ?>
            <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ), $comment ); ?>
        </div>
    <?php
}
