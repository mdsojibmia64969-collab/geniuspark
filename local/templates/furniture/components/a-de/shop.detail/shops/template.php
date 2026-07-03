<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>
<?
$this->setFrameMode(true);
?>
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU&amp;apikey=a9806022-bb7e-4cee-ab69-7a31e58be687" type="text/javascript"></script>

<div class="title_box">
    <h1 class="title">
        <?=$arResult['SHOP']['NAME']?>
        <? if($arResult['SHOP']['ICON']){ ?>
            <?if ($arResult['SHOP']['ICON_TOOLTIP']):?>
                <div class="shop-item__image-tooltip detail">
                    <img class="shop-icon" src="<?=$arResult['SHOP']['ICON']?>" />
                    <div class="shop-tooltip"><?=$arResult['SHOP']['ICON_TOOLTIP']?></div>
                </div>
            <?else:?>
                <img class="shop-icon" src="<?=$arResult['SHOP']['ICON']?>" />
            <?endif?>
        <? } ?>
        <? if($arResult['SHOP']['ICON_S']){ ?>
            <?if ($arResult['SHOP']['ICON_TOOLTIP_S']):?>
                <div class="shop-item__image-tooltip detail">
                    <img class="shop-icon" src="<?=$arResult['SHOP']['ICON_S']?>" />
                    <div class="shop-tooltip"><?=$arResult['SHOP']['ICON_TOOLTIP_S']?></div>
                </div>
            <?else:?>
                <img class="shop-icon" src="<?=$arResult['SHOP']['ICON_S']?>" />
            <?endif?>
        <? } ?>
    </h1>
</div>
<div class="shop-detal">
    <div class="shop-detal__desc"><?=$arResult['SHOP']['PROPERTY_MEBEL_SALON_VALUE']?></div>
    <dl class="shop-detal__contacts">
        <dt class="shop-detal__contact-title">Адрес:</dt>
        <dd class="shop-detal__contact-text"><?=$arResult['SHOP']['PROPERTY_ADRES_VALUE']?></dd>
        <dt class="shop-detal__contact-title">Режим работы:</dt>
        <dd class="shop-detal__contact-text"><?=$arResult['SHOP']['PROPERTY_VREMYA_RABOTY_VALUE']?></dd>
        <dt class="shop-detal__contact-title">Телефон:</dt>
        <dd class="shop-detal__contact-text"><a href="tel:<?=$arResult['SHOP']['PROPERTY_TEL_VALUE']?>"><?=$arResult['SHOP']['PROPERTY_TEL_VALUE']?></a></dd>
        <dt class="shop-detal__contact-title">E-mail:</dt>
        <dd class="shop-detal__contact-text"><a href="mailto:<?=$arResult['SHOP']['PROPERTY_EMAIL_VALUE']?>"><?=$arResult['SHOP']['PROPERTY_EMAIL_VALUE']?></a></dd>
        <dt class="shop-detal__contact-title">Принимаем к оплате:</dt>
        <dd class="shop-detal__contact-text">Наличные, Банковские карты</dd>
        <? if($arResult['SHOP']['PROD_LINK']){ ?>
            <div class="btn-discount-block"><a href="#shop-discount-prod-list" class="btn btn_discount btn-block">Товары салона в распродаже</a></div>
        <? } ?>
        <? if($arResult['SHOP']['DETAIL_TEXT']){ ?>
            <br><div class="shop-detal__desc"><?=$arResult['SHOP']['DETAIL_TEXT']?></div>
        <? } ?>
    </dl>
    


    <? if($arResult['SHOP']['IMAGES']){ ?>
        <div class="shop-detal__slider">
            <div id="carousel-shop-id<?=$arResult['SHOP']['ID']?>" class="carousel slide" data-ride="carousel"><!-- carousel-shop-id + ID элемента -->
                <ol class="carousel-indicators">
                    <? foreach($arResult['SHOP']['IMAGES'] as $i=>$img){ ?>
                        <li data-target="#carousel-shop-id<?=$arResult['SHOP']['ID']?>" data-slide-to="<?=$i?>" <?=!$i? 'class="active"': ''?>></li><!-- carousel-shop-id + ID элемента -->
                    <? } ?>
                </ol>
                <div class="carousel-inner">
                    <? foreach($arResult['SHOP']['IMAGES'] as $i=>$img){ ?>
                        <div class="carousel-item <?=!$i? 'active': ''?>">
                            <img src="<?=$img?>" class="d-block w-100" alt="<?=$arResult['SHOP']['NAME']?>">
                        </div>
                    <? } ?>
                </div>
                <a class="carousel-control-prev" href="#carousel-shop-id<?=$arResult['SHOP']['ID']?>" role="button" data-slide="prev"><!-- carousel-shop-id + ID элемента -->
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carousel-shop-id<?=$arResult['SHOP']['ID']?>" role="button" data-slide="next"><!-- carousel-shop-id + ID элемента -->
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    <? } ?>
    <div class="shop-detal__map">
        <div id="shop-map" class="map-analog_shop"></div> <!-- Заменить картой -->
    </div>
</div>
<div id="shop-discount-prod-list"></div>
    <?
        global $arrFilterDiscount;
        $arrFilterDiscount = array("PROPERTY_367_VALUE"=> $arResult['SHOP']['ID']);
        ?>
        <?$APPLICATION->IncludeComponent(
                "bitrix:catalog.section", 
                "discount-list", 
                array(
                    "ACTION_VARIABLE" => "action",
                    "ADD_PICT_PROP" => "-",
                    "ADD_PROPERTIES_TO_BASKET" => "Y",
                    "ADD_SECTIONS_CHAIN" => "N",
                    "ADD_TO_BASKET_ACTION" => "ADD",
                    "AJAX_MODE" => "N",
                    "AJAX_OPTION_ADDITIONAL" => "",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "BACKGROUND_IMAGE" => "-",
                    "BASKET_URL" => "/personal/basket.php",
                    "BROWSER_TITLE" => "-",
                    "CACHE_FILTER" => "N",
                    "CACHE_GROUPS" => "Y",
                    "CACHE_TIME" => "36000000",
                    "CACHE_TYPE" => "A",
                    "COMPATIBLE_MODE" => "Y",
                    "CONVERT_CURRENCY" => "N",
                    "CUSTOM_FILTER" => "{\"CLASS_ID\":\"CondGroup\",\"DATA\":{\"All\":\"AND\",\"True\":\"True\"},\"CHILDREN\":[]}",
                    "DETAIL_URL" => "/discount/#SECTION_CODE_PATH#/#ELEMENT_CODE#/",
                    "DISABLE_INIT_JS_IN_COMPONENT" => "N",
                    "DISPLAY_BOTTOM_PAGER" => "N",
                    "DISPLAY_COMPARE" => "N",
                    "DISPLAY_TOP_PAGER" => "N",
                    "ELEMENT_SORT_FIELD" => "sort",
                    "ELEMENT_SORT_FIELD2" => "id",
                    "ELEMENT_SORT_ORDER" => "asc",
                    "ELEMENT_SORT_ORDER2" => "desc",
                    "ENLARGE_PRODUCT" => "STRICT",
                    "FILTER_NAME" => "arrFilterDiscount",
                    "HIDE_NOT_AVAILABLE" => "N",
                    "HIDE_NOT_AVAILABLE_OFFERS" => "N",
                    "IBLOCK_ID" => "45",
                    "IBLOCK_TYPE" => "catalog",
                    "INCLUDE_SUBSECTIONS" => "Y",
                    "LABEL_PROP" => array(
                    ),
                    "LAZY_LOAD" => "N",
                    "LINE_ELEMENT_COUNT" => "4",
                    "LOAD_ON_SCROLL" => "N",
                    "MESSAGE_404" => "",
                    "MESS_BTN_ADD_TO_BASKET" => "В корзину",
                    "MESS_BTN_BUY" => "Купить",
                    "MESS_BTN_DETAIL" => "Подробнее",
                    "MESS_BTN_LAZY_LOAD" => "Показать ещё",
                    "MESS_BTN_SUBSCRIBE" => "Подписаться",
                    "MESS_NOT_AVAILABLE" => "Нет в наличии",
                    "META_DESCRIPTION" => "-",
                    "META_KEYWORDS" => "-",
                    "OFFERS_LIMIT" => "5",
                    "PAGER_BASE_LINK_ENABLE" => "N",
                    "PAGER_DESC_NUMBERING" => "N",
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
                    "PAGER_SHOW_ALL" => "N",
                    "PAGER_SHOW_ALWAYS" => "N",
                    "PAGER_TEMPLATE" => ".default",
                    "PAGER_TITLE" => "Товары",
                    "PAGE_ELEMENT_COUNT" => "20",
                    "PARTIAL_PRODUCT_PROPERTIES" => "N",
                    "PRICE_CODE" => array(
                        "BASE"
                    ),
                    "PRICE_VAT_INCLUDE" => "Y",
                    "PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons",
                    "PRODUCT_ID_VARIABLE" => "id",
                    "PRODUCT_PROPS_VARIABLE" => "prop",
                    "PRODUCT_QUANTITY_VARIABLE" => "quantity",
                    "PRODUCT_ROW_VARIANTS" => "[{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false},{'VARIANT':'2','BIG_DATA':false}]",
                    "PRODUCT_SUBSCRIPTION" => "Y",
                    "PROP_1" => "",
                    "PROP_2" => "",
                    "PROP_3" => "",
                    "PROP_4" => "",
                    "PROP_5" => "",
                    "RCM_PROD_ID" => $_REQUEST["PRODUCT_ID"],
                    "RCM_TYPE" => "personal",
                    "SECTION_CODE" => "",
                    "SECTION_ID" => "",
                    "SECTION_ID_VARIABLE" => "SECTION_ID",
                    "SECTION_URL" => "/discount/#SECTION_CODE_PATH#/",
                    "SECTION_USER_FIELDS" => array(
                        0 => "",
                        1 => "",
                    ),
                    "SEF_MODE" => "N",
                    "SET_BROWSER_TITLE" => "N",
                    "SET_LAST_MODIFIED" => "N",
                    "SET_META_DESCRIPTION" => "N",
                    "SET_META_KEYWORDS" => "N",
                    "SET_STATUS_404" => "N",
                    "SET_TITLE" => "N",
                    "SHOW_404" => "N",
                    "SHOW_ALL_WO_SECTION" => "N",
                    "SHOW_CLOSE_POPUP" => "N",
                    "SHOW_DISCOUNT_PERCENT" => "Y",
                    "SHOW_FROM_SECTION" => "N",
                    "SHOW_MAX_QUANTITY" => "N",
                    "SHOW_OLD_PRICE" => "Y",
                    "SHOW_PRICE_COUNT" => "1",
                    "SHOW_SLIDER" => "Y",
                    "SLIDER_INTERVAL" => "3000",
                    "SLIDER_PROGRESS" => "N",
                    "TEMPLATE_THEME" => "blue",
                    "TITLE_BOX" => "",
                    "USE_ENHANCED_ECOMMERCE" => "N",
                    "USE_MAIN_ELEMENT_SECTION" => "N",
                    "USE_PRICE_COUNT" => "N",
                    "USE_PRODUCT_QUANTITY" => "N",
                    "COMPONENT_TEMPLATE" => "discount-list"
                ),
                false
            );?>

<div class="all-shops-button-list">
    <a class="new-btn new-btn_arrow-l" href="/shops/">К списку салонов</a>
</div>
<script>
    ymaps.ready(function () {
        window.mapOfStores = new ymaps.Map('shop-map', {
            center: [<?=$arResult['SHOP']['PROPERTY_COORDS_VALUE']?>],
            zoom: 9,
            controls: [
                'zoomControl',
            ]
        });

        window.mapObjectsArr = [];

        window.myGeoObjects = new ymaps.GeoObjectCollection({}, {
            preset: "islands#redCircleIcon",
            strokeWidth: 4,
            geodesic: true
        });

        try {
            const myPlacemark = new ymaps.Placemark([<?=$arResult['SHOP']['PROPERTY_COORDS_VALUE']?>], {
                balloonContent: '<div class="list-item__pay in-map">\n' +
                    '<div class="name">\n' +
                    '    <div>\n' +
                    '        <b><?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['NAME'])?></b>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        <?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_MEBEL_SALON_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        <?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_ADRES_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        Режим работы: <?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_VREMYA_RABOTY_VALUE'])?>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        E-mail: <a href="mailto:<?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_EMAIL_VALUE'])?>"><?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_EMAIL_VALUE'])?></a>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '<div>\n' +
                    '    <div>\n' +
                    '        Тел.: <a href="tel:<?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_TEL_VALUE'])?>"><?=str_replace(['\'', '\\', "\n", "\r"], '', $arResult['SHOP']['PROPERTY_TEL_VALUE'])?></a>\n' +
                    '    </div>\n' +
                    '</div>\n' +
                    '</div>',
                hideIcon: false
            }, {
                hideIconOnBalloonOpen: true,
                iconLayout: 'default#image',
                iconImageHref: '<?=$this->GetFolder()?>/img/new_icon.png',
                iconImageSize: [57, 69],
                iconImageOffset:[-23, -68]
            });

            window.myGeoObjects.add(myPlacemark);
            // window.myMap_map2.geoObjects.add(myPlacemark);


        } catch (e) {}

        window.mapOfStores.geoObjects.add(window.myGeoObjects);
    });
</script>



<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
</script>
