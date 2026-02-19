$(document).ready(function () {
    //   $(".products-carousel").slick({
    //     slidesToShow: 4,
    //     slidesToScroll: 1,
    //     autoplay: false,
    //     speed: 400,
    //     autoplaySpeed: 500,
    //     dots: false,
    //     arrows: true,
    //     vertical: true,
    //     verticalSwiping: true,

    // });

    $(".products-carousel").slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: false,
        speed: 400,
        autoplaySpeed: 500,
        dots: false,
        arrows: false,
        vertical: true,
        verticalSwiping: true,
        // prevArrow:
        //     '<button type="button" class="slick-prev"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"/></svg></button>', // Custom previous arrow
        // nextArrow:
        //     '<button type="button" class="slick-next"><i class="fas fa-chevron-down"></i></button>', // Custom next arrow

        responsive: [
            {
                breakpoint: 919.9,
                settings: {
                    //  slidesToShow: 3,
                    //  slidesToScroll: 1,
                    vertical: false,
                    verticalSwiping: false,
                    //  infinite: true,
                    //  dots: true,
                },
            },
            {
                breakpoint: 767.9,
                settings: {
                    //  slidesToShow: 2,
                    //  slidesToScroll: 1,
                    vertical: false,
                    verticalSwiping: false,
                    //  vertical: false,
                    //  verticalSwiping: false,
                },
            },
            {
                breakpoint: 550,
                settings: {
                    //  slidesToShow: 1,
                    //  slidesToScroll: 1,
                    vertical: false,
                    verticalSwiping: false,
                },
            },
        ],
    });

    $(".test-carousel").slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        autoplay: true,
        speed: 1000,
        autoplaySpeed: 3000,
        dots: false,
        arrows: false,
        //     responsive: [
        //       {
        //         breakpoint: 1024,
        //         settings: {
        //           slidesToShow: 2,
        //           slidesToScroll: 1,
        //           infinite: true,
        //           dots: true,
        //         },
        //       },
        //       {
        //         breakpoint: 768,
        //         settings: {
        //           slidesToShow: 1,
        //           slidesToScroll: 1,
        //         },
        //       },
        //     ],
    });

    Fancybox.bind('[data-fancybox="gallery"]', {
        arrows: true,
    });
    // Fancybox.bind('[data-fancybox="gallery"]', {
    //     arrows: true, // Enable arrows
    //     infobar: true, // Show the infobar with image info (optional)
    //     buttons: ["zoom", "share", "close"], // Custom buttons (optional)
    //     loop: true, // Enable looping through images (optional)
    //     protect: true, // Enable right-click protection (optional)
    // });

    $(document).on("click", ".products-carousel-item-link", function (e) {
        e.preventDefault();
        let newSrc = $(this).attr("data-src");

        $(".products-box-main-img").attr("src", newSrc);
    });

    //   fancybox

    // const container = document.getElementById("myCarousel");
    // const options = {
    //     axis: "x",
    //     Dots: false,
    //     Thumbs: {
    //         type: "modern", // have classic type
    //     },
    // };

    // new Carousel(container, options, {
    //     Thumbs
    // });
});
