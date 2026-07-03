$(document).ready(function() {
    $('.home-slider')
        .slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            dots: true,
            appendDots: $('.customPaging'),
            infinite: true,
            autoplay: false,
            speed: 500,
            fade: true,
            draggable:false
        })
        .on('init reInit afterChange', function(event, slick, currentSlide, nextSlide) {

            if(slick.$slides[currentSlide])
            {
                var item = slick.$slides[currentSlide];

                if(item)
                {
                    forSlideItem(item);
                }
            }
        });
    let firstBanner = $('.home-slider .home-slider-slide').eq(0);
    forSlideItem(firstBanner);
});

function forSlideItem(item) {
    $.each($('source, img',item),function (key,elm){
        if($(elm).data('srcset'))
            $(elm).attr('srcset',$(elm).data('srcset'));

        if($(elm).data('src'))
            $(elm).attr('src',$(elm).data('src'));
    });

    setTimeout(function(){
        playPauseVideo(item);
    }, 1000);

    /*var imageOuter = $('.home-slider-slide-image', item);
    var arrows = $('.main-banner .slick-arrow');
    if (imageOuter && arrows) {
        var imageOuterHeight = imageOuter.height();
        var arrowHeight = arrows.height();

        if (imageOuterHeight && arrowHeight) {
            arrows.css('top', imageOuterHeight / 2);
        }
    } else {
        arrows.css('top', 'inherit');
    }*/
}

function playPauseVideo(slick, control){
    var video = $(slick).find("video").get(0);
    if (video != null) {
        video.play();
    }
}
