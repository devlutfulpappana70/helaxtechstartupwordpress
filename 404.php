<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Helax
 */

get_header();

$error_banner      = helax_option('error_banner', true);
$error_banner_title = helax_option('error_page_title');
$banner_text_align = helax_option('banner_default_text_align', 'center');
$not_found_text     = helax_option('not_found_text');
$go_back_home       = helax_option('go_back_home', true);

?>

<?php if($error_banner == true) : ?>
    <div class="breadcrumb error-page-banner pos-rel">
        <div class="container">
            <div class="col-lg-12">
                <div class="banner-content text-<?php echo esc_attr( $banner_text_align ); ?>">
                    <h2 class="breadcrumb__title">
                        <?php echo esc_html($error_banner_title); ?>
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

    <div id="primary" class="content-area pt-120 pb-120">
        <div class="container not-found-content">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contant-wrapper text-center">
                        <div class="text-404">
                            <h2><?php echo esc_html__('404', 'helax') ?></h2>
                        </div>
                        <div class="not-found-text-wrapper">
                            <?php
                            echo wp_kses( $not_found_text, array(
                                'a'      => array(
                                    'href'   => array(),
                                    'target' => array()
                                ),
                                'strong' => array(),
                                'small'  => array(),
                                'span'   => array(),
                                'p'   => array(),
                                'h1'   => array(),
                                'h2'   => array(),
                                'h3'   => array(),
                                'h4'   => array(),
                                'h5'   => array(),
                                'h6'   => array(),
                            ) );
                            ?>

                            <?php if ($go_back_home == true) : ?>
                                <div class="error-page-button">
                                    <a class="thm-btn thm-btn--gradient br-5" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__('Go Back Home', 'helax') ?></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- #primary -->

<?php
get_footer();