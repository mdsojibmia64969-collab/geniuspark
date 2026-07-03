<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}


use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;
$metro_table = 'store_metro_stations';
$min_amount = $arParams['MIN_AMOUNT'];

function parsePhone ($phone){
    $phone = str_replace("-","", $phone);
    $phone = str_replace(" ","", $phone);
    $phone = str_replace("(","", $phone);
    $phone = str_replace(")","", $phone);
    return $phone;
}

function getStringCount($count, $min_amount){
    if ($count ==0){
        return GetMessage('ABSENT_T');
    }else if($count <= $min_amount){
        return GetMessage('NOT_MUCH_GOOD_T');
    }else{
        return GetMessage('LOT_OF_GOOD_T');
    }
}

function getColorCount($count, $min_amount){
    if ($count ==0){
        return 'grey';
    }else if($count <= $min_amount){
        return 'orange';
    }else{
        return 'green';
    }
}

$dbResult = CCatalogStore::GetList(
    array('ID' => "ASC"),
    array('ACTIVE' => 'Y'),
    false,
    false,
    array("ID", "TITLE", "ADDRESS", "PHONE","UF_PICK_UP_STORE","UF_BUY_LOCALLY","UF_BOOK_NOW", "UF_METROES")
);
while ($ar = $dbResult->fetch()) {

    $arADDR[$ar['ID']]["ADDRESS"] = $ar["ADDRESS"];
    $arADDR[$ar['ID']]["TITLE"] = $ar["TITLE"];
    $arADDR[$ar['ID']]["PHONE"] = $ar["PHONE"];
    $arADDR[$ar['ID']]["UF_PICK_UP_STORE"] = $ar["UF_PICK_UP_STORE"];
        $arADDR[$ar['ID']]["UF_BUY_LOCALLY"] = $ar["UF_BUY_LOCALLY"];
    $arADDR[$ar['ID']]["UF_BOOK_NOW"] = $ar["UF_BOOK_NOW"];
    $arADDR[$ar['ID']]["AMOUNT"] = $ar["AMOUNT"];

    $m = unserialize($ar['UF_METROES']);
    if (!empty($m)){

        if(CModule::IncludeModule('highloadblock')){
            $hldata = array_pop(HL\HighloadBlockTable::getList(array('filter' => array('TABLE_NAME'=>$metro_table)))->fetchAll());
            $entityClass = HL\HighloadBlockTable::compileEntity($hldata)->getDataClass();
            $res = $entityClass::getList(
                array(
                    'select' => array('*'),
                    'order' => array('ID' => 'ASC'),
                    'filter' => array('ID' => $m)
                )
            )->fetchAll();
            if(is_array($res)&&!empty($res)){
                foreach ($res as $metro_res) {
                    $metro['NAME'] = $metro_res['UF_NAME'];
                    if($metro_res['UF_FILE'])
                        $metro['IMG'] = CFile::GetPath($metro_res['UF_FILE']);

                    $arADDR[$ar['ID']]["METRO"][] = $metro;
                    unset($metro);
                }
            }
        }
    }
    unset($m);
}
foreach ($arResult["STORES"] as &$STORE) {

    $STORE['TITLE'] = $arADDR[$STORE['ID']]["TITLE"];
    $STORE['ADDRESS'] = $arADDR[$STORE['ID']]["ADDRESS"];
    $STORE['PHONE_URL'] = parsePhone($arADDR[$STORE['ID']]["PHONE"]);
    $STORE['UF_PICK_UP_STORE'] = $arADDR[$STORE['ID']]["UF_PICK_UP_STORE"];
    $STORE['UF_BUY_LOCALLY'] = $arADDR[$STORE['ID']]["UF_BUY_LOCALLY"];
    $STORE['UF_BOOK_NOW'] = $arADDR[$STORE['ID']]["UF_BOOK_NOW"];
    $STORE['METRO'] = $arADDR[$STORE['ID']]["METRO"];
    //echo 'real = ', $STORE['REAL_AMOUNT'], ' amout = ', getStringCount($STORE['REAL_AMOUNT']), '<br>';
    $STORE['AMOUNT'] = getStringCount($STORE['REAL_AMOUNT'], $min_amount);
    $STORE['COLOR_AMOUNT'] = getColorCount($STORE['REAL_AMOUNT'], $min_amount);
}
/**/
$arResult['JS']['MESSAGES']["ABSENT"] = GetMessage('ABSENT_T');
$arResult['JS']['MESSAGES']["NOT_MUCH_GOOD"] = GetMessage('NOT_MUCH_GOOD_T');
$arResult['JS']['MESSAGES']["LOT_OF_GOOD"] = GetMessage('LOT_OF_GOOD_T');

//echo '<pre>'; print_r($STORE); echo '</pre>';
//PR($arResult);