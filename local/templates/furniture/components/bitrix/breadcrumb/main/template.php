<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;
?>

    <?
//delayed function must return a string
if(empty($arResult))
	return "";

$strReturn = '';
//we can't use $APPLICATION->SetAdditionalCSS() here because we are inside the buffered function GetNavChain()
$css = $APPLICATION->GetCSSArray();

$strReturn .= '<div class="breadcrumbs w1200"><div class="breadcrumbs_list" itemprop="http://schema.org/breadcrumb" itemscope itemtype="http://schema.org/BreadcrumbList">';

$itemSize = count($arResult);
for($index = 0; $index < $itemSize; $index++)
{
	$title = htmlspecialcharsex($arResult[$index]["TITLE"]);
	$arrow = ($index > 0? '
		<svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M3.74219 0.914215L6.6564 3.82843L3.74219 6.74265" stroke="#3D4158"/>
</svg>

	</i>' : '');

	if($arResult[$index]["LINK"] <> "" && $index != $itemSize-1)
	{
		$strReturn .= '
			<div class="breadcrumbs_item" id="bx_breadcrumb_'.$index.'" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
				'.$arrow.'
				<a href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="url">
					<span itemprop="name">'.$title.'</span>
				</a>
				<meta itemprop="position" content="'.($index + 1).'" />
			</div>';
	}
	else
	{
		if($index == ($itemSize-1)){
			$strReturn .= '
			<div class="breadcrumbs_item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
				'.$arrow.'
				<span style="font-weight: normal;" title="'.$title.'" itemprop="url">
					<span style="font-weight: normal;" itemprop="name">'.$title.'</span>
				</span>
				<!--span itemprop="name">'.$title.'</span-->
				<meta itemprop="position" content="'.($index + 1).'" />
			</div>';
		}else{
			$strReturn .= '
			<div class="breadcrumbs_item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
				'.$arrow.'
				<a href="'.$arResult[$index]["LINK"].'" title="'.$title.'" itemprop="url">
					<span itemprop="name">'.$title.'</span>
				</a>
				<!--span itemprop="name">'.$title.'</span-->
				<meta itemprop="position" content="'.($index + 1).'" />
			</div>';
		}
	}
}

$strReturn .= '</div></div>';

return $strReturn;
?>

