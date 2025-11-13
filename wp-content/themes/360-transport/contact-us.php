<?php /* Template Name: Contact Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="contact-us-section">
    <div class="container-fluid">
        <div class="row contact-section-1">
            <div class="col-md-7 contact-left-map">
                <?php the_content();?>
            </div>
            <div class="col-md-5 contact-right-description">
                <div class="contact-right-descriptions">
                    <h2><?php the_field("contact_title");?></h2>
                    <?php the_field("contact_content");?>
                      
                    <div class="contact-address-detail">
                        <?php if (have_rows('contact_address_repeater')) : ?>
                        <?php while (have_rows('contact_address_repeater')) : the_row(); ?> 
                        <div class="contact-address">
                            <div class="contact-address-icon">
                                <img src="<?php the_sub_field("contact_address_repeater_icon");?>" alt="" />  
                            </div>
                            <div class="contact-address-content">
                                <?php the_sub_field("contact_address_repeater_content");?>
                            </div>
                        </div>
                        <?php endwhile;?>
                        <?php endif;?>
                    </div>
                      
                    <div class="contact-social-title">
                        <h2><?php the_field("contact_social_media_title");?></h2>
                              
                        <div class="socia-site-icons row mx-0">
                            <?php $Case = get_field('social_media_repeater', "options");
                            if (is_array($Case)) {
                                foreach ($Case as $Case_list) {
                            ?>
                            <div class="social-icon-app">
                                <a target="_blank" href="<?php echo $Case_list['social_media_repeater_url']; ?>">
                                    <img src="<?php echo $Case_list['social_media_repeater_icon']; ?>" alt="">
                                </a>
                            </div>
                            <?php
                                }
                                }
                            ?>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>