<?php

//Register widget area
function helax_widgets_init() {
	register_sidebar(array(
		'name'          => esc_html__('Sidebar', 'helax'),
		'id'            => 'sidebar',
		'description'   => esc_html__('Add widgets here.', 'helax'),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	));

}

add_action('widgets_init', 'helax_widgets_init');