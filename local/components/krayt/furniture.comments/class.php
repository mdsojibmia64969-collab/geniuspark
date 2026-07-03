<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED ||
    \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
)
{ return false;}

require_once('getid3/getid3.php');

use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;
use Bitrix\Main\Web;
use Bitrix\Main\Application;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter;

$requiredModules = array('highloadblock','iblock');

foreach ($requiredModules as $requiredModule)
{
    if (!CModule::IncludeModule($requiredModule))
    {
        ShowError(GetMessage("F_NO_MODULE"));
        return 0;
    }
}
//PROPERTIES_RATING
class KComments extends CBitrixComponent implements Controllerable
{

    /**
     * @return array
     */
    public function configureActions()
    {
        return [
            'addcomment' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod(
                        array(ActionFilter\HttpMethod::METHOD_GET, ActionFilter\HttpMethod::METHOD_POST)
                    ),
                    new ActionFilter\Csrf(),
                ],
                'postfilters' => []
            ],
            'reloadcaptcha' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod(
                        array(ActionFilter\HttpMethod::METHOD_GET, ActionFilter\HttpMethod::METHOD_POST)
                    ),
                    new ActionFilter\Csrf(),
                ],
                'postfilters' => []
            ]
        ];
    }

    public function executeComponent()
    {

        global $APPLICATION, $USER, $arParams;

        $tpl = "";
        $arParams = $this->arParams;
        $arResult = array();
        $arParams["ELEMENT_ID"] = intval($arParams["ELEMENT_ID"]);
        $arParams['ELEMENT_CODE'] = ($arParams["ELEMENT_ID"] > 0 ? '' : trim($arParams['ELEMENT_CODE']));

//Handle case when ELEMENT_CODE used
        if($arParams["ELEMENT_ID"] <= 0)
        {
            $arParams["ELEMENT_ID"] = CIBlockFindTools::GetElementID(
                $arParams["ELEMENT_ID"],
                $arParams["ELEMENT_CODE"],
                false,
                false,
                array(
                    "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                    "IBLOCK_LID" => SITE_ID,
                    "IBLOCK_ACTIVE" => "Y",
                    "ACTIVE_DATE" => "Y",
                    "ACTIVE" => "Y",
                    "CHECK_PERMISSIONS" => "Y",
                )
            );
            $arParams["ELEMENT_ID"] = intval($arParams["ELEMENT_ID"]);
        }
        $arResult['ID'] = $arParams["ELEMENT_ID"];

// LOAD COMMENTS
        if($arParams['HLBLOCK_PROP_CODE'])
        {
            if($arResult['ID'] > 0)
            {
                $rsProps = CIBlockElement::GetProperty(
                    $arParams['IBLOCK_ID'],
                    $arResult['ID'],
                    array("sort"=>"asc"),
                    array('CODE' => $arParams['HLBLOCK_PROP_CODE'])
                );
            }
            else
            {
                $rsProps = CIBlockProperty::GetList(
                    array("SORT" => "ASC", "ID" => "ASC"),
                    array('CODE' => $arParams['HLBLOCK_PROP_CODE'])
                );
            }

            $hlblocks = array();
            $reqParams = array();

            while($arProp = $rsProps->Fetch())
            {
                if(!isset($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']) || empty($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    continue;

                if(!isset($hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']]))
                {
                    $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                        array(
                            "filter" => array(
                                'TABLE_NAME' => $arProp['USER_TYPE_SETTINGS']['TABLE_NAME']
                            )
                        )
                    )->fetch();

                    $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']] = $hlblock;
                }
                else
                {
                    $hlblock = $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']];
                }

                if (isset($hlblock['ID']))
                {
                    if(!isset($reqParams[$hlblock['ID']]))
                    {
                        $reqParams[$hlblock['ID']] = array();
                        $reqParams[$hlblock['ID']]['HLB'] = $hlblock;
                    }
                    $reqParams[$hlblock['ID']]['VALUES'][] = $arProp['VALUE'];
                }
            }

            foreach ($reqParams as $params)
            {
                $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($params['HLB']);
                $entityDataClass = $entity->getDataClass();
                $fieldsList = $entityDataClass::getMap();

                if (count($fieldsList) === 1 && isset($fieldsList['ID']))
                    $fieldsList = $entityDataClass::getEntity()->getFields();

                $directoryOrder = array();

                if (isset($fieldsList['UF_SORT']))
                    $directoryOrder['UF_SORT'] = 'DESC';

                $directoryOrder['ID'] = 'DESC';

                $arFilter = array('order' => $directoryOrder);

                if($arResult['ID'] > 0)
                {
                    if($arParams['EMARKET_COMMENT_PREMODERATION'] == 'Y')
                    {
                        $filterOr = [
                            'LOGIC'=>"OR",
                        ];
                        foreach ($params['VALUES'] as $v)
                        {
                            $filterOr[] = [
                                'UF_MODRATION' => true,
                                'UF_ACTIVE' => true,
                                'UF_XML_ID' => $v
                            ];
                        }
                        if($filterOr)
                        {
                            $arFilter['filter'] = $filterOr;
                        }
                    }else{

                        $filterOr = [
                            'LOGIC'=>"OR",
                        ];
                        foreach ($params['VALUES'] as $v)
                        {
                            $filterOr[] = [
                                'UF_ACTIVE' => true,
                                'UF_XML_ID' => $v
                            ];
                        }
                        if($filterOr)
                        {
                            $arFilter['filter'] = $filterOr;
                        }
                    }
                }
                $rsPropEnums = $entityDataClass::getList($arFilter);
                $arResult['COMMENTS'] = [];
                $arResult['RATING'] = 0;
                while ($arEnum = $rsPropEnums->fetch())
                {
                    $arResult['COMMENTS'][] = $arEnum;

                    $arResult['RATING'] += $arEnum['UF_RATING'];

                }
                if($arResult['COMMENTS'])
                    $arResult['RATING'] = $arResult['RATING'] / count($arResult['COMMENTS']);


                //update rating & count comments
                if($arResult['RATING'] != $arParams['EMARKET_CUR_RATING'])
                {
                    CIBlockElement::SetPropertyValuesEx(
                        $arParams['ELEMENT_ID'],
                        $arParams['IBLOCK_ID'],
                        array('EMARKET_RATING'=>$arResult['RATING']));
                }

                if(count($arResult['COMMENTS']) != $arParams['EMARKET_CUR_COMMENTS_COUNT'])
                {
                    CIBlockElement::SetPropertyValuesEx(
                        $arParams['ELEMENT_ID'],
                        $arParams['IBLOCK_ID'],
                        array('EMARKET_COMMENTS_COUNT'=>count($arResult['COMMENTS'])));
                }
            }
        }

// LOAD CRITERIA
        if($arParams['HLBLOCK_CR_PROP_CODE'])
        {
            if($arResult['ID'] > 0)
            {
                $rsProps = CIBlockElement::GetProperty(
                    $arParams['IBLOCK_ID'],
                    $arResult['ID'],
                    array("sort"=>"asc"),
                    array('CODE' => $arParams['HLBLOCK_CR_PROP_CODE'])
                );
            }
            else
            {
                $rsProps = CIBlockProperty::GetList(
                    array("SORT" => "ASC", "ID" => "ASC"),
                    array('CODE' => $arParams['HLBLOCK_CR_PROP_CODE'])
                );
            }

            $hlblocks = array();
            $reqParams = array();

            while($arProp = $rsProps->Fetch())
            {
                if(!isset($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']) || empty($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    continue;

                if(!isset($hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']]))
                {
                    $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                        array(
                            "filter" => array(
                                'TABLE_NAME' => $arProp['USER_TYPE_SETTINGS']['TABLE_NAME']
                            )
                        )
                    )->fetch();

                    $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']] = $hlblock;
                }
                else
                {
                    $hlblock = $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']];
                }

                if (isset($hlblock['ID']))
                {
                    if(!isset($reqParams[$hlblock['ID']]))
                    {
                        $reqParams[$hlblock['ID']] = array();
                        $reqParams[$hlblock['ID']]['HLB'] = $hlblock;
                    }
                    $reqParams[$hlblock['ID']]['VALUES'][] = $arProp['VALUE'];
                }
            }

            foreach ($reqParams as $params)
            {
                $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($params['HLB']);
                $entityDataClass = $entity->getDataClass();
                $fieldsList = $entityDataClass::getMap();

                if (count($fieldsList) === 1 && isset($fieldsList['ID']))
                    $fieldsList = $entityDataClass::getEntity()->getFields();

                $directoryOrder = array();

                if (isset($fieldsList['UF_SORT']))
                    $directoryOrder['UF_SORT'] = 'ASC';

                $directoryOrder['ID'] = 'DESC';
                $arFilter = array('order' => $directoryOrder);
                $rsPropEnums = $entityDataClass::getList($arFilter);


                while ($arEnum = $rsPropEnums->fetch())
                {
                    $arResult['CRITERIA'][] = $arEnum;
                }
            }
        }

        $this->arResult = $arResult;

        $this->includeComponentTemplate($tpl);
        return $this->arResult;
    }

    public function  ResJson($arRes)
    {
        return $arRes;

    }

    public function isJson($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }


    public function addCommentAction($params)
    {
        global $APPLICATION, $USER, $CACHE_MANAGER;
        $par_str = $params;
        $comm_id = NULL;
        $comm_update_key = NULL;
        $request = Application::getInstance()->getContext()->getRequest();

        $ajaxParams = array();
        $ajaxParams['this_rating'] = $par_str['this_rating'];
        $ajaxParams['property_rating'] = $par_str['property_rating'];
        $ajaxParams['EMARKET_COMMENT_PREMODERATION'] = $par_str['EMARKET_COMMENT_PREMODERATION'] == 'Y'?'Y':'N';

        $ajaxParams['ID'] = intval($par_str['ec_this_id']);
        $ajaxParams['IBLOCK_ID'] = intval($par_str['ec_this_iblock']);
        $ajaxParams['HLBLOCK_PROP_CODE'] = htmlspecialchars(strip_tags($par_str['ec_this_hlblock_pc']));

        $uploadMaxCount = 10; // Максимум файлов
        $videoMaxDuration = 60; // Максимальная длительность видео
        $uploadFileMaxSize = 1024 * 1024 * 10; // Максимальный размер файла
        $uploadFiles = $request->getFileList()->toArray();
        $uploadValidExtensions = [
            'jpg', 'jpeg', 'png', 'bmp', 'gif',
            'mp4', 'mov', 'moov', 'm4v', 'mkv', 'mpeg', 'ts', 'webm', 'wmv', 'avif'
        ];

        $saveFiles = [];
        if (count($uploadFiles)) {
            try {
                $uploadCount = $uploadFiles['params'] ? count($uploadFiles['params']['name']['files']) : 0;

                if ($uploadCount > $uploadMaxCount) {
                    throw new Error("Можно загрузить не более $uploadMaxCount файлов");
                }

                foreach ($uploadFiles['params']['name']['files'] as $fileKey => $fileName) {

                    $fileNamePath = pathinfo($fileName);
                    $fileType = explode('/', $uploadFiles['params']['type']['files'][$fileKey])[0];
                    $fileSize = $uploadFiles['params']['size']['files'][$fileKey] ?: 0;
                    $tmpName = $uploadFiles['params']['tmp_name']['files'][$fileKey];
                    $type = $uploadFiles['params']['type']['files'][$fileKey];

                    if (!in_array($fileNamePath['extension'], $uploadValidExtensions)) {
                        throw new Error("Загрузка файлов с расширением \"{$fileNamePath['extension']}\" запрещена");
                    }

                    if ($fileType === 'video') {
                        $getID3 = new getID3;
                        $ThisFileInfo = $getID3->analyze($uploadFiles['params']['tmp_name']['files'][$fileKey]);
                        if ($ThisFileInfo['playtime_seconds'] && $ThisFileInfo['playtime_seconds'] > $videoMaxDuration) {
                            throw new Error("Видеофайл \"{$fileName} ({$ThisFileInfo['playtime_string']})\" не должен быть больше {$videoMaxDuration} сек.");
                        }
                    }

                    if ($fileSize > $uploadFileMaxSize) {
                        throw new Error("Недопустимый размер файла \"$fileName\" " . CFile::FormatSize($fileSize) . ". Максимальный размер файла " . CFile::FormatSize($uploadFileMaxSize));
                    }

                    $saveFiles[] = [
                        "name" => $fileName,
                        "size" => $fileSize,
                        "tmp_name" => $tmpName,
                        "type" => $type,
                    ];
                }
            } catch (Error $e) {
                return array(
                    'ok' => 0,
                    'error' => $e->getMessage(),
                    'type' => 'upload_media'
                );
            }
        }

        if($ajaxParams['ID'] > 0)
        {

            $rsProps = CIBlockElement::GetProperty(
                $ajaxParams['IBLOCK_ID'],
                $ajaxParams['ID'],
                "sort",
                "asc",
                array(
                    'CODE' => $ajaxParams['HLBLOCK_PROP_CODE'],
                    'ACTIVE' => 'Y'
                )
            );

            $hlblocks = array();
            $reqParams = array();

            while($arProp = $rsProps->Fetch())
            {
                if(!isset($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']) || empty($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    continue;

                if(!isset($hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']]))
                {
                    $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                        array("filter" => array('TABLE_NAME' => $arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    )->fetch();

                    $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']] = $hlblock;
                }
                else
                {
                    $hlblock = $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']];
                }

                if (isset($hlblock['ID']))
                {
                    if(!isset($reqParams[$hlblock['ID']]))
                    {
                        $reqParams[$hlblock['ID']] = array();
                        $reqParams[$hlblock['ID']]['HLB'] = $hlblock;
                    }
                    $reqParams[$hlblock['ID']]['VALUES'][] = $arProp['VALUE'];
                }
            }

            $arFilter = array();


            foreach ($reqParams as $params)
            {
                $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($params['HLB']);
                $entityDataClass = $entity->getDataClass();
                $fieldsList = $entityDataClass::getMap();

                if (count($fieldsList) === 1 && isset($fieldsList['ID']))
                    $fieldsList = $entityDataClass::getEntity()->getFields();

                $arFilter['filter'] = array('UF_XML_ID' => $params['VALUES']);
            }

            $arData = array();

            foreach($fieldsList as $code=>$arType)
            {

                $temp = NULL;
                $dataType = "string";
                if($code == 'UF_RATING_LIST')
                {
                    $temp = strip_tags($par_str[$code]);
                    if($this->isJson($temp) && $temp)
                        $arData[$code] = $temp;

                    continue;
                }

                if(method_exists($arType, 'getDataType'))
                {
                    $dataType = $arType->getDataType();
                }else
                {
                    $dataType = $arType['data_type'];
                }

                switch($dataType)
                {
                    case 'integer':
                        $temp = intval($par_str[$code]);
                        if($temp)
                            $arData[$code] = $temp;
                        break;
                    case 'string':
                        $temp = htmlspecialchars(strip_tags($par_str[$code]));
                        if($temp)
                            $arData[$code] = $temp;
                        break;
                    case 'float':
                        $temp = floatval($par_str[$code]);
                        if($temp)
                            $arData[$code] = $temp;
                        break;
                }
            }

            $comm_id = $arData['ID'];
            unset($arData['ID']);


            $ajaxParams['captcha_word'] = htmlspecialchars(strip_tags($par_str['captcha_word']));
            $ajaxParams['captcha_code'] = htmlspecialchars(strip_tags($par_str['captcha_code']));
            if(!$APPLICATION->CaptchaCheckCode($ajaxParams["captcha_word"], $ajaxParams["captcha_code"]))
            {
                return array(
                    'ok' => 0,
                    'error' => 'ERROR_CAPTCHA'
                );
                die();
            }


            $arData['UF_XML_ID'] = 'comm_'.time().'_'.$USER->GetId();
//            $arData['UF_PRODUCT'] = $ajaxParams['ID'];
            $arData['UF_SORT'] = 500;

            if($ajaxParams['EMARKET_COMMENT_PREMODERATION'] == 'Y')
            {
                $arData['UF_MODRATION'] = false;
            }else{
                $arData['UF_MODRATION'] = true;
            }

            if (count($saveFiles)) {
                $arData['UF_MEDIA'] = $saveFiles;
            }

            $entityDataClass = $entity->getDataClass();
            $res = $entityDataClass::add($arData);
            if(!$res->isSuccess())
            {
                return array(
                    'ok' => 0,
                    'error' => $res->getErrorMessages()
                );
            }
            else
            {
                $arrFields = array();
                $cur_rating = 0;
                $cur_commCount = 1;

                //create array with comments xml_id
                foreach($reqParams as $reqItem)
                {
                    foreach($reqItem['VALUES'] as $val)
                    {
                        $arrFields[] = $val;
                    }
                }
                $arrFields[] = $arData['UF_XML_ID'];
                $ratings = array();
                //get rating & count comments
                $rsPropEnums = $entityDataClass::getList($arFilter);
                while ($arEnum = $rsPropEnums->fetch())
                {
                    $ratings[] =$arEnum['UF_RATING'];
                    if($arEnum['UF_RATING'] > 0){
                        $cur_commCount++;
                        $cur_rating += $arEnum['UF_RATING'];
                    }

                }

                //====================== real current rating without moderation
                $cur_rating += $ajaxParams['this_rating'];
                //$cur_commCount++;

                $cur_rating = $cur_rating/$cur_commCount/2;


                //update Property

                CIBlockElement::SetPropertyValuesEx(
                    $ajaxParams['ID'],
                    $ajaxParams['IBLOCK_ID'],
                    array($ajaxParams['HLBLOCK_PROP_CODE']=>$arrFields));

                if($ajaxParams['property_rating'])
                    CIBlockElement::SetPropertyValuesEx(
                        $ajaxParams['ID'],
                        $ajaxParams['IBLOCK_ID'],
                        array($ajaxParams['property_rating']=>$cur_rating));


                $CACHE_MANAGER->ClearByTag("iblock_id_".$ajaxParams['IBLOCK_ID']);


                return array(
                    'ok' => 1,
                    'error' => '',
                    'cur_rating' => $cur_rating
                );
            }

        }

    }


    public function updateCommentAction($params)
    {
        global $APPLICATION, $USER;
        $par_str = $params;
        $comm_id = NULL;
        $comm_update_key = NULL;

        $ajaxParams = array();
        $ajaxParams['this_rating'] = $par_str['this_rating'];

        $ajaxParams['ID'] = intval($par_str['ec_this_id']);
        $ajaxParams['IBLOCK_ID'] = intval($par_str['ec_this_iblock']);
        $ajaxParams['HLBLOCK_PROP_CODE'] = htmlspecialchars(strip_tags($par_str['ec_this_hlblock_pc']));
        $ajaxParams['property_rating'] = $par_str['property_rating'];

        if($ajaxParams['ID'] > 0) {

            $rsProps = CIBlockElement::GetProperty(
                $ajaxParams['IBLOCK_ID'],
                $ajaxParams['ID'],
                "sort",
                "asc",
                array(
                    'CODE' => $ajaxParams['HLBLOCK_PROP_CODE'],
                    'ACTIVE' => 'Y'
                )
            );

            $hlblocks = array();
            $reqParams = array();

            while ($arProp = $rsProps->Fetch()) {
                if (!isset($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']) || empty($arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    continue;

                if (!isset($hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']])) {
                    $hlblock = \Bitrix\Highloadblock\HighloadBlockTable::getList(
                        array("filter" => array('TABLE_NAME' => $arProp['USER_TYPE_SETTINGS']['TABLE_NAME']))
                    )->fetch();

                    $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']] = $hlblock;
                } else {
                    $hlblock = $hlblocks[$arProp['USER_TYPE_SETTINGS']['TABLE_NAME']];
                }

                if (isset($hlblock['ID'])) {
                    if (!isset($reqParams[$hlblock['ID']])) {
                        $reqParams[$hlblock['ID']] = array();
                        $reqParams[$hlblock['ID']]['HLB'] = $hlblock;
                    }
                    $reqParams[$hlblock['ID']]['VALUES'][] = $arProp['VALUE'];
                }
            }

            $arFilter = array();

            foreach ($reqParams as $params) {
                $entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($params['HLB']);
                $entityDataClass = $entity->getDataClass();
                $fieldsList = $entityDataClass::getMap();

                if (count($fieldsList) === 1 && isset($fieldsList['ID']))
                    $fieldsList = $entityDataClass::getEntity()->getFields();

                $arFilter['filter'] = array('UF_XML_ID' => $params['VALUES']);
            }

            $arData = array();

            foreach ($fieldsList as $code => $arType) {

                $temp = NULL;
                $dataType = "string";
                if ($code == 'UF_RATING_LIST') {
                    $temp = strip_tags($par_str[$code]);
                    if ($this->isJson($temp) && $temp)
                        $arData[$code] = $temp;

                    continue;
                }

                if (method_exists($arType, 'getDataType')) {
                    $dataType = $arType->getDataType();
                } else {
                    $dataType = $arType['data_type'];
                }

                switch ($dataType) {
                    case 'integer':
                        $temp = intval($par_str[$code]);
                        if ($temp)
                            $arData[$code] = $temp;
                        break;
                    case 'string':
                        $temp = htmlspecialchars(strip_tags($par_str[$code]));
                        if ($temp)
                            $arData[$code] = $temp;
                        break;
                    case 'float':
                        $temp = floatval($par_str[$code]);
                        if ($temp)
                            $arData[$code] = $temp;
                        break;
                }
            }

            $comm_id = $arData['ID'];
            unset($arData['ID']);

            if($comm_id > 0)
            {
                $entityDataClass = $entity->getDataClass();
                $arFilter['filter'] = array('ID' => $comm_id);

                $rsPropEnums = $entityDataClass::getList($arFilter);

                while ($arEnum = $rsPropEnums->fetch())
                {
                    foreach($arData as $key => $value)
                    {
                        if (array_key_exists($key, $arEnum))
                        {
                            $arData[$key] = $arEnum[$key];
                            $arData[$key]++;
                            $comm_update_key = $key;
                            break 1;
                        }
                    }
                }

                if($comm_update_key == 'UF_SOCIAL_COMPLAINT')
                {
                    if( intval($APPLICATION->get_cookie('ec_'.$comm_update_key.'_'.$comm_id)) ||
                        intval($_SESSION['ec_'.$comm_update_key.'_'.$comm_id]) 	)
                    {
                        return array(
                            'ok' => 0,
                            'error' => 'ERROR_REPEAT'
                        );
                        die();
                    }
                }
                else
                {
                    if( intval($APPLICATION->get_cookie('ec_'.$comm_id)) ||
                        intval($_SESSION['ec_'.$comm_id]) 	)
                    {
                        return array(
                            'ok' => 0,
                            'error' => 'ERROR_REPEAT'
                        );
                        die();
                    }
                }


                $res = $entityDataClass::update($comm_id, $arData);
                if(!$res->isSuccess())
                {
                    return array(
                        'ok' => 0,
                        'error' => $res->getErrorMessages()
                    );
                }
                else
                {
                    if($comm_update_key == 'UF_SOCIAL_COMPLAINT')
                    {
                        $APPLICATION->set_cookie('ec_'.$comm_update_key.'_'.$comm_id, 1, time()+60*60*24*7);
                        $_SESSION['ec_'.$comm_update_key.'_'.$comm_id] = 1;
                    }
                    else
                    {
                        $APPLICATION->set_cookie('ec_'.$comm_id, 1, time()+60*60*24*7);
                        $_SESSION['ec_'.$comm_id] = 1;
                    }

                    return array(
                        'ok' => 1,
                        'error' => ''
                    );
                }
            }

        }
    }


    public function reloadCaptchaAction()
    {

        include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/captcha.php");
        $cpt = new CCaptcha();
        $captchaPass = COption::GetOptionString("main", "captcha_password", "");
        if(strlen($captchaPass) <= 0)
        {
            $captchaPass = randString(10);
            COption::SetOptionString("main", "captcha_password", $captchaPass);
        }
        $cpt->SetCodeCrypt($captchaPass);

        return array(
            'ok' => 1,
            'captcha' => $cpt->GetCodeCrypt(),
        );

    }


    public function commentListTpl()
    {
        $this->includeComponentTemplate('comment_list');
    }

}