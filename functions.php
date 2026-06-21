<?php
/** 
* Theme Functions
* 
* @package Custom Theme SA
*/

function themesa_enqueue_scripts() {
  wp_enqueue_style('stylesheet', get_stylesheet_uri(), [], filemtime(get_template_directory() . '/style.css'),'all' );
  wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js' ,[], filemtime(get_template_directory() . '/assets/js/main.js'), true);
}

add_action('wp_enqueue_scripts', 'themesa_enqueue_scripts');
?>

