<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<section id="services">
    <div class="container">
        <div class="row services-section">
            <?php if (have_rows('services_repeater')) : ?>
            <?php while (have_rows('services_repeater')) : the_row(); ?>
            <div class="col-md-4 services-section-description">
                <div class="services-section-desc">
                    <?php $alt_text = get_sub_field('services_repeater_image'); 
                    if (!empty($alt_text)) : ?>
                    <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                        title="<?php echo esc_attr($alt_text['title']); ?>"
                        alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                    <?php endif; ?>
                    <div class="services-section-content">
                        <div class="services-section-title">
                            <img src="<?php the_sub_field("services_repeater_icon");?>" alt="">
                            <h2><?php the_sub_field("services_repeater_title");?></h2>
                        </div>
                        <?php the_sub_field("services_repeater_content");?>
                    </div> 
                </div>
            </div>
            <?php endwhile;?>
            <?php endif;?>
        </div>
        <div class="row">
            <div class="col-md-12 services-section-button">
                <?php $link = get_field('services_button');
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                <div class="header-buttons">
                    <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                        <?php echo esc_html($link_title); ?> <i class="fa">&#xf105;</i><i class="fa">&#xf105;</i>
                    </a>  
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section id="fleet">
    <div class="container">
        <div class="row fleet-section">
            <div class="col-md-10 mx-auto fleet-section-title">
                <h2><?php the_field("fleet_title");?></h2>
                <?php the_field("fleet_content");?>
            </div>
        </div>
        <div class="row fleet-repeater">
            <?php if (have_rows('fleet_repeater')) : ?>
            <?php while (have_rows('fleet_repeater')) : the_row(); ?>
            <div class="col-md-12 fleet-repeater-description">
                <div class="row fleet-repeater-desc">
                    <div class="col-md-7 fleet-repeater-left">
                        <?php $alt_text = get_sub_field('fleet_repeater_image'); 
                    if (!empty($alt_text)) : ?>
                        <img src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                    </div>
                    <div class="col-md-5 fleet-repeater-right">
                        <div class="fleet-repeater-right-description">
                            <div class="fleet-repeater-icon">
                                <img src="<?php the_sub_field("fleet_repeater_icon");?>" alt="">
                            </div>
                            <div class="fleet-repeater-right-content">
                                <?php the_sub_field("fleet_repeater_content");?>
                            </div>
                        </div>
                        <div class="fleet-repeater-button">
                            <?php $link = get_sub_field('fleet_repeater_book_button');
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                            <div class="header-button">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php $link = get_sub_field('fleet_repeater_see_more_button');
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                            <div class="header-buttons">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?><i class="fa">&#xf105;</i><i class="fa">&#xf105;</i>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile;?>
            <?php endif;?>
        </div>
    </div>
</section>


<section id="members">
    <div class="container-fluid member-section">
        <div class="row members-section">
            <div class="col-md-2 members-section-image">
                <?php $alt_text = get_field('member_image'); 
                    if (!empty($alt_text)) : ?>
                <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>
            </div>
            <div class="col-xl-8 col-md-7 members-section-content">
                <h2><?php the_field("member_title");?></h2>
                <?php the_field("member_content");?>
            </div>
            <div class="col-xl-2 col-md-3 members-section-button">
                <?php $link = get_field('member_button');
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
            </div>
        </div>
    </div>
</section>

<section id="about">
    <div class="about-header-banner" style="background-image: url('<?php the_field("about_banner");?>');">
        <div class="container">
            <div class="row about-section">
                <div class="col-md-6 about-section-left">
                    <div class="about-section-left-description">
                        <?php $alt_text = get_field('about_left_image'); 
                        if (!empty($alt_text)) : ?>
                        <img src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>

                        <div class="about-section-left-content about-section-content">
                            <h2><?php the_field("about_left_title");?></h2>
                            <?php the_field("about_left_content");?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 about-section-right">
                    <div class="about-section-right-description">
                        <div class="about-section-right-content about-section-content">
                            <h2><?php the_field("about_right_title");?></h2>
                            <?php the_field("about_right_content");?>
                        </div>

                        <?php $alt_text = get_field('about_right_image'); 
                        if (!empty($alt_text)) : ?>
                        <img src="<?php echo esc_url($alt_text['url']); ?>"
                            title="<?php echo esc_attr($alt_text['title']); ?>"
                            alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php endwhile;
endif; ?>
<?php get_footer() ?>