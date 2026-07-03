<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CBitrixComponentTemplate $this
 * @var CatalogSectionComponent $component
 */

$component = $this->getComponent();
$arParams = $component->applyTemplateModifications();

foreach($arResult['ITEMS'] as &$it){
    if($elData = CIBlockElement::GetByID($it['ID'])->GetNext()){
        $it['DETAIL_PAGE_URL'] = $elData['DETAIL_PAGE_URL'];
        $it['~DETAIL_PAGE_URL'] = $elData['~DETAIL_PAGE_URL'];
    }
}
unset($it);
//$arParams['STOKS_IBLOCK'] = 11;
//TABS
if (isset($arParams['STOKS_IBLOCK']) && !empty($arParams['STOKS_IBLOCK'])){
    $aridsSection = array();
    $list = CIBlockSection::GetNavChain(false, $arResult['ID'], ['ID', 'NAME', 'DEPTH_LEVEL'], true);
    foreach ($list as $v){
        $aridsSection[] = $v['ID'];
    }

    $arSelect = Array("ID", "NAME", "PROPERTY_CATALOG_SECTION", "PROPERTY_CATALOG_BANNER", "PROPERTY_CATALOG_BANNER_MOBILE", "DETAIL_PAGE_URL","CODE");
    $arFilter = Array(
        "IBLOCK_ID"=>IntVal($arParams["STOKS_IBLOCK"]),
        "ACTIVE_DATE"=>"Y",
        "ACTIVE"=>"Y",
        "PROPERTY_CATALOG_SECTION" => $aridsSection
    );

    $resRecInfo = CIBlockElement::GetList(Array(), $arFilter, false, Array("nPageSize"=>10), $arSelect);
    $arResult['STOKS'] = [];
    while($infoI = $resRecInfo->Fetch())
    {
        if(!$infoI['CODE'])
        {
            $infoI['CODE'] = $infoI['ID'];
        }
        if($infoI['PROPERTY_CATALOG_BANNER_VALUE'])
        {
            $infoI['IMAGE'] = CFile::GetPath($infoI['PROPERTY_CATALOG_BANNER_VALUE']);
            if ($infoI['PROPERTY_CATALOG_BANNER_MOBILE_VALUE'])
                $infoI['IMAGE_MOBILE'] = CFile::GetPath($infoI['PROPERTY_CATALOG_BANNER_MOBILE_VALUE']);

            $infoI['URL'] = $infoI['DETAIL_PAGE_URL'];
            if (SITE_DIR != '/')
                $infoI['URL'] = str_replace("#SITE_DIR#", SITE_DIR, $infoI['DETAIL_PAGE_URL']);
            else
                $infoI['URL'] = str_replace("#SITE_DIR#", '', $infoI['DETAIL_PAGE_URL']);
            if (isset($infoI['CODE']) && !empty($infoI['CODE']))
                $infoI['URL'] = str_replace("#CODE#", $infoI['CODE'], $infoI['URL']);
            $arResult['STOKS'] = $infoI;
        }
    }
}