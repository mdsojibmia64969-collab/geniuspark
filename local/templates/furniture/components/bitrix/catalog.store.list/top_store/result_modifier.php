<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
use Bitrix\Highloadblock as HL;


$arMetro = [];
if(CModule::IncludeModule('krayt.furniture')){
    $arMetro = CKrayt_furniture::getMetroDictionary();
}

$dbResult = CCatalogStore::GetList(
    array('ID' => "ASC"),
    array('ACTIVE' => 'Y'),
    false,
    false,
    array("ID", "TITLE",'EMAIL', "ADDRESS", "PHONE", "GPS_S", "GPS_N", "DESCRIPTION", "UF_CATS", "UF_MAP_STRING", "UF_PAYMENTS_INFO","UF_METRO_D" )
);
while ($ar = $dbResult->fetch()) {



    $arADDR[$ar['ID']]["ADDRESS"] = $ar["ADDRESS"];
    $arADDR[$ar['ID']]["EMAIL"] = $ar["EMAIL"];
    $arADDR[$ar['ID']]["TITLE"] = $ar["TITLE"];
    $arADDR[$ar['ID']]["PHONE"] = $ar["PHONE"];
    $arADDR[$ar['ID']]["GPS_S"] = $ar["GPS_S"];
    $arADDR[$ar['ID']]["GPS_N"] = $ar["GPS_N"];
    $arADDR[$ar['ID']]["DESCRIPTION"] = $ar["DESCRIPTION"];
    $arADDR[$ar['ID']]["MAP_STRING"] = $ar["UF_MAP_STRING"];
    $METROES = [];
    if($ar["UF_METRO_D"] && $arMetro[$ar["UF_METRO_D"]]){
        $METROES[] = [
            'VALUE' => $arMetro[$ar["UF_METRO_D"]]['UF_NAME'],
            'COLOR' => $arMetro[$ar["UF_METRO_D"]]['UF_COLOR'],

        ];
    }

    $arADDR[$ar['ID']]["METROES"] = $METROES;

    $ar["UF_CATS"] = unserialize($ar["UF_CATS"]);
    $CATS = array();
    if ($ar["UF_CATS"]){
        $UserField = CUserFieldEnum::GetList(array(), array("ID" => $ar["UF_CATS"]));
        while($UserFieldAr = $UserField->GetNext())
        {
            $CATS[] = $UserFieldAr['VALUE'];
        }
    }
    $arADDR[$ar['ID']]["CATS"] = $CATS;

    $ar["UF_PAYMENTS_INFO"] = unserialize($ar["UF_PAYMENTS_INFO"]);
    $CATS = array();
    if ($ar["UF_PAYMENTS_INFO"]){
        $UserField = CUserFieldEnum::GetList(array(), array("ID" => $ar["UF_PAYMENTS_INFO"]));
        while($UserFieldAr = $UserField->GetNext())
        {
            $CATS[] = $UserFieldAr['VALUE'];
        }
    }
    $arADDR[$ar['ID']]["PAYMENTS"] = $CATS;
}

foreach ($arResult["STORES"] as &$STORE) {
    $STORE['TITLE'] = $arADDR[$STORE['ID']]["TITLE"];
    $STORE['ADDRESS'] = $arADDR[$STORE['ID']]["ADDRESS"];
    $STORE['PHONE_URL'] = CKrayt_furniture::parsePhone($arADDR[$STORE['ID']]["PHONE"]);
    $STORE["GPS_S"] = $arADDR[$STORE['ID']]["GPS_S"];
    $STORE["GPS_N"] = $arADDR[$STORE['ID']]["GPS_N"];
    $STORE["DESCRIPTION"] = $arADDR[$STORE['ID']]["DESCRIPTION"];
    $STORE["MAP_STRING"] = $arADDR[$STORE['ID']]["MAP_STRING"];
    $STORE['METROES'] = $arADDR[$STORE['ID']]["METROES"];
    $STORE['CATS'] = $arADDR[$STORE['ID']]["CATS"];
    $STORE['PAYMENTS'] = $arADDR[$STORE['ID']]["PAYMENTS"];
    $STORE['EMAIL'] = $arADDR[$STORE['ID']]["EMAIL"];
}

//PR($arResult);