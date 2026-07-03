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
$main_page = false;

if ($APPLICATION->GetCurDir() == SITE_DIR)
    $main_page = true;
?>
<div class="wrapper-main_container article_wrap_detali">
    <div class="row">
        <?if($arParams["DISPLAY_TOP_PAGER"]):?>
            <?=$arResult["NAV_STRING"]?><br />
        <?endif;?>
        <?foreach($arResult["ITEMS"] as $arItem):?>
            <?
            $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
            $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
            ?>
            <div class="block_news col-xl-6 col-lg-6 col-md-12 col-xs-12" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
                <div class="block_news_wrapper">
                    <div class="block_news_header_img">
                        <img
                                class="lazy-load-img"
                                src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>"
                                width="<?=$arItem["PREVIEW_PICTURE"]["WIDTH"]?>"
                                height="<?=$arItem["PREVIEW_PICTURE"]["HEIGHT"]?>"
                                alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"
                                title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>"
                        />
                    </div>
                    <div class="block_news_content_wrapper">
                        <div class="block_news_content">
                            <div class="block_news_header_title">
                                <?if(!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])):?>
                                    <a href="<?echo $arItem["DETAIL_PAGE_URL"]?>"><?echo $arItem["NAME"]?></a>
                                <?else:?>
                                    <?echo $arItem["NAME"]?>
                                <?endif;?>
                            </div>
                            <?if($arItem['AUTHOR']):?>
                                <div class="block_news_content_author">
                                    <span><?=$arItem['AUTHOR']?></span>
                                </div>
                            <?endif;?>
                            <div class="block_news_body">
                                <?echo $arItem["~PREVIEW_TEXT"];?>
                            </div>
                        </div>

                        <div class="block_news_footer">
                            <a class="new-btn" href="<?echo $arItem["DETAIL_PAGE_URL"]?>">
                                <span><?=GetMessage('CT_BNL_GOTO_DETAIL');?></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?endforeach;?>
    </div>
    <?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
      <?=$arResult["NAV_STRING"]?>
    <?endif;?>


</div>
