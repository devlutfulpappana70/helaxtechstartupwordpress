<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package helax
 */
if(get_post_meta(get_the_ID(), 'helax_common_meta', true)) {
    $footer_meta = get_post_meta(get_the_ID(), 'helax_common_meta', true);
} else {
    $footer_meta = array();
}

if( array_key_exists( 'page_footer_disable', $footer_meta )) {
    $page_footer_disable = $footer_meta['page_footer_disable'];
} else {
    $page_footer_disable = false;
}
?>

<?php if($page_footer_disable != true){Helax_Helper::helax_footer_template();} ?>

</div><!-- #page -->


<?php wp_footer(); ?>

</body>
</html>
