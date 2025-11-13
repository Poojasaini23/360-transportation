jQuery(document).ready(function () {
    if (jQuery("#back-to-top").length) {
        var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery("#back-to-top").addClass("show");
                } else {
                    jQuery("#back-to-top").removeClass("show");
                }
            };
        backToTop();
        jQuery(window).on("scroll", function () {
            backToTop();
        });
        jQuery("#back-to-top").on("click", function (e) {
            e.preventDefault();
            jQuery("html,body").animate({
                scrollTop: 0,
            },
                700
            );
        });
    }


     if (jQuery("header").length) {
         var scrollTrigger = 100, // px
             activeTop = function () {
                 var scrollTop = jQuery(window).scrollTop();
                 if (scrollTop > scrollTrigger) {
                     jQuery("header").addClass("active");
                 } else {
                     jQuery("header").removeClass("active");
                 }
             };
         activeTop();
         jQuery(window).on("scroll", function () {
             activeTop();
         });
     }

    if (jQuery(".navigation-section").length) {
        var scrollTrigger = 500, // px
            activeTop = function () {
                var scrollTop = jQuery(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    jQuery(".navigation-section").addClass("fixed");
                } else {
                    jQuery(".navigation-section").removeClass("fixed");
                }
            };
        activeTop();
        jQuery(window).on("scroll", function () {
            activeTop();
        });
    }

    jQuery(document).ready(function () {
        jQuery('.navbar-nav li a[href^="#"]').on("click", function (e) {
            e.preventDefault();
            var target = this.hash;
            var $target = jQuery(target);
            var offset = (jQuery(window).width() <= 991) ? $target.offset().top - 135 : $target.offset().top - 60;
            jQuery("html, body")
                .stop()
                .animate(
                    {
                        // scrollTop: $target.offset().top - 60,
                        scrollTop: offset,
                    },
                    900,
                    "swing",
                    function () {
                        // window.location.hash = target;
                    }
                );
        });
    });

    jQuery(".our-partners-slider").slick({
        dots: false,
        arrows: false, 
        speed: 300,
        autoplay: true,
        infinite: true,
        slidesToShow: 6,
        slidesToScroll: 1,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 2,
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            }
        ]
    });


    jQuery(".testimonial-slider").slick({
        dots: true,
        arrows: false,
        autoplay: true,   
        speed: 300,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
    });

    jQuery(".fleet-repeater").slick({
        dots: true,
        arrows: false,
        autoplay: true,
        speed: 300,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
    });
    
      jQuery(".btn-block").click(function () {
    jQuery(this).find("i").toggleClass("fas fa-angle-down fas fa-angle-up");
  });
});