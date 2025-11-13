<?php $option = get_field('our_partners_option_button'); ?>
<?php if ($option == "Show") { ?>
<section id="our-partners">
    <div class="container">
        <div class="row our-partners-section">
            <div class="col-md-2 our-partners-section-left">
                <h2><?php the_field("our_partners_title");?></h2>
            </div>
            <div class="col-md-10 our-partners-section-right">
                <div class="our-partners-slider">
                    <?php if (have_rows('our_partners_repeater')) : ?>
                    <?php while (have_rows('our_partners_repeater')) : the_row(); ?>
                    <div class="our-partners-slider-description">
                        <div class="our-partners-slider-image">
                            <?php $alt_text = get_sub_field('our_partners_repeater_image'); 
                            if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile;?>
                    <?php endif;?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php } ?>

<?php if ($option == "Hide") {} ?>


<?php $option = get_field('testimonial_option_button'); ?>
<?php if ($option == "Show") { ?>
<section id="testimonial">
    <div class="container">
        <div class="row testimonial-slider">
            <?php if (have_rows('testimonial_repeater')) : ?>
            <?php while (have_rows('testimonial_repeater')) : the_row(); ?>
            <div class="col-md-12 testimonial-slider-description">
                <div class="testimonial-slider-content">
                    <?php the_sub_field("testimonial_repeater_content");?>
                    <div class="testimonial-slider-title">
                        <?php the_sub_field("testimonial_repeater_title");?>
                    </div>
                </div>
            </div>
            <?php endwhile;?>
            <?php endif;?>
        </div>
    </div>
</section>
<?php } ?>

<?php if ($option == "Hide") {} ?>


<?php $option = get_field('reviews_option_button'); ?>
<?php if ($option == "Show") { ?>
<section id="reviews">
    <div class="container-fluid">
        <div class="row reviews-section">
            <div class="col-4 reviews-section-left reviews-section-description">
                <h2><?php the_field("reviews_title");?></h2>
            </div>
            <div class="col-4 reviews-section-center reviews-section-description">
                <div class="reviews-section-center-description">
                    <img src="<?php the_field("reviews_google_image");?>" alt="">
                </div>
            </div>
            <div class="col-4 reviews-section-right reviews-section-description">
                <div class="reviews-section-right-description">
                    <img src="<?php the_field("reviews_yelp_image");?>" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<?php } ?>

<?php if ($option == "Hide") {} ?>