<?php /* Template Name: Faq */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="faq-section faq-page-sections">
    <div class="faq-section-description">
        <div class="container">
            <div class="row faq ul-list-img">
                <div class="col-md-10 mx-auto faq-section-right">
                    <div class="accordion" id="accordionExample">
                        <?php if (have_rows('faq_page_repeater')) : ?>
                        <?php $cn = 0; while (have_rows('faq_page_repeater')) : the_row(); ?>
                        <div class="card">
                            <div class="card-header p-0" id="heading0">
                                <h4 class="mb-0"> 
                                    <ul class="ul-list-img">
                                        <button class="btn btn-block text-left" type="button" data-toggle="collapse"
                                            data-target="#collapse<?php echo $cn ?>" aria-expanded="false"
                                            aria-controls="collapse<?php echo $cn ?>" title="">
                                            <li>
                                                <?php the_sub_field('faq_page_repeater_question'); ?></li>
                                             <i class="fas fa-angle-down float-right"></i>
                                        </button>
                                    </ul>
                                </h4>
                            </div>
                            <div id="collapse<?php echo $cn ?>" class="collapse"
                                aria-labelledby="heading<?php echo $cn ?>" data-parent="#accordionExample">
                                <div class="card-body">
                                    <?php the_sub_field('faq_page_repeater_answer'); ?>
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



<?php endwhile;
endif; ?>
<?php get_footer() ?>