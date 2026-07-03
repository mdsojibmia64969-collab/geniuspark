<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$arTypesEx = CIBlockParameters::GetIBlockTypes();

$arIBlocks = Array();
$db_iblock = CIBlock::GetList(Array("SORT"=>"ASC"), Array("SITE_ID"=>$_REQUEST["site"], "TYPE" => ($arCurrentValues["QUESTION_PRODUCT_IBLOCK_TYPE"]!="-"?$arCurrentValues["QUESTION_PRODUCT_IBLOCK_TYPE"]:"")));
while($arRes = $db_iblock->Fetch())
{
    $arIBlocks[$arRes["ID"]] = $arRes["NAME"];
}

$arEvent = [0 => 'Не отправлять'];
$dbType = CEventMessage::GetList($by="ID", $order="DESC");
while($arType = $dbType->GetNext())
    $arEvent[$arType["ID"]] = "[".$arType["ID"]."] ".$arType["SUBJECT"];

$arComponentParameters = [];


$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_IBLOCK_TYPE'] = [
    "PARENT" => "DETAIL_SETTINGS",
    "NAME" => '(Задать вопрос) Тип инфоблока',
    "TYPE" => "LIST",
    "VALUES" => $arTypesEx,
    "REFRESH" => "Y",
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_IBLOCK'] = [
    "PARENT" => "DETAIL_SETTINGS",
    "NAME" => '(Задать вопрос) Инфоблок',
    "TYPE" => "LIST",
    "VALUES" => $arIBlocks,
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_EVENT_MESSAGE_ID'] = [
    "NAME" => '(Задать вопрос) Тип почтового события',
    "TYPE" => "LIST",
    "VALUES" => $arEvent,
    "DEFAULT" => "",
    "MULTIPLE" => "N",
    "COLS" => 25,
    "PARENT" => "DETAIL_SETTINGS",
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_FORM_NAME'] = [
    "PARENT" => "DETAIL_SETTINGS",
    'NAME' => '(Задать вопрос) Название формы',
    'TYPE' => 'STRING',
    'DEFAULT' => 'Задать вопрос'
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_SUBMIT_FORM_BTN'] = [
    "PARENT" => "DETAIL_SETTINGS",
    'NAME' => '(Задать вопрос) Кнопка отправки',
    'TYPE' => 'STRING',
    'DEFAULT' => 'Отправить'
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_SUCCESS_TEXT'] = [
    "PARENT" => "DETAIL_SETTINGS",
    'NAME' => '(Задать вопрос) Сообщение об успешной отправке',
    'TYPE' => 'STRING',
    'DEFAULT' => 'Спасибо! Ваш вопрос принят.'
];

$arComponentParameters['PARAMETERS']['QUESTION_PRODUCT_USE_CAPTCHA'] = [
    "PARENT" => "DETAIL_SETTINGS",
    'NAME' => '(Задать вопрос) Использовать Captcha',
    'TYPE' => 'CHECKBOX',
    'DEFAULT' => 'N'
];

?>