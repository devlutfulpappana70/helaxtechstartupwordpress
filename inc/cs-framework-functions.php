<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

function helax_default_theme_options() {
    return array(

        'not_found_text' => wp_kses(
            __( '<h2>Page not found</h2><p> Oops! The page you are looking for does not exist. It might have been moved or deleted. </p>', 'helax' ),
            array(
                'a'      => array(
                    'href'   => array(),
                    'target' => array()
                ),
                'strong' => array(),
                'small'  => array(),
                'span'   => array(),
                'p'      => array(),
                'h1'     => array(),
                'h2'     => array(),
                'h3'     => array(),
                'h4'     => array(),
                'h5'     => array(),
                'h6'     => array(),
            )
        ),

        'blog_title'       => esc_html__( 'Blog', 'helax' ),
        'error_page_title' => esc_html__( 'Error 404', 'helax' ),
    );
}

//Get theme options
if ( ! function_exists( 'helax_option' ) ) {
    function helax_option( $option = '', $default = null ) {
        $defaults = helax_default_theme_options();
        $options  = get_option( 'helax_theme_options' );
        $default  = ( ! isset( $default ) && isset( $defaults[ $option ] ) ) ? $defaults[ $option ] : $default;

        return ( isset( $options[ $option ] ) ) ? $options[ $option ] : $default;
    }
}
