<?php /* Template Name: Fleet */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="fleet-section-1">
    <div class="container">
        <?php if (have_rows('fleet_repeater')) : ?>
        <?php while (have_rows('fleet_repeater')) : the_row(); ?>
        <div class="row fleet-section-1-repeater">
            <div class="col-md-7 fleet-section-1-left">
                  <?php $alt_text = get_sub_field('fleet_repeater_image'); 
                    if (!empty($alt_text)) : ?>
                <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                    title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>
            </div>
            <div class="col-md-5 fleet-section-1-right">
                <div class="fleet-section-1-right-description">
                    <h2><?php the_sub_field("fleet_repeater_title");?></h2>
                    <?php the_sub_field("fleet_repeater_content");?>
                       <?php $link = get_sub_field('fleet_repeater_button');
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
        <?php endwhile; ?>
        <?php endif; ?> 
    </div>
</div>

<div class="fleet-section-2">
  <div class="container">
   <div class="row fleet-section-2-description">
    <div class="col-md-6 fleet-section-2-left">
      <div class="fleet-section-2-left-description">
        <h2><?php the_field("section_2_left_title");?></h2>
        <?php the_field("section_2_left_content");?>
                       <?php $link = get_field('section_2_left_button');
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
    
    <div class="col-md-6 fleet-section-2-right">
      <div class="fleet-section-2-left-description">
        <h2><?php the_field("section_2_right_title");?></h2>
        <?php the_field("section_2_right_content");?>
                       <?php $link = get_field('section_2_right_button');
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
  </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>