<?php /* Template Name: Policy Page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    
<div class="default-page-section">
    <div class="container-fluid">
        <div class="row member-section-1 default-page-description">
            <div class="col-md-10 mx-auto member-section-1-right">
                <div class="member-section-1-right-description default-page-description-right">
                    <h2><?php the_title();?></h2>
                    <?php the_content();?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>