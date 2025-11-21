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
<!---------------------------------Help section start---------------------------------------------->
    <?php 
    $services_section = get_field('services_section');

    if ($services_section) :
        $services_primary_title = $services_section['primary_title'];
        $services_secondary_title = $services_section['secondary_title'];
        $services_image = $services_section['title_image'];
        $destinations_title = $services_section['destinations_title'];
        $destinations_details = $services_section['destinations_details'];
        $destinations_image = $services_section['destinations_image'];

        $services = [
            [
                'icon' => $services_section['first_service_icon'],
                'text' => $services_section['first_service_text'],
            ],
            [
                'icon' => $services_section['second_service_icon'],
                'text' => $services_section['second_service_text'],
            ],
            [
                'icon' => $services_section['third_service_icon'],
                'text' => $services_section['third_service_text'],
            ],
            [
                'icon' => $services_section['fourth_service_icon'],
                'text' => $services_section['fourth_service_text'],
            ],
        ];

        
        
    ?>
        <section id="help">
            <div class="heading">
                <img src="<?php echo $services_image ?>" />
                <h2><?php echo $services_primary_title ?></h2>
            </div>
            <div class="headingShadow">
                <h1><?php echo $services_primary_title; ?></h1>
            </div>

            <!-- Bubbles Row Start -->
            <div id="help-row-container">
                <h4><?php echo $services_primary_title; ?></h4>
                <div class="row">
                <?php
                foreach ($services as $service) :
                ?>
                    <div class="col-md-3 col-sm-6">
                        <div class="help-bubble-container">
                            <div class="help-dashed-container">
                                <div>
                                    <img
                                        src="<?php echo $service['icon']; ?>"
                                        alt="icon"
                                        class="help-images"
                                    />
                                </div>
                            </div>
                        </div>
                        <p><?php echo $service['text']; ?></p>
                    </div>
                <?php
                endforeach;
                ?>
                </div>
            </div>

            <div id="help-row-two-container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="back-help-image" >
                            <div class="help-image-container" >
                                <img src="<?php echo $destinations_image ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div>
                            <div class="heading">
                                <img src="<?php echo $services_image; ?>" />
                                <h2><?php echo $destinations_title; ?></h2>
                            </div>
                            <p><?php echo $destinations_details; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php   
    endif;
    ?>
        <!--Help section End************************************************************** -->
        <!---------------------------------Steps section start---------------------------------------------->
    <?php
    $steps_section = get_field('steps_section');
    if ($steps_section) :
        $steps_primary_title = $steps_section['primary_title'];
        $steps_description = $steps_section['description'];

        $steps = [
            [
                'icon' => $steps_section['first_step_icon'],
                'text' => $steps_section['first_step'],            
            ],
            [
                'icon' => $steps_section['second_step_icon'],
                'text' => $steps_section['second_step'],            
            ],
            [
                'icon' => $steps_section['third_step_icon'],
                'text' => $steps_section['third_step'],            
            ],
            [
                'icon' => $steps_section['fourth_step_icon'],
                'text' => $steps_section['fourth_step'],            
            ],

        ];


    ?>
        <section id="steps">
            <div class="heading">
                <img src="<?php echo $services_image; ?>" />
                <h2><?php echo $steps_primary_title; ?></h2>
            </div>
            <div class="headingShadow">
                <h1><?php echo $steps_primary_title; ?></h1>
            </div>
            <div id="steps-text-container">
                <p><?php echo $steps_description; ?></p>
            </div>
            <div id="steps-big-container">
                <div id="steps-circles-container">
                <?php
                foreach ($steps as $key => $step) :

                ?>
                    <div class="steps-one-circle-container">
                        <div class="steps-numbers-light">
                            <span class="step-number-text"><?php echo $key + 1; ?></span>
                        </div>
                        <img
                            src="<?php bloginfo('template_directory')?>/assets/images/<?php echo ($key == 3) ? 'no-arrow-circle' : 'circleArrow' ?>.svg"
                            style="width: <?php echo ($key == 3) ? '80' : '100' ?>%"
                        />
                        <div class="steps-white-circle">
                            <img
                                src="<?php echo $step['icon']; ?>"
                                class="steps-icons"
                            />
                            <div class="step-light-text">
                                <h5>Step <?php echo $key + 1; ?>.</h5>
                                <p><?php echo $step['text']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php
                    endforeach
                ?>
                </div>
            </div>
            <div class="steps-btn-container">
                <a href="#" class="btn" role="button">Lorem Ipsum</a>
            </div>
        </section>
        <?php
        endif;
        ?>
        <!---------------------------------Steps section End---------------------------------------------->
        <!---------------------------------FAQ Start---------------------------------------------->
        <?php
        $faq_args = array(
            'post_type' => 'faq',
            'posts_per_page' => 4,
        );

        $custom_faq_query = new WP_Query($faq_args);
        ?>
        <section id="faq">
            <div class="heading">
                <img src="<?php echo $services_image; ?>" />
                <h2>FAQ</h2>
            </div>
            <div class="headingShadow">
                <h1>FAQ</h1>
            </div>
            <div class="halfCircle"></div>
            <div class="quarterCircle"></div>

            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12">
                    <div class="container">
                        <!-- Accordion Starts-->
                        <?php
                        if ($custom_faq_query->have_posts()) :
                            while ($custom_faq_query->have_posts()) :
                                $custom_faq_query->the_post();
                                
                                $faq_section = get_field('faq_section');
                                $faq_question = $faq_section['question'];
                                $faq_answer = $faq_section['answer'];
                        ?>
                        <div class="acc">
                            <div class="questionContainer">
                                <h5><?php echo $faq_question; ?></h5>
                                <i class="fas fa-chevron-down fa-lg chevron"></i>
                            </div>
                            <div class="content">
                                <div class="content-inner">
                                    <p><?php echo $faq_answer; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <!---------------------------------FAQ End---------------------------------------------->
        <!---------------------------------Blog Start---------------------------------------------->
        <?php
        $latest_news = get_field('latest_news_section');
        $latest_news_title = $latest_news['title'];
        ?>
        <section id="blog">
            <div class="container-fluid">
                <div class="heading">
                    <img src="<?php echo $services_image; ?>" />
                    <h2><?php echo $latest_news_title; ?></h2>
                </div>
                <div class="headingShadow blogHeadingShadow">
                    <h1><?php echo $latest_news_title; ?></h1>
                </div>
                <div class="breadcrumb">
                    <h5>
                        <a href="http://localhost:8888/Travel_Agency">Home</a> |
                        News
                    </h5>
                </div>
                <div class="row">
                    <!-- <div
                        class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-xs-12"
                    >
                        <div class="postCard">
                            <div class="postImage">
                                <img src="assets/images/best_adventure.jpg" />
                            </div>
                            <div class="postTitle">
                                <h5>Best Adventure</h5>
                                <h6>February 20, 2024</h6>
                            </div>
                            <div class="postExcerpt">
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur ali
                                    adipiscing eqlit, sed do eiusmod tezelmpor
                                    incididunt ut labore et dolorezeli magna zel
                                    aliqua. Ut enim ad minim veniam Lorem ipsum
                                    dolor sit amet, consectetur ali adipiscing
                                    eqlit, sed do eiusmod tezelmpor incididunt
                                    ut labore et dolorezeli magna zel aliqua. Ut
                                    enim ad minim veniam...
                                </p>
                                <a href="#" class="excerptButton" role="button"
                                    >Read the article
                                    <i class="fas fa-caret-right fa-2x"></i
                                ></a>
                            </div>
                        </div>
                    </div> -->
                    <?php echo do_shortcode('[get_latest_news_homepage]'); ?> 

                </div>
                <div class="pagination"></div>
            </div>
        </section>
        <!---------------------------------Blog Section End---------------------------------------------->
        <!--Map section ************************************************************** -->
        <!-- 
         -->
        <section id="map">
            <div class="heading">
                <img
                    src="<?php bloginfo('template_directory'); ?>/assets/images/rectangles.svg"
                />
                <?php if(get_field('contact_section_title')) :?>
                <h2><?php echo get_field('contact_section_title'); ?></h2>
                <?php endif; ?>
            </div>
            <div class="headingShadow">
                <?php if(get_field('contact_section_title')) :?>
                <h1><?php echo get_field('contact_section_title'); ?></h1>
                <?php endif; ?>
            </div>
            <div class="row">
                <div class="contactFormMobileContainer col-sm-12 col-xs-12">
                    <?php if(get_field('contact_us_title')) :?>
                    <h3><?php echo get_field('contact_us_title'); ?></h3>
                    <?php endif; ?>
                    <?php  echo do_shortcode('[contact-form-7 id="0410ed4" title="Contact form 1"]'); ?>
                </div>
                <div class="iframeContainer col-xl-12 col-lg-12 col-md-12">
                    <div class="contactForm">
                        <?php if(get_field('contact_us_title')) :?>
                        <h3><?php echo get_field('contact_us_title'); ?></h3>
                        <?php endif; ?>
                        <!-- <form
                            action=""
                            method="post"
                            class="form"
                            aria-label="Contact form"
                        >
                            <label for="first-name-and-last-name">First and last name</label>
                            <input
                                placeholder="Lorem Ipsum Delor"
                                size="40"
                                type="text"
                                value=""
                                name="first-name-and-last-name"
                            />
                            <label for="your-email">Email</label>
                            <input
                                placeholder="lorem.ipsum@doler.com"
                                size="40"
                                type="email"
                                value=""
                                name="your-email"
                                aria-required="true"
                            />
                            <label for="your-subject">Subject</label>
                            <input
                                placeholder="Lorem Ipsum Delor"
                                size="40"
                                type="text"
                                value=""
                                name="your-subject"
                            />
                            <label for="your-message">Message</label>
                            <textarea
                                placeholder="Write your inquiry here ..."
                                cols="40"
                                rows="4"
                                value=""
                                name="your-message">
                            </textarea>
                            <div>
                                <input
                                    class="submit"
                                    type="submit"
                                    value="Send"
                                />
                            </div>
                        </form> -->
                        <?php  echo do_shortcode('[contact-form-7 id="0410ed4" title="Contact form 1"]'); ?>

                    </div>
                    <?php if(get_field('map_link')): ?>
                    <iframe
                        src="<?php echo get_field('map_link'); ?>"
                        frameborder="0"
                        style="border: 0"
                        allowfullscreen=""
                        aria-hidden="false"
                        tabindex="10"
                        width="100%"
                        height="550"
                    >
                    </iframe>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <!--Map section End************************************************************** -->
<?php
get_footer();
?>