<?php /* Template Name: Book */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="default-page-section book-page-section">
    <div class="container-fluid">
        <div class="row default-page-description">
            <div class="col-md-12 book-page-content" style="margin: 30px 0px;">
                  <?php the_content();?>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>