$(document).ready(function() {
    reviewsPreviewSlider.init();

    if(window.location.hash && window.location.hash.startsWith('#es-media')) {
        const reviewsTab = $(reviewsPreviewSlider.tabLink + ':eq(2)');
        if (reviewsTab.length) {
            reviewsTab.click();
        }
    }

    /*setTimeout(() => {
        $(reviewsPreviewSlider.tabLink + ':eq(2)').click();
        $('.ec_comment_show.btn-comments-with').click();
        alert("@TODO")
    }, 600);*/
});

const reviewsPreviewSlider = {
    selector: '.es-media-preview-slider',
    tabLink: '.product-item-detail-tabs-container .product-item-detail-tab-link',

    init() {
        $(this.selector).slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            arrows: true,
            dots: false,
            infinite: false,
            autoplay: false,
            speed: 500,
            draggable: false,
            responsive: [
                {
                    breakpoint: 1920,
                    settings: {
                        slidesToShow: 5,
                    }
                },
                {
                    breakpoint: 1500,
                    settings: {
                        slidesToShow: 4,
                    }
                },
                {
                    breakpoint: 800,
                    settings: {
                        slidesToShow: 3,
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                    }
                },
                {
                    breakpoint: 300,
                    settings: {
                        slidesToShow: 1,
                    }
                },
            ]
        })
        $(this.tabLink).on('shown.bs.tab', this.handleShownTab);
    },

    handleShownTab() {
        if ($(this).attr('id') === 'comments-tab') {
            $(reviewsPreviewSlider.selector).slick('refresh');
        }
    },

    destroy() {
        $(this.selector).slick('unslick');
        $(this.tabLink).off('shown.bs.tab', this.handleShownTab);
    }
}