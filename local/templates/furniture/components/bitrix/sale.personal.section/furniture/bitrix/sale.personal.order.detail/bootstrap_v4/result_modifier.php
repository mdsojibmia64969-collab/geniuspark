<?php

if(CModule::IncludeModule('krayt.furniture'))
{

    $productIdBuildInfo = \CKrayt_furniture::getInfoProductBuild();
    $productIdBuild = 0;
    if($productIdBuildInfo['ID'])
    {
        $productIdBuild = $productIdBuildInfo['ID'];
    }
    $arBuildProductSort = [];
    $arIsBuildParant = [];
    $arBasketIdsSku = [];
    foreach ($arResult['BASKET'] as $rowB)
    {

        $mxResult = CCatalogSku::GetProductInfo($rowB['PRODUCT_ID']);
        if($mxResult['ID'])
        {
            $PRODUCT_ID = $mxResult['ID'];
            $arBasketIdsSku[$rowB['ID']] = $PRODUCT_ID;
        }else{

            $PRODUCT_ID = $rowB['PRODUCT_ID'];
        }

        $xmlId = CKrayt_furniture::getXmlIdBuildProduct($PRODUCT_ID);
        $arBuildProductSort[$xmlId] = $rowB['SORT'];
        $arParentProduct[$xmlId] = $rowB;

        if($rowB['PRODUCT_ID'] == $productIdBuild)
        {
            $arIsBuildParant[$rowB['XML_ID']] = $rowB['ID'];
        }
    }

    foreach ($arResult['BASKET'] as $kb=>&$item){

        if($arBuildProductSort[$item['XML_ID']])
        {
            $item['SORT'] = $arBuildProductSort[$item['XML_ID']]+1;
            $newName = $arParentProduct[$item['XML_ID']]['NAME'];
            $item['NAME'].= " ({$newName})";
            $item['IS_BUILD_PRICE'] = true;
        }

        if($item['PROPS'] && is_array($item['PROPS']))
        {

            foreach ($item['PROPS'] as $key=>&$PROP)
            {
                if($PROP['CODE'] == CKrayt_furniture::BASKET_CODE_NABOR)
                {
                    $path = CKrayt_furniture::getNaborInfo($PROP['VALUE']);
                    $nameBasketNAbor = CKrayt_furniture::getNaborNameLang();
                    $PROP['VALUE'] = $path;
                    $PROP['~VALUE'] = $path;
                    $PROP['NAME'] = $nameBasketNAbor;
                    $PROP['~NAME'] = $nameBasketNAbor;
                }
                if($PROP['CODE'] == CKrayt_furniture::BASKET_CODE_TO_BUILD)
                {
                    unset($arResult['BASKET'][$kb]['PROPS'][$key]);
                }

            }
        }

    }
}
