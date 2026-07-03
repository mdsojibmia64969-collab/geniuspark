<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
use Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);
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
?>


<div class="bx_storege" id="catalog_store_amount_div">
    <?if(!empty($arResult["STORES"])):?>
        <div class="store-items" id="c_store_amount">
            <?foreach($arResult["STORES"] as $pid => $arProperty):?>
                <div class="store_item" style="display: <? echo ($arParams['SHOW_EMPTY_STORE'] == 'N' && isset($arProperty['REAL_AMOUNT']) && $arProperty['REAL_AMOUNT'] <= 0 ? 'none' : ''); ?>;">
                    <div class="stores_items_left">
                        <div class="catalog-stores-item-title">
                            <?if (isset($arProperty["IMAGE_ID"]) && !empty($arProperty["IMAGE_ID"])):?>
                                <span class="schedule"><?=GetMessage('S_IMAGE')?> <?=CFile::ShowImage($arProperty["IMAGE_ID"], 200, 200, "border=0", "", true);?></span><br />
                            <?endif;?>
                            <?if (isset($arProperty["ADDRESS"])):?>
                                <div class="catalog-stores-item-address"><?=$arProperty["ADDRESS"]?></div>
                            <?endif;?>
                            <?if(!empty($arProperty['METRO'])):?>
                                <? foreach ($arProperty['METRO'] as $metro):?>
                                    <div class="catalog-stores-item-metro">
                                        <?if($metro['IMG']):?>
                                            <div class="metro_icon">
                                                <img src="<?=$metro['IMG']?>">
                                            </div>
                                        <?endif;?>
                                        <div class="metro_name">
                                            <span><?=$metro['NAME']?></span>
                                        </div>
                                    </div>
                                <?endforeach;?>
                            <?endif;?>
                            <div class="catalog-stores-item-description">
                                <?if (isset($arProperty["DESCRIPTION"])):?>
                                    <span><?=$arProperty["DESCRIPTION"]?></span><br />
                                <?endif;?>
                                <?if (isset($arProperty["COORDINATES"])):?>
                                    <span><?=GetMessage('S_COORDINATES')?> <?=$arProperty["COORDINATES"]["GPS_N"]?>, <?=$arProperty["COORDINATES"]["GPS_S"]?></span><br />
                                <?endif;?>
                                <?if ($arProperty["UF_PICK_UP_STORE"] === '1'):?>
                                    <span><?=Loc::getMessage("PICK_UP_STORE")?></span>
                                <?endif;?>
                                <?if ($arProperty["UF_BUY_LOCALLY"] === '1'):?>
                                    <span><?=Loc::getMessage("BUY_LOCALLY")?></span>
                                <?endif;?>
                                <?if ($arProperty["UF_BOOK_NOW"] === '1'):?>
                                    <span><?=Loc::getMessage("BOOK_NOW")?></span>
                                <?endif;?>
                            </div>
                        </div>

                        <div class="catalog-stores-item-info">
                            <?if (isset($arProperty["SCHEDULE"])):?>
                                <div class="catalog-stores-item-schhedule">
                                    <div class="subtitle"><?=Loc::getMessage('S_SCHEDULE')?></div>
                                    <span><?=$arProperty["SCHEDULE"]?></span>
                                </div>
                            <?endif;?>
                            <?if (isset($arProperty["PHONE"])):?>
                                <div class="catalog-stores-item-phone" itemprop="telephone">
                                    <div class="subtitle"><?=Loc::getMessage('S_PHONE')?></div>
                                    <a href="tel:<?=$arProperty["PHONE_URL"]?>"><?=$arProperty["PHONE"]?></a>
                                </div>
                            <?endif;?>
                            <?if (isset($arProperty["EMAIL"])):?>
                                <div class="catalog-stores-item-email">
                                    <div class="subtitle"><?=Loc::getMessage('S_EMAIL')?></div>
                                    <a href="mailto:<?=GetMessage('S_EMAIL')?> <?=$arProperty["EMAIL"]?>"><?=$arProperty["EMAIL"]?></a>
                                </div>
                            <?endif;?>
                        </div>

                    </div>

                    <div class="catalog-stores-item-payment">
                        <div class="payments_description color_amount <?=$arProperty['COLOR_AMOUNT']?>">
                            <span class="circule"></span>
                            <span id="<?= $arResult['JS']['ID'] ?>_<?= $arProperty['ID'] ?>"><?= $arProperty["AMOUNT"] ?></span>
                        </div>
                    </div>
                    <?
                    if (!empty($arProperty['USER_FIELDS']) && is_array($arProperty['USER_FIELDS']))
                    {?>
                        <span style="display: none;">
                                            <?
                                            foreach ($arProperty['USER_FIELDS'] as $userField)
                                            {
                                                if (isset($userField['CONTENT']))
                                                {
                                                    ?><span><?=$userField['TITLE']?>: <?=$userField['CONTENT']?></span><br /><?
                                                }
                                            }?>
                                            </span>
                        <?
                    }
                    ?>

                </div>
            <?endforeach;?>
        </div>
    <?endif;?>
</div>
<?if (isset($arResult["IS_SKU"]) && $arResult["IS_SKU"] == 1):?>
    <script type="text/javascript">
        var obStoreAmount = new JCCatalogStoreSKU(<? echo CUtil::PhpToJSObject($arResult['JS'], false, true, true); ?>);
    </script>
<?
endif;?>
