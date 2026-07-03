<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
$this->setFrameMode(true);
?>
<?//echo '<pre>'; print_r($arResult); echo '</pre>';?>
<?if (!empty($arResult)):?>

<ul class="vertical-multilevel-menu" id="catalog-menu_mobile">
    <?
    $previousLevel = 0;
foreach($arResult as $arItem):?>

    <?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
        <?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
    <?endif?>

    <?if ($arItem["IS_PARENT"]):?>

    <?if ($arItem["DEPTH_LEVEL"] == 1):?>
    <li
            <?=($arItem['PARAMS']['COLOR'])?'style="background-color:'.$arItem['PARAMS']['COLOR'].'"' :''?>
            >
    <?if ($arItem['PARAMS']['ICON_CODE']){
        echo $arItem['PARAMS']['ICON_CODE'];
    }
        elseif($arItem['PARAMS']['ICON']){?>
            <img src="<?=$arItem['PARAMS']['ICON']?>">
    <?}else{?>

        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M27.3612 10.1033V8.23227C27.3612 6.29259 25.7831 4.71454 23.8434 4.71454H6.15656C4.21688 4.71454 2.63883 6.29259 2.63883 8.23227V10.1033C1.12307 10.4946 0 11.8736 0 13.5099V23.5254H2.63883V25.2853H4.39664V23.5254H25.6034V25.2853H27.3612V23.5254H30V13.5099C30 11.8736 28.8769 10.4946 27.3612 10.1033ZM4.39664 8.23233C4.39664 7.26184 5.18613 6.47235 6.15656 6.47235H23.8434C24.8139 6.47235 25.6034 7.26184 25.6034 8.23227V10.1033C24.0876 10.4946 22.9645 11.8736 22.9645 13.5099V14.1443H7.03547V13.5099C7.03547 11.8736 5.9124 10.4947 4.39664 10.1034V8.23233ZM22.9645 15.9021V17.6628H15.8789V15.9021H22.9645ZM14.1211 15.9021V17.6628H7.03547V15.9021H14.1211ZM28.2422 21.7676H1.75781V13.5099C1.75781 12.5394 2.5473 11.7499 3.51773 11.7499C4.48816 11.7499 5.27766 12.5394 5.27766 13.5099V19.4206H24.7223V13.5099C24.7223 12.5394 25.5118 11.7499 26.4822 11.7499C27.4526 11.7499 28.2422 12.5394 28.2422 13.5099V21.7676Z" fill="#3D4158"/>
</svg>
    <?}?>
    <a href="<?=$arItem["LINK"]?>" class="open_list-menu <?if ($arItem["SELECTED"]):?>root-item-link-selected<?else:?>root-item-link<?endif?>"><?=$arItem["TEXT"]?></a><i class="root-menu-open"></i>
    <ul class="root-item-menu">
    <?else:?>
    <li><a href="<?=$arItem["LINK"]?>" class="parent<?if ($arItem["SELECTED"]):?> item-link-selected<?endif?>"><?=$arItem["TEXT"]?><span></span></a>
    <ul class="root-item-menu-in">
    <?endif?>

    <?else:?>

        <?if ($arItem["PERMISSION"] > "D"):?>

            <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li class="empty-root-item"
                    <?=($arItem['PARAMS']['COLOR'])?'style="background-color:'.$arItem['PARAMS']['COLOR'].'"' :''?>
                >
                    <?if ($arItem['PARAMS']['ICON_CODE']){
                        echo $arItem['PARAMS']['ICON_CODE'];
                    }
                    elseif($arItem['PARAMS']['ICON']){?>
                        <img src="<?=$arItem['PARAMS']['ICON']?>">
                    <?}else{?>
                        <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M27.3612 10.1033V8.23227C27.3612 6.29259 25.7831 4.71454 23.8434 4.71454H6.15656C4.21688 4.71454 2.63883 6.29259 2.63883 8.23227V10.1033C1.12307 10.4946 0 11.8736 0 13.5099V23.5254H2.63883V25.2853H4.39664V23.5254H25.6034V25.2853H27.3612V23.5254H30V13.5099C30 11.8736 28.8769 10.4946 27.3612 10.1033ZM4.39664 8.23233C4.39664 7.26184 5.18613 6.47235 6.15656 6.47235H23.8434C24.8139 6.47235 25.6034 7.26184 25.6034 8.23227V10.1033C24.0876 10.4946 22.9645 11.8736 22.9645 13.5099V14.1443H7.03547V13.5099C7.03547 11.8736 5.9124 10.4947 4.39664 10.1034V8.23233ZM22.9645 15.9021V17.6628H15.8789V15.9021H22.9645ZM14.1211 15.9021V17.6628H7.03547V15.9021H14.1211ZM28.2422 21.7676H1.75781V13.5099C1.75781 12.5394 2.5473 11.7499 3.51773 11.7499C4.48816 11.7499 5.27766 12.5394 5.27766 13.5099V19.4206H24.7223V13.5099C24.7223 12.5394 25.5118 11.7499 26.4822 11.7499C27.4526 11.7499 28.2422 12.5394 28.2422 13.5099V21.7676Z" fill="#3D4158"/>
                        </svg>
                    <?}?>
                    <a href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-link-selected<?else:?>root-item-link<?endif?>"><?=$arItem["TEXT"]?></a></li>
            <?else:?>
                <li class="empty-root-item"><a href="<?=$arItem["LINK"]?>" <?if ($arItem["SELECTED"]):?> class="item-link-selected"<?endif?>><?=$arItem["TEXT"]?></a></li>
            <?endif?>

        <?else:?>

            <?if ($arItem["DEPTH_LEVEL"] == 1):?>
                <li><a href="" class="<?if ($arItem["SELECTED"]):?>root-item-link-selected<?else:?>root-item-link<?endif?>" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
            <?else:?>
                <li><a href="" class="denied" title="<?=GetMessage("MENU_ITEM_ACCESS_DENIED")?>"><?=$arItem["TEXT"]?></a></li>
            <?endif?>

        <?endif?>

    <?endif?>

    <?$previousLevel = $arItem["DEPTH_LEVEL"];?>

<?endforeach?>

    <?if ($previousLevel > 1)://close last item tags?>
        <?=str_repeat("</ul></li>", ($previousLevel-1) );?>
    <?endif?>

</ul>
<?endif?>
