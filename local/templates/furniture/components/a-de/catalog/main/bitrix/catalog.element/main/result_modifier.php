<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CBitrixComponentTemplate $this
 * @var CatalogElementComponent $component
 */


if($arResult['PROPERTIES']['CRM_NOMENKL']['VALUE']){
    usort($arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'], function ($a, $b){
        return $a['SORTK']-$b['SORTK'];
    });
    $nomenkl = [];
    $nomenkl_count = [];
    foreach($arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'] as $el){
        $nomenkl[] = $el['EL_ID'];
        $nomenkl_count[] = $el['KOLVO'];
    }
    $arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'] = $nomenkl;
    $arResult['PROPERTIES']['CRM_NOMENKL_COUNT']['VALUE'] = ($nomenkl_count? $nomenkl_count: 1);
}



$NOMENKL_DISCOUNT = 0;
if($arResult['PROPERTIES']['PRODUCTION']['VALUE']){
    $pRes = CIBlockElement::GetList([], ['ID'=> $arResult['PROPERTIES']['PRODUCTION']['VALUE']], false,false, ['ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'PREVIEW_TEXT', 'DETAIL_PICTURE', 'DETAIL_TEXT']);
    if($obElement = $pRes->GetNextElement()){
        $prEl = $obElement->GetFields();
        //if($prEl['PREVIEW_PICTURE']) $arResult['PREVIEW_PICTURE'] = CFile::GetFileArray($prEl['PREVIEW_PICTURE']);
        //if($prEl['DETAIL_PICTURE']) $arResult['PREVIEW_PICTURE'] = CFile::GetFileArray($prEl['DETAIL_PICTURE']);

        $elProps = $obElement->GetProperties();

        if($elProps['SKIDKA']['VALUE']) $NOMENKL_DISCOUNT = $elProps['SKIDKA']['VALUE'];

        foreach($elProps as $dispProp){
            if(is_string($dispProp['VALUE']) && trim($dispProp['VALUE'])){
                $dispProp['DISPLAY_VALUE'] = $dispProp['VALUE'];
                $arResult['DISPLAY_PROPERTIES'][$dispProp['CODE']] = $dispProp;
            }
        }

        if(!$arResult['PROPERTIES']['CRM_TKANI']['VALUE']){
            $price = CCatalogProduct::GetOptimalPrice($prEl['ID']);
            $arResult['ITEM_PRICES'][0] = ADEApplyNomenklDiscount($price['RESULT_PRICE'], $NOMENKL_DISCOUNT);
            $arResult['ITEM_PRICE_SELECTED'] = 0;
            if($NOMENKL_DISCOUNT) $arResult['NOMENKL_DISCOUNT_PERCENT'] = $NOMENKL_DISCOUNT;
        }

        //print_r($prEl);
        //print_r($arResult['DISPLAY_PROPERTIES']);
        //print_r($obElement->GetProperties());
        //echo "--------\n";
    }
}

$component = $this->getComponent();
$arParams = $component->applyTemplateModifications();
\Bitrix\Main\Localization\Loc::loadMessages(__FILE__);

if(CModule::IncludeModule('krayt.furniture'))
{
    $Nabor = \Krayt\Furniture\NaborProductTable::getInfoProduct($arResult['ID'],array());
    if($Nabor)
    {

        $arResult['IS_NABOR'] = true;
        if($arParams['IS_FAST_SHOW'] == 'Y')
        {
            $arResult['NABOR_FAST'] = $Nabor;
        }
        unset($price);
    }
}
if($arResult['PROPERTIES'][$arParams['PROPERTIES_INSTRUCTION']]['VALUE'])
{

    $instruction =  \CIBlockFormatProperties::GetDisplayValue(
        [$arResult['ID']],$arResult['PROPERTIES'][$arParams['PROPERTIES_INSTRUCTION']]
    );

    if(is_array($instruction['DISPLAY_VALUE']))
    {
        foreach ($instruction['DISPLAY_VALUE'] as $key=>$value)
        {
            $instruction['DISPLAY_VALUE'][$key] = str_replace(\Bitrix\Main\Localization\Loc::getMessage('IBLOCK_DOWNLOAD'),$instruction['FILE_VALUE'][$key]['ORIGINAL_NAME'],$value);
            $instruction['DISPLAY_VALUE'][$key] = str_replace("<a","<a target='_blank'",$instruction['DISPLAY_VALUE'][$key]);
        }

    }else{
        //$instruction['NAME'] = $instruction['NAME'].' ('.$instruction['FILE_VALUE']['ORIGINAL_NAME'].')';
        $instruction['DISPLAY_VALUE'] = str_replace(\Bitrix\Main\Localization\Loc::getMessage('IBLOCK_DOWNLOAD'),$instruction['FILE_VALUE']['ORIGINAL_NAME'],$instruction['DISPLAY_VALUE']);
        $instruction['DISPLAY_VALUE'] = str_replace("<a","<a target='_blank'",$instruction['DISPLAY_VALUE']);
    }
    //PRK($instruction);
    $arResult['DISPLAY_PROPERTIES'][$arParams['PROPERTIES_INSTRUCTION']] = $instruction;
}

foreach ($arResult['DISPLAY_PROPERTIES'] as $codeP=>$prop){

    if($prop['USER_TYPE_SETTINGS']['TABLE_NAME'] && $prop['USER_TYPE'])
    {
        $alData = CKrayt_furniture::getHLDictonaryAllBYXml($prop['USER_TYPE_SETTINGS']['TABLE_NAME'],$prop['VALUE']);
        if(is_array($prop['VALUE']))
        {
            unset($arResult['DISPLAY_PROPERTIES'][$codeP]['DISPLAY_VALUE']);
            foreach ($prop['VALUE'] as $code)
            {
                $data = $alData[$code];
                if($data['UF_FILE'])
                {
                    $filePath = \CFile::GetPath($data['UF_FILE']);
                    if($filePath)
                    {
                        $arResult['DISPLAY_PROPERTIES'][$codeP]['DISPLAY_VALUE'][] = $data['UF_NAME']."<img class='img-prop-line' src='{$filePath}'/>";
                    }
                }else{
                    $arResult['DISPLAY_PROPERTIES'][$codeP]['DISPLAY_VALUE'][] = $data['UF_NAME'];
                }
            }
        }else{

        }
    }
}


//PRK($arResult['DISPLAY_PROPERTIES']);
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture")) {
    if ($arParams['PODBOR_IBLOCK_ID'] && $arParams['PODBOR_IBLOCK_TYPE']) {
        if ($arResult['SECTION']['SECTION_PAGE_URL']) {

            $arIdsSectionNav = [];
            if ($arResult['SECTION']['PATH'] && is_array($arResult['SECTION']['PATH'])) {
                foreach ($arResult['SECTION']['PATH'] as $sect) {
                    $arIdsSectionNav[$sect['ID']] = $sect['SECTION_PAGE_URL'];
                }
            }
            $arPodbor = CKrayt_furniture::getAllLinkItemsFilter($arParams['PODBOR_IBLOCK_ID'], $arParams['PODBOR_IBLOCK_TYPE'], $arResult['SECTION']['SECTION_PAGE_URL'], $arIdsSectionNav);

            //PR($arPodbor);
            $arResult['DISPLAY_PROPERTIES_LINKS'] = [];
            if (is_array($arResult['DISPLAY_PROPERTIES'])) {

                foreach ($arResult['DISPLAY_PROPERTIES'] as $code_d => $p_d) {
                    if ($arResult['PROPERTIES'][$code_d]) {


                        $strM5 = '';
                        //type property list
                        if ($arResult['PROPERTIES'][$code_d]['VALUE_ENUM_ID']) {
                            if ($arResult['PROPERTIES'][$code_d]['MULTIPLE'] == 'Y') {
                                if (is_array($arResult['PROPERTIES'][$code_d]['VALUE_ENUM_ID'])) {
                                    foreach ($arResult['PROPERTIES'][$code_d]['VALUE_ENUM_ID'] as $key_n_enum => $v_enum_id) {
                                        $strM5 = '';
                                        $strJson = array(
                                            "PROP" => array(
                                                $arResult['PROPERTIES'][$code_d]['ID'] => $v_enum_id
                                            )
                                        );
                                        $strM5 = md5(\Bitrix\Main\Web\Json::encode($strJson));
                                        if ($arPodbor[$strM5]) {
                                            if (is_array($arResult['DISPLAY_PROPERTIES'][$code_d]['DISPLAY_VALUE'])) {
                                                //$arResult['DISPLAY_PROPERTIES'][$code_d]['DISPLAY_VALUE'][$key_n_enum] = "<a href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"][$key_n_enum] . "</a>";
                                                $arResult['DISPLAY_PROPERTIES_LINKS'][$code_d]['DISPLAY_VALUE'][$key_n_enum] = "<a  href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"][$key_n_enum] . "</a>";
                                            } else {
                                                //$arResult['DISPLAY_PROPERTIES'][$code_d]['DISPLAY_VALUE'] = "<a href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"] . "</a>";
                                                $arResult['DISPLAY_PROPERTIES_LINKS'][$code_d]['DISPLAY_VALUE'] = "<a  href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"] . "</a>";
                                            }
                                        }
                                    }
                                }
                            } else {
                                $valP = $arResult['PROPERTIES'][$code_d]['VALUE_ENUM_ID'];
                                $strJson = array(
                                    "PROP" => array(
                                        $arResult['PROPERTIES'][$code_d]['ID'] => $valP
                                    )
                                );
                                $strM5 = md5(\Bitrix\Main\Web\Json::encode($strJson));
                                if ($arPodbor[$strM5]) {
                                    //$arResult['DISPLAY_PROPERTIES'][$code_d]['DISPLAY_VALUE'] = "<a href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"] . "</a>";
                                    $arResult['DISPLAY_PROPERTIES_LINKS'][$code_d]['DISPLAY_VALUE'] = "<a  href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"] . "</a>";
                                }
                            }

                        }
                        //type property hl
                        if ($arResult['PROPERTIES'][$code_d]['USER_TYPE'] == 'directory') {

                            $valP = $arResult['PROPERTIES'][$code_d]['VALUE'];
                            if(is_array($valP))
                            {
                                foreach ($valP as $keyV=>$v){
                                    $strJson = array(
                                        "PROP" => array(
                                            $arResult['PROPERTIES'][$code_d]['ID'] => $v
                                        )
                                    );

                                    $strM5 = md5(\Bitrix\Main\Web\Json::encode($strJson));
                                    if ($arPodbor[$strM5]) {
                                        $arResult['DISPLAY_PROPERTIES_LINKS'][$code_d]['DISPLAY_VALUE'][$keyV] = "<a  href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"][$keyV] . "</a>";

                                    }
                                }
                            }else{
                                $strJson = array(
                                    "PROP" => array(
                                        $arResult['PROPERTIES'][$code_d]['ID'] => $valP
                                    )
                                );
                                $strM5 = md5(\Bitrix\Main\Web\Json::encode($strJson));
                                if ($arPodbor[$strM5]) {
                                    $arResult['DISPLAY_PROPERTIES_LINKS'][$code_d]['DISPLAY_VALUE'] = "<a  href='{$arPodbor[$strM5]}'>" . $arResult['DISPLAY_PROPERTIES'][$code_d]["DISPLAY_VALUE"] . "</a>";
                                }
                            }
                        }
                    }
                }
            }

        }

    }

    //configuration
    if($arResult['PROPERTIES'][CKrayt_furniture::PROP_CONGIF_ELEMENT]['VALUE'] && $arResult['PROPERTIES'][CKrayt_furniture::PROP_CONGIF_COLOR]['VALUE'] && $arResult['IS_NABOR'])
    {
        $arResult['CONFIG_DATA'] = [];
        $configElement =  \CIBlockFormatProperties::GetDisplayValue(
            [$arResult['ID']],$arResult['PROPERTIES'][CKrayt_furniture::PROP_CONGIF_ELEMENT]
        );

        $configColor = $arResult['PROPERTIES'][CKrayt_furniture::PROP_CONGIF_COLOR];

        foreach ($configElement['DISPLAY_VALUE'] as $key=>$val)
        {
            if($configColor['VALUE'][$key])
            {
                $arResult['CONFIG_DATA'][] = [
                    'ELEMENT' => $val,
                    'COLOR' => $configColor['VALUE'][$key]
                ];
            }
        }
    }
    //more color
    if($arResult['PROPERTIES'][CKrayt_furniture::PROP_MORE_COLOR_NABOR]['VALUE'] && !($arParams['IS_FAST_SHOW'] == 'Y'))
    {
        $arResult['MORE_COLOR_NABOR']  = $arResult['PROPERTIES'][CKrayt_furniture::PROP_MORE_COLOR_NABOR]['VALUE'];

    }
}

if($arParams['DETAIL_ARTICLE'])
{
    if(isset($arResult['PROPERTIES'][$arParams['DETAIL_ARTICLE']]))
    {
        $propIsprod = $arResult['PROPERTIES'][$arParams['DETAIL_ARTICLE']];
        if($propIsprod['VALUE'])
        {
            $arResult['ARTICLE'] = $propIsprod['VALUE'];
        }
    }
}

//$arParams['TABS_IBLOCK'] = 14;
//TABS
if (isset($arParams['TABS_IBLOCK']) && !empty($arParams['TABS_IBLOCK'])){
    $aridsSection = array();
    if(is_array($arResult['SECTION']['PATH']))
    {
        foreach ($arResult['SECTION']['PATH'] as $section)
        {
            $aridsSection[] = $section['ID'];
        }
    }

    $arSelect = Array("ID", "NAME", "CODE", "SORT", "DETAIL_TEXT", "PROPERTY_FOR_SECTIONS", "PROPERTY_TAB_NAME");
    $arFilter = Array(
        "IBLOCK_ID"=>IntVal($arParams["TABS_IBLOCK"]),
        "ACTIVE_DATE"=>"Y",
        "ACTIVE"=>"Y",
        array(
            'LOGIC' => "OR",
            array("PROPERTY_FOR_SECTIONS" => false),
            array("PROPERTY_FOR_SECTIONS" => $aridsSection),
        )
    );

    $resRecInfo = CIBlockElement::GetList(Array(), $arFilter, false, Array("nPageSize"=>10), $arSelect);
    $arResult['TABS'] = [];
    while($infoI = $resRecInfo->Fetch())
    {
        if(($infoI['NAME'] || $infoI['PROPERTY_TAB_NAME']) && $infoI['DETAIL_TEXT'])
        {
            $name = ($infoI['PROPERTY_TAB_NAME_VALUE'])? $infoI['PROPERTY_TAB_NAME_VALUE'] : $infoI['NAME'];
            $infoI["PRINT_NAME"] = $name;
            $tabs[$name] = $infoI;
        }
    }

    if($tabs)
    {
        $STabs = [];
        foreach ($tabs as $tab){
            $STabs[$tab['SORT']][] = $tab;
        }
        ksort($STabs);

        $SortedTabs =[];
        foreach ($STabs as $stabs){
            foreach ($stabs as $stab){
                $SortedTabs[] = $stab;
            }
        }

        if($SortedTabs)
            $arResult['TABS'] = $SortedTabs;
    }

}

$arResult['mainBlockProperties'] = array_intersect_key($arResult['DISPLAY_PROPERTIES'], $arParams['MAIN_BLOCK_PROPERTY_CODE']);
//объеденям свойства для отображения простые и sku
if($arResult['DISPLAY_PROPERTIES'] && $arResult['SHOW_OFFERS_PROPS'])
{

    $arParams['MAIN_BLOCK_OFFERS_PROPERTY_CODE'] = array_merge($arParams['MAIN_BLOCK_OFFERS_PROPERTY_CODE'],$arParams['MAIN_BLOCK_PROPERTY_CODE']);
    $arResult['mainBlockProperties'] = [];

    $tmptSortProps = [];
    foreach ($arResult['OFFERS'] as $offer)
    {
        $tmptSortProps[$offer['ID']] = $offer['DISPLAY_PROPERTIES'];
    }
    $tmpPropsDisplay = [];
    foreach ($arResult['DISPLAY_PROPERTIES'] as $code=>$pp)
    {
        if ($arResult['DISPLAY_PROPERTIES_LINKS'][$code])
            $pp['DISPLAY_VALUE'] = $arResult['DISPLAY_PROPERTIES_LINKS'][$code]['DISPLAY_VALUE'];

        $tmpPropsDisplay[] = $pp;
    }
    foreach ($arResult['JS_OFFERS'] as $ind => &$jsOffer)
    {
        if(empty($jsOffer['DISPLAY_PROPERTIES']))
        {
            $jsOffer['DISPLAY_PROPERTIES'] = [];
        }else{
            foreach ($jsOffer["DISPLAY_PROPERTIES"] as $code=>$jp)
            {

                if($tmptSortProps[$jsOffer['ID']][$jp['CODE']])
                {
                    $jsOffer["DISPLAY_PROPERTIES"][$code]['SORT'] = $tmptSortProps[$jsOffer['ID']][$jp['CODE']]['SORT'];
                }
            }
        }

        $newOfferProps = array_merge($jsOffer['DISPLAY_PROPERTIES'],$tmpPropsDisplay);

        \Bitrix\Main\Type\Collection::sortByColumn($newOfferProps,['SORT' => SORT_ASC]);
        $jsOffer['DISPLAY_PROPERTIES'] = $newOfferProps;
    }
    unset($arResult['DISPLAY_PROPERTIES'],$newOfferProps,$tmptSortProps);
}
$arResult['BUILD_PRICE'] = 0;
if($arParams['BUILD_PRICE_PROPERTY'])
{
    if($arResult['PROPERTIES'][$arParams['BUILD_PRICE_PROPERTY']]['VALUE'])
    {
        $prop = $arResult['PROPERTIES'][$arParams['BUILD_PRICE_PROPERTY']];

        $val = $prop['VALUE'];
        if($val > 0)
        {
            $productArInfo = \CKrayt_furniture::getInfoProductBuild();

            $arResult['BUILD_PRICE'] = $val;
            $arResult['BUILD_PRICE_DESC'] = $productArInfo['DETAIL_TEXT'];

        }
    }
}

if($arResult['PROPERTIES']['CRM_TKANI']['VALUE'] && $arResult['PROPERTIES']['PRODUCTION']['VALUE'] && !$arResult['PROPERTIES']['CRM_NOMENKL']['VALUE']) $arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'] = [$arResult['PROPERTIES']['PRODUCTION']['VALUE']];

if($arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'] && $arResult['PROPERTIES']['CRM_TKANI']['VALUE']){
    $nomenklArr = [];
    foreach($arResult['PROPERTIES']['CRM_NOMENKL']['VALUE'] as $key => $nomenkl){
        if($iblRes = CIBlockElement::GetByID($nomenkl)->GetNext()){
            $nomenklCount = 1;
            if($arResult['PROPERTIES']['CRM_NOMENKL_COUNT']['VALUE'][$key]) $nomenklCount = $arResult['PROPERTIES']['CRM_NOMENKL_COUNT']['VALUE'][$key];
            $nomenklDisc = 0;
            $resPr = CIBlockElement::GetProperty($iblRes['IBLOCK_ID'], $iblRes['ID'], "sort", "asc", array("CODE" => "SKIDKA"));
            if($obPr = $resPr->GetNext()) {
                $nomenklDisc = $obPr['VALUE'];
            }

            if($NOMENKL_DISCOUNT) $nomenklDisc = $NOMENKL_DISCOUNT;
            $arResult['NOMENKL_DISCOUNT_PERCENT'] = $nomenklDisc;

            $nomenklOffers = [];
            $offersRes = CIBlockElement::GetList(['SORT'=>'ASC'], ['IBLOCK_ID'=>29, 'ACTIVE'=>'Y', 'PROPERTY_CML2_LINK' => $iblRes['ID']], false,false, ['ID', 'NAME', 'PRICE_2']);
            while($offersResData = $offersRes->Fetch()){
                $category = null;
                $resPr = CIBlockElement::GetProperty(29, $offersResData['ID'], "sort", "asc", array("CODE" => "CML2_ATTRIBUTES"));
                while ($obPr = $resPr->GetNext()) {
                    if($obPr['DESCRIPTION'] == 'КатегорияНью') $category = $obPr['VALUE'];
                }

                if($category !== null){
                    $offersResData['CATEGORY'] = $category;

                    if($nomenklDisc){
                        $offersResData['BASE_PRICE'] = $offersResData['PRICE_2'];
                        $offersResData['PRICE'] = round($offersResData['BASE_PRICE'] - $offersResData['BASE_PRICE']*($nomenklDisc/100));
                    }else{
                        $offersResData['PRICE'] = $offersResData['PRICE_2'];
                        $offersResData['BASE_PRICE'] = $offersResData['PRICE'];
                    }

                    $offersResData['ITEM_ID'] = $iblRes['ID'];
                    $offersResData['ITEM_NAME'] = $iblRes['NAME'];
                    $offersResData['ITEM_QUANTITY'] = $nomenklCount;
                    /*if (is_numeric($arResult['PROPERTIES']['CRM_NOMENKL']['DESCRIPTION'][$key]) && intval($arResult['PROPERTIES']['CRM_NOMENKL']['DESCRIPTION'][$key]) > 0) {
                        $offersResData['ITEM_QUANTITY'] = intval($arResult['PROPERTIES']['CRM_NOMENKL']['DESCRIPTION'][$key]);
                    }*/
                    $nomenklArr[] = $offersResData;
                }
            }
        }
    }
    $arResult['CRM_NOMENKL'] = [];

    foreach($nomenklArr as $el){
        $arResult['CRM_NOMENKL'][$el['CATEGORY']][] = $el;
    }



    $arResult['CRM_TKANI'] = [];
    $tkaniRes = CIBlockElement::GetList(['ID'=>$arResult['PROPERTIES']['CRM_TKANI']['VALUE']], ['ID'=> $arResult['PROPERTIES']['CRM_TKANI']['VALUE']], false,false, ['ID', 'NAME', 'PREVIEW_PICTURE', 'PRICE_2', 'PROPERTY_KATRK']);
    while($tkaniResData = $tkaniRes->Fetch()){

        $catSum = 0;
        $catSumBasePrice = 0;
        $nomenklItems = [];
        if($tkaniResData['PROPERTY_KATRK_VALUE'] && isset($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']])){
            foreach($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']] as $el){

                $catSum += $el['PRICE'] * $el['ITEM_QUANTITY'];
                $catSumBasePrice += $el['BASE_PRICE'] * $el['ITEM_QUANTITY'];
            }
        }

        if($NOMENKL_DISCOUNT){
            $catSum = round($catSumBasePrice - $catSumBasePrice*($NOMENKL_DISCOUNT/100));
        }

        $tkaniResData['PRICE'] = $catSum;
        $tkaniResData['BASE_PRICE'] = $catSumBasePrice;

        if($tkaniResData['PREVIEW_PICTURE']) $tkaniResData['PREVIEW_PICTURE'] = CFile::GetPath($tkaniResData['PREVIEW_PICTURE']);
        $arResult['CRM_TKANI'][] = $tkaniResData;

    }

    $minPrice = 0;
    if($arResult['CRM_NOMENKL'][1]){
        $nomSum = 0;
        foreach($arResult['CRM_NOMENKL'][1] as $nItem){
            $nomSum += $nItem['BASE_PRICE'] * $nItem['ITEM_QUANTITY'];
        }
        $minPrice = $nomSum;
        $minPriceKat = 1;
    }
    /*if(isset($minPriceKat)){
        foreach($arResult['CRM_TKANI'] as $tkEl){
            if($tkEl['PROPERTY_KATRK_VALUE'] == $minPriceKat){
                $minPrice += $tkEl['BASE_PRICE'];
            }
        }
    }*/
    if($NOMENKL_DISCOUNT){
        $minPrice = round($minPrice - $minPrice*($NOMENKL_DISCOUNT/100));
    }
    if($minPrice) $arResult['NOMENKL_MIN_PRICE'] = 'от '.SaleFormatCurrency($minPrice, 'RUB');

}

$arResult['CRM_NOMENKL_PRICE'] = 0;
foreach($arResult['CRM_NOMENKL'] as $el){
    if($el['OFFERS']) $arResult['CRM_NOMENKL_PRICE'] += $el['OFFERS'][0]['PRICE'];
}

$arResult['CAN_BUY'] = 'Y';




function cmp($a, $b)
	{
    	if ($a["SORTK"] == $b["SORTK"]) {
    	    return 0;
    	}
    	return ($a["SORTK"] < $b["SORTK"]) ? -1 : 1;
	}






if($arResult['PROPERTIES']['CRM_NOMENKL']['~VALUE']){
usort($arResult['PROPERTIES']['CRM_NOMENKL']['~VALUE'], "cmp");

    $nomKomplection = [];
    foreach($arResult['PROPERTIES']['CRM_NOMENKL']['~VALUE'] as $key => $nomenkl){



        if($iblRes = CIBlockElement::GetByID($nomenkl["EL_ID"])->GetNext()){
            $exp = explode(' ', trim($iblRes['NAME']));
						  $MODULE_NAME = trim($exp[count($exp)-1]);

            if($arResult['PROPERTIES']['CRM_NOMENKL']['~VALUE'][$key]['KOLVO'] > 1){




                for($kolvo = 1; $kolvo <= $arResult['PROPERTIES']['CRM_NOMENKL']['~VALUE'][$key]['KOLVO']; $kolvo++){
                    $nomKomplection[] = $MODULE_NAME; 
                }
            } else {
                $nomKomplection[] = $MODULE_NAME;
            }
        }
    }
    if($nomKomplection){
        $arResult['mainBlockProperties'][] = [
            'NAME' => 'Комплектация',
            'DISPLAY_VALUE' => implode('-', $nomKomplection)
        ];

    }
}
foreach($arResult['mainBlockProperties'] as $prKey=>$pr){
    $CUtilParams = array("replace_space"=>"_","replace_other"=>"_");
    if($prKey === 'COLLECTION_KRAYT'){
        $prVal = strip_tags($pr['DISPLAY_VALUE']);
        $prLink = '/catalog/f-kollektsiya-is-'.Cutil::translit($prVal,"ru", $CUtilParams).'-s/';
        $arResult['mainBlockProperties'][$prKey]['DISPLAY_VALUE'] = '<a href="'.$prLink.'">'.$prVal.'</a>';
    }
}