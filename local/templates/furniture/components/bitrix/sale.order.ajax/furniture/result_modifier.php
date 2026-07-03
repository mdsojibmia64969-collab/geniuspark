<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var array $arParams
 * @var array $arResult
 * @var SaleOrderAjax $component
 */
//BASKET_ITEMS



if(CModule::IncludeModule('krayt.furniture'))
{


    $productIdBuildInfo = \CKrayt_furniture::getInfoProductBuild();
    $productIdBuild = 0;
    if($productIdBuildInfo['ID'])
    {
        $productIdBuild = $productIdBuildInfo['ID'];
    }
    $arBasketIdsSku = [];
    $GRID = $arResult['JS_DATA']['GRID']['ROWS'];
    if($GRID)
    {

        $arBuildProductSort = [];
        foreach ($GRID as $row)
        {
            $rowB = $row['data'];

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

        foreach ($GRID as &$item){

            if($item['data']['PROPS'] && is_array($item['data']['PROPS']))
            {
                if($arBuildProductSort[$item['data']['XML_ID']])
                {
                    $item['data']['SORT'] = $arBuildProductSort[$item['data']['XML_ID']]+1;
                    $newName = $arParentProduct[$item['data']['XML_ID']]['NAME'];
                    $item['data']['NAME'].= " ({$newName})";
                    $item['data']['IS_BUILD_PRICE'] = true;
                }
                foreach ($item['data']['PROPS'] as &$PROP)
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
                }
            }
        }
    }

    $arResult['JS_DATA']['GRID']['ROWS'] = $GRID;
}


$component = $this->__component;
$component::scaleImages($arResult['JS_DATA'], $arParams['SERVICES_IMAGES_SCALING']);