<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}?>
<?
if(!empty($arResult["CATEGORIES"])):?>
    <div class="search-result_header">
        <?foreach($arResult["CATEGORIES"] as $category_id => $arCategory):?>
            <?foreach($arCategory["ITEMS"] as $i => $arItem):?>

                <?if($category_id === "all"):?>
                    <div class="item">
                        <div class="title-search-all">
                            <a class="btn-outline-primary" href="<?echo $arItem["URL"]?>"><?echo $arItem["NAME"]?></a>
                        </div>
                    </div>
                <?elseif($arResult["ELEMENTS"][$arItem["ITEM_ID"]]):?>
                    <?$arElement = $arResult["ELEMENTS"][$arItem["ITEM_ID"]];?>
                    <div class="item">
                        <div class="title-search-item">
                            <?if (is_array($arElement["PICTURE"])):?>
                                <a href="<?echo $arItem["URL"]?>">
                                    <div class="bx_img_element">
                                        <div class="bx_image" style="background-image: url('<?echo $arElement["PICTURE"]["src"]?>')"></div>
                                    </div>
                                </a>
                            <?else:?>
                                <a href="<?echo $arItem["URL"]?>">
                                    <div class="bx_img_element">
                                        <div class="bx_image bx_image-not-photo" >
                                        </div>
                                    </div>
                                </a>
                            <?endif;?>
                            <a href="<?echo $arItem["URL"]?>"><?echo $arItem["NAME"]?></a>
                        </div>
                    </div>
                <?endif;?>
            <?endforeach;?>
        <?endforeach;?>

    </div><div class="title-search-fader"></div>
<?endif;
?>
