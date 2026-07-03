function ec_get_stars(rating)
{
    var response = '';
    for(var i=1; i<=10; i++)
    {
        if((i == rating) && (i%2))
        {
            response +=  '<div class="star half"></div>';
            i++;
            continue;
        }
        if(!(i%2))
        {
            if(i < rating)
            {
                response += '<div class="star"></div>';
            }
            else if(i == rating)
            {
                response +=  '<div class="star"></div>';
            }
            else if(i > rating)
            {
                response +=  '<div class="star empty"></div>';
            }
        }
    }

    return response;
}

//Add comment
function ec_add_commentToList(params) {
    var html =
        '<div class="ec-comment" id="ec-comment-'+params['ec_this_id']+'" style="display:none">'+
        '<div class="row">'+
        '<div class=" col-12">'+
        '<div class="author">'+
        '<div class="avatar"></div>'+
        '<div>'+
        '<p class="name">'+params['UF_NAME']+'</p>'+
        '<time>'+BX.message("EMARKET_COMMENTS_NOW")+'</time>'+
        '<p>'+params['UF_MESS_COMM']+'</p>'+
        '</div>'+
        '</div>'+
        '</div>'+
        '<div class="text col-12">'+
        '<div class="rating_comments">'+
        '<div class="ec-rating">'+
        ec_get_stars(params['UF_RATING'])+
        '<span>'+parseInt(params['UF_RATING'])/2+'</span>'+
        '</div>'+
        '</div>'+
        '<div class="msg">'+
        '<div class="msg-item msg-plus">'+
        '<span>'+BX.message("EMARKET_COMMENTS_DOST")+':</span><p>'+params['UF_MESS_ADV']+'</p>'+
		'</div>'+
        '<div class="msg-item msg-minus">'+
        '<span>'+BX.message("EMARKET_COMMENTS_NED")+':</span><p>'+params['UF_MESS_LIM']+'</p>'+
        '</div>'+
        '</div>'+
        '</div>'+
        '</div>'+
        '</div>';

    $('.emarket-comments .ec-comments-list').prepend(html);
    $('#ec-comment-'+params['ec_this_id']).slideDown(100, function() {
      BX.onCustomEvent('OnResizeTabWrap');
    });
}

//Add comment
function ec_add_comment(params) {

    params['ec_this_id'] = $('#ec_this_id').val();
    params['ec_this_iblock'] = $('#ec_this_iblock').val();
    params['ec_this_hlblock_pc'] = $('#ec_this_hlblock_pc').val();
    params['captcha_code'] = $("#captcha_code").val();
    params['this_rating'] = $("#UF_RATING").val();
    params['property_rating'] = $("#ec_property_rating").val();

    const fd = new FormData();

    for (const param in params) {
        fd.set('params['+param+']', params[param]);
    }

    if (Array.from(window.ecCommentFormData.keys()).length) {
        for (const [formKey, file] of window.ecCommentFormData) {
            console.log(file)
            fd.append('params[files][]', file)
        }
    }

    var request = BX.ajax.runComponentAction('krayt:furniture.comments', 'addComment', {
        mode:'class',
        data: fd
    });

    request.then(function(response){
        var res  = response.data;
        if(res.ok == 1)
        {
            if($('#EMARKET_COMMENT_PREMODERATION').val() == 'Y')
            {
                showModalCommentModeration();
                $('.ec-comments-add').slideUp(100, function() {
                    BX.onCustomEvent('OnResizeTabWrap');
                });
                $('.wrap-rating-comments').css('display', 'flex');

            }else{
                $('.ec-comments-add').slideUp(100, function() {
                    BX.onCustomEvent('OnResizeTabWrap');
                });
                $('.wrap-rating-comments').css('display', 'flex')
                ec_get_stars(params)
                ec_add_commentToList(params);
            }

        }else if (res.error == 'ERROR_CAPTCHA')
        {
            ec_reload_captcha(true);
        }else if(res.error && res.type == 'upload_media')
        {
            if ($('.error-video').length) {
                $('.error-video').html(res.error);
                $('.error-video').show();
            } else {
                alert(res.error);
            }
        }else
        {
            alert('Error!');
            console.log(response);
        }
        BX.onCustomEvent('OnResizeTabWrap');
    });
}

//сообщение о том что коментарий добавлен но будет опубдликован после модерации
function showModalCommentModeration()
{
    let pW = BX.PopupWindowManager.create('CommentModalModeration', null, {
        autoHide: true,
        offsetLeft: 0,
        offsetTop: 0,
        overlay : true,
        closeByEsc: true,
        titleBar: true,
        closeIcon: true,
        contentColor: 'white',
        className:'modal-furniture'
    });
    pW.setTitleBar(BX.message('MODAL_MODERATION_TITLE'));
    pW.setContent('<p class="text-center">'+BX.message('MODAL_MODERATION_TEXT')+'</p>');
    pW.show();
}
//Update comment
function ec_update_comment(params, this_element) {
    var count_element;

    params['ajax_type'] = 'update';
    params['ec_this_id'] = $('#ec_this_id').val();
    params['ec_this_iblock'] = $('#ec_this_iblock').val();
    params['ec_this_hlblock_pc'] = $('#ec_this_hlblock_pc').val();
    params['this_rating'] = $("#UF_RATING").val();

    var request = BX.ajax.runComponentAction('krayt:furniture.comments', 'updateComment', {
        mode:'class',
        data: {
            params: params
        }
    });

    request.then(function(response){
        var res  = response.data;
        if(res.ok == 1)
        {
            if($(this_element).attr('data-name') != 'UF_SOCIAL_COMPLAINT')
            {
                count_element = parseInt($(this_element).text());

                if(isNaN(count_element))
                    count_element = 0;

                count_element++;
                $(this_element).text(count_element);
                $(this_element).addClass('active');
                $(this_element).parent().children('.bt-link').addClass('deactive');
            }
            else
            {
                $(this_element).text(BX.message("EMARKET_COMMENTS_JALOBA"));
            }
        }else
        {
            alert('Error!');

        }

    });

}

//Reload captcha
function ec_reload_captcha(error)
{
    var request = BX.ajax.runComponentAction('krayt:furniture.comments', 'reloadCaptcha', {
        mode:'class',
        data: {}
    });

    request.then(function(response){
        var res  = response.data;
        if(res.ok == 1)
        {
            if(res.captcha)
            {
                //console.log(res.captcha);
                $('#captcha_code').prop('value', res.captcha);
                $('#captcha_img').prop('src', '/bitrix/tools/captcha.php?captcha_code=' + res.captcha);
                if(error)
                    $("#captcha_word").addClass('ec-empty');
            }
        }else
        {
            alert(data);
        }

    });
}

//Number formatting
function ec_floorN(x, n)
{
    var mult = Math.pow(10, n);
    return Math.floor(x*mult)/mult;
}

//Calculate star
function ec_calc_star()
{
    var html_star = '',
        rating_criteria = {},
        rating = [],
        rating_sum = 0,
        rating_sum_int = 0;

    $('.ec-rating .ec-criteria').each(function(indx_parent, element_parent){
        var _parent = $(element_parent).children('.ec-criteria-rating');

        rating[indx_parent] = [];
        rating[indx_parent]['criteria_id'] = $(element_parent).attr('data-id');
        rating[indx_parent]['criteria_code'] = $(element_parent).attr('data-code');
        rating[indx_parent]['rating'] = 0;

        _parent.children('a').each(function(indx, element){
            if($(element).hasClass('active'))
            {
                rating[indx_parent]['rating'] = indx+1;
            }
        });
    });

    for(var i=0; i < rating.length; i++)
    {
        rating_sum += rating[i]['rating'];
        rating_criteria[rating[i]['criteria_code']] = rating[i]['rating'];
    }

    //������ �������� ��������
    rating_sum = rating_sum / (rating.length / 2);
    rating_sum_int = parseInt(rating_sum);

    for(var i=1; i<=10; i++)
    {
        if((i == rating_sum_int) && (i%2))
        {
            html_star += '<div class="star half"></div>';
            i++;
            continue;
        }
        if(!(i%2))
        {
            if(i < rating_sum_int)
            {
                html_star += '<div class="star"></div>';
            }
            else if(i == rating_sum_int)
            {
                html_star += '<div class="star"></div>';
            }
            else if(i > rating_sum_int)
            {
                html_star += '<div class="star empty"></div>';
            }
        }
    }

    $('.ec-criteria-full .ec-criteria-rating').html(ec_get_stars(rating_sum_int));
    $('.ec-criteria-full .ec-criteria-val').text(ec_floorN(rating_sum/2, 2));

    $('input[name="UF_RATING"]').val(ec_floorN(rating_sum, 2));
    $('input[name="UF_RATING_LIST"]').val(JSON.stringify(rating_criteria));
    if($('input[name="UF_RATING"]').val() >= 2)
    {
        $(".error-rating").removeClass('show');
    }
}

$(document).on('click', '#ec_reload_captcha', function(event){
    event.preventDefault();
    ec_reload_captcha();
});

$(document).on('click', '.ec_comment_show', function(event){
    event.preventDefault();
    if($(this).hasClass('active')){

      $('.ec-comments-add').slideUp(200, function() {
        BX.onCustomEvent('OnResizeTabWrap');
      });

      $(this).removeClass('active')
    }else {
      $('.ec-comments-add').slideDown(200, function() {
        BX.onCustomEvent('OnResizeTabWrap');
      });
      $('.wrap-rating-comments').slideUp(200, function() {
          BX.onCustomEvent('OnResizeTabWrap');
      });
        $('.reviews-header').slideUp(200, function() {
            BX.onCustomEvent('OnResizeTabWrap');
        });
      $(this).addClass('active')
    }
});

if ($('.ec-comment').length > 0) {
} else {
    $('.wrap-rating-comments').css('display', 'none')
    $('.btn-comments-with').css('display', 'none')
    $('.reviews-header').css({
       display: 'flex',
        justifyContent: 'center',
    });
}

$(document).on('click', '#ec_comment_cancel', function(event){
    event.preventDefault();
    $('.ec-comments-add').slideUp(200, function() {
      BX.onCustomEvent('OnResizeTabWrap');
    });
    $('.reviews-header').slideDown(200, function() {
        BX.onCustomEvent('OnResizeTabWrap');
    });
    $('.ec_comment_show').removeClass('active')
    $('.wrap-rating-comments').slideDown(200, function() {
        BX.onCustomEvent('OnResizeTabWrap');
    });
});

$(document).on('click', '.ec-rating-list-show', function(event){
    event.preventDefault();
    $(this).parent().children('.ec-rating-list').slideToggle();
    $(this).toggleClass('arrow-top');
});

$(document).on('click', '#ec_comment_add', function(event){
    event.preventDefault();

    var bool = true,
        params = new Object(),
        required = [
            'captcha_word',
            'UF_NAME',
            'UF_MESS_ADV',
            /*'UF_MESS_LIM',*/
            'UF_MESS_COMM'];

    $('.ec-input-param').each(function(indx, element){
        if( BX.util.trim($(element).val()) == '' &&
            ($.inArray($(element).attr('name'), required) >= 0))
        {
            bool = false;
            $(element).addClass('ec-empty');
        }
        else
        {
            $(element).removeClass('ec-empty');
            params[$(element).attr('name')] = $(element).val();

        }
    });

    if($("#UF_RATING").val() < 2)
    {
        bool = false;
        $(".error-rating").addClass('show');
    }


    if(bool) {
        ec_add_comment(params);
        if ($('.ec-comment').length < 1) {
            $('.reviews-header').css('display', 'block')
        }
    }
});


$(document).on('click', '.ec-comment .control a', function(event){
    event.preventDefault();
    var this_is = $(this),
        params = new Object();

    params['ID'] = this_is.attr('data-id');
    params[this_is.attr('data-name')] = 1;

    if(!this_is.hasClass('deactive'))
        ec_update_comment(params, this_is);
});


//Ready doom
$(document).ready(function(){

    $('.ec-rating .ec-criteria').each(function(indx_parent, element_parent){
        var _parent = $(element_parent).children('.ec-criteria-rating');

        _parent.children('a').on('mouseleave', function(){
            _parent.children('a').addClass('empty');
        });

        _parent.children('a').each(function(indx, element){
            $(element).on('mouseenter', function(){
                for(var i=0; i <= indx; i++)
                {
                    _parent.children('a').eq(i).removeClass('empty');
                }
            });

            $(element).on('click', function(){
                _parent.children('a').removeClass('active');
                $(element_parent).children('.ec-criteria-val').text(indx+1);

                for(var i=0; i <= indx; i++)
                {
                    _parent.children('a').eq(i).addClass('active');
                }
                ec_calc_star();
            });
        });
    });

    ec_reload_captcha();

});
