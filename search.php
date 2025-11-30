<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Helax
 */

get_header();

$search_banner = helax_option('search_banner', true);
$search_layout = helax_option('search_layout', 'right-sidebar');
$banner_text_align = helax_option('banner_default_text_align', 'center');
?>

<?php if($search_banner == true) : ?>
    <div class="breadcrumb search-banner pos-rel">
        <div class="container">
            <div class="col-lg-12">
                <div class="banner-content text-<?php echo esc_attr( $banner_text_align ); ?>">
                    <h2 class="breadcrumb__title"><?php
                        /* translators: %s: search query. */
                        printf( esc_html__( 'Search Results for: %s', 'helax' ), '<span>' . get_search_query() . '</span>' );
                        ?>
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

    <div id="primary" class="content-area pt-120 pb-120 layout-<?php echo esc_attr($search_layout);?>">
        <div class="container">
            <?php
            if($search_layout == 'grid'){
                get_template_part( 'template-parts/post/post-grid');
            }else{
                get_template_part( 'template-parts/post/post-sidebar');
            }
            ?>
        </div>
    </div><!-- #primary -->

<?php
get_footer();
