<?if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED!==true) die();
/** @var CBitrixComponentTemplate $this */
/** @var array $arParams */
/** @var array $arResult */
use Bitrix\Main;
use Bitrix\Sale;


CModule::IncludeModule('krayt.furniture');
$productIdBuildInfo = \CKrayt_furniture::getInfoProductBuild();

$productIdBuild = 0;
if($productIdBuildInfo['ID'])
{
    $productIdBuild = $productIdBuildInfo['ID'];
}

$basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
$basketItems = $basket->getBasketItems();

$arProduct = array();
$arResult['BUILD_PRODUCT'] = [];

foreach ($arResult['CATEGORIES']['READY'] as &$product)
{
    if($product['PRODUCT_ID'] == $productIdBuild)
    {
        $arResult['BUILD_PRODUCT'][$product['XML_ID']] = $product;
        $product['IS_BUILD_PRODUCT'] = true;
    }
    $arXmlProduct = explode('#',$product['PRODUCT_XML_ID']);
    $PRODUCT_ID = $arXmlProduct[0];
    $product['BUILD_XML_ID'] = CKrayt_furniture::getXmlIdBuildProduct($PRODUCT_ID);
}


