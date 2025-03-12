$(document).ready(function () {
    $(window).scroll(function () {
        if ($(this).scrollTop() > 700) {
            $(".scroll-top-button").fadeIn();
        } else {
            $(".scroll-top-button").fadeOut();
        }
    });

    $(function () {
        $(document).scroll(function () {
            var $nav = $(".navbar");
            $nav.toggleClass('scrolled', $(this).scrollTop() > $nav.height());
        });
    });

    $(".scroll-top-button").on('click', function () {
        $('html , body').animate({
            scrollTop: 0
        }, 100);
    });

    $('.hamburger').click(function () {
        $('.hamburger').toggleClass('active');
        $('.navbar-nav').toggleClass('active-nav');
        $('body').toggleClass('overflowNone')
    });

    $('.tag').click(function () {
        $(this).toggleClass('active-tag');
    });

    var swiper = new Swiper(".swiper-header", {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            300: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            640: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            1024: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
        },
    });

    var swiper = new Swiper(".swiper-influencers", {
        spaceBetween: 10,
        loop: false,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            300: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            640: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 18,
            },
            1300: {
                slidesPerView: 5,
                spaceBetween: 18,
            },
        },
    });

    var swiper = new Swiper(".swiper-about", {
        spaceBetween: 10,
        loop: false,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            300: {
                slidesPerView: 1,
                spaceBetween: 10,
            },
            640: {
                slidesPerView: 1,
                spaceBetween: 18,
            },
            768: {
                slidesPerView: 1,
                spaceBetween: 18,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 18,
            },
        },
    });

    var swiper = new Swiper(".swiper-gallery", {
        spaceBetween: 10,
        loop: false,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        breakpoints: {
            300: {
                slidesPerView: 2,
                spaceBetween: 10,
            },
            640: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 18,
            },
            1024: {
                slidesPerView: 5,
                spaceBetween: 18,
            },
        },
    });

    $("[data-fancybox]").fancybox({
        selector: '[data-fancybox="images"]',
        loop: true
    });


    $(".show-pass").on('click', function (event) {
        event.preventDefault();

        $(this).toggleClass("active");
    });

    $(".show_hide_password .show-pass").on('click', function (event) {
        event.preventDefault();
        if ($(this).siblings("input").attr("type") == "text") {
            $(this).siblings("input").attr('type', 'password');
        } else if ($(this).siblings("input").attr("type") == "password") {
            $(this).siblings("input").attr('type', 'text');
        }
    });

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#imageUpload").change(function () {
        readURL(this);
    });

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('input[type="date"]').forEach(function (dateInput) {
            dateInput.addEventListener("focus", function () {
                this.showPicker();
            });
        });
    });

    $(".multi-select").select2({
        placeholder: "إختر ---",
        allowClear: true,
        tags: true, 
        width: '100%' 
    });
    
    //
    // var input = document.querySelector("#telephone");
    // window.intlTelInput(input, {
    //     initialCountry: "jo",
    //     separateDialCode: true,
    //     nationalMode: false,
    //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    //     countrySearch: true,
    //     formatAsYouType: true,
    //     containerClass: "form-control",
    //     countrySearch: true,
    // });

    // var input = document.querySelector("#telephone2");
    // window.intlTelInput(input, {
    //     initialCountry: "jo",
    //     separateDialCode: true,
    //     nationalMode: false,
    //     utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
    //     countrySearch: true,
    //     formatAsYouType: true,
    //     containerClass: "form-control",
    // });


});

document.getElementById('logo-upload').addEventListener('change', function () {
    const fileName = this.files[0].name;
    document.getElementById('logo-upload-box').querySelector('p').textContent = fileName;
});

document.getElementById('product-upload').addEventListener('change', function () {
    const fileName = this.files[0].name;
    document.getElementById('product-upload-box').querySelector('p').textContent = fileName;
});



// $('a[data-toggle="tab"]').on('shown.bs.tab', function () {
//     if (window.mySwiper) {
//         window.mySwiper.update();
//     }
// });