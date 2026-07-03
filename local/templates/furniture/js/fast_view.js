/**
 * Created by aleksander on 05.03.2019.
 */
$(function () {

    $('.scroll_bar_main').mCustomScrollbar({
        scrollInertia:0,
        advanced:{autoScrollOnFocus:false}
    });

    $(document).trigger("OnAddProDuctFavorites");
    BX.onCustomEvent('updateAllProductCompare');

});


$(document).on('click','.fast_wrapper',function(e){
if (e.target.className === 'fast_wrapper'){
$('body').removeClass('noscroll');
  $('.fast_elem_wrapper .close-btn').hide();
  $('.product_card_fast').removeClass('fast-in');
  $('.popup_mask').fadeOut(100);
  $('.add_el').html("");
}
});

$( document ).ready(function() {
    function DropDown(el) {
        this.dd = el;
        this.placeholder = this.dd.children('span');
        this.opts = this.dd.find('ul.select-block > li');
        //this.val = '';

        this.val = this.dd.find('ul.select-block li.selected .product-item-scu-item').html();
        this.placeholder.html(this.val);
        this.index = -1;
        this.initEvents();
    }
    DropDown.prototype = {
        initEvents : function() {
            var obj = this;

            obj.dd.on('click', function(event){
                $(this).toggleClass('active');
                return false;
            });

            obj.opts.on('click',function(){
                var opt = $(this);
                obj.val = opt.children().html();
                obj.index = opt.index();
                obj.placeholder.html(obj.val);
            });
        },
        getValue : function() {
            return this.val;
        },
        getIndex : function() {
            return this.index;
        }
    }
    $('.product_card_fast .wrapper-select-block').each(function( index ) {
        dd = new DropDown($(this));
    });

    $('.wrapper-select-block .select-block').mCustomScrollbar({
        scrollInertia:100,
        advanced:{autoScrollOnFocus:false},
        updateOnContentResize: true
    });


    $(document).click(function() {
        $('.wrapper-select-block').removeClass('active');
    });

    // проверка есть ли товар в закладках
    var name = 'FOREVER';
    var cookie_zac = $.cookie(name);

    if (cookie_zac !== undefined) {
        var mas = cookie_zac.split('|');

        $('.to_favorites').each(function () {
            var id = $(this).attr('data-cookieid');
            var per = $(this);
            mas.forEach(function (item, i, mas) {
                if (item != "" && item == id) {
                    per.addClass('active');
                }
            });
        });
    }



});
