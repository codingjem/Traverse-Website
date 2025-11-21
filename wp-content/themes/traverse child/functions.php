<?php
function traverse_enqueue_styles () {
    wp_enqueue_style('traverse-style', get_stylesheet_uri(), array(), time(), 'all');
}

add_action('wp_enqueue_scripts', 'traverse_enqueue_styles');

?>

