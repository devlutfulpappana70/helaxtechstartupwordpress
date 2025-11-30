<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Helax
 */

get_header();

$archive_layout = helax_option('archive_layout', 'right-sidebar');
$archive_banner = helax_option('archive_banner', true);
$banner_text_align = helax_option('banner_default_text_align', 'center');
?>

    <?php if($archive_banner == true) : ?>
        <div class="breadcrumb archive-banner pos-rel">
            <div class="container">
                <div class="col-lg-12">
                    <div class="banner-content text-<?php echo esc_attr( $banner_text_align ); ?>">
                        <?php
                        the_archive_title( '<h2 class="breadcrumb__title">', '</h2>' );
                        ?>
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

    <div id="primary" class="content-area pt-120 pb-120 layout-<?php echo esc_attr($archive_layout);?>">
        <div class="container">
            <?php
            if($archive_layout == 'grid'){
                get_template_part( 'template-parts/post/post-grid');
            }else{
                get_template_part( 'template-parts/post/post-sidebar');
            }
            ?>
        </div>
    </div>

<?php
get_footer();
