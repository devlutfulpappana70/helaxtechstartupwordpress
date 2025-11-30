<?php
/**
 * Template Name: Helax Elementor Full Template
 *
 *
 * @package helax
 */


get_header();

if ( get_post_meta( $post->ID, 'helax_common_meta', true ) ) {
    $common_meta = get_post_meta( $post->ID, 'helax_common_meta', true );
} else {
    $common_meta = array();
}

if ( array_key_exists( 'enable_banner', $common_meta ) ) {
    $page_banner = $common_meta['enable_banner'];
} else {
    $page_banner = true;
}

if ( array_key_exists( 'custom_title', $common_meta ) ) {
    $custom_title = $common_meta['custom_title'];
} else {
    $custom_title = '';
}

if ( array_key_exists( 'banner_text_align_meta', $common_meta ) && $common_meta['banner_text_align_meta'] != 'default' ) {
    $banner_text_align = $common_meta['banner_text_align_meta'];
} else {
    $banner_text_align = helax_option( 'banner_default_text_align', 'center' );
}

?>

<?php if($page_banner == true) : ?>
    <div class="breadcrumb page-banner pos-rel">
        <div class="container">
            <div class="col-lg-12">
                <div class="banner-content text-<?php echo esc_attr( $banner_text_align ); ?>">
                    <h2 class="breadcrumb__title">
                        <?php
                        if ( ! empty( $custom_title ) ) {
                            echo esc_html( $custom_title );
                        } else {
                            the_title();
                        }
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

    <div id="elementor_page_builder">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php the_content(); ?>
        <?php endwhile; // End of the loop. ?>
    </div><!-- #main -->

<?php get_footer();