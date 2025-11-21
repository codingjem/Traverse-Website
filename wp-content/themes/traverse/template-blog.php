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
                $args = array(
                    'posts_per_page' => 2,
                    'offset' => 0, // Specifies the number of posts to skip before starting to fetch the posts.
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'post_type' => 'post',
                    'post_status' => 'publish',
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
                <div class="pagination"></div>
            </div>
        </section>
<?php
get_footer();
?>