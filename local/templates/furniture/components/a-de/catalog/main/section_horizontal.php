<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Application;
/**
 * @global CMain $APPLICATION
 * @var CBitrixComponent $component
 * @var array $arParams
 * @var array $arResult
 * @var array $arCurSection
 * @var array $arSortData
 * @var bool $isFilter
 */

if(!function_exists('mb_ucfirst')){
    function mb_ucfirst($string){
        $firstChar = mb_substr($string, 0, 1);
        $then = mb_substr($string, 1, null);
        return mb_strtoupper($firstChar) . $then;
    }
}

$request = Application::getInstance()->getContext()->getRequest();

if (isset($arParams['USE_COMMON_SETTINGS_BASKET_POPUP']) && $arParams['USE_COMMON_SETTINGS_BASKET_POPUP'] === 'Y') {
    $basketAction = isset($arParams['COMMON_ADD_TO_BASKET_ACTION']) ? $arParams['COMMON_ADD_TO_BASKET_ACTION'] : '';
} else {
    $basketAction = isset($arParams['SECTION_ADD_TO_BASKET_ACTION']) ? $arParams['SECTION_ADD_TO_BASKET_ACTION'] : '';
}

$sectionStyleCss = CKrayt_furniture::getSectionImgPath($arCurSection);

//$url_image_title = CFile::GetPath($arCurSection['UF_IMAGE_TITLE']);
if($arCurSection['NAME'])
{
    $APPLICATION->SetPageProperty("CATALOG_SECTION_NAME",$arCurSection['NAME']);
}
$tabFilter = $request->getCookie('TAB_FILTER')?$request->getCookie('TAB_FILTER'):'#characteristics'

?>
<? $activeElements = CIBlockSection::GetSectionElementsCount($arCurSection['ID'], Array("CNT_ACTIVE" => "Y"));?>

<?//IS FILTER SELECT
        if ($isFilter && $arParams['USE_FILTER'] == 'Y') {

            $statusFilter = 'active';
            $statusFilterCatalog = '';
            if ($arParams['SHOW_DEFAULT_FILTER'] == 'Y') {
                $statusFilter = '';
                $statusFilterCatalog = 'active';
            }
            if ($request->getCookieRaw('statusFilter') == 'hidden') {
                $statusFilter = '';
                $statusFilterCatalog = 'active';
            } elseif ($request->getCookieRaw('statusFilter') == 'show') {
                $statusFilter = 'active';
                $statusFilterCatalog = '';
            }
            $colCatalog = 'col-xl-9 col-lg-9';
        }else{
            $statusFilterCatalog = 'active';

            $colCatalog = 'col-xl-12 col-lg-12';
        }
?>

<div class="catalog_list_title">
    <div class="catalog_image_list_title"
         style="<?=$sectionStyleCss?>">
        <div class="catalog_list_title_wrp">
            <h1 class="catalog-title"><?$APPLICATION->ShowProperty("CATALOG_SECTION_NAME",\Bitrix\Main\Localization\Loc::getMessage('TITLE_CATALOG'))?></h1>
            <div class="breadcrumbs-wrapper">
                <? $APPLICATION->IncludeComponent(
                    "bitrix:breadcrumb",
                    "main",
                    Array(
                        "PATH" => "",
                        "SITE_ID" => "s1",
                        "START_FROM" => "0"
                    )
                ); ?>
            </div>
        </div>
    </div>
</div>

<div class="catalog-filter-wrapper">
            <?
            if($arCurSection['ID']){
                $APPLICATION->IncludeComponent(
                    "krayt:filter.collection_section.furniture",
                    "list_catalog",
                    array(
                        "IBLOCK_TYPE" => $arParams['FILTER_COLLECTION_IBLOCK_TYPE'],
                        "IBLOCK_ID" => $arParams['FILTER_COLLECTION_IBLOCK_ID'],
                        "SECTION_ID" => $arCurSection['ID'],
                        "SECTION_PAGE_URL" => $arCurSection['SECTION_PAGE_URL'],
                        "FILTER_COLLECTION_CNT" => $arParams['FILTER_COLLECTION_CNT'],
                        "ID_CURRENT" => $arResult['ID_FILTER_COLLECTION'],
                        "SEF_FOLDER" => $arParams['SEF_FOLDER']
                    ),
                    $component,
                    array('HIDE_ICONS' => 'Y')
                );
            }
            ?>

            <div class="filter-container">
                <?
                //include sort filter line
                include 'section_horizontal/sort.php'?>
                <div class="row pos-relative">
                    <div class="bx-filter-container-box col-xl-3 col-lg-3 col-md-12 <?=$statusFilter?>">
                        <?
                        //include filter componet
                        include 'section_horizontal/fiter.php'
                        ?>
                    </div>
                    <div class="catalog-with-filter <?=$colCatalog?> col-md-12 <?=$statusFilterCatalog?>">
                        <?
                            $intSectionID = $APPLICATION->IncludeComponent(
                                "bitrix:catalog.section",
                                "",
                                array(
                                    "PODBOKI_TEXT" => $GLOBALS['PODBORKI_TEXT'],
                                    "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                                    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                                    "SELECT_INTERER_CODE" => $arSortData['SELECT_INTERER_CODE'],//способ отображения фото в интерье  или нет
                                    "ELEMENT_SORT_FIELD" => $arSortData['SORT_FIELD'],
                                    "ELEMENT_SORT_ORDER" => $arSortData['SORT_ORDER'],
                                    "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
                                    "ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
                                    "PROPERTY_CODE" => $arParams["LIST_PROPERTY_CODE"],
                                    "PROPERTY_CODE_MOBILE" => $arParams["LIST_PROPERTY_CODE_MOBILE"],
                                    "META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
                                    "META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
                                    "BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
                                    "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                                    "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
                                    "BASKET_URL" => $arParams["BASKET_URL"],
                                    "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
                                    "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                                    "SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
                                    "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
                                    "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
                                    "FILTER_NAME" => $arParams["FILTER_NAME"],
                                    "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                    "CACHE_TIME" => $arParams["CACHE_TIME"],
                                    "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                                    "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                                    "SET_TITLE" => $arParams["SET_TITLE"],
                                    "MESSAGE_404" => $arParams["~MESSAGE_404"],
                                    "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                                    "SHOW_404" => $arParams["SHOW_404"],
                                    "FILE_404" => $arParams["FILE_404"],
                                    "DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
                                    "PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
                                    "LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
                                    "PRICE_CODE" => $arParams["PRICE_CODE"],
                                    "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
                                    "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],

                                    "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
                                    "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
                                    "ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
                                    "PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
                                    "PRODUCT_PROPERTIES" => $arParams["PRODUCT_PROPERTIES"],

                                    "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                                    "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                                    "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                                    "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                                    "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                                    "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                                    "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                                    "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                                    "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                                    "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                                    "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                                    "LAZY_LOAD" => $arParams["LAZY_LOAD"],
                                    "MESS_BTN_LAZY_LOAD" => $arParams["~MESS_BTN_LAZY_LOAD"],
                                    "LOAD_ON_SCROLL" => $arParams["LOAD_ON_SCROLL"],

                                    "OFFERS_CART_PROPERTIES" => $arParams["OFFERS_CART_PROPERTIES"],
                                    "OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
                                    "OFFERS_PROPERTY_CODE" => $arParams["LIST_OFFERS_PROPERTY_CODE"],
                                    "OFFERS_SORT_FIELD" => $sort,
                                    "OFFERS_SORT_ORDER" => $sort_po,
                                    "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
                                    "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
                                    "OFFERS_LIMIT" => $arParams["LIST_OFFERS_LIMIT"],

                                    "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
                                    "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                                    "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                                    "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
                                    "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
                                    'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                    'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                                    'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
                                    'HIDE_NOT_AVAILABLE_OFFERS' => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],

                                    'LABEL_PROP' => $arParams['LABEL_PROP'],
                                    'LABEL_PROP_MOBILE' => $arParams['LABEL_PROP_MOBILE'],
                                    'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],
                                    'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
                                    'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
                                    'PRODUCT_BLOCKS_ORDER' => $arParams['LIST_PRODUCT_BLOCKS_ORDER'],
                                    'PRODUCT_ROW_VARIANTS' => $arParams['LIST_PRODUCT_ROW_VARIANTS'],
                                    'ENLARGE_PRODUCT' => $arParams['LIST_ENLARGE_PRODUCT'],
                                    'ENLARGE_PROP' => isset($arParams['LIST_ENLARGE_PROP']) ? $arParams['LIST_ENLARGE_PROP'] : '',
                                    'SHOW_SLIDER' => $arParams['LIST_SHOW_SLIDER'],
                                    'SLIDER_INTERVAL' => isset($arParams['LIST_SLIDER_INTERVAL']) ? $arParams['LIST_SLIDER_INTERVAL'] : '',
                                    'SLIDER_PROGRESS' => isset($arParams['LIST_SLIDER_PROGRESS']) ? $arParams['LIST_SLIDER_PROGRESS'] : '',

                                    'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
                                    'OFFER_TREE_PROPS' => $arParams['OFFER_TREE_PROPS'],
                                    'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                                    'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
                                    'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                                    'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
                                    'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                                    'MESS_SHOW_MAX_QUANTITY' => (isset($arParams['~MESS_SHOW_MAX_QUANTITY']) ? $arParams['~MESS_SHOW_MAX_QUANTITY'] : ''),
                                    'RELATIVE_QUANTITY_FACTOR' => (isset($arParams['RELATIVE_QUANTITY_FACTOR']) ? $arParams['RELATIVE_QUANTITY_FACTOR'] : ''),
                                    'MESS_RELATIVE_QUANTITY_MANY' => (isset($arParams['~MESS_RELATIVE_QUANTITY_MANY']) ? $arParams['~MESS_RELATIVE_QUANTITY_MANY'] : ''),
                                    'MESS_RELATIVE_QUANTITY_FEW' => (isset($arParams['~MESS_RELATIVE_QUANTITY_FEW']) ? $arParams['~MESS_RELATIVE_QUANTITY_FEW'] : ''),
                                    'MESS_BTN_BUY' => (isset($arParams['~MESS_BTN_BUY']) ? $arParams['~MESS_BTN_BUY'] : ''),
                                    'MESS_BTN_ADD_TO_BASKET' => (isset($arParams['~MESS_BTN_ADD_TO_BASKET']) ? $arParams['~MESS_BTN_ADD_TO_BASKET'] : ''),
                                    'MESS_BTN_SUBSCRIBE' => (isset($arParams['~MESS_BTN_SUBSCRIBE']) ? $arParams['~MESS_BTN_SUBSCRIBE'] : ''),
                                    'MESS_BTN_DETAIL' => (isset($arParams['~MESS_BTN_DETAIL']) ? $arParams['~MESS_BTN_DETAIL'] : ''),
                                    'MESS_NOT_AVAILABLE' => (isset($arParams['~MESS_NOT_AVAILABLE']) ? $arParams['~MESS_NOT_AVAILABLE'] : ''),
                                    'MESS_BTN_COMPARE' => (isset($arParams['~MESS_BTN_COMPARE']) ? $arParams['~MESS_BTN_COMPARE'] : ''),

                                    'USE_ENHANCED_ECOMMERCE' => (isset($arParams['USE_ENHANCED_ECOMMERCE']) ? $arParams['USE_ENHANCED_ECOMMERCE'] : ''),
                                    'DATA_LAYER_NAME' => (isset($arParams['DATA_LAYER_NAME']) ? $arParams['DATA_LAYER_NAME'] : ''),
                                    'BRAND_PROPERTY' => (isset($arParams['BRAND_PROPERTY']) ? $arParams['BRAND_PROPERTY'] : ''),

                                    'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
                                    "ADD_SECTIONS_CHAIN" => $arParams['ADD_SECTIONS_CHAIN'],
                                    'ADD_TO_BASKET_ACTION' => $basketAction,
                                    'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
                                    'COMPARE_PATH' => $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['compare'],
                                    'COMPARE_NAME' => $arParams['COMPARE_NAME'],
                                    'BACKGROUND_IMAGE' => (isset($arParams['SECTION_BACKGROUND_IMAGE']) ? $arParams['SECTION_BACKGROUND_IMAGE'] : ''),
                                    'COMPATIBLE_MODE' => (isset($arParams['COMPATIBLE_MODE']) ? $arParams['COMPATIBLE_MODE'] : ''),
                                    'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : ''),
                                    "STOKS_IBLOCK" => $arParams['STOKS_IBLOCK'],

                                 //   "SET_META_KEYWORDS" => $set_meta_keywords,
                                  //  "SET_META_DESCRIPTION" => $set_meta_dis,
                                    "AJAX_MODE" => "N",

                                ),
                                $component
                                );
                        ?>
                        <?php
                        $CUR_SEO_PAGE_INFO = [];
                        $arResSeo=CIBlockElement::GetList(['SORT'=>'asc'], ['IBLOCK_ID'=>46, 'ACTIVE'=>'Y', '%PROPERTY_URL'=>'*'], false, false, array("NAME","IBLOCK_SECTION_ID", "ID","PREVIEW_TEXT","PREVIEW_PICTURE", "DETAIL_TEXT", "DETAIL_PICTURE","PROPERTY_URL","PROPERTY_TEMPLATE","PROPERTY_SEO_TITLE","PROPERTY_SEO_DESCRIPTION","PROPERTY_SEO_KEYWORDS", "PROPERTY_H1"));
                        while($obSeo=$arResSeo->fetch()){
                            $seoUrl = $obSeo['PROPERTY_URL_VALUE'];
                            $seoUrl = preg_quote(preg_replace('/\*+/', '@', $seoUrl), '#');
                            $seoUrl = str_replace('@', '[a-z0-9_]+', $seoUrl);
                            if(preg_match('#'.$seoUrl.'#i', $APPLICATION->GetCurPage(false))){
                                $replacementArr = [];
                                if(preg_match('#/f-([a-z0-9/_-]+)-s/#i', $APPLICATION->GetCurPage(false), $matc)){
                                    if($matc[1]){
                                        $filtArr = [];
                                        $allTransVals = [];
                                        $segm1 = explode('/', $matc[1]);
                                        foreach($segm1 as $seg){
                                            $allTransVals[] = explode('-is-', $seg)[0];
                                            $fval = explode('-is-', $seg)[1];
                                            $allTransVals = array_merge($allTransVals, explode('-or-', $fval));
                                            $filtArr[explode('-is-', $seg)[0]] = explode('-or-', $fval);
                                        }
                                        $allTransVals = array_values(array_filter($allTransVals));
                                        if($allTransVals){
                                            $transValues = [];
                                            $res160 = CIBlockElement::GetList([], ['IBLOCK_ID'=>47, 'NAME'=>$allTransVals], false,false, ['ID', 'PROPERTY_PROP_VALS', 'NAME']);
                                            while($res160Data = $res160->Fetch()){
                                                $transValues[$res160Data['NAME']] = $res160Data['PROPERTY_PROP_VALS_VALUE'];
                                            }
                                            foreach($filtArr as $fkey=>$fVal){
                                                if(isset($transValues[$fkey])){
                                                    $transFilterVals = [];
                                                    foreach($fVal as $v){
                                                        if(isset($transValues[$v])){
                                                            $transFilterVals[] = $transValues[$v];
                                                        }
                                                    }
                                                    $replacementArr['FILTER'][] = [str_replace('*', '', $transValues[$fkey]), str_replace('*', '', implode(', ', $transFilterVals))];
                                                }else{
                                                    continue;
                                                }
                                            }
                                        }
                                    }
                                }
                                if($arCurSection) $replacementArr['SECTION'] = str_replace('*', '', $arCurSection['NAME']);
                                //подставляем значения в мета-тегах
                                foreach(['PROPERTY_H1_VALUE', 'PROPERTY_SEO_TITLE_VALUE', 'PROPERTY_SEO_DESCRIPTION_VALUE', 'PROPERTY_SEO_KEYWORDS_VALUE', 'NAME'] as $metaTag){
                                    $obSeo[$metaTag] = str_replace('[название раздела]', mb_strtolower($replacementArr['SECTION']), $obSeo[$metaTag]);
                                    $obSeo[$metaTag] = str_replace('[Название раздела]', mb_ucfirst($replacementArr['SECTION']), $obSeo[$metaTag]);
                                    foreach($replacementArr['FILTER'] as $fi=>$curFltr){
                                        $obSeo[$metaTag] = str_replace('[название фильтра'.($fi?($fi+1):'').']', mb_strtolower($curFltr[0]), $obSeo[$metaTag]);
                                        $obSeo[$metaTag] = str_replace('[значение фильтра'.($fi?($fi+1):'').']', mb_strtolower($curFltr[1]), $obSeo[$metaTag]);

                                        $obSeo[$metaTag] = str_replace('[Название фильтра'.($fi?($fi+1):'').']', mb_ucfirst($curFltr[0]), $obSeo[$metaTag]);
                                        $obSeo[$metaTag] = str_replace('[Значение фильтра'.($fi?($fi+1):'').']', mb_ucfirst($curFltr[1]), $obSeo[$metaTag]);
                                    }
                                }
                                $CUR_SEO_PAGE_INFO = $obSeo;
                                break;
                            }
                        }
                        if(strlen($CUR_SEO_PAGE_INFO['PROPERTY_SEO_TITLE_VALUE'])>0){
                            $APPLICATION->SetPageProperty('title', $CUR_SEO_PAGE_INFO['PROPERTY_SEO_TITLE_VALUE']);
                            $APPLICATION->SetTitle($CUR_SEO_PAGE_INFO['PROPERTY_SEO_TITLE_VALUE']);
                        }
                        if(strlen($CUR_SEO_PAGE_INFO['PROPERTY_SEO_DESCRIPTION_VALUE'])>0){
                            $APPLICATION->SetPageProperty('description', $CUR_SEO_PAGE_INFO['PROPERTY_SEO_DESCRIPTION_VALUE']);

                        }
                        if(strlen($CUR_SEO_PAGE_INFO['PROPERTY_SEO_KEYWORDS_VALUE'])>0){
                            $APPLICATION->SetPageProperty('keywords', $CUR_SEO_PAGE_INFO['PROPERTY_SEO_KEYWORDS_VALUE']);
                        }
                        if(strlen($CUR_SEO_PAGE_INFO['PROPERTY_H1_VALUE'])>0){
                            $APPLICATION->SetPageProperty("CATALOG_SECTION_NAME", $CUR_SEO_PAGE_INFO['PROPERTY_H1_VALUE']);
                        }


                        $curPage = $APPLICATION->GetCurPage(false);
                        if(($curPage == '/catalog/') || preg_match('#/catalog/((.+)/)?f-(.+)-s/#i', $curPage)){
                            $arSelect = ['NAME', 'PREVIEW_TEXT', 'PROPERTY_SEO_TITLE', 'PROPERTY_SEO_DESCRIPTION', 'PROPERTY_SEO_KEYWORDS', 'PROPERTY_H1'];
                            $res = CIBlockElement::GetList([], ['IBLOCK_ID'=>46, 'ACTIVE'=>'Y', 'PROPERTY_URL'=> $curPage], false,false, $arSelect);
                            if($resData = $res->Fetch()){
                                $APPLICATION->SetPageProperty("robots", "index, follow");
                                $APPLICATION->SetPageProperty("keywords", $resData['PROPERTY_SEO_KEYWORDS_VALUE']);
                                $APPLICATION->SetPageProperty("title", $resData['PROPERTY_SEO_TITLE_VALUE']);
                                $APPLICATION->SetPageProperty("description", $resData['PROPERTY_SEO_DESCRIPTION_VALUE']);
                                $APPLICATION->SetPageProperty("CATALOG_SECTION_NAME", $resData['PROPERTY_H1_VALUE']);
                                if($resData['PREVIEW_TEXT']) echo $resData['PREVIEW_TEXT'];
                            }else{
                                if(!$CUR_SEO_PAGE_INFO && ($curPage != '/catalog/')) $APPLICATION->SetPageProperty("robots", "noindex, nofollow");
                            }
                        }

                        $pageNumber = (int)$_REQUEST['PAGEN_1'];
                        if($pageNumber > 1){
                            $newTitle = 'Каталог товаров "'.$APPLICATION->GetPageProperty("CATALOG_SECTION_NAME").'" страница '.$pageNumber.' фабрики мягкой мебели Geniuspark Москва';
                            $APPLICATION->SetPageProperty("title", $newTitle);
                            $newDescr = $pageNumber.' страница онлайн каталога "'.$APPLICATION->GetPageProperty("CATALOG_SECTION_NAME").'" фабрики мягкой мебели Джениуспарк Москва';
                            $APPLICATION->SetPageProperty("description", $newDescr);
                            $APPLICATION->AddHeadString('<link rel="canonical" href="https://'.$_SERVER['SERVER_NAME'].$curPage.'" />');
                        }

                        if(preg_match('#/catalog/(.+/)?f-(.+)-s/#i', $curPage, $matches)){
                            $segm = array_values(array_filter(explode('/', $matches[2])));
                            if(count($segm) == 1){
                                if($vals = explode('-is-', $segm[0])[1]){
                                    $vals = explode('-or-', $vals);
                                    $resTr = CIBlockElement::GetList([], ['IBLOCK_ID'=>47, 'NAME'=>$vals], false,false, ['ID', 'PROPERTY_PROP_VALS', 'NAME']);
                                    $transVals = [];
                                    while($resTrData = $resTr->Fetch()){
                                        $transVals[] = $resTrData['PROPERTY_PROP_VALS_VALUE'];
                                    }
                                    if($transVals){
                                        $APPLICATION->AddChainItem(implode(', ', $transVals), $curPage);
                                    }
                                }
                            }
                        }

                        if($curPage == '/catalog/'){
                            $APPLICATION->AddChainItem('Каталог', $curPage);
                        }

                        if($arCurSection['ID']){
                            $res = CIBlockElement::GetList([], ['IBLOCK_ID'=>48, 'ACTIVE'=>'Y', 'PROPERTY_SECTION'=> $arCurSection['ID']], false,false, ['*']);
                            if($resData = $res->Fetch()){ ?>
                                <div class="sec-catalog-links">
                                    <? $res = CIBlockElement::GetProperty($resData['IBLOCK_ID'], $resData['ID'], "sort", "asc", array("CODE" => "LINKS"));
                                    while($ob = $res->GetNext()){ ?>
                                        <a href="<?=$ob['VALUE']?>" class="btn-grey2"><?=$ob['DESCRIPTION']?></a>
                                    <? } ?>
                                </div>
                            <?}
                        }
                        ?>
                    </div>
                </div>
            </div>

</div>

