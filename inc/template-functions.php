<?php
/**
 * @package helax
 */

if ( ! function_exists( 'wp_body_open' ) ) :
    /**
     * Shim for sites older than 5.2.
     *
     * @link https://core.trac.wordpress.org/ticket/12563
     */
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
endif;

/**
 * Adds custom classes to the array of body classes.
 */
function helax_body_classes( $classes ) {
    // Adds a class of hfeed to non-singular pages.
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    //Check Elementor Page Builder Used or not
    $elementor_used = get_post_meta(get_the_ID(), '_elementor_edit_mode', true);

    if(is_archive() || is_search()){
        $classes[]        = !!$elementor_used ? 'page-builder-not-used' : 'page-builder-not-used';
    }else{
        $classes[]        = !!$elementor_used ? 'page-builder-used' : 'page-builder-not-used';
    }

    return $classes;
}
add_filter( 'body_class', 'helax_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function helax_pingback_header() {
    if ( is_singular() && pings_open() ) {
        printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
    }
}
add_action( 'wp_head', 'helax_pingback_header' );


/**
 * Words limit
 */
function helax_words_limit($text, $limit) {
    $words = explode(' ', $text, ($limit + 1));

    if (count($words) > $limit) {
        array_pop($words);
    }

    return implode(' ', $words);
}


/**
 * Get excluded sidebar list
 */
if( ! function_exists( 'helax_sidebars' ) ) {
    function helax_sidebars() {
        $default = esc_html__('Default', 'helax');
        $options = array($default);
        // set ids of the registered sidebars for exclude
        $exclude = array( 'footer-widget' );

        global $wp_registered_sidebars;

        if( ! empty( $wp_registered_sidebars ) ) {
            foreach( $wp_registered_sidebars as $sidebar ) {
                if( ! in_array( $sidebar['id'], $exclude ) ) {
                    $options[$sidebar['id']] = $sidebar['name'];
                }
            }
        }

        return $options;
    }
}


/**
 * Iframe embed
 */

function helax_iframe_embed( $tags, $context ) {
    if ( 'post' === $context ) {
        $tags['iframe'] = array(
            'src'             => true,
            'height'          => true,
            'width'           => true,
            'frameborder'     => true,
            'allowfullscreen' => true,
        );
    }
    return $tags;
}
add_filter( 'wp_kses_allowed_html', 'helax_iframe_embed', 10, 2 );



/**
 * Check if a post is a custom post type.
 *
 * @param mixed $post Post object or ID
 *
 * @return boolean
 */
function helax_custom_post_types( $post = null ) {
    $custom_post_list = get_post_types( array( '_builtin' => false ) );

    // there are no custom post types
    if ( empty ( $custom_post_list ) ) {
        return false;
    }

    $custom_types     = array_keys( $custom_post_list );
    $current_post_type = get_post_type( $post );

    // could not detect current type
    if ( ! $current_post_type ) {
        return false;
    }

    return in_array( $current_post_type, $custom_types );
}


/**
 * Add span tag in archive list count number
 */
function helax_add_span_archive_count($links) {
    $links = str_replace('</a>&nbsp;(', '</a> <span class="post-count-number">(', $links);
    $links = str_replace(')', ')</span>', $links);
    return $links;
}

add_filter('get_archives_link', 'helax_add_span_archive_count');


/**
 * Add span tag in category list count number
 */

function helax_add_span_category_count($links) {
    $links = str_replace('</a> (', '</a> <span class="post-count-number">(', $links);
    $links = str_replace(')', ')</span>', $links);
    return $links;
}

add_filter('wp_list_categories', 'helax_add_span_category_count');

/**
 * Preloader
 *
 * @return  [type]  [return description]
 */
function helax_preloader(){
    $preloader_enable = helax_option('preloader_enable', true);
    if($preloader_enable == true):
        ?>
        <div id="xb-loadding" class="xb-loader"><div class="xb-dual-ring"></div></div>
    <?php
    endif;
}
/**
 * Custom Cursor
 *
 * @return  [type]  [return description]
 */
function helax_cursor(){
    $preloader_cursor = helax_option('cursor_enable', true);
    if($preloader_cursor == true):
        ?>
        <div class="xb-cursor tx-js-cursor">
            <div class="xb-cursor-wrapper">
                <div class="xb-cursor--follower xb-js-follower"></div>
            </div>
        </div>
    <?php
    endif;
}

/**
 * Scroll Up
 *
 * @return  [type]  [return description]
 */
function helax_scroll_up_btn(){
    $scroll_up_btn = helax_option('scroll_up_btn', true);
    if($scroll_up_btn == true):
        ?>
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
            </svg>
        </div>
    <?php
    endif;
}

/**
 * Image id from url
 */
if ( ! function_exists( 'helax_image_id_by_url' ) ) {
    function helax_image_id_by_url($image_url) {
        global $wpdb;
        $attachment = $wpdb->get_col($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE guid='%s';", $image_url));
        return $attachment[0];
    }
}

/**
 * Prints HTML with meta information for the current post-date/time.
 */
if ( ! function_exists( 'helax_posted_on' ) ) :

    function helax_posted_on() {
        $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
        if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
            $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
        }

        $time_string = sprintf( $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() ),
            esc_attr( get_the_modified_date( DATE_W3C ) ),
            esc_html( get_the_modified_date() )
        );

        $posted_on = sprintf(
        /* translators: %s: post date. */
            esc_html_x( ' %s', 'post date', 'helax' ),
            '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $time_string . '</a>'
        );

        echo '<span class="posted-on"><i class="far fa-calendar-check"></i>' . $posted_on . '</span>'; // WPCS: XSS OK.

    }
endif;


/**
 * Prints HTML with meta information for the current author.
 */
if ( ! function_exists( 'helax_posted_by' ) ) :

    function helax_posted_by() {
        $byline = sprintf(
        /* translators: %s: post author. */
            esc_html_x( ' %s', 'post author', 'helax' ),
            '<span class="author vcard">' . esc_html( get_the_author() ) . '</span>'
        );

        echo '<span class="byline"><i class="far fa-user"></i> ' . $byline . '</span>'; // WPCS: XSS OK.

    }
endif;

/**
 * Prints HTML with meta information for the tags.
 */
if ( ! function_exists( 'helax_post_tags' ) ) :

    function helax_post_tags() {
        // Hide category and tag text for pages.
        if ( 'post' === get_post_type() ) {

            /* translators: used between list items, there is a space after the comma */
            $tags_list = get_the_tag_list('', esc_html_x('', 'list item separator', 'helax'));
            if ($tags_list) {
                /* translators: 1: list of tags. */
                printf('<span class="tags-links"><span class="tag-title">' .esc_html__('Tags:','helax').'</span>' .esc_html__(' %1$s', 'helax') . '</span>', $tags_list); // WPCS: XSS OK.


            }

        }
    }
endif;

/**
 * Prints HTML with meta information for the categories.
 */

if ( ! function_exists( 'helax_theme_post_categories' ) ) :

    function helax_theme_post_categories() {
        // Hide category and tag text for pages.
        if ( 'post' === get_post_type() ) {

            /* translators: used between list items, there is a space after the comma */
            $categories_list = get_the_category_list(esc_html__(', ', 'helax'));
            if ($categories_list) {
                /* translators: 1: list of categories. */
                printf('<span class="cat-links"><i class="far fa-folder"></i>' . esc_html__('%1$s', 'helax') . '</span>', $categories_list); // WPCS: XSS OK.
            }

        }
    }
endif;

/**
 * Prints post's first category
 */

if ( ! function_exists( 'helax_post_first_category' ) ) :

    function helax_post_first_category(){

        $post_category_list = get_the_terms(get_the_ID(), 'category');

        $post_first_category = $post_category_list[0];
        if ( ! empty( $post_first_category->slug )) {
            echo '<span class="cat-links"><i class="far fa-folder"></i><a href="'.get_term_link( $post_first_category->slug, 'category' ).'">' . $post_first_category->name . '</a></span>';
        }

    }
endif;

/**
 * Prints HTML with meta information for the comments.
 */
if ( ! function_exists( 'helax_comment_count' ) ) :

    function helax_comment_count() {
        if ( ! post_password_required() && ( comments_open() || get_comments_number() ) && get_comments_number() != 0) {
            echo '<span class="comments-link"><i class="far fa-comments"></i>';
            comments_popup_link('', ''.esc_html__('1', 'helax').' <span class="comment-count-text">'.esc_html__('Comment', 'helax').'</span>', '% <span class="comment-count-text">'.esc_html__('Comments', 'helax').'</span>');
            echo '</span>';
        }
    }
endif;


/**
 * Site Logo
 */
function helax_default_logo(){
    $site_logo_img = helax_option('header_default_logo');
    ?>
    <?php
    if(has_custom_logo()){
        the_custom_logo();
    }else{
        if(!empty($site_logo_img['url'])){ ?>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <img src="<?php echo esc_url($site_logo_img['url']); ?>" alt="<?php echo esc_attr( get_post_meta( $site_logo_img['id'], '_wp_attachment_image_alt', true )); ?>">
            </a>

            <?php

        }else{ ?>
            <h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>

            <?php

        }
    }
    ?>
<?php }


function helax_main_menu(){
    echo str_replace(['sub-menu', 'current-menu-item'], ['submenu', 'active'], wp_nav_menu( array(
        'echo'           => false,
        'theme_location' => 'main-menu',
        'menu_id'        =>'main-nav',
        'container'=>false,
        'fallback_cb'    => 'Helax_Bootstrap_Navwalker::fallback',
    )) );
}

function helax_mobiel_menu(){
    echo str_replace(['menu-item-has-children'], ['dropdown'], wp_nav_menu( array(
        'echo'           => false,
        'theme_location' => 'main-menu',
        'menu_id'        =>'mobile-menu-active',
        'link_before' => '<span>','link_after'=>'</span>',
        'container'=>false,
        'fallback_cb'    => 'Helax_Bootstrap_Navwalker::fallback',
    )) );
}

/**
 * Mobile Search
 *
 * @return  [type]  [return description]
 */
function helax_moble_search(){
    ?>
    <div class="header-mobile-search">
        <form role="search" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <input type="text" name="s" placeholder="<?php esc_attr_e( 'Search Keywords', 'helax' );?>" value="<?php the_search_query();?>">
        </form>
    </div>
    <?php
}


/**
 * Offcanvash Menu
 *
 * @return  [type]  [return description]
 */
function helax_offcanvasmenu(){
    ?>
    <aside class="slide-bar">
        <div class="close-mobile-menu">
            <a class="tx-close" href="javascript:void(0);"></a>
        </div>
        <!-- side-mobile-menu start -->
        <nav class="side-mobile-menu">
            <?php
            helax_moble_search();
            helax_mobiel_menu();
            ?>
        </nav>
        <!-- side-mobile-menu end -->
    </aside>
    <div class="body-overlay"></div>
    <?php
}


/**
 * Sidebar Info
 *
 * @return  [type]  [return description]
 */
function helax_sidebar_info(){
    $is_enable_offcanvas_nav = helax_option('is_enable_offcanvas_nav');
    $aboout_title = helax_option('aboout_title');
    $offcanvas_link = helax_option('offcanvas_link');
    $off_call_title = helax_option('off_call_title');
    $off_call = helax_option('off_call');
    $off_email = helax_option('off_email');
    $offc_social_icons = helax_option('offc_social_icons');
    ?>
    <!-- sidebar-info start -->
    <?php if($is_enable_offcanvas_nav == true):?>

        <div class="sidebar-info">
            <div class="sidebar-logo mb-30">
                <?php helax_default_logo();?>
            </div>
            <div class="sidebar-content mb-40">
                <p><?php echo wp_kses($aboout_title, true);?></p>
            </div>
            <?php if(!empty($offcanvas_link)):?>
                <ul class="sidebar-menu list-unstyled">
                    <?php foreach($offcanvas_link as $link):?>
                        <li><a href="<?php echo esc_url($link['link']['url']);?>"><?php echo esc_html($link['link']['text']);?></a></li>
                    <?php endforeach;?>
                </ul>
            <?php endif;?>
            <?php if(!empty($off_call) || !empty($off_email)):?>
                <div class="ul_li mt-50">
                    <div class="ct-content-wrap d-flex">
                        <div class="ct-title col-auto"><?php echo esc_html($off_call_title);?></div>
                        <div class="s-content-wrap col">
                            <div class="ct-item-wrap row">
                                <div class="ct-item col-auto ">
                                    <span class="item-content"><a href="tel:<?php echo esc_url($off_call);?>" class="tel"><?php echo esc_html($off_call);?></a></span>
                                </div>
                                <div class="ct-item col-auto "> <span class="item-content"><a href="mailto:<?php echo esc_url($off_email);?>"><?php echo esc_html($off_email);?></a></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif;?>

            <?php if(!empty($offc_social_icons)):?>
                <div class="sidebar-socials-wrap mt-30">
                    <?php foreach($offc_social_icons as $link):?>
                        <a class="social-item" href="<?php echo esc_url($link['link']);?>" target="_blank"><?php echo esc_html($link['social_title']);?></a>
                    <?php endforeach;?>
                </div>
            <?php endif;?>
        </div>
    <?php endif;?>
    <!-- sidebar-info end -->
    <?php
}

/**
 * Header Search
 *
 * @return  [type]  [return description]
 */
function helax_heder_search(){ ?>
    <div class="header-search-form-wrapper">
        <div class="tx-search-close tx-close"></div>
        <div class="header-search-container">
            <form role="search" class="search-form" action="<?php echo esc_url(home_url( '/' ));?>">
                <input type="search"  class="search-field" placeholder="<?php esc_attr_e( 'Search Keywords', 'helax' );?>" value="<?php echo get_search_query();?>" name="s">
            </form>
        </div>
    </div>
    <?php
}
