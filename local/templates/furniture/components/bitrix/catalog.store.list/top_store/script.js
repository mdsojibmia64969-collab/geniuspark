/**
 * Created by User on 06.08.2019.
 */

var citySelect = {
    //id:"#store_list-styler",
    id:"select.store_list",
    self:{},
    cityObj:[],
    rePhone: /[^+0-9]/gim,
    init:function () {
        this.self = $(this.id);
        if(this.self.length)
        {
            this.self.change(function () {
                BX.setCookie("SELECT_CITY",$(this).val(),{
                    path:"/"
                });
                var id_city = $(this).val();
                if(citySelect.cityObj)
                {
                    if(citySelect.cityObj[id_city])
                    {
                        var obCurrentCity = citySelect.cityObj[id_city];
                        $.each(obCurrentCity,function (key,val) {

                            if(($(".change_"+key).length) && val !='')
                            {
                                $(".change_"+key).html(val);

                                if (key == 'PHONE'){
                                    $("a.change_"+key).prop('href','tel:'+val.replace(citySelect.rePhone, '' ));
                                }
                                if (key == 'EMAIL'){
                                    $("a.change_"+key).prop('href','mailto:'+val);
                                }

                            }
                        })
                    }
                }
            });
            var getCookie = BX.getCookie("SELECT_CITY");
            if(getCookie)
            {
                this.self.val(getCookie);
                this.self.trigger('change');
            }else{
                this.self.trigger('change');
            }
        }
    }
};
$(function () {
    citySelect.init();
});