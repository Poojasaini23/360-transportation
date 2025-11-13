<?php $option = get_field('faq_option_button'); ?>
<?php if ($option == "Show") { ?>

<div class="faq-section" style="background-image: url('<?php the_field("faq_background_image");?>');">
    <div class="faq-section-description">
        <div class="container">
            <div class="row faq ul-list-img">
                <div class="col-md-5 faq-section-left">

                    <?php  $cn2_heading = get_field("faq_heading"); if(!empty($cn2_heading)) { ?>
                    <div class="faq-section-heading"> <?php echo $cn2_heading ?></div>
                    <?php } ?>

                    <?php  $cn2 = get_field("faq_title"); if(!empty($cn2)) { ?>
                    <h2><?php echo $cn2 ?> </h2>
                    <?php } ?>

                    <?php $link = get_field('faq_button');
                                if ($link) :
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                ?>
                    <div class="faq-section-button">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    </div>
                    <?php endif; ?>

                </div>
                <div class="col-md-7 faq-section-right">
                    <div class="accordion" id="accordionExample">
                        <?php if (have_rows('faq_repeater')) : ?>
                        <?php $cn = 0; while (have_rows('faq_repeater')) : the_row(); ?>
                        <div class="card">
                            <div class="card-header p-0" id="heading0">
                                <h4 class="mb-0"> 
                                    <ul class="ul-list-img">
                                        <button class="btn btn-block text-left" type="button" data-toggle="collapse"
                                            data-target="#collapse<?php echo $cn ?>" aria-expanded="false"
                                            aria-controls="collapse<?php echo $cn ?>" title="">
                                            <li>
                                                <?php the_sub_field('faq_repeater_question'); ?></li>
                                             <i class="fas fa-angle-down float-right"></i>
                                        </button>
                                    </ul>
                                </h4>
                            </div>
                            <div id="collapse<?php echo $cn ?>" class="collapse"
                                aria-labelledby="heading<?php echo $cn ?>" data-parent="#accordionExample">
                                <div class="card-body">
                                    <?php the_sub_field('faq_repeater_answer'); ?>
                                </div>
                            </div>
                        </div>
                        <?php $cn++; endwhile; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } ?>

<?php if ($option == "Hide") {} ?>