<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CatalogSectionComponent $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 * @var string $templateFolder
 */

$this->addExternalJs($templateFolder.'/lazyload.min.js');

$this->setFrameMode(true);

$templateLibrary = array('popup', 'fx');
$currencyList = '';

if (!empty($arResult['CURRENCIES']))
{
    $templateLibrary[] = 'currency';
    $currencyList = CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true);
}

$templateData = array(
    'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
    'TEMPLATE_LIBRARY' => $templateLibrary,
    'CURRENCIES' => $currencyList,
    'ITEM' => array(
        'ID' => $arResult['ID'],
        'IBLOCK_ID' => $arResult['IBLOCK_ID'],
        'OFFERS_SELECTED' => $arResult['OFFERS_SELECTED'],
        'JS_OFFERS' => $arResult['JS_OFFERS']
    )
);
unset($currencyList, $templateLibrary);

$mainId = $this->GetEditAreaId($arResult['ID']);
$itemIds = array(
    'ID' => $mainId,
    'DISCOUNT_PERCENT_ID' => $mainId.'_dsc_pict',
    'STICKER_ID' => $mainId.'_sticker',
    'BIG_SLIDER_ID' => $mainId.'_big_slider',
    'BIG_IMG_CONT_ID' => $mainId.'_bigimg_cont',
    'SLIDER_CONT_ID' => $mainId.'_slider_cont',
    'OLD_PRICE_ID' => $mainId.'_old_price',
    'PRICE_ID' => $mainId.'_price',
    'DISCOUNT_PRICE_ID' => $mainId.'_price_discount',
    'PRICE_TOTAL' => $mainId.'_price_total',
    'SLIDER_CONT_OF_ID' => $mainId.'_slider_cont_',
    'QUANTITY_ID' => $mainId.'_quantity',
    'QUANTITY_DOWN_ID' => $mainId.'_quant_down',
    'QUANTITY_UP_ID' => $mainId.'_quant_up',
    'QUANTITY_MEASURE' => $mainId.'_quant_measure',
    'QUANTITY_LIMIT' => $mainId.'_quant_limit',
    'BUY_LINK' => $mainId.'_buy_link',
    'ADD_BASKET_LINK' => $mainId.'_add_basket_link',
    'BASKET_ACTIONS_ID' => $mainId.'_basket_actions',
    'NOT_AVAILABLE_MESS' => $mainId.'_not_avail',
    'COMPARE_LINK' => $mainId.'_compare_link',
    'TREE_ID' => $mainId.'_skudiv',
    'DISPLAY_PROP_DIV' => $mainId.'_sku_prop',
    'DISPLAY_MAIN_PROP_DIV' => $mainId.'_main_sku_prop',
    'OFFER_GROUP' => $mainId.'_set_group_',
    'BASKET_PROP_DIV' => $mainId.'_basket_prop',
    'SUBSCRIBE_LINK' => $mainId.'_subscribe',
    'TABS_ID' => $mainId.'_tabs',
    'TAB_CONTAINERS_ID' => $mainId.'_tab_containers',
    'SMALL_CARD_PANEL_ID' => $mainId.'_small_card_panel',
    'TABS_PANEL_ID' => $mainId.'_tabs_panel',
    'CUSTOM_AVAIL_ID' => $mainId.'_custom_avail',
    'LINK_MORE_COLOR' => $mainId.'_link_more_color',
    'DESCRIPTION_ID' => $mainId.'_description',
    'BUILD_PRICE' => $mainId.'_build_price',
);
$obName = $templateData['JS_OBJ'] = 'ob'.preg_replace('/[^a-zA-Z0-9_]/', 'x', $mainId);
$name = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_PAGE_TITLE']
    : $arResult['NAME'];
$title = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_TITLE'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_TITLE']
    : $arResult['NAME'];
$alt = !empty($arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_ALT'])
    ? $arResult['IPROPERTY_VALUES']['ELEMENT_DETAIL_PICTURE_FILE_ALT']
    : $arResult['NAME'];

$haveOffers = !empty($arResult['OFFERS']);
if ($haveOffers)
{
    $actualItem = isset($arResult['OFFERS'][$arResult['OFFERS_SELECTED']])
        ? $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]
        : reset($arResult['OFFERS']);
    $showSliderControls = false;

    foreach ($arResult['OFFERS'] as $offer)
    {
        if ($offer['MORE_PHOTO_COUNT'] >= 1)
        {
            $showSliderControls = true;
            break;
        }
    }
}
else
{
    $actualItem = $arResult;
    $showSliderControls = $arResult['MORE_PHOTO_COUNT'] >= 1;
}

$skuProps = array();
$price = $actualItem['ITEM_PRICES'][$actualItem['ITEM_PRICE_SELECTED']];



$measureRatio = $actualItem['ITEM_MEASURE_RATIOS'][$actualItem['ITEM_MEASURE_RATIO_SELECTED']]['RATIO'];
$showDiscount = $price['PERCENT'] > 0;

if ($arParams['SHOW_SKU_DESCRIPTION'] === 'Y')
{
    $skuDescription = false;
    foreach ($arResult['OFFERS'] as $offer)
    {
        if ($offer['DETAIL_TEXT'] != '' || $offer['PREVIEW_TEXT'] != '')
        {
            $skuDescription = true;
            break;
        }
    }
    $showDescription = $skuDescription || !empty($arResult['PREVIEW_TEXT']) || !empty($arResult['DETAIL_TEXT']);
}
else
{
    $showDescription = !empty($arResult['PREVIEW_TEXT']) || !empty($arResult['DETAIL_TEXT']);
}

$showDescription = !empty($arResult['PREVIEW_TEXT']) || !empty($arResult['DETAIL_TEXT']);
$showBuyBtn = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION']);
$buyButtonClassName = in_array('BUY', $arParams['ADD_TO_BASKET_ACTION_PRIMARY']) ? 'btn-primary' : 'btn-link';
$showAddBtn = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION']);
$showButtonClassName = in_array('ADD', $arParams['ADD_TO_BASKET_ACTION_PRIMARY']) ? 'btn-primary' : 'btn-link';
$showSubscribe = $arParams['PRODUCT_SUBSCRIPTION'] === 'Y' && ($arResult['PRODUCT']['SUBSCRIBE'] === 'Y' || $haveOffers);
$showDetailBtnLink = false;
if($arResult['NABOR_FAST'])
{
    if($arResult['NABOR_FAST']['SUM'])
    {
        $price['PRINT_RATIO_PRICE'] =  Loc::getMessage('K_PRICE_FROM_NABOR').CCurrencyLang::CurrencyFormat($arResult['NABOR_FAST']['SUM']['PRICE'],$price['CURRENCY']);

        if($arResult['NABOR_FAST']['SUM']['OLD_PRICE'] > $arResult['NABOR_FAST']['SUM']['PRICE'])
        {
            $price['PRINT_RATIO_BASE_PRICE'] =  Loc::getMessage('K_PRICE_FROM_NABOR').CCurrencyLang::CurrencyFormat($arResult['NABOR_FAST']['SUM']['OLD_PRICE'],$price['CURRENCY']);
        }
    }else{
        $price['PRINT_RATIO_PRICE'] =  Loc::getMessage('K_PRICE_FROM_NABOR').CCurrencyLang::CurrencyFormat($price['PRICE'],$price['CURRENCY']);

        if($price['BASE_PRICE'] > $price['PRICE'])
        {
            $price['PRINT_RATIO_BASE_PRICE'] =  Loc::getMessage('K_PRICE_FROM_NABOR').CCurrencyLang::CurrencyFormat($price['BASE_PRICE'],$price['CURRENCY']);
        }
    }
    $showBuyBtn = false;
    $showAddBtn = false;
    $showDetailBtnLink = true;
}


$arParams['MESS_BTN_BUY'] = $arParams['MESS_BTN_BUY'] ?: Loc::getMessage('CT_BCE_CATALOG_BUY');
$arParams['MESS_BTN_ADD_TO_BASKET'] = $arParams['MESS_BTN_ADD_TO_BASKET'] ?: Loc::getMessage('CT_BCE_CATALOG_ADD');
$arParams['MESS_NOT_AVAILABLE'] = $arParams['MESS_NOT_AVAILABLE'] ?: Loc::getMessage('CT_BCE_CATALOG_NOT_AVAILABLE');
$arParams['MESS_BTN_COMPARE'] = $arParams['MESS_BTN_COMPARE'] ?: Loc::getMessage('CT_BCE_CATALOG_COMPARE');
$arParams['MESS_PRICE_RANGES_TITLE'] = $arParams['MESS_PRICE_RANGES_TITLE'] ?: Loc::getMessage('CT_BCE_CATALOG_PRICE_RANGES_TITLE');
$arParams['MESS_DESCRIPTION_TAB'] = $arParams['MESS_DESCRIPTION_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_DESCRIPTION_TAB');
$arParams['MESS_PROPERTIES_TAB'] = $arParams['MESS_PROPERTIES_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_PROPERTIES_TAB');
$arParams['MESS_COMMENTS_TAB'] = $arParams['MESS_COMMENTS_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_COMMENTS_TAB');
//
$arParams['MESS_K_STORAGE_TAB'] = $arParams['MESS_K_STORAGE_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_K_STORAGE_TAB');
$arParams['MESS_K_SERVICE_TAB'] = $arParams['MESS_K_SERVICE_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_K_SERVICE_TAB');
$arParams['MESS_K_ADVICE_TAB'] = $arParams['MESS_K_ADVICE_TAB'] ?: Loc::getMessage('CT_BCE_CATALOG_K_ADVICE_TAB');
//
$arParams['MESS_SHOW_MAX_QUANTITY'] = $arParams['MESS_SHOW_MAX_QUANTITY'] ?: Loc::getMessage('CT_BCE_CATALOG_SHOW_MAX_QUANTITY');
$arParams['MESS_RELATIVE_QUANTITY_MANY'] = $arParams['MESS_RELATIVE_QUANTITY_MANY'] ?: Loc::getMessage('CT_BCE_CATALOG_RELATIVE_QUANTITY_MANY');
$arParams['MESS_RELATIVE_QUANTITY_FEW'] = $arParams['MESS_RELATIVE_QUANTITY_FEW'] ?: Loc::getMessage('CT_BCE_CATALOG_RELATIVE_QUANTITY_FEW');

$positionClassMap = array(
    'left' => 'product-item-detail-label-left',
    'center' => 'product-item-detail-label-center',
    'right' => 'product-item-detail-label-right',
    'bottom' => 'product-item-detail-label-bottom',
    'middle' => 'product-item-detail-label-middle',
    'top' => 'product-item-detail-label-top'
);

$discountPositionClass = 'product-item-label-big';
if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y' && !empty($arParams['DISCOUNT_PERCENT_POSITION']))
{
    foreach (explode('-', $arParams['DISCOUNT_PERCENT_POSITION']) as $pos)
    {
        $discountPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
    }
}

$labelPositionClass = 'product-item-label-big';
if (!empty($arParams['LABEL_PROP_POSITION']))
{
    foreach (explode('-', $arParams['LABEL_PROP_POSITION']) as $pos)
    {
        $labelPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
    }
}
//print_r($arResult);
$activeStores = CCatalogStore::GetList(array(), array("ACTIVE" => "Y"), array(), false, array());

if($arResult['CRM_TKANI']){
    $price['PRINT_RATIO_PRICE'] = $arResult['CRM_TKANI'][0]['PRICE'];
    $price['PRINT_RATIO_PRICE'] = SaleFormatCurrency($price['PRINT_RATIO_PRICE'], 'RUB');

    if($arResult['CRM_TKANI'][0]['PRICE'] != $arResult['CRM_TKANI'][0]['BASE_PRICE']){
        $price['PRINT_RATIO_BASE_PRICE'] = SaleFormatCurrency($arResult['CRM_TKANI'][0]['BASE_PRICE'], 'RUB');
		if($arResult['NOMENKL_DISCOUNT_PERCENT']){
			$price['PERCENT'] = $arResult['NOMENKL_DISCOUNT_PERCENT'];
		}else{
        	$price['PERCENT'] = round((($arResult['CRM_TKANI'][0]['BASE_PRICE']-$arResult['CRM_TKANI'][0]['PRICE'])/$arResult['CRM_TKANI'][0]['BASE_PRICE']) * 100);
		}
    }
}

$isToOrder = $arResult['PROPERTIES']['TO_ORDER']['VALUE_XML_ID'] === 'Y';
$bxElementId = $itemIds['ID'];
?>
<?if($arResult['NABOR_FAST'])://is fast view and krayt nabor?>
    <style>
        .col-item-detail-available{
            display: none;
        }
    </style>
<?endif;?>
<div class="bx-catalog-element" id="<?=$itemIds['ID']?>" itemscope itemtype="http://schema.org/Product">
    <div class="bx-catalog-element-top">
        <div class="w1200">
            <?
            if ($arParams['DISPLAY_NAME'] === 'Y')
            {
                ?>
                <div class="product_detal_name_wrapper">
                    <h1 data-entity="product-title" class="product_detal_name"><?=$name?></h1>
                    <div class="product_card-flags <?=$labelPositionClass?>" id="<?=$itemIds['STICKER_ID']?>"
                        <?=(!$arResult['LABEL'] ? 'style="display: none;"' : '' )?>>
                        <?
                        if ($arResult['LABEL'] && !empty($arResult['LABEL_ARRAY_VALUE']))
                        {
                            foreach ($arResult['LABEL_ARRAY_VALUE'] as $code => $value)
                            {
                                ?>
                                <div class="flag-item <?= strtolower($code); ?><?=(!isset($arParams['LABEL_PROP_MOBILE'][$code]) ? ' hidden-xs' : '')?>">
                                    <span title="<?=$value?>"><?=$value?></span>
                                </div>
                                <?
                            }
                        }
                        ?>
                    </div>
                </div>
                <?
            }
            ?>
            <?if(!empty($arResult['ARTICLE'])) {?>
                <div class="bx-catalog-element-article">
                    <span><?=Loc::getMessage('K_PROPERT_ARTICLE_TITLE');?>:</span> <span><?=$arResult['ARTICLE']?></span>
                </div>
            <?}?>
            <div class="row wrapper_detal_top_card">
                <div class="col-xl-9 col-lg-12 col-md-12 col-sm-12 detail_card_main_info">
                    <div class="product-item-detail-slider-container" id="<?=$itemIds['BIG_SLIDER_ID']?>">
                        <span class="product-item-detail-slider-close" data-entity="close-popup"></span>
                        <div class="product-item-detail-slider-block<?
                        echo ($arParams['IMAGE_RESOLUTION'] === ' 1by1' ? ' product-item-detail-slider-block-square' : '')?>"
                             data-entity="images-slider-block">
                                <span class="product-item-detail-slider-left" data-entity="slider-control-left" style="display: none;"></span>
                                <span class="product-item-detail-slider-right" data-entity="slider-control-right" style="display: none;"></span>

                            <div class="product-item-detail-slider-images-container embed-responsive embed-responsive-16by9" data-entity="images-container">


                                <?
                                if (!empty($actualItem['MORE_PHOTO']))
                                {
                                    foreach ($actualItem['MORE_PHOTO'] as $key => $photo)
                                    {
                                        $resizeWebpImage = Pict::getResizeWebpSrc($photo['ID'], $photo['WIDTH'], $photo['HEIGHT'], true, 95);
                                        if (mb_strlen($resizeWebpImage) > 1) {
                                            $photo['SRC'] = $resizeWebpImage;
                                        }
                                        ?>
                                        <div class="overflow-container-slider-image">
                                            <div class="product-item-detail-slider-image<?=($key == 0 ? ' active' : '')?>" data-entity="image" data-id="<?=$photo['ID']?>">
                                                <img data-src="<?=$photo['SRC']?>"
                                                    src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII="
                                                     alt="<?=$alt?>"
                                                     title="<?=$title?>"<?=($key == 0 ? ' itemprop="image"' : '')?>
                                                     class="embed-responsive-item lazyload">
                                            </div>
                                        </div>
                                        <?
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <?
                        if ($showSliderControls)
                        {
                            if ($haveOffers)
                            {
                                foreach ($arResult['OFFERS'] as $keyOffer => $offer)
                                {
                                    if (!isset($offer['MORE_PHOTO_COUNT']) || $offer['MORE_PHOTO_COUNT'] <= 0)
                                        continue;

                                    $strVisible = $arResult['OFFERS_SELECTED'] == $keyOffer ? '' : 'none';
                                    ?>
                                    <div class="product-item-detail-slider-controls-block<?=($offer['MORE_PHOTO_COUNT'] < 5 ? ' no-carousel' : '');?>"
                                         id="<?=$itemIds['SLIDER_CONT_OF_ID'].$offer['ID']?>" style="display: <?=$strVisible?>;">
                                        <div class="owl-carousel">
                                            <?
                                            foreach ($offer['MORE_PHOTO'] as $keyPhoto => $photo)
                                            {
                                                $resizeWebpImage = Pict::getResizeWebpSrc($photo['ID'], 100, 100, true, 90);
                                                if (mb_strlen($resizeWebpImage) > 1) {
                                                    $photo['SRC'] = $resizeWebpImage;
                                                }
                                                ?>
                                                <div class="product-item-detail-slider-controls-image<?=($keyPhoto == 0 ? ' active' : '')?>"
                                                     data-entity="slider-control" data-value="<?=$offer['ID'].'_'.$photo['ID']?>">
                                                    <div class="product-item-detail-slider-controls-image-wrp embed-responsive">
                                                        <img
                                                            data-src="<?=$photo['SRC']?>"
                                                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII="
                                                             class="embed-responsive-item lazyload"
                                                        >
                                                    </div>
                                                </div>
                                                <?
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?
                                }
                            }
                            else
                            {
                                ?>
                                <div class="product-item-detail-slider-controls-block<?=($actualItem['MORE_PHOTO'] < 5 ? ' no-carousel' : '');?>" id="<?=$itemIds['SLIDER_CONT_ID']?>">
                                    <?
                                    if (!empty($actualItem['MORE_PHOTO']))
                                    {
                                        ?>
                                        <div class="owl-carousel">
                                            <?
                                            foreach ($actualItem['MORE_PHOTO'] as $key => $photo)
                                            {
                                                $resizeWebpImage = Pict::getResizeWebpSrc($photo['ID'], 100, 100, true, 90);
                                                if (mb_strlen($resizeWebpImage) > 1) {
                                                    $photo['SRC'] = $resizeWebpImage;
                                                }
                                                ?>
                                                <div class="product-item-detail-slider-controls-image<?=($key == 0 ? ' active' : '')?>"
                                                     data-entity="slider-control" data-value="<?=$photo['ID']?>">
                                                    <div class="product-item-detail-slider-controls-image-wrp embed-responsive">
                                                        <img
                                                            data-src="<?=$photo['SRC']?>"
                                                            src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII="
                                                            class="embed-responsive-item lazyload"
                                                        >
                                                    </div>
                                                </div>
                                                <?
                                            }
                                            ?>
                                        </div>
                                        <?
                                    }
                                    ?>
                                </div>
                                <?
                            }
                        }
                        ?>
                    </div>
                    <div class="bx-catalog-element-bottom">
                        <?if ($arParams['IS_FAST_SHOW'] !=='Y'):?>
                            <div class="row">
                                <div class="col-12">
                                    <div class="product-item-detail-tabs-container">
                                        <div class="product-item-detail-tabs-wrp">
                                            <div class="product-item-detail-tabs-container">
                                                <ul class="product-item-detail-tabs-list nav nav-tabs" id="<?=$itemIds['TABS_ID']?>" role="tablist">
                                                    <?if($arResult['IS_NABOR']):?>
                                                        <li class="product-item-detail-tab nav-item col px-0">
                                                            <a class="product-item-detail-tab-link nav-link"
                                                               data-toggle="tab" href="#nabor-tab" id="nabor-tab-title" role="tab"
                                                               aria-controls="nabor-tab" aria-selected="true">
                                                                <span><?=Loc::getMessage('K_NABOR_TAB')?></span>
                                                            </a>
                                                        </li>
                                                    <?endif;?>
                                                    <?
                                                    if ($showDescription)
                                                    {
                                                        ?>
                                                        <li class="product-item-detail-tab nav-item col px-0">
                                                            <a class="product-item-detail-tab-link nav-link"
                                                               data-toggle="tab" href="#description" id="description-tab" role="tab"
                                                               aria-controls="description" aria-selected="true">
                                                                <span><?=$arParams['MESS_DESCRIPTION_TAB']?></span>
                                                            </a>
                                                        </li>
                                                        <?
                                                    }

                                                    if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS'])
                                                    {
                                                        ?>
                                                        <li class="product-item-detail-tab nav-item col px-0">
                                                            <a class="product-item-detail-tab-link nav-link"
                                                               data-toggle="tab" href="#properties" id="properties-tab" role="tab"
                                                               aria-controls="properties" aria-selected="false">
                                                                <span><?=$arParams['MESS_PROPERTIES_TAB']?></span>
                                                            </a>
                                                        </li>
                                                        <?
                                                    }

                                                    if ($arParams['USE_COMMENTS'] === 'Y')
                                                    {
                                                        ?>
                                                        <li class="product-item-detail-tab nav-item col px-0">
                                                            <a class="product-item-detail-tab-link nav-link"
                                                               data-toggle="tab" href="#comments" id="comments-tab" role="tab"
                                                               aria-controls="comments" aria-selected="false">
                                                                <span><?=$arParams['MESS_COMMENTS_TAB']?><span data-entity="comments-cnt"></span></span>
                                                            </a>
                                                        </li>
                                                        <?
                                                    }
                                                    ?>
                                                    <?if ($arResult['IS_NABOR'] == false && $arParams['USE_STORE'] === 'Y' && $activeStores && $arParams['SHOW_GENERAL_STORE_INFORMATION'] =='N'):?>
                                                        <li class="product-item-detail-tab nav-item col px-0">
                                                            <a class="product-item-detail-tab-link nav-link"
                                                               data-toggle="tab" href="#storage" id="storage-tab" role="tab"
                                                               aria-controls="storage" aria-selected="false">
                                                                <span><?=$arParams['MESS_K_STORAGE_TAB']?></span>
                                                            </a>
                                                        </li>
                                                    <?endif?>

                                                    <?if ($arResult['TABS']):?>
                                                        <? foreach ($arResult['TABS'] as $TAB):?>
                                                            <li class="product-item-detail-tab nav-item col px-0">
                                                                <a class="product-item-detail-tab-link nav-link"
                                                                   data-toggle="tab" href="#<?=$TAB['CODE']?>" id="<?=$TAB['CODE']?>-tab" role="tab"
                                                                   aria-controls="<?=$TAB['CODE']?>" aria-selected="false">
                                                                    <span><?=$TAB['PRINT_NAME']?></span>
                                                                </a>
                                                            </li>
                                                        <?endforeach;?>
                                                    <?endif;?>
                                                    <li class="product-item-detail-tab nav-item more_tabs">
                                                        <button class="more_tabs_btn">
                                                            <svg width="3" height="15" viewBox="0 0 3 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="#3D4158"/>
                                                                <circle opacity="0.8" cx="1.5" cy="7.5" r="1.5" fill="#3D4158"/>
                                                                <circle opacity="0.8" cx="1.5" cy="13.5" r="1.5" fill="#3D4158"/>
                                                            </svg>
                                                        </button>
                                                        <ul id="select_two_ul">

                                                        </ul>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-content" id="<?=$itemIds['TAB_CONTAINERS_ID']?>">
                                                <?if($arResult['IS_NABOR']):
                                                    include 'k_nabor.php';
                                                endif;?>
                                                <?
                                                if ($showDescription)
                                                {
                                                    ?>
                                                    <div class="product-item-detail-tab-content product-item-detail-tab-content-description tab-pane"
                                                         id="description" role="tabpanel" aria-labelledby="description-tab">
                                                        <div data-entity="tab-container" data-value="description"
                                                             itemprop="description" id="<?=$itemIds['DESCRIPTION_ID']?>">
                                                            <?
                                                            if (
                                                                $arResult['PREVIEW_TEXT'] != ''
                                                                && (
                                                                    $arParams['DISPLAY_PREVIEW_TEXT_MODE'] === 'S'
                                                                    || ($arParams['DISPLAY_PREVIEW_TEXT_MODE'] === 'E' && $arResult['DETAIL_TEXT'] == '')
                                                                )
                                                            )
                                                            {
                                                                echo $arResult['PREVIEW_TEXT_TYPE'] === 'html' ? $arResult['PREVIEW_TEXT'] : $arResult['PREVIEW_TEXT'];
                                                            }

                                                            if ($arResult['DETAIL_TEXT'] != '')
                                                            {
                                                                echo $arResult['DETAIL_TEXT_TYPE'] === 'html' ? $arResult['DETAIL_TEXT'] : $arResult['DETAIL_TEXT'];
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <?
                                                }

                                                if (!empty($arResult['DISPLAY_PROPERTIES']) || $arResult['SHOW_OFFERS_PROPS'])
                                                {
                                                    ?>
                                                    <div class="product-item-detail-tab-content tab-pane"
                                                         id="properties" role="tabpanel" aria-labelledby="properties-tab">
                                                        <?
                                                        if (!empty($arResult['DISPLAY_PROPERTIES']))
                                                        {
                                                            ?>
                                                            <ul class="product-item-detail-properties row justify-content-between">
                                                                <?
                                                                foreach ($arResult['DISPLAY_PROPERTIES'] as $code=>$property)
                                                                {
                                                                    if ($arResult['DISPLAY_PROPERTIES_LINKS'][$code])
                                                                        $property['DISPLAY_VALUE'] = $arResult['DISPLAY_PROPERTIES_LINKS'][$code]['DISPLAY_VALUE'];
                                                                    ?>
                                                                    <?$parts = explode(",", $property['NAME']);?>
                                                                    <li class="product-item-detail-properties-item">
                                                                        <span class="product-item-detail-properties-name"><?=$parts[0]?></span>
                                                                        <span class="product-item-detail-properties-dots"></span>
                                                                        <span class="product-item-detail-properties-value"><?=(
                                                                            is_array($property['DISPLAY_VALUE'])
                                                                                ? implode(' / ', $property['DISPLAY_VALUE'])
                                                                                : $property['DISPLAY_VALUE']
                                                                            )?> <?=$parts[1]?>
                										                    </span>
                                                                    </li>
                                                                    <?
                                                                }
                                                                unset($property);
                                                                ?>
                                                            </ul>
                                                            <?
                                                        }

                                                        if ($arResult['SHOW_OFFERS_PROPS'])
                                                        {
                                                            ?>
                                                            <ul class="product-item-detail-properties row justify-content-between" id="<?=$itemIds['DISPLAY_PROP_DIV']?>"></ul>
                                                            <?
                                                        }
                                                        ?>
                                                    </div>
                                                    <?
                                                }

                                                if ($arParams['USE_COMMENTS'] === 'Y')
                                                {
                                                    ?>
                                                    <div class="product-item-detail-tab-content tab-pane"
                                                         id="comments" role="tabpanel" aria-labelledby="comments-tab" >
                                                        <? $APPLICATION->IncludeComponent(
                                                            "krayt:furniture.comments",
                                                            "new",
                                                            array(
                                                                "IBLOCK_TYPE" => $arParams['IBLOCK_TYPE_ID'],
                                                                "IBLOCK_ID" => $arResult['IBLOCK_ID'],
                                                                "ELEMENT_ID" => $arResult["ID"],
                                                                "ELEMENT_CODE" => '',
                                                                "HLBLOCK_PROP_CODE" => $arParams['BLOG_HLBLOCK_PROP_CODE'],
                                                                "HLBLOCK_CR_PROP_CODE" => $arParams['BLOG_HLBLOCK_CR_PROP_CODE'],
                                                                "EMARKET_COMMENT_PREMODERATION" => $arParams['DETAIL_USE_COMMENTS_MODERATION'],
                                                                "EMARKET_CUR_RATING" => $arResult['PROPERTIES']['PRODUCT_RATING_KRAYT']['VALUE'],
                                                                "PROPERTIES_RATING" => $arParams['PROPERTIES_RATING'],
                                                                "USE_REVIEWS_UPLOAD_MEDIA" => $arParams['USE_REVIEWS_UPLOAD_MEDIA'],
                                                            ),
                                                            $component
                                                        ); ?>
                                                    </div>
                                                    <?
                                                }

                                                if ($arParams['USE_STORE'] === 'Y' && $activeStores && $arParams['SHOW_GENERAL_STORE_INFORMATION'] =='N')
                                                    //if ($arParams['USE_STORE'] === 'Y' && ModuleManager::isModuleInstalled('catalog'))
                                                {?>
                                                    <div class="product-item-detail-tab-content tab-pane"
                                                         id="storage" role="tabpanel" aria-labelledby="storage-tab">

                                                    </div>
                                                <?}
                                                ?>

                                                <?if ($arResult['TABS']):?>
                                                    <? foreach ($arResult['TABS'] as $TAB):?>
                                                        <div class="product-item-detail-tab-content tab-pane"
                                                             id="<?=$TAB['CODE']?>" role="tabpanel" aria-labelledby="<?=$TAB['CODE']?>-tab">
                                                            <?=$TAB['DETAIL_TEXT']?>
                                                        </div>
                                                    <?endforeach;?>
                                                <?endif;?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?else:?>
                            <a class="link_to_detail" href="<?=$arResult['DETAIL_PAGE_URL']?>"><?=GetMessage('K_LINK_TO_DETAIL');?></a>

                        <?endif;?>
                    </div>
                </div>
                <?
                $showOffersBlock = $haveOffers && !empty($arResult['OFFERS_PROP']);
                $mainBlockProperties = $arResult['mainBlockProperties'];
                $showPropsBlock = !empty($mainBlockProperties) || $arResult['SHOW_OFFERS_PROPS'];
                $showBlockWithOffersAndProps = $showOffersBlock || $showPropsBlock;
                ?>
                <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 buy_info">
                    <div class="pay_block_sticky <?if($arParams['IS_FAST_SHOW']):?>is_fast_show<?endif;?>">
                        <div class="pay_block_sticky_inner">
                            <div class="product-item-detail-pay-block">
                                <div class="product-item-detail-price-block">
                                    <div class="row align-items-center all-of-ptice-title-wrp">
                                        <div class="col-item-detail-available">
                                            <?if($isToOrder):?>
                                                <div class="product-item-detail-available" id="<?=$itemIds['CUSTOM_AVAIL_ID']?>">
                                                    На заказ
                                                </div>
                                            <?else:?>
                                                <?if($actualItem['CAN_BUY']) {
                                                    ?>
                                                    <div class="product-item-detail-available" id="<?=$itemIds['CUSTOM_AVAIL_ID']?>">
                                                        <?=Loc::getMessage('K_AVAILABLE_TITLE');?>
                                                    </div>
                                                    <?
                                                } else {
                                                    ?>
                                                    <div class="product-item-detail-not-available" id="<?=$itemIds['CUSTOM_AVAIL_ID']?>">
                                                        <?=Loc::getMessage('K_NOT_AVAILABLE_TITLE');?>
                                                    </div>
                                                    <?
                                                }?>
                                            <?endif?>
                                        </div>
                                        <div class="col-auto title-price-detail-wrp">
                                            <div class="wrapper-of-main-buttons-container">
                                                <a href="#" class="favorite to_favorites" data-cookieid="<?= $arResult['ID'] ?>" >
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="19" viewBox="0 0 20 19" fill="#808080">
                                                        <path fill="#transparent" d="M19.986 5.836a2.332 2.332 0 00-.017-.16C19.689 2.508 17.365 0 14.348 0c-1.748 0-3.345.827-4.39 2.168C8.935.818 7.398 0 5.66 0 2.654 0 .335 2.49.037 5.694a2.557 2.557 0 00-.017.137c-.051.517-.009 1.203.188 2.038.42 1.776 1.4 3.393 2.782 4.646l6.436 5.659a.833.833 0 001.097.002l6.484-5.65c1.528-1.59 2.436-3.02 2.796-4.67.181-.827.223-1.508.183-2.02zm-1.81 1.665c-.284 1.297-1.037 2.484-2.318 3.821l-5.88 5.12-5.879-5.17c-1.128-1.023-1.93-2.345-2.27-3.785-.153-.654-.184-1.156-.148-1.529l.012-.084c.214-2.412 1.88-4.208 3.968-4.208 1.555 0 2.878.948 3.52 2.472a.833.833 0 001.536 0c.63-1.493 2.047-2.472 3.63-2.472 2.09 0 3.754 1.796 3.969 4.209l.01.091c.027.353-.005.87-.15 1.535z"/>
                                                        <circle cx="6.5" cy="6.5" r="5.5" fill="transparent"/>
                                                        <circle cx="13.5" cy="6.5" r="5.5" fill="transparent"/>
                                                        <path fill="transparent" d="M16 10.5c0 3.038-2.962 6-6 6S4 14.038 4 11s3.462-6 6.5-6a5.5 5.5 0 015.5 5.5z"/>
                                                    </svg>
                                                </a>
                                                <a href="#" class="compare add_compare" data-id="<?= $arResult['ID'] ?>" id="compare_item_<?= $arResult['ID'] ?>">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="#808080" >
                                                        <rect width="2" height="8" y="10"  rx="1"/>
                                                        <rect width="2" height="13" x="5" y="5" rx="1"/>
                                                        <rect width="2" height="18" x="10" rx="1"/>
                                                    </svg>
                                                </a>

                                                <? if ($arParams['USE_SB_FB'] || $arParams['USE_SB_TW'] || $arParams['USE_SB_VK']):?>
                                                    <?$APPLICATION->IncludeComponent("bitrix:catalog.socnets.buttons","furniture",
                                                        Array(
                                                            "URL_TO_LIKE" => $_SERVER['HTTP_HOST'] . $arResult['DETAIL_PAGE_URL'],
                                                            "TITLE" => $arResult['IPROPERTY_VALUES']['ELEMENT_META_TITLE'],
                                                            "DESCRIPTION" => $arResult['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION'],
                                                            "IMAGE" =>  $_SERVER['HTTP_HOST'] . ($arResult['DETAIL_PICTURE'])? $arResult['DETAIL_PICTURE']['SRC'] : $arResult['PREVIEW_PICTURE']['SRC'],
                                                            "FB_USE" => $arParams['USE_SB_FB'] ? $arParams['USE_SB_FB'] : 'N',
                                                            "TW_USE" => $arParams['USE_SB_TW'] ? $arParams['USE_SB_TW'] : 'N',
                                                            "GP_USE" => "Y",
                                                            "VK_USE" => $arParams['USE_SB_VK'] ? $arParams['USE_SB_VK'] : 'N',
                                                            "TW_VIA" => "",
                                                            "TW_HASHTAGS" => "",
                                                            "TW_RELATED" => ""
                                                        ),
                                                        $component
                                                    );?>
                                                <?endif;?>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="product-item-detail-price">
                                        <div class="product-item-detail-price-old-container d-flex align-items-center">
                                            <?
                                            if ($price['PRINT_RATIO_BASE_PRICE'] && ($price['PRINT_RATIO_BASE_PRICE'] != $price['PRINT_RATIO_PRICE']))
                                            {
                                                ?>
                                                <div class="product-item-detail-price-old"><?=$price['PRINT_RATIO_BASE_PRICE']?></div>
                                                <?
                                            }
                                            ?>
                                            <?
                                            if ($price['PRINT_RATIO_BASE_PRICE'] != $price['PRINT_RATIO_PRICE'])
                                            {
                                                if (0)
                                                {
                                                    ?>
                                                    <div class="product-item-label-ring"
                                                         id="<?=$itemIds['DISCOUNT_PERCENT_ID']?>"
                                                         style="display: none;">
                                                    </div>
                                                    <?
                                                }
                                                else
                                                {
                                                    if ($price['PRINT_RATIO_BASE_PRICE'] && ($price['PRINT_RATIO_BASE_PRICE'] != $price['PRINT_RATIO_PRICE']))
                                                    {
                                                        ?>
                                                        <div class="product-item-label-ring "
                                                             id="<?=$itemIds['DISCOUNT_PERCENT_ID']?>"
                                                             title="<?=-$price['PERCENT']?>%">
                                                            <span><?=-$price['PERCENT']?>%</span>
                                                        </div>
                                                        <?
                                                    }
                                                }
                                            }
                                            ?>
                                        </div>
                                        <div class="product-item-detail-price-current"><?=$price['PRINT_RATIO_PRICE']?></div>
                                        <?
                                        if ($arParams['SHOW_OLD_PRICE'] === 'Y')
                                        {
                                            ?>
                                            <div class="product-item-detail-economy-price d-none"
                                                 id="<?=$itemIds['DISCOUNT_PRICE_ID']?>"
                                                <?=($showDiscount ? '' : 'style="display: none;"')?>><?
                                                if ($showDiscount)
                                                {
                                                    echo Loc::getMessage('CT_BCE_CATALOG_ECONOMY_INFO2', array('#ECONOMY#' => $price['PRINT_RATIO_DISCOUNT']));
                                                }
                                                ?></div>
                                            <?
                                        }
                                        if($arResult['NOMENKL_MIN_PRICE']){?>
                                            <div class="min-price"><?=$arResult['NOMENKL_MIN_PRICE']?></div>
                                        <?}
                                        ?>
                                    </div>
                                </div>
                                <?if($arResult['CONFIG_DATA']):?>
                                    <!--Configuration nabor block-->  <div class="configuration-title">
                                        <?=Loc::getMessage('K_CONFIGURATION_TITLE')?>
                                    </div>
                                    <div class="configuration-block">
                                        <?foreach ($arResult['CONFIG_DATA'] as $data):?>
                                            <div title="<?=$data['ELEMENT']?>" class="configuration-item">
                                                <div class="configuration-color" style="background-color: <?=$data['COLOR']?>">

                                                </div>
                                                <div class="configuration-element">
                                                    <?=$data['ELEMENT']?>
                                                </div>
                                            </div>
                                        <?endforeach;?>
                                    </div><!--end Configuration nabor block-->
                                <?endif;?>
                                <?if($arResult['MORE_COLOR_NABOR']):?>
                                    <div class="more-color-block">
                                        <a id="<?=$itemIds['LINK_MORE_COLOR']?>" class="more-color-link" href="javascript:void(0);"><?=Loc::getMessage('K_MORE_COLOR_LINK')?></a>
                                    </div>
                                <?endif;?>
                                <div class="product-item-detail-properties-block">
                                    <? if($arResult['CRM_NOMENKL'] || $arResult['CRM_TKANI']){ ?>
                                        <div class="product-item-detail-scu-properties">
                                            <?
                                            foreach ([['NAME'=>'Ткань']] as $skuProperty)
                                            {
                                                $skuProperty['SHOW_MODE'] = 'PICT';
                                                ?>
                                                <div class="product-item-detail-scu-line-block" data-entity="sku-line-block">
                                                                <span class="product-item-scu-container-title"
                                                                      aria-expanded="false"
                                                                      aria-controls="collapseScu_<?=$skuProperty['ID']?>">
                                                                    <span class="scu-title"><?=htmlspecialcharsEx($skuProperty['NAME'])?></span>
                                                                </span>
                                                    <div class="product-item-scu-container show collapse images" >
                                                        <div class="product-item-scu-block">
                                                            <div <?if($skuProperty['SHOW_MODE'] !== 'PICT'):?>data-entity="select-sku-wrp"<?endif?> class="product-item-scu-list<?=($skuProperty['SHOW_MODE'] === 'PICT')? '':' wrapper-select-block'?>">
                                                                <span data-entity="current-sku-val" class="select-val"><?=Loc::getMessage('K_SKU_SELECT')?> <?= strtolower($skuProperty['NAME']) ?>:</span>
                                                                <ul class="product-item-scu-item-list select-block" id="crm-tkani-select-block">
                                                                    <?
                                                                    foreach ($arResult['CRM_TKANI'] as $ii=>&$value)
                                                                    {
                                                                        $value['NAME'] = htmlspecialcharsbx($value['NAME']);
                                                                        ?>
                                                                        <li data-price="<?=$value['PRICE']?>"
                                                                            data-base-price="<?=SaleFormatCurrency($value['BASE_PRICE'], 'RUB')?>"
                                                                            data-percent="<?=$price['PERCENT']?>"
                                                                            data-id="<?=$value['ID']?>"
                                                                            data-price-formated="<?=SaleFormatCurrency($value['PRICE'], 'RUB')?>"
                                                                            class="product-item-scu-item-color-container<?=($ii==0)? ' selected': ''?>" title="<?=$value['NAME']?>"
                                                                            data-treevalue="<?=$skuProperty['ID']?>_<?=$value['ID']?>"
                                                                            data-onevalue="<?=$value['ID']?>" style="opacity: 1;">
                                                                            <div class="product-item-scu-item-color-block product-item-scu-item">
                                                                                <div class="product-item-scu-item-color" title="<?=$value['NAME']?>"
                                                                                     style="background-image: url('<?=$value['PREVIEW_PICTURE']?>');">
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                        <?
                                                                    }
                                                                    ?>
                                                                </ul>
                                                                <div style="clear: both;"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?
                                            }
                                            ?>
                                        </div>
                                    <? } ?>



                                    <?
                                    if ($showBlockWithOffersAndProps)
                                    {
                                        if ($showOffersBlock)
                                        {
                                            ?>
                                            <div class="product-item-detail-scu-properties" id="<?=$itemIds['TREE_ID']?>">
                                                <?
                                                foreach ($arResult['SKU_PROPS'] as $skuProperty)
                                                {
                                                    if (!isset($arResult['OFFERS_PROP'][$skuProperty['CODE']]))
                                                        continue;

                                                    $propertyId = $skuProperty['ID'];
                                                    $skuProps[] = array(
                                                        'ID' => $propertyId,
                                                        'SHOW_MODE' => $skuProperty['SHOW_MODE'],
                                                        'VALUES' => $skuProperty['VALUES'],
                                                        'VALUES_COUNT' => $skuProperty['VALUES_COUNT']
                                                    );
                                                    ?>
                                                    <div class="product-item-detail-scu-line-block" data-entity="sku-line-block">
                                                            <span class="product-item-scu-container-title"
                                                                  aria-expanded="false"
                                                                  aria-controls="collapseScu_<?=$skuProperty['ID']?>">
                                                                <span class="scu-title"><?=htmlspecialcharsEx($skuProperty['NAME'])?></span>
                                                            </span>
                                                        <div class="product-item-scu-container show collapse<?=($skuProperty['SHOW_MODE'] === 'PICT')? ' images':' list'?>" >
                                                            <div class="product-item-scu-block">
                                                                <div <?if($skuProperty['SHOW_MODE'] !== 'PICT'):?>data-entity="select-sku-wrp"<?endif?> class="product-item-scu-list<?=($skuProperty['SHOW_MODE'] === 'PICT')? '':' wrapper-select-block'?>">
                                                                    <span data-entity="current-sku-val" class="select-val"><?=Loc::getMessage('K_SKU_SELECT')?> <?= strtolower($skuProperty['NAME']) ?>:</span>
                                                                    <ul class="product-item-scu-item-list select-block">
                                                                        <?
                                                                        foreach ($skuProperty['VALUES'] as &$value)
                                                                        {
                                                                            $value['NAME'] = htmlspecialcharsbx($value['NAME']);

                                                                            if ($skuProperty['SHOW_MODE'] === 'PICT')
                                                                            {
                                                                                ?>
                                                                                <li class="product-item-scu-item-color-container" title="<?=$value['NAME']?>"
                                                                                    data-treevalue="<?=$propertyId?>_<?=$value['ID']?>"
                                                                                    data-onevalue="<?=$value['ID']?>">
                                                                                    <div class="product-item-scu-item-color-block product-item-scu-item">
                                                                                        <div class="product-item-scu-item-color" title="<?=$value['NAME']?>"
                                                                                             style="background-image: url('<?=$value['PICT']['SRC']?>');">
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                                <?
                                                                            }
                                                                            else
                                                                            {
                                                                                ?>
                                                                                <li class="product-item-scu-item-text-container" title="<?=$value['NAME']?>"
                                                                                    data-treevalue="<?=$propertyId?>_<?=$value['ID']?>"
                                                                                    data-onevalue="<?=$value['ID']?>">
                                                                                    <div class="product-item-scu-item-text-block product-item-scu-item">
                                                                                        <div class="product-item-scu-item-text"><?=$value['NAME']?></div>
                                                                                    </div>
                                                                                </li>
                                                                                <?
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                    <div style="clear: both;"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <?
                                                }
                                                ?>
                                            </div>
                                            <?
                                        }
                                        ?>

                                        <?
                                    }
                                    ?>
                                </div>


                                <?
                                foreach ($arParams['PRODUCT_PAY_BLOCK_ORDER'] as $blockName)
                                {
                                    switch ($blockName)
                                    {
                                        case 'rating':
                                            if ($arParams['USE_VOTE_RATING'] === 'Y')
                                            {
                                                ?>
                                                <div class="mb-3">
                                                    <?
                                                    $APPLICATION->IncludeComponent(
                                                        'bitrix:iblock.vote',
                                                        'bootstrap_v4',
                                                        array(
                                                            'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                                                            'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
                                                            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                                                            'ELEMENT_ID' => $arResult['ID'],
                                                            'ELEMENT_CODE' => '',
                                                            'MAX_VOTE' => '5',
                                                            'VOTE_NAMES' => array('1', '2', '3', '4', '5'),
                                                            'SET_STATUS_404' => 'N',
                                                            'DISPLAY_AS_RATING' => $arParams['VOTE_DISPLAY_AS_RATING'],
                                                            'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                                            'CACHE_TIME' => $arParams['CACHE_TIME']
                                                        ),
                                                        $component,
                                                        array('HIDE_ICONS' => 'Y')
                                                    );
                                                    ?>
                                                </div>
                                                <?
                                            }

                                            break;

                                        case 'priceRanges':
                                            if ($arParams['USE_PRICE_COUNT'])
                                            {
                                                $showRanges = !$haveOffers && count($actualItem['ITEM_QUANTITY_RANGES']) > 1;
                                                $useRatio = $arParams['USE_RATIO_IN_RANGES'] === 'Y';
                                                ?>
                                                <div class="mb-3"
                                                    <?=$showRanges ? '' : 'style="display: none;"'?>
                                                     data-entity="price-ranges-block">
                                                    <?
                                                    if ($arParams['MESS_PRICE_RANGES_TITLE'])
                                                    {
                                                        ?>
                                                        <div class="product-item-detail-info-container-title text-center">
                                                            <?= $arParams['MESS_PRICE_RANGES_TITLE'] ?>
                                                            <span data-entity="price-ranges-ratio-header">
                                                    (<?= (Loc::getMessage(
                                                                    'CT_BCE_CATALOG_RATIO_PRICE',
                                                                    array('#RATIO#' => ($useRatio ? $measureRatio : '1').' '.$actualItem['ITEM_MEASURE']['TITLE'])
                                                                )) ?>)
                                                </span>
                                                        </div>
                                                        <?
                                                    }
                                                    ?>
                                                    <ul class="product-item-detail-properties" data-entity="price-ranges-body">
                                                        <?
                                                        if ($showRanges)
                                                        {
                                                            foreach ($actualItem['ITEM_QUANTITY_RANGES'] as $range)
                                                            {
                                                                if ($range['HASH'] !== 'ZERO-INF')
                                                                {
                                                                    $itemPrice = false;

                                                                    foreach ($arResult['ITEM_PRICES'] as $itemPrice)
                                                                    {
                                                                        if ($itemPrice['QUANTITY_HASH'] === $range['HASH'])
                                                                        {
                                                                            break;
                                                                        }
                                                                    }

                                                                    if ($itemPrice)
                                                                    {
                                                                        ?>
                                                                        <li class="product-item-detail-properties-item">
                                                                    <span class="product-item-detail-properties-name text-muted">
                                                                        <?
                                                                        echo Loc::getMessage(
                                                                                'CT_BCE_CATALOG_RANGE_FROM',
                                                                                array('#FROM#' => $range['SORT_FROM'].' '.$actualItem['ITEM_MEASURE']['TITLE'])
                                                                            ).' ';

                                                                        if (is_infinite($range['SORT_TO']))
                                                                        {
                                                                            echo Loc::getMessage('CT_BCE_CATALOG_RANGE_MORE');
                                                                        }
                                                                        else
                                                                        {
                                                                            echo Loc::getMessage(
                                                                                'CT_BCE_CATALOG_RANGE_TO',
                                                                                array('#TO#' => $range['SORT_TO'].' '.$actualItem['ITEM_MEASURE']['TITLE'])
                                                                            );
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                            <span class="product-item-detail-properties-dots"></span>
                                                                            <span class="product-item-detail-properties-value"><?=($useRatio ? $itemPrice['PRINT_RATIO_PRICE'] : $itemPrice['PRINT_PRICE'])?></span>
                                                                        </li>
                                                                        <?
                                                                    }
                                                                }
                                                            }
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                                <?
                                                unset($showRanges, $useRatio, $itemPrice, $range);
                                            }

                                            break;

                                        case 'quantityLimit':
                                            if ($arParams['SHOW_MAX_QUANTITY'] !== 'N')
                                            {
                                                if ($haveOffers)
                                                {
                                                    ?>
                                                    <div style="display:none">
                                                        <div class="mb-3" id="<?=$itemIds['QUANTITY_LIMIT']?>" style="display: none;">
                                                            <div class="product-item-detail-info-container-title text-center">
                                                                <?=$arParams['MESS_SHOW_MAX_QUANTITY']?>:
                                                            </div>
                                                            <span class="product-item-quantity" data-entity="quantity-limit-value"></span>
                                                        </div>
                                                    </div>
                                                    <?
                                                }
                                                else
                                                {
                                                    if (
                                                        $measureRatio
                                                        && (float)$actualItem['PRODUCT']['QUANTITY'] > 0
                                                        && $actualItem['CHECK_QUANTITY']
                                                    )
                                                    {
                                                        ?>
                                                        <div style="display:none">
                                                            <div class="mb-3 text-center" id="<?=$itemIds['QUANTITY_LIMIT']?>">
                                                                <span class="product-item-detail-info-container-title"><?=$arParams['MESS_SHOW_MAX_QUANTITY']?>:</span>
                                                                <span class="product-item-quantity" data-entity="quantity-limit-value">
                                                        <?
                                                        if ($arParams['SHOW_MAX_QUANTITY'] === 'M')
                                                        {
                                                            if ((float)$actualItem['PRODUCT']['QUANTITY'] / $measureRatio >= $arParams['RELATIVE_QUANTITY_FACTOR'])
                                                            {
                                                                echo $arParams['MESS_RELATIVE_QUANTITY_MANY'];
                                                            }
                                                            else
                                                            {
                                                                echo $arParams['MESS_RELATIVE_QUANTITY_FEW'];
                                                            }
                                                        }
                                                        else
                                                        {
                                                            echo $actualItem['PRODUCT']['QUANTITY'].' '.$actualItem['ITEM_MEASURE']['TITLE'];
                                                        }
                                                        ?>
                                                    </span>
                                                            </div>
                                                        </div>
                                                        <?
                                                    }
                                                }
                                            }

                                            break;

                                        case 'quantity':
                                            if ($arParams['USE_PRODUCT_QUANTITY'])
                                            {
                                                ?>
                                                <div class="mb-3" <?= (!$actualItem['CAN_BUY'] ? ' style="display: none;"' : '') ?> data-entity="quantity-block">
                                                    <?
                                                    if (Loc::getMessage('CATALOG_QUANTITY'))
                                                    {
                                                        ?>
                                                        <div class="product-item-detail-info-container-title text-center"><?= Loc::getMessage('CATALOG_QUANTITY') ?></div>
                                                        <?
                                                    }
                                                    ?>

                                                    <div class="product-item-amount">
                                                        <div class="product-item-amount-field-container">
                                                            <span class="product-item-amount-field-btn-minus no-select" id="<?=$itemIds['QUANTITY_DOWN_ID']?>"></span>
                                                            <div class="product-item-amount-field-block">
                                                                <input class="product-item-amount-field" id="<?=$itemIds['QUANTITY_ID']?>" type="number" value="<?=$price['MIN_QUANTITY']?>">
                                                                <span class="product-item-amount-description-container">
                                                            <span id="<?=$itemIds['QUANTITY_MEASURE']?>"><?=$actualItem['ITEM_MEASURE']['TITLE']?></span>
                                                            <span id="<?=$itemIds['PRICE_TOTAL']?>"></span>
                                                        </span>
                                                            </div>
                                                            <span class="product-item-amount-field-btn-plus no-select" id="<?=$itemIds['QUANTITY_UP_ID']?>"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?
                                            }

                                            break;

                                        case 'buttons':
                                            ?>
                                            <div data-entity="main-button-container" class="main-buttons-wrapper2">
                                                <div id="<?=$itemIds['BASKET_ACTIONS_ID']?>" style="display: <?=($actualItem['CAN_BUY'] ? '' : 'none')?>;">
                                                    <div class="main-buttons">
                                                        <?
                                                        if($showDetailBtnLink)
                                                        {
                                                            ?>
                                                            <a class="btn  product-item-detail-buy-button"
                                                               href="<?=$arResult['DETAIL_PAGE_URL']?>">
                                                                <?=Loc::getMessage('K_BTN_LINK_NABOR_TEXT')?>
                                                            </a>
                                                            <?
                                                        }
                                                        if ($showAddBtn)
                                                        {
                                                            ?>
                                                            <a class="btn <?=$showButtonClassName?> product-item-detail-buy-button"
                                                               href="javascript:void(0);">
                                                                <?=$isToOrder ? 'Заказать' : $arParams['MESS_BTN_ADD_TO_BASKET']?>
                                                            </a>
                                                            <?
                                                        }

                                                        if ($showBuyBtn)
                                                        {
                                                            ?>
                                                            <a class="btn <?=$buyButtonClassName?> product-item-detail-buy-button"
                                                               href="javascript:void(0);">
                                                                <?=$isToOrder ? 'Заказать' : $arParams['MESS_BTN_BUY']?>
                                                            </a>
                                                            <?
                                                        }
                                                        ?>
                                                    </div>
                                                </div>

                                                <?
                                                if ($showSubscribe)
                                                {
                                                    ?>
                                                    <?
                                                    $APPLICATION->IncludeComponent(
                                                        'bitrix:catalog.product.subscribe',
                                                        '',
                                                        array(
                                                            'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                                                            'PRODUCT_ID' => $arResult['ID'],
                                                            'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                                            'BUTTON_CLASS' => 'btn u-btn-outline-primary product-item-detail-buy-button',
                                                            'DEFAULT_DISPLAY' => !$actualItem['CAN_BUY'],
                                                            'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                                        ),
                                                        $component,
                                                        array('HIDE_ICONS' => 'Y')
                                                    );
                                                    ?>
                                                    <?
                                                }else{
                                                    ?>
                                                    <div class="" id="<?=$itemIds['NOT_AVAILABLE_MESS']?>" style="display: <?=(!$actualItem['CAN_BUY'] ? '' : 'none')?>;">
                                                        <a class="btn btn-not-avaliable" href="javascript:void(0)" rel="nofollow"><?=$arParams['MESS_NOT_AVAILABLE']?></a>
                                                    </div>
                                                    <?
                                                }
                                                ?>


                                                
                                            </div>
                                            <?
                                            break;
                                        
                                        case 'buyOneClick':
                                            ?>
                                            <?if($arParams['BUY_ONE_CLICK'] && empty($arParams['IS_FAST_SHOW'])):?>
                                            <div class="block_buy_on_click">
                                                <?$APPLICATION->IncludeComponent(
                                                    "krayt:furniture.one.click",
                                                    "button",
                                                    Array(
                                                        "ELEMENT_ID" => $arResult['ID'],
                                                        "K_ONE_BNT_NAME" => $isToOrder ? 'Заказать в один клик' : $arParams['DETAIL_ONE_BNT_NAME'],
                                                        "K_ONE_BTN_SEND" => $arParams['DETAIL_ONE_BTN_SEND'],
                                                        "K_ONE_EVENT_TYPE" => $arParams['DETAIL_ONE_EVENT_TYPE'],
                                                        "K_ONE_FORM_TITLE" => $arParams['DETAIL_ONE_FORM_TITLE'],
                                                        "K_ONE_TEXT_OK" => $isToOrder ? 'Заказать в один клик' : $arParams['DETAIL_ONE_TEXT_OK'],
                                                        "USER_CONSENT" => $arParams['USER_CONSENT'],
                                                        "USER_CONSENT_ID" => $arParams['USER_CONSENT_ID'],
                                                        "USER_CONSENT_IS_CHECKED" => $arParams['USER_CONSENT_IS_CHECKED'],
                                                        "USER_CONSENT_IS_LOADED" => $arParams['USER_CONSENT_IS_LOADED'],

                                                    ),
                                                    $component
                                                );?>
                                            </div>
                                            <?endif;?>
                                            <?
                                            break;

                                        case 'salePrediction':
                                            ?>
                                            <div class="sale-prediction-container">
                                                <div class="sale-prediction-content" id="sale_prediction">
                                                </div>
                                            </div>
                                            <?
                                            break;

                                        case 'gifts':
                                            ?>
                                            <?   if ($arResult['CATALOG'] && $arParams['USE_GIFTS_DETAIL'] == 'Y' && \Bitrix\Main\ModuleManager::isModuleInstalled('sale') && empty($arParams['IS_FAST_SHOW']))
                                        {
                                            ?>
                                            <div data-entity="parent-container">
                                                <?
                                                CBitrixComponent::includeComponentClass('bitrix:sale.products.gift');
                                                $APPLICATION->IncludeComponent(
                                                    'bitrix:sale.products.gift',
                                                    'list_select',
                                                    array(
                                                        'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                                                        'PRODUCT_ID_VARIABLE' => $arParams['PRODUCT_ID_VARIABLE'],
                                                        'ACTION_VARIABLE' => $arParams['ACTION_VARIABLE'],

                                                        'PRODUCT_ROW_VARIANTS' => "",
                                                        'PAGE_ELEMENT_COUNT' => 0,
                                                        'DEFERRED_PRODUCT_ROW_VARIANTS' => \Bitrix\Main\Web\Json::encode(
                                                            SaleProductsGiftComponent::predictRowVariants(
                                                                $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT'],
                                                                $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT']
                                                            )
                                                        ),
                                                        'DEFERRED_PAGE_ELEMENT_COUNT' => $arParams['GIFTS_DETAIL_PAGE_ELEMENT_COUNT'],

                                                        'SHOW_DISCOUNT_PERCENT' => $arParams['GIFTS_SHOW_DISCOUNT_PERCENT'],
                                                        'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                                                        'SHOW_OLD_PRICE' => $arParams['GIFTS_SHOW_OLD_PRICE'],
                                                        'PRODUCT_DISPLAY_MODE' => 'Y',
                                                        'PRODUCT_BLOCKS_ORDER' => $arParams['GIFTS_PRODUCT_BLOCKS_ORDER'],
                                                        'SHOW_SLIDER' => $arParams['GIFTS_SHOW_SLIDER'],
                                                        'SLIDER_INTERVAL' => isset($arParams['GIFTS_SLIDER_INTERVAL']) ? $arParams['GIFTS_SLIDER_INTERVAL'] : '',
                                                        'SLIDER_PROGRESS' => isset($arParams['GIFTS_SLIDER_PROGRESS']) ? $arParams['GIFTS_SLIDER_PROGRESS'] : '',

                                                        'TEXT_LABEL_GIFT' => $arParams['GIFTS_DETAIL_TEXT_LABEL_GIFT'],

                                                        'LABEL_PROP_'.$arParams['IBLOCK_ID'] => array(),
                                                        'LABEL_PROP_MOBILE_'.$arParams['IBLOCK_ID'] => array(),
                                                        'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],

                                                        'ADD_TO_BASKET_ACTION' => (isset($arParams['ADD_TO_BASKET_ACTION']) ? $arParams['ADD_TO_BASKET_ACTION'] : ''),
                                                        'MESS_BTN_BUY' => $arParams['~GIFTS_MESS_BTN_BUY'],
                                                        'MESS_BTN_ADD_TO_BASKET' => $arParams['~GIFTS_MESS_BTN_BUY'],
                                                        'MESS_BTN_DETAIL' => $arParams['~MESS_BTN_DETAIL'],
                                                        'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],

                                                        'SHOW_PRODUCTS_'.$arParams['IBLOCK_ID'] => 'Y',
                                                        'PROPERTY_CODE_'.$arParams['IBLOCK_ID'] => $arParams['LIST_PROPERTY_CODE'],
                                                        'PROPERTY_CODE_MOBILE'.$arParams['IBLOCK_ID'] => $arParams['LIST_PROPERTY_CODE_MOBILE'],
                                                        'PROPERTY_CODE_'.$arResult['OFFERS_IBLOCK'] => $arParams['OFFER_TREE_PROPS'],
                                                        'OFFER_TREE_PROPS_'.$arResult['OFFERS_IBLOCK'] => $arParams['OFFER_TREE_PROPS'],
                                                        'CART_PROPERTIES_'.$arResult['OFFERS_IBLOCK'] => $arParams['OFFERS_CART_PROPERTIES'],
                                                        'ADDITIONAL_PICT_PROP_'.$arParams['IBLOCK_ID'] => (isset($arParams['ADD_PICT_PROP']) ? $arParams['ADD_PICT_PROP'] : ''),
                                                        'ADDITIONAL_PICT_PROP_'.$arResult['OFFERS_IBLOCK'] => (isset($arParams['OFFER_ADD_PICT_PROP']) ? $arParams['OFFER_ADD_PICT_PROP'] : ''),

                                                        'HIDE_NOT_AVAILABLE' => 'Y',
                                                        'HIDE_NOT_AVAILABLE_OFFERS' => 'Y',
                                                        'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                                                        'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
                                                        'PRICE_CODE' => $arParams['PRICE_CODE'],
                                                        'SHOW_PRICE_COUNT' => $arParams['SHOW_PRICE_COUNT'],
                                                        'PRICE_VAT_INCLUDE' => $arParams['PRICE_VAT_INCLUDE'],
                                                        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                                        'BASKET_URL' => $arParams['BASKET_URL'],
                                                        'ADD_PROPERTIES_TO_BASKET' => $arParams['ADD_PROPERTIES_TO_BASKET'],
                                                        'PRODUCT_PROPS_VARIABLE' => $arParams['PRODUCT_PROPS_VARIABLE'],
                                                        'PARTIAL_PRODUCT_PROPERTIES' => $arParams['PARTIAL_PRODUCT_PROPERTIES'],
                                                        'USE_PRODUCT_QUANTITY' => 'N',
                                                        'PRODUCT_QUANTITY_VARIABLE' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                                                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                                        'POTENTIAL_PRODUCT_TO_BUY' => array(
                                                            'ID' => isset($arResult['ID']) ? $arResult['ID'] : null,
                                                            'MODULE' => isset($arResult['MODULE']) ? $arResult['MODULE'] : 'catalog',
                                                            'PRODUCT_PROVIDER_CLASS' => isset($arResult['~PRODUCT_PROVIDER_CLASS']) ? $arResult['~PRODUCT_PROVIDER_CLASS'] : '\Bitrix\Catalog\Product\CatalogProvider',
                                                            'QUANTITY' => isset($arResult['QUANTITY']) ? $arResult['QUANTITY'] : null,
                                                            'IBLOCK_ID' => isset($arResult['IBLOCK_ID']) ? $arResult['IBLOCK_ID'] : null,

                                                            'PRIMARY_OFFER_ID' => isset($arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['ID'])
                                                                ? $arResult['OFFERS'][$arResult['OFFERS_SELECTED']]['ID']
                                                                : null,
                                                            'SECTION' => array(
                                                                'ID' => isset($arResult['SECTION']['ID']) ? $arResult['SECTION']['ID'] : null,
                                                                'IBLOCK_ID' => isset($arResult['SECTION']['IBLOCK_ID']) ? $arResult['SECTION']['IBLOCK_ID'] : null,
                                                                'LEFT_MARGIN' => isset($arResult['SECTION']['LEFT_MARGIN']) ? $arResult['SECTION']['LEFT_MARGIN'] : null,
                                                                'RIGHT_MARGIN' => isset($arResult['SECTION']['RIGHT_MARGIN']) ? $arResult['SECTION']['RIGHT_MARGIN'] : null,
                                                            ),
                                                        ),

                                                        'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
                                                        'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
                                                        'GIFTS_DETAIL_BLOCK_TITLE' => $arParams['GIFTS_DETAIL_BLOCK_TITLE'],
                                                        'DETAIL_URL' => $arResult['DETAIL_PAGE_URL'],
                                                        'BRAND_PROPERTY' => $arParams['BRAND_PROPERTY']
                                                    ),
                                                    $component,
                                                    array('HIDE_ICONS' => 'Y')
                                                );
                                                ?>
                                            </div>

                                            <?
                                        }?>
                                            <div class="build-price-wrp" style="display: none" id="<?=$itemIds['BUILD_PRICE']?>">
                                                <div class="btn-wrap">
                                                    <div class="build-price-btn">
                                                        <button data-entity="build-price-btn">
                                                        </button>
                                                    </div>
                                                    <span>
                                                           <?=Loc::getMessage('K_BUILD_PRICE')?>
                                                       </span>

                                                    <?if($arResult['BUILD_PRICE_DESC']):?>
                                                        <div class="popupBtnPrice">
                                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <circle cx="8" cy="8" r="8" fill="#999DB4"/>
                                                                <path d="M7.22 9.68C7.22 9.32 7.3 9.02333 7.46 8.79C7.62667 8.55 7.86667 8.29 8.18 8.01C8.42 7.79667 8.59667 7.61333 8.71 7.46C8.83 7.3 8.89 7.12 8.89 6.92C8.89 6.64 8.77667 6.41333 8.55 6.24C8.32333 6.06667 8.02 5.98 7.64 5.98C6.92 5.98 6.37667 6.23667 6.01 6.75L5.04 6.12C5.32667 5.72667 5.69667 5.42667 6.15 5.22C6.60333 5.00667 7.13667 4.9 7.75 4.9C8.49667 4.9 9.09 5.06333 9.53 5.39C9.97667 5.71 10.2 6.15333 10.2 6.72C10.2 6.99333 10.1533 7.23333 10.06 7.44C9.97333 7.64667 9.86667 7.82333 9.74 7.97C9.61333 8.11 9.44667 8.27333 9.24 8.46C8.98667 8.68667 8.79667 8.88667 8.67 9.06C8.55 9.23333 8.49 9.44 8.49 9.68H7.22ZM7.86 12.07C7.62667 12.07 7.43333 11.9967 7.28 11.85C7.13333 11.6967 7.06 11.51 7.06 11.29C7.06 11.07 7.13333 10.8867 7.28 10.74C7.43333 10.5933 7.62667 10.52 7.86 10.52C8.08667 10.52 8.27333 10.5933 8.42 10.74C8.57333 10.8867 8.65 11.07 8.65 11.29C8.65 11.51 8.57333 11.6967 8.42 11.85C8.27333 11.9967 8.08667 12.07 7.86 12.07Z" fill="white"/>
                                                            </svg>
                                                            <div class="popupBuildPrice">
                                                                <?=$arResult['BUILD_PRICE_DESC']?>
                                                            </div>
                                                        </div>
                                                    <?endif;?>
                                                </div>
                                                <div class="bottomSpacingBuild"></div>
                                                <div  data-entity="build-price" class="build-price-price">
                                                </div>
                                            </div>
                                            <?
                                            break;

                                        ;
                                    }
                                }
                                ?>
                                <?
                                        if ($showPropsBlock)
                                        {
                                            ?>
                                            <div class="product-item-detail-top-properties-container">
                                                <?
                                                if (!empty($mainBlockProperties))
                                                {
                                                    ?>
                                                    <ul class="product-item-detail-top-properties">
                                                        <?
                                                        foreach ($mainBlockProperties as $property)
                                                        {
                                                            ?>
                                                            <?$parts = explode(",", $property['NAME']);?>
                                                            <li class="product-item-detail-top-properties-item">
                                                                <span class="product-item-detail-top-properties-name"><?=$parts[0]?> </span>
                                                                <span class="product-item-detail-top-properties-value"><?=(is_array($property['DISPLAY_VALUE'])
                                                                        ? implode(' / ', $property['DISPLAY_VALUE'])
                                                                        : $property['DISPLAY_VALUE'])?> <?=$parts[1]?>
                                                        </span>
                                                            </li>
                                                            <?
                                                        }
                                                        ?>
                                                    </ul>
                                                    <?
                                                }

                                                if ($arResult['SHOW_OFFERS_PROPS'])
                                                {
                                                    ?>
                                                    <ul class="product-item-detail-top-properties" id="<?=$itemIds['DISPLAY_MAIN_PROP_DIV']?>"></ul>
                                                    <?
                                                }
                                                ?>
                                            </div>
                                            <?
                                        }?>
                                        <div class="product-detail_ask-a-question">
                                            <?if($arParams['USE_QUESTION_PRODUCT'] == 'Y'):?>
                                                <a href="#" class="product-detail_btn-ask" rel="nofollow" onclick="popupAsk.open(); return false;">Задать вопрос</a>
                                            <?endif;?>
                                        </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?
    if ($arParams['IS_FAST_SHOW'] !=='Y'):
        if ($haveOffers)
        {
            if ($arResult['OFFER_GROUP'])
            {
                foreach ($arResult['OFFER_GROUP_VALUES'] as $offerId)
                {
                    ?>
                    <div id="<?=$itemIds['OFFER_GROUP'].$offerId?>" style="display: none;">
                        <?
                        $APPLICATION->IncludeComponent(
                            'bitrix:catalog.set.constructor',
                            'main',
                            array(
                                'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                                'IBLOCK_ID' => $arResult['OFFERS_IBLOCK'],
                                'ELEMENT_ID' => $offerId,
                                'PRICE_CODE' => $arParams['PRICE_CODE'],
                                'BASKET_URL' => $arParams['BASKET_URL'],
                                'OFFERS_CART_PROPERTIES' => $arParams['OFFERS_CART_PROPERTIES'],
                                'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                                'CACHE_TIME' => $arParams['CACHE_TIME'],
                                'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                                'TEMPLATE_THEME' => $arParams['~TEMPLATE_THEME'],
                                'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                                'DETAIL_URL' => $arParams['~DETAIL_URL']
                            ),
                            $component,
                            array('HIDE_ICONS' => 'Y')
                        );
                        ?>
                    </div>
                    <?
                }
            }
        }
        else
        {
            if ($arResult['MODULES']['catalog'] && $arResult['OFFER_GROUP'])
            {
                $APPLICATION->IncludeComponent(
                    'bitrix:catalog.set.constructor',
                    'main',
                    array(
                        'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                        'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                        'ELEMENT_ID' => $arResult['ID'],
                        'PRICE_CODE' => $arParams['PRICE_CODE'],
                        'BASKET_URL' => $arParams['BASKET_URL'],
                        'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                        'CACHE_TIME' => $arParams['CACHE_TIME'],
                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                        'TEMPLATE_THEME' => $arParams['~TEMPLATE_THEME'],
                        'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                        'CURRENCY_ID' => $arParams['CURRENCY_ID']
                    ),
                    $component,
                    array('HIDE_ICONS' => 'Y')
                );
            }
        }
    endif;
    ?>

    <div class="row">
        <?
        if ($arParams['BRAND_USE'] === 'Y' && $arParams['IS_FAST_SHOW'] !=='Y')
        {
            ?>
            <div class="col-sm-4 col-md-3">
                <? $APPLICATION->IncludeComponent(
                    'bitrix:catalog.brandblock',
                    'bootstrap_v4',
                    array(
                        'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
                        'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                        'ELEMENT_ID' => $arResult['ID'],
                        'ELEMENT_CODE' => '',
                        'PROP_CODE' => $arParams['BRAND_PROP_CODE'],
                        'CACHE_TYPE' => $arParams['CACHE_TYPE'],
                        'CACHE_TIME' => $arParams['CACHE_TIME'],
                        'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
                        'WIDTH' => '',
                        'HEIGHT' => ''
                    ),
                    $component,
                    array('HIDE_ICONS' => 'Y')
                );
                ?>
            </div>
            <?
        }
        ?>
    </div>

    <?if ($arResult['CATALOG'] && $actualItem['CAN_BUY'] && \Bitrix\Main\ModuleManager::isModuleInstalled('sale') && $arParams['IS_FAST_SHOW'] !=='Y')
    {?>
        <div class="row">
            <div class="col">
                <?
                $APPLICATION->IncludeComponent(
                    'bitrix:sale.prediction.product.detail',
                    'furniture',
                    array(
                        'CUSTOM_SITE_ID' => isset($arParams['CUSTOM_SITE_ID']) ? $arParams['CUSTOM_SITE_ID'] : null,
                        'BUTTON_ID' => 'sale_prediction',//$showBuyBtn ? $itemIds['BUY_LINK'] : $itemIds['ADD_BASKET_LINK'],
                        'POTENTIAL_PRODUCT_TO_BUY' => array(
                            'ID' => isset($arResult['ID']) ? $arResult['ID'] : null,
                            'MODULE' => isset($arResult['MODULE']) ? $arResult['MODULE'] : 'catalog',
                            'PRODUCT_PROVIDER_CLASS' => isset($arResult['~PRODUCT_PROVIDER_CLASS']) ? $arResult['~PRODUCT_PROVIDER_CLASS'] : '\Bitrix\Catalog\Product\CatalogProvider',
                            'QUANTITY' => isset($arResult['QUANTITY']) ? $arResult['QUANTITY'] : null,
                            'IBLOCK_ID' => isset($arResult['IBLOCK_ID']) ? $arResult['IBLOCK_ID'] : null,

                            'PRIMARY_OFFER_ID' => isset($arResult['OFFERS'][0]['ID']) ? $arResult['OFFERS'][0]['ID'] : null,
                            'SECTION' => array(
                                'ID' => isset($arResult['SECTION']['ID']) ? $arResult['SECTION']['ID'] : null,
                                'IBLOCK_ID' => isset($arResult['SECTION']['IBLOCK_ID']) ? $arResult['SECTION']['IBLOCK_ID'] : null,
                                'LEFT_MARGIN' => isset($arResult['SECTION']['LEFT_MARGIN']) ? $arResult['SECTION']['LEFT_MARGIN'] : null,
                                'RIGHT_MARGIN' => isset($arResult['SECTION']['RIGHT_MARGIN']) ? $arResult['SECTION']['RIGHT_MARGIN'] : null,
                            ),
                        )
                    ),
                    $component,
                    array('HIDE_ICONS' => 'Y')
                );
                ?>
            </div>
        </div>
    <?}?>
    
    <!--Small Card-->
    <div class="p-2 product-item-detail-short-card-fixed d-none" id="<?=$itemIds['SMALL_CARD_PANEL_ID']?>">
        <div class="product-item-detail-short-card-content-container">
            <div class="product-item-detail-short-card-image">
                <img src="" style="height: 65px;" data-entity="panel-picture">
            </div>
            <div class="product-item-detail-short-title-container" data-entity="panel-title">
                <div class="product-item-detail-short-title-text"><?=$name?></div>
                <?
                if ($haveOffers)
                {
                    ?>
                    <div>
                        <div class="product-item-selected-scu-container" data-entity="panel-sku-container">
                            <?
                            $i = 0;

                            foreach ($arResult['SKU_PROPS'] as $skuProperty)
                            {
                                if (!isset($arResult['OFFERS_PROP'][$skuProperty['CODE']]))
                                {
                                    continue;
                                }

                                $propertyId = $skuProperty['ID'];

                                foreach ($skuProperty['VALUES'] as $value)
                                {
                                    $value['NAME'] = htmlspecialcharsbx($value['NAME']);
                                    if ($skuProperty['SHOW_MODE'] === 'PICT')
                                    {
                                        ?>
                                        <div class="product-item-selected-scu product-item-selected-scu-color selected"
                                             title="<?=$value['NAME']?>"
                                             style="background-image: url('<?=$value['PICT']['SRC']?>'); display: none;"
                                             data-sku-line="<?=$i?>"
                                             data-treevalue="<?=$propertyId?>_<?=$value['ID']?>"
                                             data-onevalue="<?=$value['ID']?>">
                                        </div>
                                        <?
                                    }
                                    else
                                    {
                                        ?>
                                        <div class="product-item-selected-scu product-item-selected-scu-text selected"
                                             title="<?=$value['NAME']?>"
                                             style="display: none;"
                                             data-sku-line="<?=$i?>"
                                             data-treevalue="<?=$propertyId?>_<?=$value['ID']?>"
                                             data-onevalue="<?=$value['ID']?>">
                                            <?=$value['NAME']?>
                                        </div>
                                        <?
                                    }
                                }

                                $i++;
                            }
                            ?>
                        </div>
                    </div>
                    <?
                }
                ?>

            </div>
            <div class="product-item-detail-short-card-price">
                <?
                if ($arParams['SHOW_OLD_PRICE'] === 'Y')
                {
                    ?>
                    <div class="product-item-detail-price-old" style="display: <?=($showDiscount ? '' : 'none')?>;" data-entity="panel-old-price">
                        <?=($showDiscount ? $price['PRINT_RATIO_BASE_PRICE'] : '')?>
                    </div>
                    <?
                }
                ?>
                <div class="product-item-detail-price-current" data-entity="panel-price"><?=$price['PRINT_RATIO_PRICE']?></div>
            </div>
            <?
            if ($showAddBtn)
            {
                ?>
                <div class="product-item-detail-short-card-btn"
                     style="display: <?=($actualItem['CAN_BUY'] ? '' : 'none')?>;"
                     data-entity="panel-add-button">
                    <a class="btn <?=$showButtonClassName?> product-item-detail-buy-button"
                       href="javascript:void(0);">
                        <?=$arParams['MESS_BTN_ADD_TO_BASKET']?>
                    </a>
                </div>
                <?
            }

            if ($showBuyBtn)
            {
                ?>
                <div class="product-item-detail-short-card-btn"
                     style="display: <?=($actualItem['CAN_BUY'] ? '' : 'none')?>;"
                     data-entity="panel-buy-button">
                    <a class="btn <?=$buyButtonClassName?> product-item-detail-buy-button"
                       href="javascript:void(0);">
                        <?=$arParams['MESS_BTN_BUY']?>
                    </a>
                </div>
                <?
            }
            ?>
            <div class="product-item-detail-short-card-btn"
                 style="display: <?=(!$actualItem['CAN_BUY'] ? '' : 'none')?>;"
                 data-entity="panel-not-available-button">
                <a class="btn btn-link product-item-detail-buy-button" href="javascript:void(0)"
                   rel="nofollow">
                    <?=$arParams['MESS_NOT_AVAILABLE']?>
                </a>
            </div>
        </div>
    </div>

    <meta itemprop="name" content="<?=$name?>" />
    <meta itemprop="category" content="<?=$arResult['CATEGORY_PATH']?>" />
    <?
    if ($haveOffers)
    {
        foreach ($arResult['JS_OFFERS'] as $offer)
        {
            $currentOffersList = array();

            if (!empty($offer['TREE']) && is_array($offer['TREE']))
            {
                foreach ($offer['TREE'] as $propName => $skuId)
                {
                    $propId = (int)substr($propName, 5);

                    foreach ($skuProps as $prop)
                    {
                        if ($prop['ID'] == $propId)
                        {
                            foreach ($prop['VALUES'] as $propId => $propValue)
                            {
                                if ($propId == $skuId)
                                {
                                    $currentOffersList[] = $propValue['NAME'];
                                    break;
                                }
                            }
                        }
                    }
                }
            }

            $offerPrice = $offer['ITEM_PRICES'][$offer['ITEM_PRICE_SELECTED']];
            ?>
            <span itemprop="offers" itemscope itemtype="http://schema.org/Offer">
			<meta itemprop="sku" content="<?=htmlspecialcharsbx(implode('/', $currentOffersList))?>" />
			<meta itemprop="price" content="<?=$offerPrice['RATIO_PRICE']?>" />
			<meta itemprop="priceCurrency" content="<?=$offerPrice['CURRENCY']?>" />
			<link itemprop="availability" href="http://schema.org/<?=($offer['CAN_BUY'] ? 'InStock' : 'OutOfStock')?>" />
		</span>
            <?
        }

        unset($offerPrice, $currentOffersList);
    }
    else
    {
        ?>
        <span itemprop="offers" itemscope itemtype="http://schema.org/Offer">
		<meta itemprop="price" content="<?=$price['RATIO_PRICE']?>" />
		<meta itemprop="priceCurrency" content="<?=$price['CURRENCY']?>" />
		<link itemprop="availability" href="http://schema.org/<?=($actualItem['CAN_BUY'] ? 'InStock' : 'OutOfStock')?>" />
	</span>
        <?
    }
    ?>
    <?
    if ($haveOffers)
    {
        $offerIds = array();
        $offerCodes = array();

        $useRatio = $arParams['USE_RATIO_IN_RANGES'] === 'Y';

        foreach ($arResult['JS_OFFERS'] as $ind => &$jsOffer)
        {
            $offerIds[] = (int)$jsOffer['ID'];
            $offerCodes[] = $jsOffer['CODE'];

            $fullOffer = $arResult['OFFERS'][$ind];
            $measureName = $fullOffer['ITEM_MEASURE']['TITLE'];

            $strAllProps = '';
            $strMainProps = '';
            $strPriceRangesRatio = '';
            $strPriceRanges = '';

            if ($arResult['SHOW_OFFERS_PROPS'])
            {

                if (!empty($jsOffer['DISPLAY_PROPERTIES']))
                {
                    foreach ($jsOffer['DISPLAY_PROPERTIES'] as $property)
                    {
                        if(empty($property['DISPLAY_VALUE']))
                        {
                            $property['DISPLAY_VALUE'] = $property['VALUE'];
                        }

                        $current = '<li class="product-item-detail-properties-item">
                                        <span class="product-item-detail-properties-name">'.$property['NAME'].': </span>
                                        <span class="product-item-detail-properties-dots"></span>
                                        <span class="product-item-detail-properties-value">'.(
                            is_array($property['DISPLAY_VALUE'])
                                ? implode(' / ', $property['DISPLAY_VALUE'])
                                : $property['DISPLAY_VALUE']
                            ).'</span></li>';
                        $strAllProps .= $current;

                        if (isset($arParams['MAIN_BLOCK_OFFERS_PROPERTY_CODE'][$property['CODE']]))
                        {
                            $strMainProps .= $current;
                        }
                    }

                    unset($current);
                }
            }

            if ($arParams['USE_PRICE_COUNT'] && count($jsOffer['ITEM_QUANTITY_RANGES']) > 1)
            {
                $strPriceRangesRatio = '('.Loc::getMessage(
                        'CT_BCE_CATALOG_RATIO_PRICE',
                        array('#RATIO#' => ($useRatio
                                ? $fullOffer['ITEM_MEASURE_RATIOS'][$fullOffer['ITEM_MEASURE_RATIO_SELECTED']]['RATIO']
                                : '1'
                            ).' '.$measureName)
                    ).')';

                foreach ($jsOffer['ITEM_QUANTITY_RANGES'] as $range)
                {
                    if ($range['HASH'] !== 'ZERO-INF')
                    {
                        $itemPrice = false;

                        foreach ($jsOffer['ITEM_PRICES'] as $itemPrice)
                        {
                            if ($itemPrice['QUANTITY_HASH'] === $range['HASH'])
                            {
                                break;
                            }
                        }

                        if ($itemPrice)
                        {
                            $strPriceRanges .= '<dt>'.Loc::getMessage(
                                    'CT_BCE_CATALOG_RANGE_FROM',
                                    array('#FROM#' => $range['SORT_FROM'].' '.$measureName)
                                ).' ';

                            if (is_infinite($range['SORT_TO']))
                            {
                                $strPriceRanges .= Loc::getMessage('CT_BCE_CATALOG_RANGE_MORE');
                            }
                            else
                            {
                                $strPriceRanges .= Loc::getMessage(
                                    'CT_BCE_CATALOG_RANGE_TO',
                                    array('#TO#' => $range['SORT_TO'].' '.$measureName)
                                );
                            }

                            $strPriceRanges .= '</dt><dd>'.($useRatio ? $itemPrice['PRINT_RATIO_PRICE'] : $itemPrice['PRINT_PRICE']).'</dd>';
                        }
                    }
                }

                unset($range, $itemPrice);
            }

            $jsOffer['DISPLAY_PROPERTIES'] = $strAllProps;
            $jsOffer['DISPLAY_PROPERTIES_MAIN_BLOCK'] = $strMainProps;
            $jsOffer['PRICE_RANGES_RATIO_HTML'] = $strPriceRangesRatio;
            $jsOffer['PRICE_RANGES_HTML'] = $strPriceRanges;
        }

        $templateData['OFFER_IDS'] = $offerIds;
        $templateData['OFFER_CODES'] = $offerCodes;
        unset($jsOffer, $strAllProps, $strMainProps, $strPriceRanges, $strPriceRangesRatio, $useRatio);

        $jsParams = array(
            'CONFIG' => array(
                'USE_CATALOG' => $arResult['CATALOG'],
                'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
                'SHOW_PRICE' => true,
                'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'] === 'Y',
                'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'] === 'Y',
                'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
                'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
                'SHOW_SKU_PROPS' => $arResult['SHOW_OFFERS_PROPS'],
                'OFFER_GROUP' => $arResult['OFFER_GROUP'],
                'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
                'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
                'SHOW_CLOSE_POPUP' => $arParams['SHOW_CLOSE_POPUP'] === 'Y',
                'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                'RELATIVE_QUANTITY_FACTOR' => $arParams['RELATIVE_QUANTITY_FACTOR'],
                'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
                'USE_STICKERS' => true,
                'USE_SUBSCRIBE' => $showSubscribe,
                'SHOW_SLIDER' => $arParams['SHOW_SLIDER'],
                'SLIDER_INTERVAL' => $arParams['SLIDER_INTERVAL'],
                'ALT' => $alt,
                'TITLE' => $title,
                'MAGNIFIER_ZOOM_PERCENT' => 200,
                'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
                'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
                'BRAND_PROPERTY' => !empty($arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']])
                    ? $arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']]['DISPLAY_VALUE']
                    : null,
                'SHOW_SKU_DESCRIPTION' => $arParams['SHOW_SKU_DESCRIPTION'],
                'DISPLAY_PREVIEW_TEXT_MODE' => $arParams['DISPLAY_PREVIEW_TEXT_MODE']
            ),
            'PRODUCT_TYPE' => $arResult['PRODUCT']['TYPE'],
            'VISUAL' => $itemIds,
            'DEFAULT_PICTURE' => array(
                'PREVIEW_PICTURE' => $arResult['DEFAULT_PICTURE'],
                'DETAIL_PICTURE' => $arResult['DEFAULT_PICTURE']
            ),
            'PRODUCT' => array(
                'ID' => $arResult['ID'],
                'ACTIVE' => $arResult['ACTIVE'],
                'NAME' => $name,
                'CATEGORY' => $arResult['CATEGORY_PATH'],
                'DETAIL_TEXT' => $arResult['DETAIL_TEXT'],
                'DETAIL_TEXT_TYPE' => $arResult['DETAIL_TEXT_TYPE'],
                'PREVIEW_TEXT' => $arResult['PREVIEW_TEXT'],
                'PREVIEW_TEXT_TYPE' => $arResult['PREVIEW_TEXT_TYPE'],
                'BUILD_PRICE' => $arResult['BUILD_PRICE']
            ),
            'BASKET' => array(
                'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                'BASKET_URL' => $arParams['BASKET_URL'],
                'SKU_PROPS' => $arResult['OFFERS_PROP_CODES'],
                'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
                'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
            ),
            'OFFERS' => $arResult['JS_OFFERS'],
            'OFFER_SELECTED' => $arResult['OFFERS_SELECTED'],
            'TREE_PROPS' => $skuProps
        );
    }
    else
    {
        $emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
        if ($arParams['ADD_PROPERTIES_TO_BASKET'] === 'Y' && !$emptyProductProperties)
        {
            ?>
            <div id="<?=$itemIds['BASKET_PROP_DIV']?>" style="display: none;">
                <?
                if (!empty($arResult['PRODUCT_PROPERTIES_FILL']))
                {
                    foreach ($arResult['PRODUCT_PROPERTIES_FILL'] as $propId => $propInfo)
                    {
                        ?>
                        <input type="hidden" name="<?=$arParams['PRODUCT_PROPS_VARIABLE']?>[<?=$propId?>]" value="<?=htmlspecialcharsbx($propInfo['ID'])?>">
                        <?
                        unset($arResult['PRODUCT_PROPERTIES'][$propId]);
                    }
                }

                $emptyProductProperties = empty($arResult['PRODUCT_PROPERTIES']);
                if (!$emptyProductProperties)
                {
                    ?>
                    <table>
                        <?
                        foreach ($arResult['PRODUCT_PROPERTIES'] as $propId => $propInfo)
                        {
                            ?>
                            <tr>
                                <td><?=$arResult['PROPERTIES'][$propId]['NAME']?></td>
                                <td>
                                    <?
                                    if (
                                        $arResult['PROPERTIES'][$propId]['PROPERTY_TYPE'] === 'L'
                                        && $arResult['PROPERTIES'][$propId]['LIST_TYPE'] === 'C'
                                    )
                                    {
                                        foreach ($propInfo['VALUES'] as $valueId => $value)
                                        {
                                            ?>
                                            <label>
                                                <input type="radio" name="<?=$arParams['PRODUCT_PROPS_VARIABLE']?>[<?=$propId?>]"
                                                       value="<?=$valueId?>" <?=($valueId == $propInfo['SELECTED'] ? '"checked"' : '')?>>
                                                <?=$value?>
                                            </label>
                                            <br>
                                            <?
                                        }
                                    }
                                    else
                                    {
                                        ?>
                                        <select name="<?=$arParams['PRODUCT_PROPS_VARIABLE']?>[<?=$propId?>]">
                                            <?
                                            foreach ($propInfo['VALUES'] as $valueId => $value)
                                            {
                                                ?>
                                                <option value="<?=$valueId?>" <?=($valueId == $propInfo['SELECTED'] ? '"selected"' : '')?>>
                                                    <?=$value?>
                                                </option>
                                                <?
                                            }
                                            ?>
                                        </select>
                                        <?
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?
                        }
                        ?>
                    </table>
                    <?
                }
                ?>
            </div>
            <?
        }

        $jsParams = array(
            'CONFIG' => array(
                'USE_CATALOG' => $arResult['CATALOG'],
                'SHOW_QUANTITY' => $arParams['USE_PRODUCT_QUANTITY'],
                'SHOW_PRICE' => !empty($arResult['ITEM_PRICES']),
                'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'] === 'Y',
                'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'] === 'Y',
                'USE_PRICE_COUNT' => $arParams['USE_PRICE_COUNT'],
                'DISPLAY_COMPARE' => $arParams['DISPLAY_COMPARE'],
                'MAIN_PICTURE_MODE' => $arParams['DETAIL_PICTURE_MODE'],
                'ADD_TO_BASKET_ACTION' => $arParams['ADD_TO_BASKET_ACTION'],
                'SHOW_CLOSE_POPUP' => $arParams['SHOW_CLOSE_POPUP'] === 'Y',
                'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                'RELATIVE_QUANTITY_FACTOR' => $arParams['RELATIVE_QUANTITY_FACTOR'],
                'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
                'USE_STICKERS' => true,
                'USE_SUBSCRIBE' => $showSubscribe,
                'SHOW_SLIDER' => $arParams['SHOW_SLIDER'],
                'SLIDER_INTERVAL' => $arParams['SLIDER_INTERVAL'],
                'ALT' => $alt,
                'TITLE' => $title,
                'MAGNIFIER_ZOOM_PERCENT' => 200,
                'USE_ENHANCED_ECOMMERCE' => $arParams['USE_ENHANCED_ECOMMERCE'],
                'DATA_LAYER_NAME' => $arParams['DATA_LAYER_NAME'],
                'BRAND_PROPERTY' => !empty($arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']])
                    ? $arResult['DISPLAY_PROPERTIES'][$arParams['BRAND_PROPERTY']]['DISPLAY_VALUE']
                    : null
            ),
            'VISUAL' => $itemIds,
            'PRODUCT_TYPE' => $arResult['PRODUCT']['TYPE'],
            'PRODUCT' => array(
                'ID' => $arResult['ID'],
                'ACTIVE' => $arResult['ACTIVE'],
                'PICT' => reset($arResult['MORE_PHOTO']),
                'NAME' => $name,
                'SUBSCRIPTION' => true,
                'ITEM_PRICE_MODE' => $arResult['ITEM_PRICE_MODE'],
                'ITEM_PRICES' => $arResult['ITEM_PRICES'],
                'ITEM_PRICE_SELECTED' => $arResult['ITEM_PRICE_SELECTED'],
                'ITEM_QUANTITY_RANGES' => $arResult['ITEM_QUANTITY_RANGES'],
                'ITEM_QUANTITY_RANGE_SELECTED' => $arResult['ITEM_QUANTITY_RANGE_SELECTED'],
                'ITEM_MEASURE_RATIOS' => $arResult['ITEM_MEASURE_RATIOS'],
                'ITEM_MEASURE_RATIO_SELECTED' => $arResult['ITEM_MEASURE_RATIO_SELECTED'],
                'SLIDER_COUNT' => $arResult['MORE_PHOTO_COUNT'],
                'SLIDER' => $arResult['MORE_PHOTO'],
                'CAN_BUY' => $arResult['CAN_BUY'],
                'CHECK_QUANTITY' => $arResult['CHECK_QUANTITY'],
                'QUANTITY_FLOAT' => is_float($arResult['ITEM_MEASURE_RATIOS'][$arResult['ITEM_MEASURE_RATIO_SELECTED']]['RATIO']),
                'MAX_QUANTITY' => $arResult['PRODUCT']['QUANTITY'],
                'STEP_QUANTITY' => $arResult['ITEM_MEASURE_RATIOS'][$arResult['ITEM_MEASURE_RATIO_SELECTED']]['RATIO'],
                'CATEGORY' => $arResult['CATEGORY_PATH'],
                'DETAIL_TEXT' => $arResult['DETAIL_TEXT'],
                'DETAIL_TEXT_TYPE' => $arResult['DETAIL_TEXT_TYPE'],
                'PREVIEW_TEXT' => $arResult['PREVIEW_TEXT'],
                'PREVIEW_TEXT_TYPE' => $arResult['PREVIEW_TEXT_TYPE'],
                'BUILD_PRICE' => $arResult['BUILD_PRICE']
            ),
            'BASKET' => array(
                'ADD_PROPS' => $arParams['ADD_PROPERTIES_TO_BASKET'] === 'Y',
                'QUANTITY' => $arParams['PRODUCT_QUANTITY_VARIABLE'],
                'PROPS' => $arParams['PRODUCT_PROPS_VARIABLE'],
                'EMPTY_PROPS' => $emptyProductProperties,
                'BASKET_URL' => $arParams['BASKET_URL'],
                'ADD_URL_TEMPLATE' => $arResult['~ADD_URL_TEMPLATE'],
                'BUY_URL_TEMPLATE' => $arResult['~BUY_URL_TEMPLATE']
            )
        );
        unset($emptyProductProperties);
    }

    if ($arParams['DISPLAY_COMPARE'])
    {
        $jsParams['COMPARE'] = array(
            'COMPARE_URL_TEMPLATE' => $arResult['~COMPARE_URL_TEMPLATE'],
            'COMPARE_DELETE_URL_TEMPLATE' => $arResult['~COMPARE_DELETE_URL_TEMPLATE'],
            'COMPARE_PATH' => $arParams['COMPARE_PATH']
        );
    }
    ?>
</div>
</div>
</div>
<script>
    BX.message({
        NOT_AVAIL_QUANTITY: '<?=GetMessageJS('K_NOT_AVAILABLE_TITLE')?>',
        AVAILABLE_QUANTITY: '<?=GetMessageJS('K_AVAILABLE_TITLE')?>',
        ECONOMY_INFO_MESSAGE: '<?=GetMessageJS('CT_BCE_CATALOG_ECONOMY_INFO2')?>',
        TITLE_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_ERROR')?>',
        TITLE_BASKET_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_TITLE_BASKET_PROPS')?>',
        BASKET_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_BASKET_UNKNOWN_ERROR')?>',
        BTN_SEND_PROPS: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_SEND_PROPS')?>',
        BTN_MESSAGE_BASKET_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_BASKET_REDIRECT')?>',
        BTN_MESSAGE_CLOSE: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE')?>',
        BTN_MESSAGE_CLOSE_POPUP: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_CLOSE_POPUP')?>',
        TITLE_SUCCESSFUL: '<?=GetMessageJS('CT_BCE_CATALOG_ADD_TO_BASKET_OK')?>',
        COMPARE_MESSAGE_OK: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_OK')?>',
        COMPARE_UNKNOWN_ERROR: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_UNKNOWN_ERROR')?>',
        COMPARE_TITLE: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_COMPARE_TITLE')?>',
        BTN_MESSAGE_COMPARE_REDIRECT: '<?=GetMessageJS('CT_BCE_CATALOG_BTN_MESSAGE_COMPARE_REDIRECT')?>',
        PRODUCT_GIFT_LABEL: '<?=GetMessageJS('CT_BCE_CATALOG_PRODUCT_GIFT_LABEL')?>',
        PRICE_TOTAL_PREFIX: '<?=GetMessageJS('CT_BCE_CATALOG_MESS_PRICE_TOTAL_PREFIX')?>',
        RELATIVE_QUANTITY_MANY: '<?=CUtil::JSEscape($arParams['MESS_RELATIVE_QUANTITY_MANY'])?>',
        RELATIVE_QUANTITY_FEW: '<?=CUtil::JSEscape($arParams['MESS_RELATIVE_QUANTITY_FEW'])?>',
        SITE_ID: '<?=CUtil::JSEscape($component->getSiteId())?>'
    });

    var <?=$obName?> = new JCCatalogElement(<?=CUtil::PhpToJSObject($jsParams, false, true)?>);
</script>

<?if (isset($arParams['DETAIL_SIMILAR_PRODUCTS']) && $arParams['DETAIL_SIMILAR_PRODUCTS'] === 'Y' && $arParams['IS_FAST_SHOW'] !=='Y'):?>
    <div class="w1200">
        <div class="similar-slider main-slider slider">
            <?php
            if (isset($arResult['PROPERTIES']['SAME_PRODUCTS_KRAYT']) && (!empty($arResult['PROPERTIES']['SAME_PRODUCTS_KRAYT']['VALUE'])))
            {
                $GLOBALS['NotItItem'] = array(
                    'ID' => $arResult['PROPERTIES']['SAME_PRODUCTS_KRAYT']['VALUE']
                );
            }
            else
            {
                $GLOBALS['NotItItem'] = array(
                    '!ID' => $arResult["ID"],
                    'IBLOCK_SECTION_ID' => $arResult['IBLOCK_SECTION_ID']
                );
            }
            ?>

            <?$APPLICATION->IncludeComponent(
                "bitrix:catalog.section",
                "product-slider-view",
                array(
                    "ACTION_VARIABLE" => "action",
                    "ADD_PICT_PROP" => $arParams["ADD_PICT_PROP"],
                    "ADD_PROPERTIES_TO_BASKET" => $arParams['ADD_PROPERTIES_TO_BASKET'],
                    "ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
                    "ADD_TO_BASKET_ACTION" => $arParams['ADD_TO_BASKET_ACTION'],
                    "AJAX_MODE" => $arParams["AJAX_MODE"],
                    "AJAX_OPTION_ADDITIONAL" => $arParams["AJAX_OPTION_ADDITIONAL"],
                    "AJAX_OPTION_HISTORY" => $arParams["AJAX_OPTION_HISTORY"],
                    "AJAX_OPTION_JUMP" => $arParams["AJAX_OPTION_JUMP"],
                    "AJAX_OPTION_STYLE" => $arParams["AJAX_OPTION_STYLE"],
                    "BACKGROUND_IMAGE" => $arParams["BACKGROUND_IMAGE"],
                    "BASKET_URL" => SITE_DIR."basket/",
                    "BROWSER_TITLE" => $arParams["BROWSER_TITLE"],
                    "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                    "CACHE_GROUPS" => $arParams['CACHE_GROUPS'],
                    "CACHE_TIME" => $arParams['CACHE_TIME'],
                    "CACHE_TYPE" => $arParams['CACHE_TYPE'],
                    "COMPATIBLE_MODE" => $arParams["COMPATIBLE_MODE"],
                    "CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
                    "CUSTOM_FILTER" => $arParams["CUSTOM_FILTER"],
                    "DETAIL_URL" => $arParams["DETAIL_URL"],
                    "DISABLE_INIT_JS_IN_COMPONENT" => $arParams["DISABLE_INIT_JS_IN_COMPONENT"],
                    "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                    "DISPLAY_COMPARE" => $arParams['DISPLAY_COMPARE'],
                    "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                    "ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
                    "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
                    "ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
                    "ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
                    "ENLARGE_PRODUCT" => $arParams["ENLARGE_PRODUCT"],
                    "FILTER_NAME" => "NotItItem",
                    "HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
                    "HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
                    "IBLOCK_ID" => $arParams['IBLOCK_ID'],
                    "IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
                    "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
                    "LABEL_PROP" => $arParams['LABEL_PROP'],
                    "LAZY_LOAD" => $arParams["LAZY_LOAD"],
                    "LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
                    "LOAD_ON_SCROLL" => $arParams["LOAD_ON_SCROLL"],
                    "MESSAGE_404" => $arParams["MESSAGE_404"],
                    "MESS_BTN_ADD_TO_BASKET" => $arParams['MESS_BTN_ADD_TO_BASKET'],
                    "MESS_BTN_BUY" => $arParams['MESS_BTN_BUY'],
                    "MESS_BTN_DETAIL" => $arParams['MESS_BTN_DETAIL'],
                    "MESS_BTN_SUBSCRIBE" => $arParams['MESS_BTN_SUBSCRIBE'],
                    "MESS_NOT_AVAILABLE" => $arParams['MESS_NOT_AVAILABLE'],
                    "META_DESCRIPTION" => $arParams["META_DESCRIPTION"],
                    "META_KEYWORDS" => $arParams["META_KEYWORDS"],
                    "OFFERS_CART_PROPERTIES" => $arParams['OFFERS_CART_PROPERTIES'],
                    "OFFERS_FIELD_CODE" => $arParams['OFFERS_FIELD_CODE'],
                    "OFFERS_LIMIT" => $arParams["OFFERS_LIMIT"],
                    "OFFERS_PROPERTY_CODE" => $arParams['OFFERS_PROPERTY_CODE'],
                    "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
                    "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
                    "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
                    "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
                    "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                    "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                    "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                    "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                    "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                    "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                    "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                    "PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
                    "PARTIAL_PRODUCT_PROPERTIES" => $arParams["PARTIAL_PRODUCT_PROPERTIES"],
                    "PRICE_CODE" => $arParams['PRICE_CODE'],
                    "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
                    "PRODUCT_BLOCKS_ORDER" => $arParams["PRODUCT_BLOCKS_ORDER"],
                    "PRODUCT_DISPLAY_MODE" => $arParams["PRODUCT_DISPLAY_MODE"],
                    "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                    "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
                    "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
                    "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
                    "PRODUCT_ROW_VARIANTS" => $arParams["PRODUCT_ROW_VARIANTS"],
                    "PRODUCT_SUBSCRIPTION" => $arParams["PRODUCT_SUBSCRIPTION"],
                    "PROPERTY_CODE" => $arParams['PROPERTY_CODE'],
                    "PROPERTY_CODE_MOBILE" => $arParams["PROPERTY_CODE_MOBILE"],
                    "RCM_PROD_ID" => $arParams["RCM_PROD_ID"],
                    "RCM_TYPE" => $arParams["RCM_TYPE"],
                    "SECTION_CODE" => "",
                    "SECTION_ID" => "",
                    "SECTION_ID_VARIABLE" => "SECTION_ID",
                    "SECTION_URL" => "",
                    "SECTION_USER_FIELDS" => array(
                        0 => "",
                        1 => "",
                    ),
                    "SEF_MODE" => $arParams["SEF_MODE"],
                    "SET_BROWSER_TITLE" => $arParams["SET_BROWSER_TITLE"],
                    "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                    "SET_META_DESCRIPTION" => $arParams["SET_META_DESCRIPTION"],
                    "SET_META_KEYWORDS" => $arParams["SET_META_KEYWORDS"],
                    "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                    "SET_TITLE" => $arParams["SET_TITLE"],
                    "SHOW_404" => $arParams["SHOW_404"],
                    "SHOW_ALL_WO_SECTION" => "Y",
                    "SHOW_CLOSE_POPUP" => $arParams['SHOW_CLOSE_POPUP'],
                    "SHOW_DISCOUNT_PERCENT" => $arParams['SHOW_DISCOUNT_PERCENT'],
                    "SHOW_FROM_SECTION" => $arParams["SHOW_FROM_SECTION"],
                    "SHOW_MAX_QUANTITY" => $arParams['SHOW_MAX_QUANTITY'],
                    "SHOW_OLD_PRICE" => $arParams["SHOW_OLD_PRICE"],
                    "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
                    "SHOW_SLIDER" => $arParams["SHOW_SLIDER"],
                    "SLIDER_INTERVAL" => $arParams["SLIDER_INTERVAL"],
                    "SLIDER_PROGRESS" => $arParams["SLIDER_PROGRESS"],
                    "TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
                    "USE_ENHANCED_ECOMMERCE" => $arParams["USE_ENHANCED_ECOMMERCE"],
                    "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
                    "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
                    "USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
                    "USE_FILTER" => $arParams["USE_FILTER"],
                    "COMPONENT_TEMPLATE" => $arParams["COMPONENT_TEMPLATE"],
                    "OFFER_ADD_PICT_PROP" => $arParams["OFFER_ADD_PICT_PROP"],
                    "OFFER_TREE_PROPS" => $arParams["OFFER_TREE_PROPS"],
                    "DISCOUNT_PERCENT_POSITION" => $arParams["DISCOUNT_PERCENT_POSITION"],
                    "SEF_RULE" => $arParams["SEF_RULE"],
                    "SECTION_CODE_PATH" => $arParams["SECTION_CODE_PATH"],
                    "LABEL_PROP_MOBILE" => $arParams["LABEL_PROP_MOBILE"],
                    "LABEL_PROP_POSITION" => $arParams["LABEL_PROP_POSITION"],
                    "TITLE_BOX" => ($arParams['DETAIL_SIMILAR_PRODUCTS_TITLE'])? $arParams['DETAIL_SIMILAR_PRODUCTS_TITLE'] : '',
                ),
                $component
            );?>
        </div>
    </div>
<?endif;?>

<?if($arParams['BUY_ONE_CLICK'] && empty($arParams['IS_FAST_SHOW'])):?>
    <div class="block_buy_on_click">
        <?$APPLICATION->IncludeComponent(
            "krayt:furniture.one.click",
            "",
            Array(
                "ELEMENT_ID" => $arResult['ID'],
                "K_ONE_BNT_NAME" => $arParams['DETAIL_ONE_BNT_NAME'],
                "K_ONE_BTN_SEND" => $arParams['DETAIL_ONE_BTN_SEND'],
                "K_ONE_EVENT_TYPE" => $arParams['DETAIL_ONE_EVENT_TYPE'],
                "K_ONE_FORM_TITLE" => $arParams['DETAIL_ONE_FORM_TITLE'],
                "K_ONE_TEXT_OK" => $arParams['DETAIL_ONE_TEXT_OK'],
                "USER_CONSENT" => $arParams['USER_CONSENT'],
                "USER_CONSENT_ID" => $arParams['USER_CONSENT_ID'],
                "USER_CONSENT_IS_CHECKED" => $arParams['USER_CONSENT_IS_CHECKED'],
                "USER_CONSENT_IS_LOADED" => $arParams['USER_CONSENT_IS_LOADED'],
                "LABEL_TEXT" => ($arParams['USER_CONSENT_LABEL_TEXT_ONE_CLICK'])? $arParams['USER_CONSENT_LABEL_TEXT_ONE_CLICK'] : '',
            ),
            $component
        );?>
    </div>
<?endif;?>

<?if($arParams['USE_QUESTION_PRODUCT'] == 'Y'):?>
    <?$APPLICATION->IncludeComponent(
        "a-de:form.question.product",
        "",
        Array(
            "ELEMENT_ID" => $arResult['ID'],
            'QUESTION_PRODUCT_IBLOCK_TYPE' => $arParams['QUESTION_PRODUCT_IBLOCK_TYPE'],
            'QUESTION_PRODUCT_IBLOCK' => $arParams['QUESTION_PRODUCT_IBLOCK'],
            'QUESTION_PRODUCT_EVENT_MESSAGE_ID' => $arParams['QUESTION_PRODUCT_EVENT_MESSAGE_ID'],
            'QUESTION_PRODUCT_FORM_NAME' => $arParams['QUESTION_PRODUCT_FORM_NAME'],
            'QUESTION_PRODUCT_SUBMIT_FORM_BTN' => $arParams['QUESTION_PRODUCT_SUBMIT_FORM_BTN'],
            'QUESTION_PRODUCT_SUCCESS_TEXT' => $arParams['QUESTION_PRODUCT_SUCCESS_TEXT'],
            'QUESTION_PRODUCT_USE_CAPTCHA' => $arParams['QUESTION_PRODUCT_USE_CAPTCHA'],
        ),
        $component
    );?>
<?endif;?>

<?if($arResult['MORE_COLOR_NABOR']):
    $GLOBALS['moreColorFilter'] = array(
        'ID' => 0
    );
    ?>
    <?$APPLICATION->IncludeComponent(
    "bitrix:catalog.section",
    "modal_slider",
    array(
        "ACTION_VARIABLE" => "action",
        "ADD_PICT_PROP" => $arParams["ADD_PICT_PROP"],
        "ADD_PROPERTIES_TO_BASKET" => $arParams['ADD_PROPERTIES_TO_BASKET'],
        "ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
        "ADD_TO_BASKET_ACTION" => $arParams['ADD_TO_BASKET_ACTION'],
        "AJAX_MODE" => $arParams["AJAX_MODE"],
        "AJAX_OPTION_ADDITIONAL" => $arParams["AJAX_OPTION_ADDITIONAL"],
        "AJAX_OPTION_HISTORY" => $arParams["AJAX_OPTION_HISTORY"],
        "AJAX_OPTION_JUMP" => $arParams["AJAX_OPTION_JUMP"],
        "AJAX_OPTION_STYLE" => $arParams["AJAX_OPTION_STYLE"],
        "BACKGROUND_IMAGE" => $arParams["BACKGROUND_IMAGE"],
        "BASKET_URL" => SITE_DIR."basket/",
        "BROWSER_TITLE" => $arParams["BROWSER_TITLE"],
        "CACHE_FILTER" => $arParams["CACHE_FILTER"],
        "CACHE_GROUPS" => $arParams['CACHE_GROUPS'],
        "CACHE_TIME" => $arParams['CACHE_TIME'],
        "CACHE_TYPE" => $arParams['CACHE_TYPE'],
        "COMPATIBLE_MODE" => $arParams["COMPATIBLE_MODE"],
        "CONVERT_CURRENCY" => $arParams["CONVERT_CURRENCY"],
        "CUSTOM_FILTER" => $arParams["CUSTOM_FILTER"],
        "DETAIL_URL" => $arParams["DETAIL_URL"],
        "DISABLE_INIT_JS_IN_COMPONENT" => $arParams["DISABLE_INIT_JS_IN_COMPONENT"],
        "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
        "DISPLAY_COMPARE" => $arParams['DISPLAY_COMPARE'],
        "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
        "ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
        "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
        "ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
        "ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
        "ENLARGE_PRODUCT" => $arParams["ENLARGE_PRODUCT"],
        "FILTER_NAME" => "moreColorFilter",
        'FILTER_DATA_AJAX' => $arResult['MORE_COLOR_NABOR'],
        "HIDE_NOT_AVAILABLE" => $arParams["HIDE_NOT_AVAILABLE"],
        "HIDE_NOT_AVAILABLE_OFFERS" => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],
        "IBLOCK_ID" => $arParams['IBLOCK_ID'],
        "IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
        "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
        "LABEL_PROP" => $arParams['LABEL_PROP'],
        "LAZY_LOAD" => $arParams["LAZY_LOAD"],
        "LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
        "LOAD_ON_SCROLL" => $arParams["LOAD_ON_SCROLL"],
        "MESSAGE_404" => $arParams["MESSAGE_404"],
        "MESS_BTN_ADD_TO_BASKET" => $arParams['MESS_BTN_ADD_TO_BASKET'],
        "MESS_BTN_BUY" => $arParams['MESS_BTN_BUY'],
        "MESS_BTN_DETAIL" => $arParams['MESS_BTN_DETAIL'],
        "MESS_BTN_SUBSCRIBE" => $arParams['MESS_BTN_SUBSCRIBE'],
        "MESS_NOT_AVAILABLE" => $arParams['MESS_NOT_AVAILABLE'],
        "META_DESCRIPTION" => $arParams["META_DESCRIPTION"],
        "META_KEYWORDS" => $arParams["META_KEYWORDS"],
        "OFFERS_CART_PROPERTIES" => $arParams['OFFERS_CART_PROPERTIES'],
        "OFFERS_FIELD_CODE" => $arParams['OFFERS_FIELD_CODE'],
        "OFFERS_LIMIT" => $arParams["OFFERS_LIMIT"],
        "OFFERS_PROPERTY_CODE" => $arParams['OFFERS_PROPERTY_CODE'],
        "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
        "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
        "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
        "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
        "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
        "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
        "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
        "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
        "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
        "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
        "PAGER_TITLE" => $arParams["PAGER_TITLE"],
        "PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
        "PARTIAL_PRODUCT_PROPERTIES" => $arParams["PARTIAL_PRODUCT_PROPERTIES"],
        "PRICE_CODE" => $arParams['PRICE_CODE'],
        "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
        "PRODUCT_BLOCKS_ORDER" => $arParams["PRODUCT_BLOCKS_ORDER"],
        "PRODUCT_DISPLAY_MODE" => $arParams["PRODUCT_DISPLAY_MODE"],
        "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
        "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],
        "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
        "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
        "PRODUCT_ROW_VARIANTS" => $arParams["PRODUCT_ROW_VARIANTS"],
        "PRODUCT_SUBSCRIPTION" => $arParams["PRODUCT_SUBSCRIPTION"],
        "PROPERTY_CODE" => $arParams['PROPERTY_CODE'],
        "PROPERTY_CODE_MOBILE" => $arParams["PROPERTY_CODE_MOBILE"],
        "RCM_PROD_ID" => $arParams["RCM_PROD_ID"],
        "RCM_TYPE" => $arParams["RCM_TYPE"],
        "SECTION_CODE" => "",
        "SECTION_ID" => "",
        "SECTION_ID_VARIABLE" => "SECTION_ID",
        "SECTION_URL" => "",
        "SECTION_USER_FIELDS" => array(
            0 => "",
            1 => "",
        ),
        "SEF_MODE" => $arParams["SEF_MODE"],
        "SET_BROWSER_TITLE" => $arParams["SET_BROWSER_TITLE"],
        "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
        "SET_META_DESCRIPTION" => $arParams["SET_META_DESCRIPTION"],
        "SET_META_KEYWORDS" => $arParams["SET_META_KEYWORDS"],
        "SET_STATUS_404" => $arParams["SET_STATUS_404"],
        "SET_TITLE" => $arParams["SET_TITLE"],
        "SHOW_404" => $arParams["SHOW_404"],
        "SHOW_ALL_WO_SECTION" => "Y",
        "SHOW_CLOSE_POPUP" => $arParams['SHOW_CLOSE_POPUP'],
        "SHOW_DISCOUNT_PERCENT" => $arParams['SHOW_DISCOUNT_PERCENT'],
        "SHOW_FROM_SECTION" => $arParams["SHOW_FROM_SECTION"],
        "SHOW_MAX_QUANTITY" => $arParams['SHOW_MAX_QUANTITY'],
        "SHOW_OLD_PRICE" => $arParams["SHOW_OLD_PRICE"],
        "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],
        "SHOW_SLIDER" => $arParams["SHOW_SLIDER"],
        "SLIDER_INTERVAL" => $arParams["SLIDER_INTERVAL"],
        "SLIDER_PROGRESS" => $arParams["SLIDER_PROGRESS"],
        "TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
        "USE_ENHANCED_ECOMMERCE" => $arParams["USE_ENHANCED_ECOMMERCE"],
        "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
        "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
        "USE_PRODUCT_QUANTITY" => $arParams["USE_PRODUCT_QUANTITY"],
        "USE_FILTER" => $arParams["USE_FILTER"],
        "COMPONENT_TEMPLATE" => $arParams["COMPONENT_TEMPLATE"],
        "OFFER_ADD_PICT_PROP" => $arParams["OFFER_ADD_PICT_PROP"],
        "OFFER_TREE_PROPS" => $arParams["OFFER_TREE_PROPS"],
        "DISCOUNT_PERCENT_POSITION" => $arParams["DISCOUNT_PERCENT_POSITION"],
        "SEF_RULE" => $arParams["SEF_RULE"],
        "SECTION_CODE_PATH" => $arParams["SECTION_CODE_PATH"],
        "LABEL_PROP_MOBILE" => $arParams["LABEL_PROP_MOBILE"],
        "LABEL_PROP_POSITION" => $arParams["LABEL_PROP_POSITION"],
        "TITLE_BOX" => ($arParams['DETAIL_SIMILAR_PRODUCTS_TITLE'])? $arParams['DETAIL_SIMILAR_PRODUCTS_TITLE'] : '',

    ),
    $component
);?>
<?endif;?>

<?
unset($actualItem, $itemIds, $jsParams);
?>
<script>
    $(function () {
        /*$('.product-item-scu-block>.product-item-scu-list').on('click', function () {
            $(this).toggleClass('active');
        });
        $('.product-item-scu-block>.product-item-scu-list .product-item-scu-item-list>li').on('click', function () {
            $(this).closest('.product-item-scu-list').find('.select-val').text( $(this).text() );
        });*/

        $('#crm-tkani-select-block>li').on('click', function(){
            $(this).addClass('selected').siblings().removeClass('selected');
            let price = $(this).data('price-formated');
            $('.product-item-detail-price-current').html(price||'0');
            $('.product-item-detail-price .product-item-detail-price-old').html($(this).data('base-price'));
            $('.product-item-detail-price .product-item-label-ring').html('-'+$(this).data('percent')+'%');
        });

        $('.btn.btn-primary.product-item-detail-buy-button').on('click', function(){
            let tkan = $('#crm-tkani-select-block>li.selected').data('id');
			if(!tkan) tkan = '';
            $.post('/ajax/add2basket.php', {id: <?=$arResult['ID']?>, tkan: tkan}, function () {
                <?=$obName?>.add2Basket();
            });
        });
    });

    lazyload();
</script>
<div class="sub-alert"></div>

