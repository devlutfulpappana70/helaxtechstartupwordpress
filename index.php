<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Helax
 */

get_header();
$blog_layout = helax_option('blog_layout', 'right-sidebar');
$enable_banner = helax_option('blog_banner', true);
$banner_title = helax_option('blog_title');
$banner_text_align = helax_option('banner_default_text_align', 'center');

?>

    <?php if($enable_banner == true) : ?>
    <div class="breadcrumb blog-banner pos-rel">
        <div class="container">
            <div class="col-lg-12">
                <div class="banner-content text-<?php echo esc_attr( $banner_text_align ); ?>">
                    <h2 class="breadcrumb__title">
                        <?php echo esc_html($banner_title);?>
                    </h2>
                    <?php if ( function_exists( 'bcn_display' ) ) :?>
                        <div class="breadcrumb-container">
                            <?php bcn_display();?>
                        </div>
                    <?php endif;?>
                </div>
            </div>
        </div>
        <?php
        $shape1 = helax_option('banner_shape1','');
        $shape2 = helax_option('banner_shape2','');
        if (!empty($shape1['id']) || !empty($shape2['id'])): ?>
            <div class="breadcrumb__shape">
                <div class="shape shape--1">
                    <?php echo wp_get_attachment_image($shape1['id'], 'full'); ?>
                </div>
                <div class="shape shape--2">
                    <?php echo wp_get_attachment_image($shape2['id'], 'full'); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div id="primary" class="content-area pt-120 pb-120 layout-<?php echo esc_attr($blog_layout);?>">
        <div class="container">
            <?php
            if($blog_layout == 'grid'){
                get_template_part( 'template-parts/post/post-grid');
            }else{
                get_template_part( 'template-parts/post/post-sidebar');
            }
            ?>
        </div>
    </div><!-- #primary -->



<?php
get_footer();
