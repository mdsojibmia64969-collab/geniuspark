<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

if (empty($arResult))
	return;

$newStructure = [];
$depth = 1;
foreach ($arResult as $k=>$item)
{
    if (!($item['PARAMS']['ICON_CODE'] || $item['PARAMS']['ICON']))
        $item['PARAMS']['ICON_CODE'] = '<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M27.3612 10.1033V8.23227C27.3612 6.29259 25.7831 4.71454 23.8434 4.71454H6.15656C4.21688 4.71454 2.63883 6.29259 2.63883 8.23227V10.1033C1.12307 10.4946 0 11.8736 0 13.5099V23.5254H2.63883V25.2853H4.39664V23.5254H25.6034V25.2853H27.3612V23.5254H30V13.5099C30 11.8736 28.8769 10.4946 27.3612 10.1033ZM4.39664 8.23233C4.39664 7.26184 5.18613 6.47235 6.15656 6.47235H23.8434C24.8139 6.47235 25.6034 7.26184 25.6034 8.23227V10.1033C24.0876 10.4946 22.9645 11.8736 22.9645 13.5099V14.1443H7.03547V13.5099C7.03547 11.8736 5.9124 10.4947 4.39664 10.1034V8.23233ZM22.9645 15.9021V17.6628H15.8789V15.9021H22.9645ZM14.1211 15.9021V17.6628H7.03547V15.9021H14.1211ZM28.2422 21.7676H1.75781V13.5099C1.75781 12.5394 2.5473 11.7499 3.51773 11.7499C4.48816 11.7499 5.27766 12.5394 5.27766 13.5099V19.4206H24.7223V13.5099C24.7223 12.5394 25.5118 11.7499 26.4822 11.7499C27.4526 11.7499 28.2422 12.5394 28.2422 13.5099V21.7676Z" fill="#3D4158"/>
</svg>';

    $depth = $item['DEPTH_LEVEL'];
    if ($depth == 1)
    {
        $newStructure[$k] = $item;
        $l1 = $k;
    }
    elseif($depth == 2)
    {
        $newStructure[$l1]['CHILD'][$k] = $item;
        $l2 = $k;
    }
    elseif($depth == 3)
    {
        $newStructure[$l1]['CHILD'][$l2]['CHILD'][$k] = $item;
        $l3 = $k;
    }
    elseif($depth == 4)
    {
        $newStructure[$l1]['CHILD'][$l2]['CHILD'][$l3]['CHILD'][$k] = $item;
        $l4 = $k;
    }
    elseif($depth == 5)
    {
        $newStructure[$l1]['CHILD'][$l2]['CHILD'][$l3]['CHILD'][$l4]['CHILD'][$k] = $item;
    }
}
$arResult = $newStructure;