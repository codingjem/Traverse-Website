<?php
get_header();
?>
        <section id="article">
            <div class="breadcrumb">
                <h5><?php get_breadcrumb(); ?></h5>
            </div>
            <!-- 
            1. Here since we used the block editor in entering the contents, we use builtin functions and we don't need to use WP_Query() for this one. We still need to use get_the_field() for the ACF Fields. 
            2. Always use echo when the function starts with get_ but if starts with 'the' no need to use echo. Better to use get_field() than the_field();  -->
            <?php
            if (have_posts()) :
                while (have_posts()) :
                    the_post();
            ?>
            <div class="big-container">
                <div class="left-container" style="padding-left: 0">
                    <!-- LEFT CONTAINER'S ELEMENTS START -->
                    <div id="article-image-container">
                        <img
                            src="<?php echo get_the_post_thumbnail(); ?>"
                            alt="Post Picture"
                        />
                    </div>
                    <div class="date-social-container">
                        <div class="date-container">
                            <h5><?php echo get_the_date(); ?></h5>
                        </div>

                        <div class="social-container">
                            <h5>Share on</h5>
                            <?php if (get_field('linkedin')) : ?>
                            <a
                                href="<?php echo get_field('linkedin'); ?>"
                                class="btn-floating btn-sm btn-tw"
                                type="button"
                                role="button"
                            >
                                <i class="fab fa-linkedin"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (get_field('facebook')) : ?>
                            <a
                                href="<?php echo get_field('facebook'); ?>"
                                class="btn-floating btn-sm btn-tw"
                                type="button"
                                role="button"
                            >
                                <i class="fab fa-facebook"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (get_field('twitter')) : ?>
                            <a
                                href="<?php echo get_field('twitter'); ?>"
                                class="btn-floating btn-sm btn-tw"
                                type="button"
                                role="button"
                            >
                                <i class="fab fa-twitter"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div id="article-paragraph-container">
                        <h2><?php the_title(); ?></h2>
                        <!-- For the paragraphs you don't need to enclose them with p tags just use the_content(); -->
                         <?php the_content(); ?>
                    </div>
                    <div class="author-container">
                        <div class="avatar-container">
                            <?php if (get_field('author_image')) : ?>
                            <img
                                src="<?php echo get_field('author_image'); ?>"
                                class="avatar-image"
                            />
                            <?php endif; ?>
                        </div>
                        <div class="author-infos">
                            <?php if (get_field('author_name')) : ?>
                            <h5><?php echo get_field('author_name'); ?></h5>
                            <?php endif; ?>

                            <?php if (get_field('author_position')) : ?>
                            <p><?php echo get_field('author_position'); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="heading" style="width:100%;justify-content:flex-start;">
                        <img src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
                        <h2>Comments</h2>
                    </div>
                    <?php comments_template(); ?>
                    <!-- LEFT CONTAINER'S ELEMENTS END -->
                </div>

                <div class="right-container" style="padding-right: 0">
                    <div class="heading">
                        <img src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg" />
                        <h2>Latest News</h2>
                    </div>
                    <div id="cards-news-container">
                        <!-- Shortcode can be find on function.php -->
                        <?php echo do_shortcode('[get_latest_news_blogposts]'); ?> 
                    </div>
                    <div class="steps-btn-container">
                        <a href="#" class="btn" role="button">View more ...</a>
                    </div>
                </div>
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;    
            ?>
        </section>
        <!--Acticle section End************************************************************** -->
<?php
get_footer();
?>