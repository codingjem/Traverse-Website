<?php
get_header();

$hero_args = array(
    'post_type' => 'hero_section',
    'posts_per_page' => 3
);

$custom_hero_query = new WP_Query($hero_args);
?>
<!-------------------------------------------------------- Hero Section Start -------------------------------------------------->
        <section id="hero">
            <div class="quarterCircle"></div>

            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    if ($custom_hero_query->have_posts()) :
                        $count = 0;
                        while ($custom_hero_query->have_posts()) :
                            $custom_hero_query->the_post();

                            $hero_section = get_field('hero_section');
                            $image = $hero_section['image'];
                            $primary_title = $hero_section['primary_title'];
                            $secondary_title = $hero_section['secondary_title'];
                            $description = $hero_section['description'];
                            $button_label = $hero_section['button_label'];
                    ?>
                    <div class="carousel-item">
                        <div class="row">

                            <div class="col-lg-5 col-md-4">
                                <div class="hero-text-container">
                                    <div class="hero-big-text-container">
                                        <div class="hero-title-container">
                                            <h2><?php echo $secondary_title ?></h2>
                                            <h1><?php echo $primary_title ?></h1>
                                        </div>
                                        <h4><?php echo $description ?></h4>
                                        <div>
                                            <a href="#" class="btn faqButton" role="button"><?php echo $button_label ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-7 col-md-8">
                                <div id="back-hero-image" >
                                    <div class="hero-image-container" >
                                        <img
                                            src="<?php echo $image ?>"
                                            alt="First slide"
                                        />
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <?php
                            $count++;
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>
        </section>
<!--------------------------------------------------------- Hero Section End ------------------------------------------------->
        <section id="article">
            <!-- The contect of WP Editor (Each page will have its own content) -->
             <?php the_content(); ?>
        </section>
<?php
get_footer();
?>