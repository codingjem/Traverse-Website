<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/ico"
    href="<?php bloginfo("template_directory") ?>/assets/images/favicon.ico" />
    <style>
        .back-help-image {
            background-image: url('<?php bloginfo("template_directory"); ?>/assets/images/shapetwo2.png');
            background-size: contain;
            position: relative;
            background-repeat: no-repeat;
            height: 100%;
            width: 100%;
            background-position: center;

        }

        .hero-image-container {
            width: 100%;
            height: 100%;
            mask: url('<?php bloginfo("template_directory"); ?>/assets/images/mask1.svg');
            mask-size: contain;
            mask-position: center;
            mask-repeat: no-repeat;
            -webkit-mask: url('<?php bloginfo("template_directory"); ?>/assets/images/mask1.svg');
            -webkit-mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            -webkit-mask-position: center;
        }

        .help-image-container {
            width: 100%;
            height: 100%;
            mask: url('<?php bloginfo("template_directory"); ?>/assets/images/shape2-mask.svg');
            mask-size: contain;
            mask-position: center;
            mask-repeat: no-repeat;
            -webkit-mask: url('<?php bloginfo("template_directory"); ?>/assets/images/shape2-mask.svg');
            -webkit-mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            -webkit-mask-position: center;
        }

        #back-hero-image {
            background-image: url('<?php bloginfo("template_directory"); ?>/assets/images/Pattern99.png');
            background-size: contain;
            position: relative;
            background-repeat: no-repeat;
            height: 100%;
            width: 100%;
            background-position: center;
        }
    </style>

    <title>Traverse</title>
<?php wp_head(); ?>
</head>

<body data-spy="scroll" data-target=".navbar" data.offset="60" style="background-color: white;">
    <nav class="navbar navbar-expand-xl navbar-light fixed-top">
        <a class="navbar-brand" href="<?php echo site_url(); ?>">
            <img
            src="<?php bloginfo("template_directory")?>/assets/images/logo.svg"
            class="logo" alt="traverse">
        </a>
        <button class="navbar-toggler collapsed" type="button" data-toggle="collapse" data-target="#navbar-list-2"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            <span class="my-1 mx-2 close">X</span>
        </button>
        <!-- <div id="navbar-list-2" class="collapse navbar-collapse">
            <ul class="navbar navbar-nav">
                <li>
                    <a href="about-us.html">About Us</a>
                </li>
                <li>
                    <a href="news.html">News</a>
                </li>
                <li>
                    <a href="contact.html">Contact</a>
                </li>
                <li>
                    <a href="privacy-policy.html">Privacy Policy</a>
                </li>
                <li id="menu-item-266">
                    <a href="#faq">FAQ</a>
                </li>
            </ul>
        </div> -->
<?php
            // On WP, you need to set display to Main Menu
            wp_nav_menu(array(
                'theme_location' => 'main_menu',
                'container' => 'div', 
                'container_id' => 'navbar-list-2',
                'container_class' => 'collapse navbar-collapse',
                'menu_class' => 'navbar-nav',
            ))

?>
    </nav>