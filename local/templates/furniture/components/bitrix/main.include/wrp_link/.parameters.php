<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();


$arTemplateParameters['K_LINK_WRP'] = array(
    "PARENT" => "BASE",
    'NAME' => GetMessage('K_LINK_WRP'),
    "TYPE" => "STRING",
);
$arTemplateParameters['K_LINK_WRP_TITLE'] = array(
    "PARENT" => "BASE",
    'NAME' => GetMessage('K_LINK_WRP_TITLE'),
    "TYPE" => "STRING",
);
$arTemplateParameters['K_LINK_WRP_TARGER'] = array(
    "PARENT" => "BASE",
    'NAME' => GetMessage('K_LINK_WRP_TARGER'),
    "TYPE" => "LIST",
    "VALUES" => [
        '_self' => GetMessage('K_LINK_WRP_TARGER_SELF'),
        '_blank' => GetMessage('K_LINK_WRP_TARGER_BLANK'),
    ]
);