<?php 

add_action( 'wp_enqueue_scripts', 'chicdressing_enqueue_styles' );
function chicdressing_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' ); 
}

add_filter( 'big_image_size_threshold', '__return_false' );

// Décharger les Google Fonts du thème parent
add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('ashe-playfair-font'); 
}, 20);

add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('ashe-opensans-font'); 
}, 20);

add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('ashe-kalam-font'); 
}, 20);

add_action('wp_enqueue_scripts', function() {
    wp_dequeue_style('ashe-rokkitt-font'); 
}, 20);


 