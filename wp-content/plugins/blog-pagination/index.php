<?php
/*
 * Plugin Name: Blog Pagination
 * Description: Handle pagination in the blogposts of Traverse Theme
 * Version: 1.0.0
 * Author: Raouf Madani
 * Autor URI: https://odatsme.com/
 * Text Domain: traverse
 */

function tr_blog_pagination($custom_query) {
    if (is_page('news')) {
        $total_pages = 999;
        echo paginate_links(
            array(
                'base' => str_replace($total_pages, '%#%', get_pagenum_link($total_pages)),
                'format' => '?paged=%#%',
                'current' => max(1, get_query_var('paged')),
                'total' => $custom_query->max_num_pages,
                'prev_text' => '<i class="fas fa-chevron-left"></i>',
                'next_text' => '<i class="fas fa-chevron-right s"></i>',
            )
        );
    }
}

add_action('custom_hook_tr_blog_pagination', 'tr_blog_pagination');
