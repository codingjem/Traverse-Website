<!-- 
Process
1. Create files 
2. Set WP_DEBUG to true in wp-config.php file  
3. make screenshot.png and put it on the root directory of the theme, this will be the image displayed on the theme choices

4. Register and Enqueue stylesheets and scripts, put wp_head(); on header
5. Set Home Page, set permalink to post name, Go to reading settings then tick static page then Home.

Custom Menus
1. Add these on functions.php

        // Add Theme Support
        add_theme_support("menus");

        // Register Nav Menus
        register_nav_menus(array(
            'main_menu' => __('Traverse Menu', 'Menus for Traverse Website'),
        ));

2. Add this on the header.php

        // On WP, you need to set display to Main Menu
        wp_nav_menu(array(
            'theme_location' => 'main_menu',
            'menu_class' => 'navbar-nav',
            'container' => 'div',
            'container_class' => 'collapse navbar-collapse',
            'container_id' => 'navbar-list-2',
        ))

Register script
1. Register and enqueue scriptjs on functions.php
2. include wp_footer(); before the </body> tag on footer.php, * wp_footer includes all the scripts that are set to true -> footer default scripts.

Create Widgets for footer
1.  Add these on functions.php

    add_theme_support("widgets");

    register_nav_menus(array(
        'main_menu' => __('Traverse Menu', 'Menus for Traverse Website'),
        'left_footer_menu' => __('Left Footer Menu', "Left Footer Menu"),
    ));
    * Usually you have links on footers hence you need to create footer menus here, then set the display setting on WP to "Left Footer Menu"
2. Add Menu Links on WP Editor, then add the menu links on widgets as navigation menus
3. Make dynamic menu links on footer.php

Forms
1. Download contact form 7 plugin, then activate
2. Contact should be available on your menu bar now
3. Sample form

<label for="first-name-and-last-name">First and last name</label>
    [text* first-name-and-last-name autocomplete:name placeholder"Lorem Ipsum Delor"]

 <label for="email">Email</label>
    [email* email autocomplete:email placeholder"lorem.ipsum@doler.com"]

<label for="your-subject">Subject</label>
    [text* your-subject placeholder"Lorem Ipsum Delor"]

<label for="message">Message</label>
    [textarea message x4 placeholder"Write your inquiry here ..."]

[submit "Send"]

Child Theme
1. Create another file separate from the parent eg. Traverse Child, then inside create style.css file. Content should be:

/**
* Theme Name: Traverse Child
* Template: Traverse

*/

2. Create a function.php and enqueue the stylesheet

function traverse_enqueue_styles () {
    wp_enqueue_style('traverse_style', get_stylesheet_uri());
}

add_action('wp_enqueue_scripts', 'traverse_enqueue_styles');

*there is one important exception you need to know about functions that behaves differently when you add a functions.php file in your child theme. It doesn't completely replace the theme's functions.php. Instead, both the parent and the child functions.php files are loaded together.This design is intentional because you typically want to keep the features from the parent theme while adding your own extra functionality on top of it.

3. Create comments.php - See the file on the child template.
4. Include this on the parent template file where you need it -> comments_template();
5. You need to accept messages if they are not logged in. You can set this on the comments section in the editor. 

How can we integrate disqus or facebook commenting on wordpress?
-->