<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

$arParams["FILTER_VIEW_MODE"] = (isset($arParams["FILTER_VIEW_MODE"]) && toUpper($arParams["FILTER_VIEW_MODE"]) == "HORIZONTAL") ? "HORIZONTAL" : "VERTICAL";
$arParams["POPUP_POSITION"] = (isset($arParams["POPUP_POSITION"]) && in_array($arParams["POPUP_POSITION"], array("left", "right"))) ? $arParams["POPUP_POSITION"] : "left";

$count = 0;
$cnt = 0;
$arParams['FILTER_PROPERTY_CODE'] = array_filter($arParams['FILTER_PROPERTY_CODE']);
$arParams['FILTER_OFFERS_PROPERTY_CODE'] = array_filter($arParams['FILTER_OFFERS_PROPERTY_CODE']);
$arResult['FIRST_ROW'] = [];
foreach ($arResult["ITEMS"] as $key => $arItem) {
    if (
        empty($arItem["VALUES"])
        || isset($arItem["PRICE"])
    )
    {
        $arResult['FIRST_ROW'][$key] = $arItem;
        unset($arResult["ITEMS"][$key]);
        continue;
    }

    if((isset($arParams['FILTER_SORT_TOP']) && in_array($arItem['CODE'],$arParams['FILTER_SORT_TOP'])))
    {
        $arResult['FIRST_ROW'][$key] = $arItem;
        unset($arResult["ITEMS"][$key]);
        continue;
    }

    if ($arItem["DISPLAY_TYPE"] == "A" && (
            $arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0
        )
    )
    {
        continue;
    }

    if ( (isset($arParams['BRAND_PROPERTY']) && $arItem['CODE'] == $arParams['BRAND_PROPERTY'])  || (isset($arParams['COLLECTION_PROPERTY']) && $arItem['CODE'] == $arParams['COLLECTION_PROPERTY']) )
    {
        continue;
    }
    $cnt++;

    $count++;
}

$cnt++;
$arResult['PROPS_COUNT'] = intdiv($cnt, 4);
$arResult['PROPS_COUNT_OST'] = $cnt % 4;
$arResult['COUNT_BLOCK'] = $count;

//echo '<pre>'; print_r($arResult['PROPS_COUNT']); echo '</pre>';