<?php /* Template Name: Member */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="member-section-page">
    <div class="container-fluid">
        <div class="row member-section-1">
            <div class="col-md-6 member-section-1-left">
                <?php $alt_text = get_field('member_section_left_image'); 
                    if (!empty($alt_text)) : ?>
                <img class="services-section-image" src="<?php echo esc_url($alt_text['url']); ?>"
                    title="<?php echo esc_attr($alt_text['title']); ?>"
                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                <?php endif; ?>
            </div>
            <div class="col-md-6 member-section-1-right">
                <div class="member-section-1-right-description">
                    <div class="tj-section-3-tab">
                        <?php if (have_rows('member_section_repeater')) : $i = 1; ?>
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <?php while (have_rows('member_section_repeater')) : the_row();
                                $header = get_sub_field('menu_title');?>
    
                            <li class="nav-item">
                                <a class="nav-link <?php if ($i == 1) echo 'active'; ?>"
                                    id="<?php echo sanitize_title($header); ?>-tab" data-toggle="tab" 
                                    href="#<?php echo sanitize_title($header); ?>" role="tab"
                                    aria-controls="<?php echo sanitize_title($header); ?>"
                                    aria-selected="true"><?php echo $header; ?></a>
                            </li>
     
                            <?php $i++; endwhile; ?>
                        </ul>
                    </div>
                    <div class="tab-content" id="myTabContent">
                        <?php
                        $i = 1;
    
                        while (have_rows('member_section_repeater')) : the_row();
                        $header = get_sub_field('menu_title');
                        ?>
    
                        <div class="tab-pane <?php if ($i == 1) echo ' active'; ?>"
                            id="<?php echo sanitize_title($header); ?>" role="tabpanel"
                            aria-labelledby="<?php echo sanitize_title($header); ?>-tab">
    
                            <?php the_sub_field("menu_description");?>
                            <?php the_content();?>
    
                        </div>
    
                        <?php $i++; endwhile; ?>
    
                    </div>
                    <?php
                        else :
    
                                            // no rows found
                        endif; 
                        ?>
                </div>
            </div>
        </div>
    </div>
</div>
 
 <script type="text/javascript" src="https://book.mylimobiz.com/v4/widgets/widget-loader.js"></script>
 <script type="text/javascript" src="https://book.mylimobiz.com/v4/widgets/widget-loader.js"></script>
 
<?php endwhile;
endif; ?>
<?php get_footer() ?>