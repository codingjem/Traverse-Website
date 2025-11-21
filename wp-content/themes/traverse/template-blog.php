<?php
// The comment below is required since this will be shown on the editor as another choice aside from the default on template options on your page
// Template Name: News
// Go to the News Page on editor then change the template from default to news so it will be linked to news page
get_header();
?>
        <div class="space"></div>
        <section id="blog">
            <div class="container-fluid">
                <div class="heading">
                    <img src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
                    <h2>Our News</h2>
                </div>
                <div class="headingShadow blogHeadingShadow">
                    <h1>Our News</h1>
                </div>
                <div class="breadcrumb">
                    <h5><?php get_breadcrumb(); ?></h5>
                </div>
                <div class="row">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $args = array(
                    'posts_per_page' => 2,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'post_type' => 'post',
                    'post_status' => 'publish',
                    'paged' => $paged,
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
                                <a href="<?php the_permalink(); ?>" class="excerptButton" role="button">Read the article
                                    <i class="fas fa-caret-right fa-2x"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;        
                ?>
                </div>
                <div class="pagination">
                    <?php do_action('custom_hook_tr_blog_pagination', $custom_query); ?>
                </div>
            </div>
        </section>
<?php
get_footer();
?>