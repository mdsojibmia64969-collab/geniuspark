<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CBitrixComponentTemplate $this
 * @var CatalogSectionComponent $component
 */

if(CModule::IncludeModule('krayt.furniture'))
{
    if($arResult['ITEM']['ITEM_PRICES'] && is_array($arResult['ITEM']['ITEM_PRICES']))
    {
        $arPiceCurrent = $arResult['ITEM']['ITEM_PRICES'][$arResult['ITEM']['ITEM_PRICE_SELECTED']];

            $arPrices[] = [
                'ID' => $arPiceCurrent['ID'],
                'PRICE' => $arPiceCurrent['PRICE'],
                'CURRENCY' => $arPiceCurrent['CURRENCY'],
                'CATALOG_GROUP_ID' => $arPiceCurrent['PRICE_TYPE_ID']
            ];
    }

    $Nabor = \Krayt\Furniture\NaborProductTable::getInfoProduct($arResult['ITEM']['ID'],[]);

    if($Nabor)
    {
        if($Nabor['SUM'])
        {
            $arResult['ITEM']['ITEM_PRICES'][$arResult['ITEM']['ITEM_PRICE_SELECTED']] = [
                'DISCOUNT' => $Nabor['SUM']['DISCOUNT'],
                'PERCENT' => $Nabor['SUM']['PERCENT'],
                'PRICE' => $Nabor['SUM']['PRICE'],
                'BASE_PRICE' => $Nabor['SUM']['OLD_PRICE'],
                'PRINT_BASE_PRICE' => CCurrencyLang::CurrencyFormat($Nabor['SUM']['OLD_PRICE'],$arPiceCurrent['CURRENCY']),
                'PRINT_RATIO_BASE_PRICE' => CCurrencyLang::CurrencyFormat($Nabor['SUM']['OLD_PRICE'],$arPiceCurrent['CURRENCY']),
                'PRINT_PRICE' => CCurrencyLang::CurrencyFormat($Nabor['SUM']['PRICE'],$arPiceCurrent['CURRENCY']),
                'PRINT_RATIO_PRICE' => CCurrencyLang::CurrencyFormat($Nabor['SUM']['PRICE'],$arPiceCurrent['CURRENCY']),
            ];

        }else{
            $arResult['ITEM']['ITEM_PRICES'][$arResult['ITEM']['ITEM_PRICE_SELECTED']]['PERCENT'] = 0;
            $arResult['ITEM']['ITEM_PRICES'][$arResult['ITEM']['ITEM_PRICE_SELECTED']]['DISCOUNT'] = 0;
        }
        $arResult['ITEM']['IS_NABOR'] = true;

    }
    if($arResult['ITEM'])
    {
         $propBuild = CKrayt_furniture::getInfoPropBuildPrice(SITE_ID);
           $arResult['ITEM']['BUILD_PRICE'] = 0;
           if($propBuild)
           {
               if($arResult['ITEM']['PROPERTIES'][$propBuild['CODE']]['VALUE'])
               {
                   $prop = $arResult['ITEM']['PROPERTIES'][$propBuild['CODE']];

                   $val = $prop['VALUE'];
                   if($val > 0)
                   {
                       $arResult['ITEM']['BUILD_PRICE'] = $val;
                   }
               }
           }
    }



}


