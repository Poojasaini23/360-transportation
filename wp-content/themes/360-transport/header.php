<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
                                        echo ' :';
                                    } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_png', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#E2D664">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
    new WOW().init({
        mobile: false
    });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.39" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

   <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

    <style>
    <?php echo get_field('css_text_area', 'option');
    ?>
    </style>

    <?php wp_head(); ?>
    
    
    <script type="text/javascript" src="https://book.mylimobiz.com/v4/widgets/widget-loader.js"></script>

</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>

    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand" href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
            </a>
            <input type="checkbox" id="toggle" style="display:none;">
            <label class="toggle-btn toggle-btn__cross" for="toggle">
                <div class="cross-btn-image">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>
            </label>
            <div class="navbar-collapse collapse" id="navbarMobile">
                <div class="navbar_content click-section">
                    <div class="mobile-menu">
                        <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
                    </div>

                    <?php
                                $defaults = array(
                                    'menu' => 'header menu',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                                ?>
                </div>
            </div>

            <?php $link = get_field('header_button', "option");
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
            <div class="header-button">
                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                    <?php echo esc_html($link_title); ?>
                </a>
            </div>
            <?php endif; ?>

        </nav>
    </header>



    <?php if (is_home() || is_front_page()) { ?>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php $option = get_field('option_button'); ?>
    <?php if ($option == "Image") { ?>
    <?php $banner = get_field('header_banner');
            if ($banner == "" || $banner == null || $banner == false) {
                $banner = get_field('default_banner', "option");
            } ?>

    <div class="header-banner">
        <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-7 col-md-6 header-left-section">
                        <h1><?php the_field("header_title");?></h1>
                        <div class="header-second-title"><?php the_field("header_second_title");?></div>
                    </div>
                    <div class="col-md-5 header-right-section">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bg"></div>
    </div>
    <?php } ?>

    <?php if ($option == "Video") { ?>
    <div class="header-banners-video" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("header_video"); ?>">
            <source src="<?php the_field("header_video"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-content">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-lg-7 col-md-6 header-left-section">
                        <h1><?php the_field("header_title");?></h1>
                        <div class="header-second-title"><?php the_field("header_second_title");?></div>
                    </div>
                    <div class="col-md-5 header-right-section">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bg"></div>
    </div>
    <?php } ?>

    <?php endwhile;
endif; ?>

    <?php } else { ?>

    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

    <?php $option = get_field('option_button'); ?>
    <?php if ($option == "Image") { ?>
    <?php $banner = get_field('header_banner');
            if ($banner == "" || $banner == null || $banner == false) {
                $banner = get_field('default_banner', "option");
            } ?>

    <div class="header-banner inner-header-banner">
        <img class="img3" src="<?php echo $banner; ?>" alt="" style="width: 100%;">
        <div class="header-banner-content1">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-md-12 header-left-section">
                        <h1><?php the_field("header_title");?></h1>
                        <div class="header-second-title"><?php the_field("header_second_title");?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bg"></div>
    </div>
    <?php } ?>

    <?php if ($option == "Video") { ?>
    <div class="header-banners-video inner-header-banner" style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo" poster="<?php the_field("header_video"); ?>">
            <source src="<?php the_field("header_video"); ?>" type="video/mp4">
        </video>
        <div class="header-banner-content1">
            <div class="container">
                <div class="row index-section-1">
                    <div class="col-md-12 header-left-section">
                        <h1><?php the_field("header_title");?></h1>
                        <div class="header-second-title"><?php the_field("header_second_title");?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-bg"></div>
    </div>
    <?php } ?>

    <?php endwhile;
endif; ?>

    <?php  }
?>