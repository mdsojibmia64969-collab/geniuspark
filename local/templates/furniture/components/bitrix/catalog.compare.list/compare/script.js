function setCompareProd(ids)
{
    $(".add_compare.active").removeClass('active').promise().done(function () {
			$.each(ids,function(key,val){

				//var item = $('#compare_item_'+val);

					var item = $(".add_compare[data-id='"+val+"']");
					if(item.length)
					{
						item.addClass('active');
					}
			});
    });
}
function delCompareList(id)
{
	$.post(
        BX.message("SITE_DIR")+"ajax/get_compare.php"
		,
		{
            action_compare:"DELETE_FROM_COMPARE_LIST",
            product_compare:id
		},
		function(html)
		{
            $(".emarket-compare-list").html(html);

            var item = $(".add_compare[data-id='"+id+"']");
            if(item.length)
            {
                item.removeClass('active');
            }
		}
	)

}


function get_compare(){
    $.ajax({
        type: "POST",
        url: BX.message("SITE_DIR")+"ajax/get_compare.php",
        dataType: "html",
        success: function(html){
            $(".emarket-compare-list").replaceWith(html);
        }
    });
}
var index_xhr;
$(document).on('click','.add_compare',function(e) {

		e.preventDefault();

        var this_is = $(this),
            this_list = "CATALOG_COMPARE_LIST",
            this_id = parseInt(this_is.attr('data-id')),
            this_type;

        if(this_is.hasClass("active"))
		{
             this_type = 'DELETE_FROM_COMPARE_LIST';
             this_is.removeClass('active');
		}else
		{
             this_type = 'ADD_TO_COMPARE_LIST';
             this_is.addClass('active');
		}

        if(index_xhr && index_xhr.readyState != 4)
            index_xhr.abort();

        index_xhr = $.ajax({
            type: "POST",
            url: BX.message("SITE_DIR")+"ajax/get_compare.php",
            data: {
                id:this_id,
                type:this_type,
                list:this_list,
                action_compare:this_type,
                product_compare:this_id
            },
            beforeSend: function(){this_is.parent('.compare-control').children('.load').fadeIn(300);},
            success: function(html){

                $(".emarket-compare-list").replaceWith(html);

                this_is.parent('.compare-control').children('.load').fadeOut(300);
            }
        });

});