<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
<?if($arResult["ITEMS"]):?>
<section id="section-main-action" class="news_in_glav">
    <template>
        <div class="w1200">
            <div class="subtitle_box"><?= $arParams['TITLE_BOX']; ?></div>

            <? foreach ($arResult["ITEMS"] as $arItem): ?>
                <?
                $this->AddEditAction(
                    $arItem['ID'],
                    $arItem['EDIT_LINK'],
                    CIBlock::GetArrayByID(
                        $arItem["IBLOCK_ID"],
                        "ELEMENT_EDIT"
                    )
                );
                $this->AddDeleteAction(
                    $arItem['ID'],
                    $arItem['DELETE_LINK'],
                    CIBlock::GetArrayByID(
                        $arItem["IBLOCK_ID"],
                        "ELEMENT_DELETE"),
                    array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM'))
                );
                ?>
                <div class="news-item position-relative row no-gutters align-items-center"
                     id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
                    <? if ($arParams["DISPLAY_PICTURE"] != "N" && is_array($arItem["PREVIEW_PICTURE"])) {
                        ?>
                        <div class="news-item-img col-7">
                            <div class="news-item-img_box embed-responsive">
                                <div class="preview_picture embed-responsive-item"
                                     style="background-image: url(<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>);"></div>
                            </div>
                        </div>
                        <?
                    }
                    ?>
                    <div class="news-item-text_box col-6">
                        <div class="news-item-content d-flex flex-column justify-content-between h-100">
                            <div class="news-item-top">
                                <div class="news-item-subtitle_box"><?= GetMessage('SUBTITLE'); ?></div>

                                <? if ($arParams["DISPLAY_NAME"] != "N" && $arItem["NAME"]): ?>
                                    <div class="news-item-title_box">
                                        <? if (!$arParams["HIDE_LINK_WHEN_NO_DETAIL"] || ($arItem["DETAIL_TEXT"] && $arResult["USER_HAVE_ACCESS"])): ?>
                                            <a href="<? echo $arItem["DETAIL_PAGE_URL"] ?>"><? echo $arItem["NAME"] ?></a>
                                        <? else: ?>
                                            <? echo $arItem["NAME"] ?>
                                        <? endif; ?>
                                    </div>
                                <? endif; ?>

                                <? if ($arParams["DISPLAY_PREVIEW_TEXT"] != "N" && $arItem["PREVIEW_TEXT"]): ?>
                                    <div class="news-item-text"><? echo $arItem["PREVIEW_TEXT"]; ?></div>
                                <? endif; ?>
                            </div>

                            <div class="news-item-bottom">
                                <div class="row justify-content-between align-items-center">
                                    <div class="col-auto">
                                        <div class="news-item-date"><?
                                            $date_from = $arItem["FIELDS"]["DATE_ACTIVE_FROM"];
                                            $date_to = $arItem["FIELDS"]["DATE_ACTIVE_TO"];
                                            echo date("d.m", strtotime($date_from)); ?>
                                            — <? echo date("d.m", strtotime($date_to)); ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>"
                                           class="news-item-more"><?= GetMessage('CT_BNL_GOTO_DETAIL'); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <? endforeach; ?>

            <div class="link-block-wrapper text-center">
                <a href="<?=$arResult["ITEMS"][0]['LIST_PAGE_URL']?>"
                   class="link-block">
                    <span><?= $arParams['TITLE_LINK']; ?></span> <span class="fa fa-angle-right"></span></a>
            </div>
        </div>
    </template>
</section>
<?endif;?>