<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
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
$this->addExternalCss("/local/templates/furniture/css/owl.carousel.css");
$this->addExternalCss("https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css");
$this->addExternalJS("/local/templates/furniture/js/owl.js");
$this->addExternalJS("https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js");
$this->addExternalJS("/local/templates/furniture/js/custom.fancybox.js");

?>
<div class="w1200">

    <?if($arParams["DISPLAY_NAME"]!="N" && $arResult["NAME"]):?>
        <h1><?=$arResult["NAME"]?></h1>
    <?endif;?>
    <div class="inspiration-detail">
        <div class="row">
            <div class="inspiration-detail_img col-xl-7 col-lg-12 col-md-12 col-sm-12">
                <div class="owl-carousel owl-theme owl-detal-inspiration">
                    <?if($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"]){?>
                        <?foreach ($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"] as $key => $photo){?>
                            <?$renderFullImage = CFile::ResizeImageGet($photo, Array("width" => 1500));?>
                            <a class="item" data-key="<?=$key?>" data-fancybox="gallery__<?=$arResult["ID"]?>" href="<?=$renderFullImage['src']?>">
                                <img src="<?=$renderFullImage['src']?>" alt="">
                            </a>
                        <?}?>
                    <?}?>
                    <?if($arResult["PROPERTIES"]["YOUTUBE"]["VALUE"]){?>
                        <a class="item item-video" data-fancybox="gallery__<?=$arResult["ID"]?>" href="<?=$arResult["PROPERTIES"]["YOUTUBE_LINK"]["VALUE"];?>">
                            <?=$arResult["PROPERTIES"]["YOUTUBE"]["~VALUE"];?>
                        </a>
                    <?}?>
                </div>
            <?$renderImage = CFile::ResizeImageGet($arResult["DETAIL_PICTURE"], Array("width" => 109, "height" => 71), BX_RESIZE_IMAGE_EXACT);?>
                <div class="owl-carousel owl-theme owl-detal-inspiration-dots">
                    <?if($arResult["PROPERTIES"]["YOUTUBE"]["VALUE"]){?>
                        <?$renderDetalImage = CFile::ResizeImageGet($arResult["DETAIL_PICTURE"], Array("width" => 109, "height" => 71), BX_RESIZE_IMAGE_EXACT);?>
                        <div class="thumb thumb-video" data-carousel-id="-1">
                            <img src="<?=$renderDetalImage['src']?>" alt="">
                        </div>
                    <?}?>
                    <?if($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"]){?>
                        <?foreach ($arResult["PROPERTIES"]["MORE_PHOTO"]["VALUE"] as $key => $photo){?>
                            <?$renderImage = CFile::ResizeImageGet($photo, Array("width" => 109, "height" => 71), BX_RESIZE_IMAGE_EXACT);?>
                            <div class="thumb" data-carousel-id="<?=$key?>"><img src="<?=$renderImage['src']?>" alt=""></div>
                        <?}?>
                    <?}?>
                </div>


            </div>
            <div class="inspiration-detail_content <?= $arResult["DETAIL_PICTURE"] ? 'col-xl-5' : 'col-xl-12'?> col-lg-12 col-md-12 col-sm-12">
                <?if($arParams["DISPLAY_DATE"]!="N" && $arResult["DISPLAY_ACTIVE_FROM"]):?>
                    <span class="inspiration-date-time"><?=$arResult["DISPLAY_ACTIVE_FROM"]?></span>
                <?endif;?>

                <?if($arParams["DISPLAY_PREVIEW_TEXT"]!="N" && $arResult["FIELDS"]["PREVIEW_TEXT"]):?>
                    <p><?=$arResult["FIELDS"]["PREVIEW_TEXT"];unset($arResult["FIELDS"]["PREVIEW_TEXT"]);?></p>
                <?endif;?>
                <?if($arResult["NAV_RESULT"]):?>
                    <?if($arParams["DISPLAY_TOP_PAGER"]):?><?=$arResult["NAV_STRING"]?><br /><?endif;?>
                    <?echo $arResult["NAV_TEXT"];?>
                    <?if($arParams["DISPLAY_BOTTOM_PAGER"]):?><br /><?=$arResult["NAV_STRING"]?><?endif;?>
                <?elseif(strlen($arResult["DETAIL_TEXT"])>0):?>
                    <?echo $arResult["DETAIL_TEXT"];?>
                <?else:?>
                    <?echo $arResult["PREVIEW_TEXT"];?>
                <?endif?>
                <div style="clear:both"></div>
                <?foreach($arResult["FIELDS"] as $code=>$value):
                    if ('PREVIEW_PICTURE' == $code || 'DETAIL_PICTURE' == $code)
                    {
                        ?><?=GetMessage("IBLOCK_FIELD_".$code)?>:&nbsp;<?
                        if (!empty($value) && is_array($value))
                        {
                            ?><img border="0" src="<?=$value["SRC"]?>" width="<?=$value["WIDTH"]?>" height="<?=$value["HEIGHT"]?>"><?
                        }
                    }
                    ?>
                <?endforeach;
                foreach($arResult["DISPLAY_PROPERTIES"] as $pid=>$arProperty):?>
                    <?if ($arProperty['CODE'] == 'PRODUCTS'){
                        continue;
                    }?>
                    <?=$arProperty["NAME"]?>:&nbsp;
                    <?if(is_array($arProperty["DISPLAY_VALUE"])):?>
                        <?=implode("&nbsp;/&nbsp;", $arProperty["DISPLAY_VALUE"]);?>
                    <?else:?>
                        <?=$arProperty["DISPLAY_VALUE"];?>
                    <?endif?>
                <?endforeach;
                if(array_key_exists("USE_SHARE", $arParams) && $arParams["USE_SHARE"] == "Y")
                {
                    ?>
                    <div class="inspiration-detail-share">
                        <noindex>
                            <?
                            $APPLICATION->IncludeComponent("bitrix:main.share", "", array(
                                "HANDLERS" => $arParams["SHARE_HANDLERS"],
                                "PAGE_URL" => $arResult["~DETAIL_PAGE_URL"],
                                "PAGE_TITLE" => $arResult["~NAME"],
                                "SHORTEN_URL_LOGIN" => $arParams["SHARE_SHORTEN_URL_LOGIN"],
                                "SHORTEN_URL_KEY" => $arParams["SHARE_SHORTEN_URL_KEY"],
                                "HIDE" => $arParams["SHARE_HIDE"],
                            ),
                                $component,
                                array("HIDE_ICONS" => "Y")
                            );
                            ?>
                        </noindex>
                    </div>
                    <?
                }
                ?>
	            <a href="<?=$arResult["LIST_PAGE_URL"]?>" class="new-btn new-btn_arrow-l"> <!-- cls:back-to-all-sales -->
		            <?=\Bitrix\Main\Localization\Loc::getMessage('K_BACK_SALE')?>
	            </a>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function(){
        $('.owl-detal-inspiration').owlCarousel({
            loop:true,
            margin:10,
            nav:false,
            items:1,
            dots: false
        });
        $('.owl-detal-inspiration-dots').owlCarousel({
            loop:false,
            margin:8,
            nav:true,
            dots: false,
            items:3,
            navText: ["<span class='owl-detal-inspiration__prev'>","<span class='owl-detal-inspiration__next'>"],
        });

        $('.owl-detal-inspiration-dots .thumb').click(function(){
            console.log($(this).attr('data-carousel-id'));
            if($(this).attr('data-carousel-id') != '-1'){
                $('.owl-detal-inspiration').trigger('to.owl.carousel', [$(this).attr('data-carousel-id')]);
            }else{
                indexItem = $('.owl-detal-inspiration .owl-item:not(.cloned)').length -1;
                $('.owl-detal-inspiration').trigger('to.owl.carousel', [indexItem]);
            }
        });

        /*let owlDetalSalesWidth = $('.owl-detal-inspiration').width();
        let owlDetalSalesDotsWidth = $('.owl-detal-inspiration-dots').width();
        let owlDetalSalesDotsHeight = $('.owl-detal-inspiration-dots').height();
        let leftOwlNav = (owlDetalSalesWidth - owlDetalSalesDotsWidth) / 2 * -1;
        let topOwlNav = owlDetalSalesDotsHeight / 2;

        $('.owl-detal-inspiration-dots .owl-nav button').css('height', owlDetalSalesDotsHeight);
        $('.owl-detal-inspiration-dots .owl-nav button span').css('height', owlDetalSalesDotsHeight);
        
        $(window).resize(function(){
            owlDetalSalesWidth = $('.owl-detal-inspiration').width();
            owlDetalSalesDotsWidth = $('.owl-detal-inspiration-dots').width();
            leftOwlNav = (owlDetalSalesWidth - owlDetalSalesDotsWidth) / 2 * -1;
            topOwlNav = owlDetalSalesDotsHeight / 2;
            $('.owl-detal-inspiration-dots .owl-nav button').css('height', owlDetalSalesDotsHeight);
            $('.owl-detal-inspiration-dots .owl-nav button span').css('height', owlDetalSalesDotsHeight);
        });*/
    });
</script>


