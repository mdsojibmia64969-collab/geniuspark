<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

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

$themeClass = isset($arParams['TEMPLATE_THEME']) ? ' bx-' . $arParams['TEMPLATE_THEME'] : '';
CUtil::InitJSCore(array('fx'));
?>
<div class="receipt-detail" id="<? echo $this->GetEditAreaId($arResult['ID']) ?>">
    <div class="receipt-detail-top clearfix">
        <h1><?=$arResult["NAME"]?></h1>
        <div class="receipt-detail-top-row row">
            <div class="col-xl-7 col-lg-12 col-md-12 col-sm-12">
                <div class="owl-carousel owl-theme owl-detal-article">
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
            
                <div class="owl-carousel owl-theme owl-detal-article-dots">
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
            <div class="receipt-detail-top-col col-xl-5 col-lg-12 col-md-12 col-sm-12">
                
                <div class="receipt-detail-content">
                    <? if (strlen($arResult["DETAIL_TEXT"]) > 0): ?>
                        <? echo $arResult["DETAIL_TEXT"]; ?>
                    <? else: ?>
                        <? echo $arResult["PREVIEW_TEXT"]; ?>
                    <? endif ?>
                </div>
                <div class="link-back link_back_news">
                    <a class="new-btn new-btn_arrow-l" href="<?=$arParams['BACK_URL']?>">
                        <?=GetMessage("T_NEWS_DETAIL_BACK")?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('.owl-detal-article').owlCarousel({
            loop:true,
            margin:10,
            nav:false,
            items:1,
            dots: false
        });
        $('.owl-detal-article-dots').owlCarousel({
            loop:false,
            margin:8,
            nav:true,
            dots: false,
            items:3,
            navText: ["<span class='owl-detal-article__prev'>","<span class='owl-detal-article__next'>"],
        });

        $('.owl-detal-article-dots .thumb').click(function(){
            if($(this).attr('data-carousel-id') != '-1'){
                $('.owl-detal-article').trigger('to.owl.carousel', [$(this).attr('data-carousel-id')]);
            }else{
                indexItem = $('.owl-detal-article .owl-item:not(.cloned)').length - 1;
                $('.owl-detal-article').trigger('to.owl.carousel', [indexItem]);
            }
        });

        /*let owlDetalSalesWidth = $('.owl-detal-article').width();
        let owlDetalSalesDotsWidth = $('.owl-detal-article-dots').width();
        let owlDetalSalesDotsHeight = $('.owl-detal-article-dots').height();
        let leftOwlNav = (owlDetalSalesWidth - owlDetalSalesDotsWidth) / 2 * -1;
        let topOwlNav = owlDetalSalesDotsHeight / 2;

        $('.owl-detal-article-dots .owl-nav button').css('height', owlDetalSalesDotsHeight);
        $('.owl-detal-article-dots .owl-nav button span').css('height', owlDetalSalesDotsHeight);
        
        $(window).resize(function(){
            owlDetalSalesWidth = $('.owl-detal-article').width();
            owlDetalSalesDotsWidth = $('.owl-detal-article-dots').width();
            leftOwlNav = (owlDetalSalesWidth - owlDetalSalesDotsWidth) / 2 * -1;
            topOwlNav = owlDetalSalesDotsHeight / 2;
            $('.owl-detal-article-dots .owl-nav button').css('height', owlDetalSalesDotsHeight);
            $('.owl-detal-article-dots .owl-nav button span').css('height', owlDetalSalesDotsHeight);
        });*/
    });
</script>
