<!-- footer -->
<?php wp_footer(); ?>

<?php get_template_part("footer-top-section");?>

<?php get_template_part("faq-part");?>

<footer>

    <div class="container">
        <div class="row footer-section">
            <div class="col-md-3 footer-section-description footer-menu-1">
                <a class="footer-logo" href="<?php echo get_home_url(); ?>">
                    <img src="<?php the_field("footer_logo", "options"); ?>" alt="" />
                </a>
                <?php the_field("footer_description", "option");?>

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
            <div class="col-md-3 footer-section-description footer-menu-2">
                <h2><?php the_field("heading_1", "option");?></h2>
                <?php
                                $defaults = array(
                                    'menu' => 'footer menu',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                                ?>
            </div>
            <div class="col-md-3 footer-section-description footer-menu-3">
                <h2><?php the_field("heading_2", "option");?></h2>
                <?php
                                $defaults = array(
                                    'menu' => 'footer menu 1',
                                    'menu_class' => 'nav navbar-nav'
                                );
                                wp_nav_menu($defaults);
                                ?>
            </div>
            <div class="col-md-3 footer-section-description footer-menu-4">
                <h2><?php the_field("heading_3", "option");?></h2>
                <?php the_field("address", "option");?>
            </div>
        </div>

        <div class="row footer-bottom-content">
            <div class="col-md-6">
                <?php the_field("footer_bottom_content", "option");?>
            </div>
        </div>
    </div>

</footer>






<script>
    document.addEventListener('DOMContentLoaded', function() {
        var links = document.querySelectorAll('#navbarMobile a');
        var toggle = document.getElementById('toggle');

        links.forEach(function(link) {
            link.addEventListener('click', function() {
                toggle.checked = false;
            });
        });
    });
</script>


</body>



</html>