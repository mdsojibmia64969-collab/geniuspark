var oneClick = {
    is_send: 0,
    path:'',
    init: function(){

    

        $(".input_phone").mask("+7 (000) 000-00-00",{
            placeholder: "+7 (___) ___-__-__"
        });

        $("#OneClickEmodal input[name='name']").keyup(function(){
           if(oneClick.is_send)
             {
                if($(this).val().length < 3)
              {
                $(this).removeClass('sucsecc').addClass('error');
              }else
              {
                $(this).removeClass('error').addClass('sucsecc');
              }
             }
        });
        $("#OneClickEmodal input[name='phone']").keyup(function(){

           if(oneClick.is_send)
             {
                if($(this).val().length != 18)
                  {
                    $(this).removeClass('sucsecc').addClass('error');
                  }else
                  {
                    $(this).removeClass('error').addClass('sucsecc');
                  }
             }
        });
    },
    open:function()
    {
        $('.background, #OneClickEmodal').css('display', 'block')

    },
    close: function()
    {
        $("#OneClickEmodal input[name='name']").val("");
        $("#OneClickEmodal input[name='phone']").val("");
        $('.background, #OneClickEmodal').css('display', 'none');

    },
    sendMsg: function(btn)
    {
      var name = $("#OneClickEmodal input[name='name']");
      var phone = $("#OneClickEmodal input[name='phone']");
        var pk = $("#OneClickEmodal input[name='pk']");

        if(!pk.is(':checked'))
        {
            $('#OneClickEmodal .pk_wrp').addClass('error');
            pk.addClass('error');
        }else
        {
            $('#OneClickEmodal .pk_wrp').removeClass('error');
            pk.removeClass('error');
        }

      if(name.val().length < 3)
      {
        name.removeClass('sucsecc').addClass('error');
      }else
      {
        name.removeClass('error').addClass('sucsecc');
      }
      if(phone.val().length != 18)
      {
        phone.removeClass('sucsecc').addClass('error');
      }else
      {
        phone.removeClass('error').addClass('sucsecc');
      }

      oneClick.is_send = 1;

      //�������� ������
      if($("#OneClickEmodal input.error").length == 0)
      {

          var request = BX.ajax.runComponentAction('krayt:furniture.one.click', 'sendMsg', {
              mode:'class',
              signedParameters:params_def.signedParameters,
              data: {
                  params: {
                      name: $('#one_click_name').val(),
                      phone:$('#one_click_phone').val()
                  }
              }
          });

          request.then(function(response){

              var res  = response.data;
              if(res.ok == 1)
              {
                  if(res.error)
                  {
                      if(res.error.name)
                      {
                          name.removeClass('sucsecc').addClass('error');
                      }

                      if(res.error.phone)
                      {
                          phone.removeClass('sucsecc').addClass('error');
                      }
                  }

                  if(res.msg)
                  {
                      $("#OneClickEmodal").addClass('open_msg_wrp')
                      $("#wrp_msg").addClass('open_msg').find('span').html(res.msg);
                  }
              }else
              {
                  alert('Error!');

              }

          });

      }
      return false;
    },

};
$(function(){

    oneClick.init();
});

BX.addCustomEvent("main-user-consent-request-accepted", BX.delegate(function(data){
    $('#one-click-btn-send').prop('disabled',false);
}, this));
BX.addCustomEvent("main-user-consent-request-refused", BX.delegate(function(data){
    $('#one-click-btn-send').prop('disabled',true);
}, this));
