<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
/** @var array $templateData */
/** @var @global CMain $APPLICATION */
global $APPLICATION;

CJSCore::RegisterExt('lang_js_com', array(
    'lang' => "/bitrix/components/krayt/emarket.comments/templates/.default/lang/".LANGUAGE_ID.'/template.php'
));
CJSCore::Init(array('lang_js_com'));