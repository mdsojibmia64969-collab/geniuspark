<?php

use \Bitrix\Main;
$eventManager = Main\EventManager::getInstance();

//Вешаем обработчик на событие создания списка пользовательских свойств OnUserTypeBuildList
$eventManager->addEventHandler('iblock', 'OnIBlockPropertyBuildList', ['Custom\Property\TypeE', 'GetUserTypeDescription']);

function ADEApplyNomenklDiscount(array $resultPrice, $discount) {
    $basePrice = $resultPrice['BASE_PRICE'] ?: $resultPrice['DISCOUNT_PRICE'];
    if ($discount && $basePrice) {
        $resultPrice['DISCOUNT_PRICE']         = round($basePrice - $basePrice * ($discount / 100));
        $resultPrice['PERCENT']                = $discount;
        $resultPrice['PRINT_RATIO_BASE_PRICE'] = SaleFormatCurrency($basePrice, 'RUB');
    }
    $resultPrice['PRINT_RATIO_PRICE'] = SaleFormatCurrency($resultPrice['DISCOUNT_PRICE'], 'RUB');
    return $resultPrice;
}

function ADEGetProdPriceFrom($prodId){
    CModule::IncludeModule('iblock');
    CModule::IncludeModule('sale');
    CModule::IncludeModule('catalog');

    $price = [];
    $NOMENKL_MIN_PRICE = null;
    if($itemRes = CIBlockElement::GetByID($prodId)->GetNext()){
        $CRM_NOMENKL = [];
        $arCrmNomenklDescription = [];
        $nomenklProp = [];
        $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "CRM_NOMENKL"));
        while ($obPr = $resPr->GetNext()) {
            if ($obPr['VALUE']) {
                $nomenklProp[] = $obPr['VALUE'];
            }
        }
        if($nomenklProp){
            usort($nomenklProp, function ($a, $b){
                return $a['SORTK']-$b['SORTK'];
            });

            foreach($nomenklProp as $el){
                $CRM_NOMENKL[] = $el['EL_ID'];
                $arCrmNomenklDescription[] = $el['KOLVO']? $el['KOLVO']: 1;
            }
        }

        $CRM_TKANI = [];
        $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "CRM_TKANI"));
        while ($obPr = $resPr->GetNext()) {
            if($obPr['VALUE']) $CRM_TKANI[] = $obPr['VALUE'];
        }
        $CRM_PRODUCT = [];
        $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "PRODUCTION"));
        while ($obPr = $resPr->GetNext()) {
            if($obPr['VALUE']) $CRM_PRODUCT[] = $obPr['VALUE'];
        }

        $NOMENKL_DISCOUNT = 0;
        if($CRM_PRODUCT[0]){
            $pRes = CIBlockElement::GetList([], ['ID'=> $CRM_PRODUCT[0]], false,false, ['ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'PREVIEW_TEXT', 'DETAIL_PICTURE', 'DETAIL_TEXT']);
            if($obElement = $pRes->GetNextElement()){
                $elProps = $obElement->GetProperties();
                if($elProps['SKIDKA']['VALUE']) $NOMENKL_DISCOUNT = $elProps['SKIDKA']['VALUE'];
            }
        }

        if($CRM_TKANI && $CRM_PRODUCT && !$CRM_NOMENKL) $CRM_NOMENKL = $CRM_PRODUCT;

        if($CRM_NOMENKL && $CRM_TKANI){
            $nomenklArr = [];
            foreach($CRM_NOMENKL as $key => $nomenkl){
                if($iblRes = CIBlockElement::GetByID($nomenkl)->GetNext()){
                    $nomenklDisc = 0;
                    $resPr = CIBlockElement::GetProperty($iblRes['IBLOCK_ID'], $iblRes['ID'], "sort", "asc", array("CODE" => "SKIDKA"));
                    if($obPr = $resPr->GetNext()) {
                        $nomenklDisc = $obPr['VALUE'];
                    }
                    if($NOMENKL_DISCOUNT) $nomenklDisc = $NOMENKL_DISCOUNT;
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

                            if (is_numeric($arCrmNomenklDescription[$key]) && intval($arCrmNomenklDescription[$key]) > 0) {
                                $offersResData['ITEM_QUANTITY'] = intval($arCrmNomenklDescription[$key]);
                            }else{
                                $offersResData['ITEM_QUANTITY'] = 1;
                            }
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
            $tkaniRes = CIBlockElement::GetList(['SORT'=>'ASC'], ['ID'=> $CRM_TKANI], false,false, ['ID', 'NAME', 'PREVIEW_PICTURE', 'PRICE_2', 'PROPERTY_KATRK']);
            while($tkaniResData = $tkaniRes->Fetch()){
                $catSum = 0;
                $catSumBasePrice = 0;

                $basketProps = [];

                if($tkaniResData['PROPERTY_KATRK_VALUE'] && isset($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']])){
                    foreach($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']] as $el){
                        $basketProps[] = ' - '.$el['NAME'];
                        $catSum += $el['PRICE'] * $el['ITEM_QUANTITY'];
                        $catSumBasePrice += $el['BASE_PRICE'] * $el['ITEM_QUANTITY'];
                    }
                }

                $tkaniResData['PRICE'] = $tkaniResData['PRICE_2']+$catSum;
                $tkaniResData['BASE_PRICE'] = $tkaniResData['PRICE_2']+$catSumBasePrice;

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

            $minPriceEl['BASE_PRICE'] = $minPrice;
            if($NOMENKL_DISCOUNT){
                $minPrice = round($minPrice - $minPrice*($NOMENKL_DISCOUNT/100));
            }

            if($minPrice){
                $NOMENKL_MIN_PRICE = SaleFormatCurrency($minPrice, 'RUB');
                $price['PRINT_RATIO_PRICE'] = SaleFormatCurrency($minPrice, 'RUB');
                $price['PRINT_RATIO_BASE_PRICE'] = SaleFormatCurrency($minPriceEl['BASE_PRICE'], 'RUB');
                $price['RATIO_BASE_PRICE'] = $minPriceEl['BASE_PRICE'];
                $price['RATIO_PRICE'] = $minPrice;
                if($price['RATIO_BASE_PRICE'] != $price['RATIO_PRICE']){
                    $arParams['SHOW_DISCOUNT_PERCENT'] = 'Y';
                    if($NOMENKL_DISCOUNT){
                        $price['PERCENT'] = $NOMENKL_DISCOUNT;
                    }else{
                        $price['PERCENT'] = round((($price['RATIO_BASE_PRICE']-$price['RATIO_PRICE'])/$price['RATIO_BASE_PRICE']) * 100);
                    }
                }
            }

        }

        if($CRM_PRODUCT && !$NOMENKL_MIN_PRICE){
            $priceRes = CCatalogProduct::GetOptimalPrice($CRM_PRODUCT[0]);
            $r = ADEApplyNomenklDiscount($priceRes['RESULT_PRICE'], $NOMENKL_DISCOUNT);
            $price['RATIO_PRICE']            = $r['DISCOUNT_PRICE'];
            $price['RATIO_BASE_PRICE']       = $r['BASE_PRICE'];
            $price['PERCENT']                = $r['PERCENT'];
            $price['PRINT_RATIO_PRICE']      = $r['PRINT_RATIO_PRICE'];
            $price['PRINT_RATIO_BASE_PRICE'] = $r['PRINT_RATIO_BASE_PRICE'];
        }
    }
    return $price;
}

AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "ADEUpdateProdPrice");
AddEventHandler("iblock", "OnAfterIBlockElementAdd", "ADEUpdateProdPrice");

function ADEUpdateProdPrice($arFields){
    if($arFields['ID'] && ($arFields['IBLOCK_ID'] == 37)){
        $price = ADEGetProdPriceFrom($arFields['ID']);
        if($price['RATIO_PRICE']){
            $res = CIBlockElement::GetList([], ['IBLOCK_ID'=>$arFields['IBLOCK_ID'], 'ID'=>$arFields['ID']], false,false, ['ID', 'PROPERTY_PRICE_FROM']);
            if($arData = $res->Fetch()){
                if($arData['PROPERTY_PRICE_FROM_VALUE'] != $price['RATIO_PRICE']){
                    CIBlockElement::SetPropertyValuesEx($arFields['ID'], $arFields['IBLOCK_ID'], ['PRICE_FROM' => $price['RATIO_PRICE']]);
                }
            }
        }
    }
}

AddEventHandler("iblock", "OnBeforeIBlockElementUpdate", "ADEUpdateProdDiscounts");
AddEventHandler("iblock", "OnBeforeIBlockElementAdd", "ADEUpdateProdDiscounts");
function ADEUpdateProdDiscounts($arFields){
    if($arFields['IBLOCK_ID'] == 45){
        $price = CPrice::GetBasePrice($arFields['ID'])['PRICE'];
        if($price && isset($arFields['PROPERTY_VALUES']['372']) && isset($arFields['PROPERTY_VALUES']['373'])){
            $oldRpiceProp = $arFields['PROPERTY_VALUES']['372'][array_keys($arFields['PROPERTY_VALUES']['372'])[0]]['VALUE'];
            $discountProp = $arFields['PROPERTY_VALUES']['373'][array_keys($arFields['PROPERTY_VALUES']['373'])[0]]['VALUE'];
            if($oldRpiceProp && $discountProp){
                $discount = round(($oldRpiceProp - $price)/$oldRpiceProp*100);
                if($discountProp != $discount){
                    global $APPLICATION;
                    $APPLICATION->throwException("Розничная цена, величина скидки и старая цена не сходятся между собой");
                    return false;
                }

            }
        }
    }
}

AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "ADEAfterUpdateProdDiscounts");
AddEventHandler("iblock", "OnAfterIBlockElementAdd", "ADEAfterUpdateProdDiscounts");
function ADEAfterUpdateProdDiscounts($arFields){
    if($arFields['IBLOCK_ID'] == 45){
        $resIbl = CIBlockElement::GetList([], ['ID'=> $arFields['ID']], false,false, ['ID', 'PROPERTY_OLD_PRICE', 'PROPERTY_DISCOUNT_VALUE']);
        if($resIblData = $resIbl->Fetch()){
            $price = CPrice::GetBasePrice($arFields['ID'])['PRICE'];
            if($resIblData['PROPERTY_OLD_PRICE_VALUE'] && !$resIblData['PROPERTY_DISCOUNT_VALUE_VALUE']){
                $discount = round(($resIblData['PROPERTY_OLD_PRICE_VALUE'] - $price)/$resIblData['PROPERTY_OLD_PRICE_VALUE']*100);
                if($discount > 0) CIBlockElement::SetPropertyValuesEx($arFields['ID'], 45, ['DISCOUNT_VALUE' => $discount]);
            }
            //если заполнено свойство "Величина скидки", а свойство "Старая цена" не заполнено
            if(!$resIblData['PROPERTY_OLD_PRICE_VALUE'] && $resIblData['PROPERTY_DISCOUNT_VALUE_VALUE']){
                $oldPrice = $price/(100 - $resIblData['PROPERTY_DISCOUNT_VALUE_VALUE'])*100;
                if($oldPrice > 0) CIBlockElement::SetPropertyValuesEx($arFields['ID'], 45, ['OLD_PRICE' => $oldPrice]);
            }

        }
    }
}

function create_aliasses_for_filter(){
    $prop_iblock_id = 37;
    $iblock_id = 47;

    CModule::IncludeModule('iblock');
    $added_aliases = array();
    $CUtilParams=array("replace_space"=>"_","replace_other"=>"_");
    //Проверяем все ли значения свойств фильтра транслитерированы. Недостающие добвляем.
    $arF=array('IBLOCK_ID'=>$prop_iblock_id/*, 'FILTRABLE'=>"Y"*/);
    $rsProperty=CIBlockProperty::GetList(array(), $arF);
    $a=0;
    $infos=[];
    $arPropsTransALL=[];
    $currents=array();
    while($element=$rsProperty->Fetch()){
        $props[]=$element;
        $property_enums=CIBlockPropertyEnum::GetList(Array("DEF"=>"DESC", "SORT"=>"ASC"), Array("IBLOCK_ID"=>$prop_iblock_id, "CODE"=>$element['CODE']));
        while($enum_fields=$property_enums->GetNext()){
            //pr_a($enum_fields);
            $propValXML=$enum_fields["XML_ID"];
            $propVal=$enum_fields["VALUE"];
            $propValTrans=Cutil::translit($propVal,"ru",$CUtilParams);
            $propNameTrans=Cutil::translit($element['NAME'],"ru",$CUtilParams);

            $arPropsTransALL[$propNameTrans]['NAME']=$element['NAME'];
            $arPropsTransALL[$propNameTrans]['TRANSLIT']=$propNameTrans;
            $arPropsTransALL[$propNameTrans]['CODE']=$element['CODE'];
            $arPropsTransALL[$propNameTrans]['LOWER']=strtolower($element['CODE']);
            $arPropsTransALL[$propNameTrans]['ITEMS'][$propValXML]=["val"=>$propVal, "code"=>$propValTrans, "xml"=>$propValXML];
            $arPropsTransALL[$propNameTrans]['ITEMS'][$propValTrans]=["val"=>$propVal, "code"=>$propValTrans, "xml"=>$propValXML];
            $arPropsTransALL[$propNameTrans]['ITEMS'][$propVal]=["val"=>$propVal, "code"=>$propValTrans, "xml"=>$propValXML];
            $arPropsTransALL[$element['CODE']]['NAME']=$element['NAME'];
            $arPropsTransALL[$element['CODE']]['TRANSLIT']=$propNameTrans;
            $arPropsTransALL[$element['CODE']]['CODE']=$element['CODE'];
            $arPropsTransALL[$element['CODE']]['LOWER']=strtolower($element['CODE']);
            $arPropsTransALL[$element['CODE']]['ITEMS'][$propValXML]=["val"=>$propVal, "code"=>$propValTrans, "xml"=>$propValXML];
            $arPropsTransALL[strtolower($element['CODE'])]['NAME']=$element['NAME'];
            $arPropsTransALL[strtolower($element['CODE'])]['TRANSLIT']=$propNameTrans;
            $arPropsTransALL[strtolower($element['CODE'])]['CODE']=$element['CODE'];
            $arPropsTransALL[strtolower($element['CODE'])]['LOWER']=strtolower($element['CODE']);
            $arPropsTransALL[strtolower($element['CODE'])]['ITEMS'][$propValXML]=["val"=>$propVal, "code"=>$propValTrans, "xml"=>$propValXML];

            // проверяем наличие свойства в инфоблоке

            $arPrFltr=array("IBLOCK_ID"=>$iblock_id,"NAME"=>$propNameTrans,"PROPERTY_PROP_VALS"=>$element['NAME'],"PROPERTY_PROP_CODE"=>$element['CODE']);
            $propRes=CIBlockElement::GetList(array(), $arPrFltr, false, array("nPageSize"=>50));
            $count=0;
            while($ob=$propRes->GetNextElement()){
                $count++;
            }
            // если нет - добавляем
            if(!$count){
                $arPropFields["IBLOCK_ID"]=$iblock_id;
                $arPropFields["NAME"]=$propNameTrans;
                $arPropFields["PROPERTY_VALUES"]["PROP_VALS"]=$element['NAME'];
                $arPropFields["PROPERTY_VALUES"]["PROP_CODE"]=$element['CODE'];
                $arPropFields["IBLOCK_SECTION_ID"]=false;
                $arPropFields["CODE"]=$propNameTrans;
                $arPropFields["ACTIVE"]="Y";

                //print_r($arPropFields);
                //exit;

                $el=new CIBlockElement;
                if(!$asd=$el->Add($arPropFields)){
                    $infos[]="Не удалось добавить в инфоблок элемент ".$propVal.": ".$el->LAST_ERROR;
                } else $added_aliases[] = array("ID"=>$asd, "PARAMS"=>$arPropFields);


            }
            // проверяем наличие параметра в инфоблоке
            $arPrFltr=array("IBLOCK_ID"=>$iblock_id,"NAME"=>$propValTrans,"PROPERTY_PROP_VALS"=>$propVal);
            ///print_r( $arPrFltr);
            $propRes=CIBlockElement::GetList(array(), $arPrFltr, false, array("nPageSize"=>50));
            $count=0;
            while($ob=$propRes->GetNextElement()){
                $count++;
            }
            // если нет - добавляем
            if(!$count){
                $arPropFields["IBLOCK_ID"]=$iblock_id;
                $arPropFields["NAME"]=$propValTrans;
                $arPropFields["PROPERTY_VALUES"]["PROP_VALS"]=$propVal;
                $arPropFields["PROPERTY_VALUES"]["PROP_CODE"]=$element['CODE'];
                $arPropFields["IBLOCK_SECTION_ID"]=false;
                $arPropFields["CODE"]=$propValTrans;
                $arPropFields["ACTIVE"]="Y";
                $el=new CIBlockElement;

                //print_r($arPropFields);
                //exit;

                if(!$asd=$el->Add($arPropFields)){
                    $infos[]="Не удалось добавить в инфоблок элемент ".$propVal.": ".$el->LAST_ERROR;
                } else $added_aliases[] = array("ID"=>$asd, "PARAMS"=>$arPropFields);

            }
            $a++;
        }

    }

    if(count($added_aliases)>0) {
        //echo 'ОТПРАВЛЯЕМ письмо';
        $TABLE_CODE = '<table border=1 cellpadding=1 cellspacing=1><tr><th>№</th><th>ID</th><th>код св-ва</th><th>свойство</th><th>значение</th><th>алиас</th></tr>';

        $kol = 0;
        foreach($added_aliases as $NEW_ALIAS) {
            $kol++;
            ///print_r($NEW_ALIAS);
            $TR_CODE='<tr><td>'.$kol.'</td>';
            $TR_CODE.='<td><a href="https://shop.geniuspark.ru/bitrix/admin/iblock_element_edit.php?IBLOCK_ID='.$iblock_id.'&type=references&ID='.$NEW_ALIAS["ID"].'&lang=ru&find_section_section=0&WF=Y
				">'.$NEW_ALIAS["ID"].'</td>';
            $TR_CODE.='<td>'.$NEW_ALIAS["PARAMS"]["PROPERTY_VALUES"]["PROP_CODE"].'</td>';
            $TR_CODE.='<td>'.$arPropsTransALL[$NEW_ALIAS["PARAMS"]["PROPERTY_VALUES"]["PROP_CODE"]]["NAME"].'</td>';
            $TR_CODE.='<td>'.$NEW_ALIAS["PARAMS"]["PROPERTY_VALUES"]["PROP_VALS"].'</td>';
            $TR_CODE.='<td>'.$NEW_ALIAS["PARAMS"]["NAME"].'</td>';
            $TR_CODE.='</tr>';
            $TABLE_CODE.=$TR_CODE;


        }
        $TABLE_CODE.= '</table>';



        $arEventFields = array("MESSAGE" => $TABLE_CODE);
        CEvent::Send("ADE_ALIASSESINFO", "s1", $arEventFields);



    }

    return 'create_aliasses_for_filter();';
}

function create_aliasses_for_filter2(){
    $prop_iblock_id = 37;
    $iblock_id = 47;
    $CUtilParams = array("replace_space"=>"_","replace_other"=>"_");

    $rsProperty = CIBlockProperty::GetList([], ['IBLOCK_ID'=>$prop_iblock_id]);
    while($rsPropertyData = $rsProperty->Fetch()){
        $propValTrans = Cutil::translit($rsPropertyData['NAME'],"ru", $CUtilParams);
        $resProp = CIBlockElement::GetList([], ['IBLOCK_ID'=>$iblock_id, 'NAME'=>$propValTrans], false,false, ['ID', 'NAME']);
        if(!$resProp->Fetch()){
            $el=new CIBlockElement;
            $el->Add([
                'IBLOCK_ID' => $iblock_id,
                'NAME' => $propValTrans,
                'CODE' => $propValTrans,
                'ACTIVE' => 'Y',
                'PROPERTY_VALUES' => [
                    'PROP_VALS' => $rsPropertyData['NAME'],
                    'PROP_CODE' => $rsPropertyData['CODE']
                ]
            ]);
        }

        //привязка к элементам
        if($rsPropertyData['PROPERTY_TYPE'] == 'E'){
            if($rsPropertyData['LINK_IBLOCK_ID']){
                $resIbl = CIBlockElement::GetList([], ['IBLOCK_ID'=>$rsPropertyData['LINK_IBLOCK_ID'], 'ACTIVE'=>'Y'], false,false, ['ID', 'NAME']);
                while($resIblData = $resIbl->Fetch()){
                    $propValTrans = Cutil::translit($resIblData['NAME'],"ru", $CUtilParams);
                    $resProp = CIBlockElement::GetList([], ['IBLOCK_ID'=>$iblock_id, 'NAME'=>$propValTrans], false,false, ['ID', 'NAME']);
                    if(!$resProp->Fetch()){
                        $el=new CIBlockElement;
                        $el->Add([
                            'IBLOCK_ID' => $iblock_id,
                            'NAME' => $propValTrans,
                            'CODE' => $propValTrans,
                            'ACTIVE' => 'Y',
                            'PROPERTY_VALUES' => [
                                'PROP_VALS' => $resIblData['NAME'],
                                'PROP_CODE' => $rsPropertyData['CODE']
                            ]
                        ]);
                    }
                }
            }
        }
        //справочник
        if($rsPropertyData['USER_TYPE'] == 'directory'){
            if($rsPropertyData['USER_TYPE_SETTINGS']['TABLE_NAME']){
                //...
            }
        }
    }
    return 'create_aliasses_for_filter2();';
}

AddEventHandler(
    'main',
    'OnBeforeEventAdd',
    'OnBeforeEventAddHandler'
);

function OnBeforeEventAddHandler(&$event, &$lid, &$arFields){
    if (($event=='SALE_NEW_ORDER') && ($arFields['ORDER_ID'])){
        $orderId = $arFields['ORDER_ID'] ;
        $order = Bitrix\Sale\Order::load($orderId);
        $propertyCollection = $order->getPropertyCollection();


        $arPhone = [];
        $arAddress= [];
        $arProps = $propertyCollection->getArray();
        foreach ($arProps['properties'] as $prop){
            if ($prop['CODE'] == 'PHONE'){
                $arPhone[] = $prop['VALUE'][0];
            }
            if (($prop['CODE'] =='LOCATION') && ($prop['VALUE'][0]!='')){
                $locCode = $prop['VALUE'][0];
                $itemLocation = \Bitrix\Sale\Location\LocationTable::getByCode($locCode, array(
                    'filter' => array('=NAME.LANGUAGE_ID' => LANGUAGE_ID),
                    'select' => array('*', 'NAME_RU' => 'NAME.NAME')
                ))->fetch();
                $arAddress[]= $itemLocation['NAME_RU'];
            }

            if (($prop['CODE'] == 'ADDRESS') || ($prop['CODE'] == 'CITY')){
                $arAddress[] = $prop['VALUE'][0];
            }
        }

        $arFields['PHONE'] = implode(", ",$arPhone);
        $arFields['ADDRESS'] = implode(", ",$arAddress);
    }
}