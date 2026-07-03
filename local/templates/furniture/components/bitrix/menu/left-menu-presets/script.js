
jQuery(function(){
    initDropDownClasses();
});

$(document).ready(function () {
    if(!$("html").hasClass('bx-no-touch'))
    {
        return false;
    }

    var btn = $('.catalog-nav-box'),
        menu = $('#top_menu_catalog');

    if ($(window).width() > 1024) {

        btn.hover(
            function () {
                btn.addClass('open');
                intervalID = setTimeout(
                    function () {
                        menu.fadeIn(250);
                    }, 250);
            },
            function () {
                menu.fadeOut('fast');
                clearInterval(intervalID);
                btn.removeClass('open');
            }
        );

    }
});

function initDropDownClasses() {
    jQuery('.sub_menu_catalog li').each(function() {
        var item = jQuery(this);
        var drop = item.find('ul');
        var link = item.find('a').eq(0);
        if(drop.length) {
            item.addClass('has-drop-down');
            if(link.length) link.addClass('has-drop-down-a');
        }
    });
}
$(document).ready(function () {
    $(".catalog-wrapper .osn_box_menu").niceScroll({
        cursorcolor: "#606DA6",
        cursorwidth: "5px",
        cursoropacitymin: 0,
    });
    $(".sub_menu_catalog_in").niceScroll({
        cursorcolor: "#606DA6",
        cursorwidth: "5px",
        cursoropacitymin: 0,
    });
    $('.sub_menu_catalog_podbors > ul').niceScroll({
        cursorcolor: "#606DA6",
        cursorwidth: "5px",
        cursoropacitymin: 0,
    })
});
