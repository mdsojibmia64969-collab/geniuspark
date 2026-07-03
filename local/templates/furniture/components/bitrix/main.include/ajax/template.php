<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

$link = str_replace("#SITE_DIR#",SITE_DIR,$arParams['K_LINK_WRP']);

if($arParams['K_LINK_WRP'])
{?>
    <a title="<?=$arParams['K_LINK_WRP_TITLE']?>" target="<?=$arParams['K_LINK_WRP_TARGER']?>" href="<?=$link?>">
<?}
if($arResult["FILE"] <> '')
	include($arResult["FILE"]);
if($arParams['K_LINK_WRP'])
{?>
    </a>
<?}
