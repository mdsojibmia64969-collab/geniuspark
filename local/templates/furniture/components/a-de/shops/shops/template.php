<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&amp;apikey=a9806022-bb7e-4cee-ab69-7a31e58be687" type="text/javascript"></script>
<link href="<?=$this->GetFolder()?>/style-site.css" type="text/css"  rel="stylesheet" />


<script>
    ymaps.ready(function () {
        window.mapOfStoresOptions = {
            center: [53.751961, 71.036771],
            zoom: 3,
            controls: [
                'zoomControl',
            ]
        };
        window.mapOfStores = new ymaps.Map('map-of-stores', window.mapOfStoresOptions);


        window.mapObjectsArr = [];

        window.myGeoObjects = new ymaps.GeoObjectCollection({}, {
            preset: "islands#redCircleIcon",
            strokeWidth: 4,
            geodesic: true
        });

        <? foreach($arResult['SHOPS'] as $CITY=>$SHOPS){
        foreach($SHOPS as $item){
        if(!$item['PROPERTY_COORDS_VALUE']) continue; ?>
        try {
            const placemarkParams1 = {
                balloonContent: '<div class="list-item__pay in-map">\n' +
                    '<div class="name">\n' +
                    '    <div>\n' +
                    '        <b><?=str_replace(['\'', '\\', "\n", "\r"], '', $item['NAME'])?></b>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        <?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_MEBEL_SALON_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        <?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_ADRES_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        Режим работы: <?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_VREMYA_RABOTY_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div class="map-shop-flex-block">\n' +
                    '    <div class="block1">\n' +
                    '        <div>E-mail: <a href="mailto:<?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_EMAIL_VALUE'])?>"><?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_EMAIL_VALUE'])?></a></div>\n' +
                    '        <div>Тел.: <a href="tel:<?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_TEL_VALUE'])?>"><?=str_replace(['\'', '\\', "\n", "\r"], '', $item['PROPERTY_TEL_VALUE'])?></a></div>\n' +
                    '    </div>\n' +
                    '    <div>\n' +
                    '        <a class="btn btn-themes btn-block" href="<?=str_replace(['\'', '\\', "\n", "\r"], '', $item['DETAIL_PAGE_URL'])?>">Подробнее о магазине</a>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '</div>',
                hideIcon: false
            };
            const placemarkParams2 = {
                hideIconOnBalloonOpen: true,
                iconLayout: 'default#image',
                iconImageHref: '<?=$this->GetFolder()?>/img/new_icon.png',
                iconImageSize: [57, 69],
                iconImageOffset:[-23, -68]
            };
            const myPlacemark = new ymaps.Placemark([<?=$item['PROPERTY_COORDS_VALUE']?>], placemarkParams1, placemarkParams2);

            window.myGeoObjects.add(myPlacemark);
            // window.myMap_map2.geoObjects.add(myPlacemark);

            window.mapObjectsArr.push({
                shopId: <?=$item['ID']?>,
                city: '<?=$CITY?>',
                object: myPlacemark,
                coords: [<?=$item['PROPERTY_COORDS_VALUE']?>],
                params: [placemarkParams1, placemarkParams2]
            });

        } catch (e) {console.warn(e)}
        <? }
        }?>
        window.mapOfStores.geoObjects.add(window.myGeoObjects);
    });
</script>

<script>
    jQuery(document).ready(function(){
        $('.menu-city .menu-city__item a').on('click', function(){
            const $this = $(this);
            $this.closest('.menu-city').find('a.active').removeClass('active');
            $this.addClass('active');
            if($this.data('city') == 'all'){
                window.mapOfStores.setCenter(window.mapOfStoresOptions.center, window.mapOfStoresOptions.zoom, {
                    duration: 600
                });
                $('#shops-accordion>li').removeClass('d-none');
            }else{
                $.each(window.mapObjectsArr, function(ind, el){
                    if(el.city == $this.data('city')){
                        window.mapOfStores.setCenter(el.coords, 9, {
                            duration: 600
                        });
                        return false;
                    }
                });
                $('#shops-accordion>li').addClass('d-none');
                $('#shops-accordion>li[data-city="'+$this.data('city')+'"]').removeClass('d-none');
            }
            return false;
        });

        $('#shops-accordion .open-the-map__link').on('click', function(){
            const $this = $(this);
            if(!$this.hasClass('map-inited')){
                $.each(window.mapObjectsArr, function(ind, el){
                    if(el.shopId == $this.data('shopid')){
                        let shopMap = new ymaps.Map('map-analog-'+el.shopId, {
                            center: el.coords,
                            zoom: 9,
                            controls: [
                                'zoomControl',
                            ]
                        });
                        let shopMapGeoObjects = new ymaps.GeoObjectCollection({}, {
                            preset: "islands#redCircleIcon",
                            strokeWidth: 4,
                            geodesic: true
                        });
                        let placemark = new ymaps.Placemark(el.coords, el.params[0], el.params[1]);

                        shopMapGeoObjects.add(placemark);
                        shopMap.geoObjects.add(shopMapGeoObjects);
                        $this.addClass('map-inited');

                        return false;
                    }
                });
            }
        })
    });
</script>


<div class="title_box">
    <h1 class="title">НАЙДИТЕ ВАШ САЛОН</h1>
</div>
<div class="map-of-stores">
    <h4 class="map-of-stores__title">Выберите город</h4>
    <ul class="menu-city">
        <li class="menu-city__item"><a data-city="all" href="#" class="menu-city__link active">Все Салоны</a></li>
        <? foreach($arResult['SHOPS'] as $CITY=>$SHOPS){ ?>
            <li class="menu-city__item"><a data-city="<?=$CITY?>" href="#" class="menu-city__link"><?=$CITY?></a></li>
        <? } ?>
    </ul>

    <div id="map-of-stores" class="map-of-stores__map"></div>

    <ul id="shops-accordion" class="shops-list">
        <? foreach($arResult['SHOPS'] as $CITY=>$SHOPS){
            foreach ($SHOPS as $SHOP){ ?>
                <li data-city="<?=$CITY?>" class="shop-item" <?/*data-toggle="collapse" data-target="#collapse-id<?=$SHOP['ID']?>" aria-expanded="false" aria-controls="collapse-id<?=$SHOP['ID']?>"*/?>><!-- collapse-id + ID элемента -->
                    <div class="shop-item__container">
                        <div class="shop-item__content">
                            <div class="shop-item__name">
                                <?=$SHOP['NAME']?>
                                <? if($SHOP['ICON']){ ?>
                                    <?if ($SHOP['ICON_TOOLTIP']):?>
                                        <div class="shop-item__image-tooltip">
                                            <img class="shop-icon" src="<?=$SHOP['ICON']?>" />
                                            <div class="shop-tooltip"><?=$SHOP['ICON_TOOLTIP']?></div>
                                        </div>
                                    <?else:?>
                                        <img class="shop-icon" src="<?=$SHOP['ICON']?>" />
                                    <?endif?>
                                <? } ?>
                                <? if($SHOP['ICON_S']){ ?>
                                    <?if ($SHOP['ICON_TOOLTIP_S']):?>
                                        <div class="shop-item__image-tooltip">
                                            <img class="shop-icon" src="<?=$SHOP['ICON_S']?>" />
                                            <div class="shop-tooltip"><?=$SHOP['ICON_TOOLTIP_S']?></div>
                                        </div>
                                    <?else:?>
                                        <img class="shop-icon" src="<?=$SHOP['ICON_S']?>" />
                                    <?endif?>
                                <? } ?>
                            </div>
                            <div class="shop-item__desc"><?=$SHOP['PROPERTY_MEBEL_SALON_VALUE']?></div>
                            <div class="shop-item__adress"><?=$SHOP['PROPERTY_ADRES_VALUE']?></div>
                            <? if($SHOP['IMAGES']){ ?>
                                <div class="shop-item__slider">
                                    <div id="carousel-shop-id99<?=$SHOP['ID']?>" class="carousel slide" data-ride="carousel"><!-- carousel-shop-id + ID элемента -->
                                        <ol class="carousel-indicators">
                                            <? foreach($SHOP['IMAGES'] as $i=>$img){ ?>
                                                <li data-target="#carousel-shop-id99<?=$SHOP['ID']?>" data-slide-to="<?=$i?>" <?=!$i? 'class="active"': ''?>></li><!-- carousel-shop-id + ID элемента -->
                                            <? } ?>
                                        </ol>
                                        <div class="carousel-inner">
                                            <? foreach($SHOP['IMAGES'] as $i=>$img){ ?>
                                                <div class="carousel-item <?=!$i? 'active': ''?>">
                                                    <img src="<?=$img?>" class="d-block w-100" alt="<?=$SHOP['NAME']?>">
                                                </div>
                                            <? } ?>
                                        </div>
                                        </a>
                                    </div>
                                </div>
                            <? } ?>
                            <? if($SHOP['DOP_LINKS']){ ?>
                                <div style="margin-top: 10px;">
                                    <? foreach($SHOP['DOP_LINKS'] as $link){ ?>
                                        <div><?=$link?></div>
                                    <? } ?>
                                </div>
                            <? } ?>
                        </div>
                        <div class="shop-item__contact">
                            <div class="shop-item__small-block">
                                <div class="shop-item__title">Режим работы:</div>
                                <div class="shop-item__text"><?=$SHOP['PROPERTY_VREMYA_RABOTY_VALUE']?></div>
                                <div class="shop-item__title">Телефон:</div>
                                <div class="shop-item__text"><a href="tel:<?=$SHOP['PROPERTY_TEL_VALUE']?>"><?=$SHOP['PROPERTY_TEL_VALUE']?></a></div>
                                <div class="shop-item__title">E-mail:</div>
                                <div class="shop-item__text"><a href="mailto:<?=$SHOP['PROPERTY_EMAIL_VALUE']?>"><?=$SHOP['PROPERTY_EMAIL_VALUE']?></a></div>
                            </div>
                        </div>
                        <div class="shop-item__note">
                            <div class="shop-item__small-block">
                                <div class="shop-item__title">Принимаем к оплате:</div>
                                <div class="shop-item__text">Наличные, Банковские карты</div>
                                <? if($SHOP['PROD_LINK']){ ?>
                                    <a href="<?=$SHOP['DETAIL_PAGE_URL']?>#shop-discount-prod-list" class="btn btn_discount btn-block">Товары салона в распродаже</a>
                                <? } ?>
                            </div>

                        </div>
                        <div class="open-the-map shop-item__open-the-map">
                            <a data-shopid="<?=$SHOP['ID']?>" class="open-the-map__link" href="#" data-toggle="collapse" data-target="#collapse-id<?=$SHOP['ID']?>" aria-expanded="true" aria-controls="collapse-id<?=$SHOP['ID']?>"><!-- collapse-id + ID элемента -->
                                <img class="open-the-map__icon" src="<?=$this->GetFolder()?>/img/map-point.svg" alt="">
                                <span class="open-the-map__text">Посмотреть на карте</span>
                            </a>
                        </div>
                        <div class="shop-item__more">
                            <div class="shop-item__small-block">
                                <a href="<?=$SHOP['DETAIL_PAGE_URL']?>" class="btn btn-themes btn-block d-none d-sm-block">Подробнее о салоне</a>
                                <a href="<?=$SHOP['DETAIL_PAGE_URL']?>" class="btn btn-link btn-block d-block d-sm-none">Подробнее о салоне</a>
                            </div>
                        </div>
                        <div class="shop-item__map collapse" id="collapse-id<?=$SHOP['ID']?>" aria-labelledby="heading-id<?=$SHOP['ID']?>" data-parent="#shops-accordion"><!-- collapse-id + ID элемента -->
                            <div id="map-analog-<?=$SHOP['ID']?>" class="map-analog"></div> <!-- Заменить картой -->
                        </div>
                    </div>
                </li>
            <? }
        } ?>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
</script>
