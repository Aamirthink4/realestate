$(function () {

    "use strict";

    //===== Prealoder

    $(window).on('load', function (event) {
        $(".preloader").delay(500).fadeOut(500);
    });


    //===== Mobile Menu 

    $(".navbar-toggler").on('click', function () {
        $(this).toggleClass("active");
    });


    var subMenu = $(".sub-menu-bar .navbar-nav .sub-menu");

    if (subMenu.length) {
        subMenu.parent('li').children('a').append(function () {
            return '<button class="sub-nav-toggler"> <i class="fa fa-chevron-down"></i> </button>';
        });

        var subMenuToggler = $(".sub-menu-bar .navbar-nav .sub-nav-toggler");

        subMenuToggler.on('click', function () {
            $(this).parent().parent().children(".sub-menu").slideToggle();
            return false
        });

    }


    //===== Sticky

    $(window).on('scroll', function (event) {
        var scroll = $(window).scrollTop();
        if (scroll < 245) {
            $(".navigation").removeClass("sticky");
            $(".header-2 img").attr("src", "images/logo-light.png");
        } else {
            $(".navigation").addClass("sticky");
            $(".header-2 img").attr("src", "images/logo.png");
        }
    });


    //===== Owl Carousel Content Slider

    $(".content-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 7000,
        smartSpeed: 800,
        items: 1,
    })


    //===== Owl Carousel Content Slider

    $("#slider-part-3").owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 7000,
        smartSpeed: 800,
        items: 1,
    })


    //===== Search Box

    // $("#search").on('click', function(){
    //     $(".search-box").fadeToggle();
    // });


    //===== Magnific Popup

    $(".videi-popup").magnificPopup({
        type: 'iframe',
    });


    //===== Owl Carousel Trusted Slider

    $(".trusted-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: true,
        autoplay: true,
        smartSpeed: 800,
        items: 1,
    })


    //===== Owl Carousel Client Slied

    $(".client-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        smartSpeed: 800,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 2
            }
        }
    })


    //===== Owl Carousel Blog Slied

    $(".blog-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: true,
        autoplay: true,
        smartSpeed: 800,
        responsive: {
            0: {
                items: 1,
                dots: false,
            },
            768: {
                items: 2
            },
            992: {
                items: 3
            }
        }
    })


    //===== Owl Carousel Brand Slied

    $(".brand-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        smartSpeed: 800,
        responsive: {
            0: {
                items: 2,
            },
            576: {
                items: 3
            },
            768: {
                items: 4
            },
            992: {
                items: 6
            }
        }
    })


    //===== Back to top

    // Show or hide the sticky footer button
    $(window).on('scroll', function (event) {
        if ($(this).scrollTop() > 600) {
            $(".back-to-top").fadeIn(200)
        } else {
            $(".back-to-top").fadeOut(200)
        }
    });


    //Animate the scroll to yop
    $(".back-to-top").on('click', function (event) {
        event.preventDefault();

        $("html, body").animate({
            scrollTop: 0,
        }, 1500);
    });


    //===== Owl Carousel Products Slied

    $(".products-slied").owlCarousel({
        loop: true,
        nav: false,
        dots: false,
        autoplay: true,
        smartSpeed: 800,
        responsive: {
            0: {
                items: 1,
                dots: false,
            },
            576: {
                items: 2
            },
            768: {
                items: 2
            },
            992: {
                items: 4
            }
        }
    })


    //===== slick Products View

    $(".products-viwe").slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.products-thum'
    });

    $(".products-thum").slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.products-viwe',
        dots: false,
        infinite: false,
        arrows: true,
        prevArrow: '<i class="fa fa-angle-left"></i>',
        nextArrow: '<i class="fa fa-angle-right"></i>',
        centerMode: false,
        focusOnSelect: true
    });


    //===== Quantite

    // $('input[type="number"]').niceNumber();


    //===== Nice Select

    $("select").niceSelect();


    //===== Validator

    $("#contact-form").validator();



});

//Main Slider Carousel
if ($('.main-slider-carousel').length) {
    $('.main-slider-carousel').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        animateOut: 'fadeOut',
        animateIn: 'fadeIn',
        autoplayHoverPause: true,
        active: true,
        smartSpeed: 1000,
        autoplay: 1000,
        navText: ['<span class="flaticon-back"></span>', '<span class="flaticon-right"></span>'],
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1200: {
                items: 1
            }
        }
    });



    // mini slider
    $('.carousel').owlCarousel({
        margin: 20,
        loop: true,
        autoplay: true,
        autoplayTimeOut: 2000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1,
                nav: true
            },
            600: {
                items: 1,
                nav: true
            },
            1000: {
                items: 1,
                nav: true
            }
        }
    });
}

// login click toggle
if ($('#user-btn').length) {
    $('.login_menu, .login_menu ul').hide();

    $('#user-btn').on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $('.login_menu').slideToggle(200);
        $('.login_menu ul').slideUp(200);
    });

    $('.login_menu > li > a').on('click', function (e) {
        if ($(this).next('ul').length) {
            e.preventDefault();
            e.stopPropagation();
            $(this).next('ul').slideToggle(200);
        }
    });

    $(document).on('click', function () {
        $('.login_menu, .login_menu ul').slideUp(200);
    });

    $('.login_menu').on('click', function (e) {
        e.stopPropagation();
    });
}

window.addEventListener("scroll", function () {
    const menu = document.querySelector(".sort-area");

    if (!menu) return; // safety check

    if (window.scrollY > 378) {
        menu.classList.add("fixed");
    } else {
        menu.classList.remove("fixed");
    }
});


document.addEventListener("DOMContentLoaded", function () {
    const currentUrl = window.location.href;
    const navLinks = document.querySelectorAll(".navbar-nav a");

    navLinks.forEach(link => {
        // Remove existing active class
        link.classList.remove("active");

        // Match current URL
        if (currentUrl === link.href) {
            link.classList.add("active");

            // If submenu link → activate parent menu also
            const parentSubMenu = link.closest(".sub-menu");
            if (parentSubMenu) {
                parentSubMenu.previousElementSibling.classList.add("active");
            }
        }
    });
});

// ravikant js
document.addEventListener('DOMContentLoaded', function () {

    const userDropdown = document.querySelector('.user-dropdown');
    const userToggle   = document.querySelector('.user-toggle');
    const techToggle   = document.querySelector('.tech-toggle');

    // USER ICON CLICK
    if (userToggle) {
        userToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (userDropdown) userDropdown.classList.toggle('active');
        });
    }

    // TECHNICIAN CLICK
    if (techToggle) {
        techToggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            this.closest('.has-sub').classList.toggle('active');
        });
    }

    // CLICK OUTSIDE CLOSE
    document.addEventListener('click', function () {
        if (userDropdown) userDropdown.classList.remove('active');
        document.querySelectorAll('.has-sub').forEach(el => {
            el.classList.remove('active');
        });
    });

});

// *************

 
// ravikant js end
