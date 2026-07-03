$( document ).ready(function() {

    $('.humburger_btn').on('click', function () {
        $('body').toggleClass("active_catalog");
    });
    $(".hamburger-wrapper .catalog_section_block").niceScroll({
        cursorcolor: "#5262A6",
        cursorwidth: "4px",
        cursoropacitymin: 1,
        railpadding: { top: 0, right: 0, left: 0, bottom: 0 },
        background: "#E8E8E8",
        cursorborder: "0px solid #fff",
        cursorborderradius: "0px",
        smoothscroll: true,
        scrollspeed: 100,
    });

    $(".not_find_category").css('display', 'none')
    $(document).on("input",'.catalog_section_block .catalog_section_search input[name="catalog_search"]',function() {

        var value = $(this).val().toUpperCase();
        if (value.length > 2){

            $(".catalog_section_block .catalog_section_content").each(function () {
                var cat_tex = $(this).text().toUpperCase();
                if(cat_tex.indexOf(value) + 1) {
                    $(this).show().promise().done(function (){
                        $(".li_box.lvl2",$(this)).each(function () {
                            var cat_tex = $(this).text().toUpperCase();
                            if(cat_tex.indexOf(value) + 1) {
                                $(this).show().promise().done(function (){

                                    $(".li_box.lvl3",$(this)).each(function () {
                                        var cat_tex = $(this).text().toUpperCase();
                                        if(cat_tex.indexOf(value) + 1) {
                                            $('.mini_catalog',$(this)).addClass('active-catalog-drop');
                                            $('.catalog_slide-dow',$(this)).addClass('active-catalog-drop');
                                            $(this).show().promise().done(function (){
                                                $(".li_box.lvl4",$(this)).each(function () {
                                                    var cat_tex = $(this).text().toUpperCase();
                                                    if(cat_tex.indexOf(value) + 1) {
                                                        $(this).show()
                                                       // $('.mini_catalog',$(this)).addClass('active-catalog-drop');
                                                        $(this).parent().show().parent().show();
                                                    }else{
                                                        $(this).slideUp('slow');
                                                    }
                                                });
                                            });
                                            $(this).parent().parent().show();
                                        }else{
                                            $(this).slideUp('slow');
                                        }
                                    });
                                });
                                $(this).parent().parent().show();
                            }else{
                                $(this).slideUp('slow');
                            }
                        });
                    });
                }else{
                    $(this).slideUp('slow');
                }
            });
            if($(".catalog_section_content:visible").length == 0)
            {
                $(".not_find_category").css('display', 'block');
                $(".not_find_category #not_cat_str").text(value.toLowerCase());

            }else
            {
                $(".not_find_category").css('display', 'none');
            }
        }else{
            $(".not_find_category").css('display', 'none');
            $(".catalog_section_content").show();
            $('.li_box').show();
            $('.li_box .li_box').show();
        }


    });

    $('.catalog_section_content .catalog_box .li_box').each(function (i, e) {
        if($(this).find('.catalog_box').length) {
            $(this).addClass('has-catalog-dropdown');
        }
    })

    $('.catalog_section_content .catalog_box .li_box.has-catalog-dropdown .catalog_box').hide();
    $('.catalog_section_content .catalog_box .li_box.lvl2.has-catalog-dropdown > .catalog_box').slideDown('slow');
    $('.catalog_section_content .catalog_box .li_box.lvl2.has-catalog-dropdown > h2 > .link_catalog.mini_catalog').addClass('active-catalog-drop');
    $('.catalog_section_content .catalog_box .li_box.lvl2.has-catalog-dropdown > h2 > a > span.catalog_slide-dow').addClass('active-catalog-drop');
    $('.catalog_section_content .catalog_box .li_box.has-catalog-dropdown > h2 > a > span.catalog_slide-dow').click(function (e) {
        e.preventDefault()
        if ($(this).hasClass('active-catalog-drop')) {
            $(this).parent().parent().siblings().slideUp('slow');
            $(this).removeClass('active-catalog-drop')
            $(this).parent().toggleClass('active-catalog-drop')
            return false
        }
        $(this).parent().toggleClass('active-catalog-drop')
        $(this).toggleClass('active-catalog-drop')
        $(this).parent().parent().siblings().slideDown('slow');

    })

});
