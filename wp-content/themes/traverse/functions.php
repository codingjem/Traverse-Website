<?php

function load_stylesheets() {
    wp_register_style(
        "bootstrapcss", 
        "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css", 
        array(), 
        1, 
        "all"
    );
    wp_enqueue_style("bootstrapcss");

    wp_register_style(
        "montserrat", 
        "https://fonts.googleapis.com/css?family=Montserrat:500,600,700,800,900", 
        array(), 
        1, 
        "all"
    );
    wp_enqueue_style("montserrat");

    wp_register_style(
        "fontawesome", 
        "https://use.fontawesome.com/releases/v5.7.0/css/all.css", 
        array(), 
        1, 
        "all");
    wp_enqueue_style("fontawesome");

    wp_register_style(
        "stylecss", 
        get_template_directory_uri() . "/css/style.css", 
        array(), 
        time(), // forces new version on every refresh, previously 1
        "all");
    wp_enqueue_style("stylecss");

    wp_register_style(
        "mediaqueries", 
        get_template_directory_uri() . "/css/mediaQueries.css", 
        array(), 
        time(), // previously 1
        "all");
    wp_enqueue_style("mediaqueries");
}
add_action("wp_enqueue_scripts", "load_stylesheets");

function load_scripts() {
    // Bootstrap (depends on jQuery)
    wp_register_script(
        "bootstrapjs",
        "https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js",
        array("jquery"),
        "4.5.2",
        true
    );
    wp_enqueue_script("bootstrapjs");

    // Custom script (also depends on jQuery)
    wp_register_script(
        "scriptjs",
        get_template_directory_uri() . "/js/scripts.js",
        array("jquery"),
        "1.0",
        true
    );
    wp_enqueue_script("scriptjs");
}
add_action("wp_enqueue_scripts", "load_scripts");


// Add Theme Support
add_theme_support("menus");
add_theme_support("widgets");
add_theme_support('post-thumbnails');

// Register Nav Menus
register_nav_menus(array(
    'main_menu' => __('Traverse Menu', 'Menus for Traverse Website'),
    'left_footer_menu' => __('Left Footer Menu', "Left Footer Menu"),
    'middle_footer_menu' => __('Middle Footer Menu', "Middle Footer Menu"),
    'right_footer_menu' => __('Right Footer Menu', "Right Footer Menu"),
));

// Register all footer widgets

function footer_widgets() {
    register_sidebar(array(
        'name' => 'Footer 1',
        'id' => 'footer_1',
        'before_widget' => '<ul>',
        'after_widget' => '</ul>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => 'Footer 2',
        'id' => 'footer_2',
        'before_widget' => '<ul>',
        'after_widget' => '</ul>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => 'Footer 3',
        'id' => 'footer_3',
        'before_widget' => '<ul>',
        'after_widget' => '</ul>',
        'before_title' => '<h4>',
        'after_title' => '</h4>',
    ));
    register_sidebar(array(
        'name' => 'Footer Created By',
        'id' => 'footer_created_by',
    ));
    register_sidebar(array(
        'name' => 'Footer Copyright',
        'id' => 'footer_copyright',
    ));
}

add_action("widgets_init", "footer_widgets");

// Register Custom Slide Post Type
function custom_slide_post_type() {

	$labels = array(
		'name'                  => _x( 'Slides', 'Post Type General Name', 'traverse' ),
		'singular_name'         => _x( 'Slide', 'Post Type Singular Name', 'traverse' ),
		'menu_name'             => __( 'Slide', 'traverse' ),
		'name_admin_bar'        => __( 'Slide', 'traverse' ),
		'archives'              => __( 'Item Archives', 'traverse' ),
		'attributes'            => __( 'Item Attributes', 'traverse' ),
		'parent_item_colon'     => __( 'Parent Item:', 'traverse' ),
		'all_items'             => __( 'All Items', 'traverse' ),
		'add_new_item'          => __( 'Add New Item', 'traverse' ),
		'add_new'               => __( 'Add New', 'traverse' ),
		'new_item'              => __( 'New Item', 'traverse' ),
		'edit_item'             => __( 'Edit Item', 'traverse' ),
		'update_item'           => __( 'Update Item', 'traverse' ),
		'view_item'             => __( 'View Item', 'traverse' ),
		'view_items'            => __( 'View Items', 'traverse' ),
		'search_items'          => __( 'Search Item', 'traverse' ),
		'not_found'             => __( 'Not found', 'traverse' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'traverse' ),
		'featured_image'        => __( 'Featured Image', 'traverse' ),
		'set_featured_image'    => __( 'Set featured image', 'traverse' ),
		'remove_featured_image' => __( 'Remove featured image', 'traverse' ),
		'use_featured_image'    => __( 'Use as featured image', 'traverse' ),
		'insert_into_item'      => __( 'Insert into item', 'traverse' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'traverse' ),
		'items_list'            => __( 'Items list', 'traverse' ),
		'items_list_navigation' => __( 'Items list navigation', 'traverse' ),
		'filter_items_list'     => __( 'Filter items list', 'traverse' ),
	);
	$args = array(
		'label'                 => __( 'Slide', 'traverse' ),
		'description'           => __( 'Post Type Description', 'traverse' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-slides',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
		'show_in_rest'          => true,
	);
	register_post_type( 'hero_section', $args );

}
add_action( 'init', 'custom_slide_post_type', 0 );

// Register Custom FAQ Post Type
function faq_post_type() {

	$labels = array(
		'name'                  => _x( 'FAQs', 'Post Type General Name', 'Traverse' ),
		'singular_name'         => _x( 'FAQ', 'Post Type Singular Name', 'Traverse' ),
		'menu_name'             => __( 'FAQs', 'Traverse' ),
		'name_admin_bar'        => __( 'FAQ', 'Traverse' ),
		'archives'              => __( 'Item Archives', 'Traverse' ),
		'attributes'            => __( 'Item Attributes', 'Traverse' ),
		'parent_item_colon'     => __( 'Parent Item:', 'Traverse' ),
		'all_items'             => __( 'All Items', 'Traverse' ),
		'add_new_item'          => __( 'Add New Item', 'Traverse' ),
		'add_new'               => __( 'Add New', 'Traverse' ),
		'new_item'              => __( 'New Item', 'Traverse' ),
		'edit_item'             => __( 'Edit Item', 'Traverse' ),
		'update_item'           => __( 'Update Item', 'Traverse' ),
		'view_item'             => __( 'View Item', 'Traverse' ),
		'view_items'            => __( 'View Items', 'Traverse' ),
		'search_items'          => __( 'Search Item', 'Traverse' ),
		'not_found'             => __( 'Not found', 'Traverse' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'Traverse' ),
		'featured_image'        => __( 'Featured Image', 'Traverse' ),
		'set_featured_image'    => __( 'Set featured image', 'Traverse' ),
		'remove_featured_image' => __( 'Remove featured image', 'Traverse' ),
		'use_featured_image'    => __( 'Use as featured image', 'Traverse' ),
		'insert_into_item'      => __( 'Insert into item', 'Traverse' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'Traverse' ),
		'items_list'            => __( 'Items list', 'Traverse' ),
		'items_list_navigation' => __( 'Items list navigation', 'Traverse' ),
		'filter_items_list'     => __( 'Filter items list', 'Traverse' ),
	);
	$args = array(
		'label'                 => __( 'FAQ', 'Traverse' ),
		'description'           => __( 'Frequently Answered Questions', 'Traverse' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor' ),
		'taxonomies'            => array( 'category', 'post_tag' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-editor-help',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
		'show_in_rest'          => true,
	);
	register_post_type( 'faq', $args );

}
add_action( 'init', 'faq_post_type', 0 );
// Get Latest News in Hopepage
function get_latest_news_homepage() {
    $args = array(
        'posts_per_page' => 3,
        'offset' => 0, // Specifies the number of posts to skip before starting to fetch the posts.
        'orderby' => 'date',
        'order' => 'DESC',
        'post_type' => 'post',
        'post_status' => 'publish', // Only those posts that are published on the database
    );
    $custom_query = new WP_Query($args);
    if ($custom_query->have_posts()) :
        while ($custom_query->have_posts()) :
            $custom_query->the_post();
    ?>
                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12">
                        <div class="postCard">
                            <div class="postImage">
                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" />
                            </div>
                            <div class="postTitle">
                                <h5><?php the_title(); ?></h5>
                                <h6><?php echo get_the_date(); ?></h6>
                            </div>
                            <div class="postExcerpt">
                                <p><?php echo get_the_excerpt(); ?></p>
                                <a href="<?php the_permalink(); ?>" class="excerptButton" role="button">
                                    Read the article<i class="fas fa-caret-right fa-2x"></i>
                                </a>
                            </div>
                        </div>
                    </div>
    <?php
        endwhile;
        wp_reset_postdata();
    endif;

}

add_shortcode('get_latest_news_homepage', 'get_latest_news_homepage');

// Latest News Widget in the Blog post pages - single.php
function get_latest_news_blogposts() {
    $args = array(
        'posts_per_page' => 2,
        'offset' => 0, // Specifies the number of posts to skip before starting to fetch the posts.
        'orderby' => 'date',
        'order' => 'ASC',
        'post_type' => 'post',
        'post_status' => 'publish',
        'post__not_in' => [get_the_id()], // Exclude the current post from the query,  --> array(get_the_id())
    );

    $custom_query = new WP_Query($args);
    if ($custom_query->have_posts()) :
        while ($custom_query->have_posts()) :
            $custom_query->the_post();
    ?>
                        <div class="card">
                            <img
                                class="card-img-top"
                                src="<?php echo get_the_post_thumbnail_url(); ?>"
                                alt="Card image cap"
                            />

                            <div class="card-body">
                                <a class="card-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                <h5><?php echo get_the_date(); ?></h5>
                                <p class="card-text"><?php echo get_the_excerpt(); ?></p>
                            </div>
                        </div>
    <?php
        endwhile;
        wp_reset_postdata();
    endif;
}

add_shortcode('get_latest_news_blogposts', 'get_latest_news_blogposts'); // see single.php for the cards

// Get the breadcrumb function
function get_breadcrumb() {
    // Output a link to the homepage
    echo '<a href="' . home_url() . '" rel="nofollow">Home</a>';

    // Check the current page if a category archive page
    if (is_category()) {
        echo '&nbsp;&nbsp;|&nbsp;&nbsp;';
        // Display the category name(s), separated by a bullet (.)
        echo the_category('&bull;');
    } 
    // check if the current page is a single page
    elseif (is_page()) {
        echo '&nbsp;&nbsp;|&nbsp;&nbsp;';
        // Display the title of the page
        echo the_title();
    }
    // check if the current page is a single post
    elseif (is_single()) {
        echo '&nbsp;&nbsp;| <a href="'. site_url() .'/news" rel="nofollow">News</a>&nbsp;&nbsp;|&nbsp;&nbsp;';
        // Display the title of the post
        echo the_title();
    }
}

?>