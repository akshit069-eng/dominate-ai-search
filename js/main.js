$(document).ready(function(){
  $('.i-1').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    dots: false,
    fade: true,
    draggable: true,
    autoplay: true,
    autoplaySpeed: 2000,
    arrows: false,
    infinite: true,
    cssEase: 'ease-in-out',
    touchThreshold: 100
  });


$('.i-1').on('beforeChange', function(event, slick, currentSlide, nextSlide){
    $('.slick-slide').addClass('blurred'); // Add blur class to all slides
    $('.slick-slide').eq(nextSlide).removeClass('blurred'); // Remove blur from next slide
});

$('.i-1').on('afterChange', function(event, slick, currentSlide){
    $('.slick-slide').addClass('blurred'); // Blur all slides
    $('.slick-slide').eq(currentSlide).removeClass('blurred'); // Unblur current slide
});
});

//Items-3
$(document).ready(function(){
$('.i-3').not('.slick-initialized').slick({
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 1,
        centerMode: false,
        centerPadding: '0',
        variableWidth: false,
        autoplay: false,        
        fade: false,
        arrows: true,
        nextArrow: '<a class="next slick-next"><i class="fa fa-chevron-right"></i></a>',
        prevArrow: '<a class="prev slick-prev"><i class="fa fa-chevron-left"></i></a>',
        draggable: true,
        pauseOnHover: false,
        pauseOnFocus: false,
    responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        infinite: true,
        dots: false
      }
    },
    {
      breakpoint: 768,
      settings: {
        centerMode: false,
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 650,
      settings: {
        centerMode: false,
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
 ]
})
});


//Items-4
$(document).ready(function(){
$('.i-4').not('.slick-initialized').slick({
        infinite: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        centerMode: false,
        centerPadding: '0',
        variableWidth: false,
        autoplay: false,        
        fade: false,
        arrows: true,
        nextArrow: '<a class="next slick-next"><i class="fa fa-chevron-right"></i></a>',
        prevArrow: '<a class="prev slick-prev"><i class="fa fa-chevron-left"></i></a>',
        draggable: true,
        pauseOnHover: false,
        pauseOnFocus: false,
    responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        infinite: true,
        dots: false
      }
    },
    {
      breakpoint: 768,
      settings: {
        centerMode: false,
        slidesToShow: 2,
        slidesToScroll: 2
      }
    },
    {
      breakpoint: 650,
      settings: {
        centerMode: false,
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
 ]
})
});

//VIDEO PLAY-PAUSE
$(document).ready(function() {
  $('.vdo-block .video').parent().click(function () {
         if($(this).children(".video").get(0).paused){ $(this).children(".video").get(0).play();   $(this).children(".playpause, .cap").fadeOut();
         }else{       $(this).children(".video").get(0).pause();
         $(this).children(".playpause, .cap").fadeIn();
         }
         });
  });


//AOS
$(document).ready(function() {
    var aos = new AOS.init();
});

//Jarallax
$(document).ready(function() {
  jarallax(document.querySelectorAll(".jarallax"));
  jarallax(document.querySelectorAll(".jarallax-keep-img"), {
    keepImg: true,
  });
});


//Scroll-To-Section
$('a.page-scroll').click(function() {
    if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
        var target = $(this.hash);
        target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
        if (target.length) {
            $('html,body').animate({
                scrollTop: target.offset().top
            }, 900);
            return false;
        }
    }
});

