<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

if($arParams['SHOW_PROP'] && is_array($arParams['SHOW_PROP']))
{
    if($arResult['ITEMS'])
    {
        $newRes = [];
        $items = [];
        //PR($arResult['ITEMS']);
        foreach ($arResult['ITEMS'] as $ITEM)
        {
            $arResult['ITEMS'][$ITEM['ID']]['DISPLAY_EXPANDED'] = 'Y';

            $code = $ITEM['CODE'].'|'.$ITEM['IBLOCK_ID'];

            if(!in_array($code,$arParams['SHOW_PROP']))
            {
                unset($arResult['ITEMS'][$ITEM['ID']]);
            }
            else
            {
                if($ITEM['VALUES'])
                {
                    $items[$ITEM['CODE']] = $arResult['ITEMS'][$ITEM['ID']];
                }
            }
        }
    }

}

foreach ($arResult['ITEMS'] as $ITEM)
{
    if($ITEM['DISPLAY_TYPE'] == 'H')
    {
        $arResult['ITEMS'][$ITEM['ID']]['DISPLAY_TYPE'] = 'G';
    }
    elseif($ITEM['DISPLAY_TYPE'] == 'K')
    {

    }elseif($ITEM['DISPLAY_TYPE'] == 'A')
    {

    }
    elseif($ITEM['DISPLAY_TYPE'] != 'G')
    {
        $arResult['ITEMS'][$ITEM['ID']]['DISPLAY_TYPE'] = 'F';
    }

    $arResult['ITEMS'][$ITEM['ID']]['DISPLAY_EXPANDED'] = 'Y';

   if($ITEM['PROPERTY_TYPE'] == 'S')
   {

       if($ITEM['VALUES'] && is_array($ITEM['VALUES']))
       {
           $newValues = [];
           foreach ($ITEM['VALUES'] as $xml_id=>$VALUE)
           {
               if($VALUE['FILE']['ID'])
               {
                   $src  = CKrayt_furniture::ResizeImageGet($VALUE['FILE']['ID'],array('width'=>'48', 'height'=>'32'), BX_RESIZE_IMAGE_PROPORTIONAL, true);
                   if($src['src'])
                   {
                       $newValues[$xml_id] = $VALUE;
                       $newValues[$xml_id]['FILE']['SRC'] = $src['src'];
                   }
               }
           }

           if($newValues)
           {
               $arResult['ITEMS'][$ITEM['ID']]['VALUES'] = $newValues;

           }
           unset($newValues);
       }
   }

}

$newItems = [];
if($arParams['SHOW_PROP'] && is_array($arParams['SHOW_PROP']))
{
    foreach ($arParams['SHOW_PROP'] as $codeShow)
    {
        foreach ($arResult['ITEMS'] as $ITEM)
        {
            $code = $ITEM['CODE'].'|'.$ITEM['IBLOCK_ID'];
            if($code == $codeShow)
            {
                $newItems[] = $ITEM;
            }
        }
    }
}
if($newItems)
{
    $arResult['ITEMS'] = $newItems;

}

$arIngnoreHidden = [
    'c',
    'action',
    'singnetSectios',
    'signedParameters'
];
foreach ($arResult["HIDDEN"] as $key=>$hidden)
{
    if(in_array($hidden['CONTROL_ID'],$arIngnoreHidden))
    {
        unset($arResult["HIDDEN"][$key]);
    }
}
if (isset($arParams["TEMPLATE_THEME"]) && !empty($arParams["TEMPLATE_THEME"]))
{
	$arAvailableThemes = array();
	$dir = trim(preg_replace("'[\\\\/]+'", "/", dirname(__FILE__)."/themes/"));
	if (is_dir($dir) && $directory = opendir($dir))
	{
		while (($file = readdir($directory)) !== false)
		{
			if ($file != "." && $file != ".." && is_dir($dir.$file))
				$arAvailableThemes[] = $file;
		}
		closedir($directory);
	}

	if ($arParams["TEMPLATE_THEME"] == "site")
	{
		$solution = COption::GetOptionString("main", "wizard_solution", "", SITE_ID);
		if ($solution == "eshop")
		{
			$templateId = COption::GetOptionString("main", "wizard_template_id", "eshop_bootstrap", SITE_ID);
			$templateId = (preg_match("/^eshop_adapt/", $templateId)) ? "eshop_adapt" : $templateId;
			$theme = COption::GetOptionString("main", "wizard_".$templateId."_theme_id", "blue", SITE_ID);
			$arParams["TEMPLATE_THEME"] = (in_array($theme, $arAvailableThemes)) ? $theme : "blue";
		}
	}
	else
	{
		$arParams["TEMPLATE_THEME"] = (in_array($arParams["TEMPLATE_THEME"], $arAvailableThemes)) ? $arParams["TEMPLATE_THEME"] : "blue";
	}
}
else
{
	$arParams["TEMPLATE_THEME"] = "blue";
}

$arParams["FILTER_VIEW_MODE"] = (isset($arParams["FILTER_VIEW_MODE"]) && toUpper($arParams["FILTER_VIEW_MODE"]) == "HORIZONTAL") ? "HORIZONTAL" : "VERTICAL";
$arParams["POPUP_POSITION"] = (isset($arParams["POPUP_POSITION"]) && in_array($arParams["POPUP_POSITION"], array("left", "right"))) ? $arParams["POPUP_POSITION"] : "right";
$arResult["JS_FILTER_PARAMS"]['SECTION_ID'] = $arParams['SECTION_ID'];

// fix сортировка по имени.
if (isset($arResult['ITEMS']) && (count($arResult['ITEMS'])>0)) {
  foreach($arResult['ITEMS'] as &$it) {
    if (isset($it['VALUES'])) {
       $vals = array_column($it['VALUES'], 'VALUE');
       array_multisort($vals, SORT_ASC, $it['VALUES']);
    }
  }
}

?>
