<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);
?>
<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateTEXT */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */

$this->setFrameMode(true);
?>
<?//echo '<pre>'; print_r($arResult); echo '</pre>';?>
<? if (!empty($arResult)): ?>
    <div class="humburger_btn_wrp">
        <button class="humburger_btn">
          <svg xmlns="http://www.w3.org/2000/svg" width="26" height="14" fill="none" viewBox="0 0 26 14">
            <path fill="#fff" d="M0 0h26v2H0zM0 6h26v2H0zM0 12h26v2H0z"/>
          </svg>
        </button>
    </div>
    <div class="top_menu_catalog" id="top_menu_catalog">
        <ul class="osn_box_menu">

            <? $i = 1; ?>
            <? foreach ($arResult as $section): ?>
			
                <li data-select="<?= $i; ?>"
                    class="osn_menu_li <?=($section['SELECTED'])?'select':''?>">

                    <a class="osn_menu_li-link" href="<?= $section['LINK'] ?>">
                        <?if ($section['PARAMS']['ICON_CODE']):?>
                            <span class="osn_menu_li-icon">
                                    <?=$section['PARAMS']['ICON_CODE'];?>
                                </span>
                        <?elseif($section['PARAMS']['ICON']):?>
                            <span class="osn_menu_li-icon">
                                    <img src="<?=$section['PARAMS']['ICON'];?>" alt="">
                                </span>
                        <?endif;?>
                        <span class="osn_menu_li-title"><?= $section['TEXT'] ?></span>
                    </a>
                    <? if (!empty($section['CHILD'])): ?>
                        <div class="submenu_box ">
                            <div class="submenu_box-container">
                                <div class="sub_menu_catalog-box">
                                    <div class="sub_menu_catalog_title"><?= $section['TEXT'] ?></div>
                                    <div class="sub_menu_catalog_podbors">
                                    <ul class="sub_menu_catalog_podbor">
                                        <? foreach ($section['CHILD'] as $sectionChild): ?>
                                            <li class="<?=($sectionChild['SELECTED'])?'select':''?>">
                                                <!-- <a class="sub_menu_catalog-link"
                                                   href="<?= $sectionChild['LINK']?>"><?= $sectionChild['TEXT'] ?></a> -->
                                                <? if (!empty($sectionChild['CHILD'])): ?>
                                                    <a class="open_top-menu"><i class="in-menu"></i></a>
                                                    <div class="sub_menu_catalog_in_box_podbor">
                                                        <div class="sub_menu_catalog_title_subtitle"><?= $sectionChild['TEXT'] ?></div>
                                                        <?$with_img = false;?>
                                                        <? foreach ($sectionChild['CHILD'] as $sectionChild3){
                                                            if ($sectionChild3['PARAMS']['IMAGE'])
                                                                $with_img = true;
                                                        }?>

                                                        <ul class="sub_menu_catalog_in<?=($with_img)?' with-img':''?>">
                                                            <? foreach ($sectionChild['CHILD'] as $sectionChild3): ?>
                                                                <li class="<?=($sectionChild3['SELECTED'])?'select':''?><?=($sectionChild3['PARAMS']['IMAGE'])?' with-img':''?>">
                                                                    <a class="sub_menu_catalog_in_link" href="<?= $sectionChild3['LINK']?>">
                                                                        <?if ($sectionChild3['PARAMS']['IMAGE']):?>
                                                                            <img src="<?= $sectionChild3['PARAMS']['IMAGE']?>">
                                                                        <?else:?>
                                                                            <?= $sectionChild3['TEXT'] ?>
                                                                        <?endif;?>
                                                                    </a>
                                                                </li>
                                                            <? endforeach; ?>
                                                        </ul>
                                                    </div>
                                                <? endif; ?>
                                            </li>
                                        <? endforeach; ?>
                                    </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <? endif; ?>
                </li>
                <? $i++; ?>
            <? endforeach; ?>
        </ul>
    </div>
<? endif; ?>



<?/*
<? if (!empty($arResult)): ?>

    <div class="catalog_menu-wrp flex_box">
        <div class="top_catalog_wrapper">
            <ul id="vertical-multilevel-menu">
                <li class="open_cat desktop_hide" data-id="mainCatalog">
                    <span class="fa fa-angle-left"></span>
                    <span><?= \Bitrix\Main\Localization\Loc::getMessage('K_TITLE_BACK') ?></span>
                </li>
                <?
                $i = 1;
                $previousLevel = 0;
                foreach ($arResult as $arItem):
                ?>
                <? if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel): ?>
                    <?= str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"])); ?>
                <? endif ?>

                <? if ($arItem["IS_PARENT"]): ?>

                <? if ($arItem["DEPTH_LEVEL"] == 1):
                $menuMobId_1 = "cat_mobile_" . randString(3); ?>
                <li
                        class="root-item parent-item<? if ($arItem["SELECTED"]): ?> root-item-selected<? endif ?><?= ($i == 1 ? ' jsvhover' : ''); ?>"
                        data-num="<?= $i; ?>">
                    <a href="<?= $arItem["LINK"] ?>" class="root-item-link mobile_hide">
                        <?if ($arItem['PARAMS']['ICON']):?>
                            <span class="parent-item_img">
							    <img src="<?=$arItem['PARAMS']['ICON']?>" alt="<?= $arItem["TEXT"] ?>">
						    </span>
                        <?endif;?>

                        <?= $arItem["TEXT"] ?>
                    </a>
                    <?if($arItem['PARAMS']['BANNER']):?>
                        <div class="wrapper_menu_banner_hide" style="display: none">
                            <a href="<?=$arItem['PARAMS']['BANNER']['LINK']?>" class="link_wrapper_banner">
                                <img data-src="<?=$arItem['PARAMS']['BANNER']['PREVIEW_PICTURE_SRC']?>" alt="">
                            </a>
                        </div>
                    <?endif;?>
                    <div class="open_cat_wrp desktop_hide">
                        <a href="<?= $arItem["LINK"] ?>" class="root-item-link">
                            <?if ($arItem['PARAMS']['ICON']):?>
                                <span class="parent-item_img">
							    <img src="<?=$arItem['PARAMS']['ICON']?>" alt="<?= $arItem["TEXT"] ?>">
						    </span>
                            <?endif;?>
                            <?= $arItem["TEXT"] ?>
                        </a>
                        <span class="fa fa-angle-right open_cat" data-id="<?= $menuMobId_1 ?>"></span>
                    </div>
                    <ul class="root-item-menu" id="<?= $menuMobId_1 ?>">
                        <li class="open_cat desktop_hide" data-id="<?= $menuMobId_1 ?>">
                            <span class="fa fa-angle-left"></span>
                            <span><?= \Bitrix\Main\Localization\Loc::getMessage('K_TITLE_BACK') ?></span>
                        </li>
                        <? else: ?>
                        <li class="mb-4 parent<? if ($arItem["SELECTED"]): ?> item-selected<? endif ?>">
                            <div class="parent-link">
                                <? if ($arItem['PARAMS']['IS_GROUP']): ?>
                                    <?if($arItem["LINK"]):?>
                                        <a class="<? if ($arItem["SELECTED"]): ?>root-item-selected<? endif ?>"
                                           href="<?= $arItem["LINK"] ?>" href="">
                                            <?= $arItem["TEXT"] ?>
                                        </a>
                                    <?else:?>
                                        <?= $arItem["TEXT"] ?>
                                    <?endif;?>

                                <? else: ?>
                                    <a class="root-item-link <? if ($arItem["SELECTED"]): ?>root-item-selected<? endif ?>"
                                       href="<?= $arItem["LINK"] ?>" href="">
                                        <?= $arItem["TEXT"] ?>
                                    </a>
                                <? endif; ?>
                            </div>
                            <ul>

                                <? endif ?>

                                <? else: ?>

                                    <? if ($arItem["PERMISSION"] > "D"): ?>

                                        <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                                            <li class="root-item<? if ($arItem["SELECTED"]): ?> root-item-selected<? endif ?>">
                                                <a href="<?= $arItem["LINK"] ?>" class="root-item-link">
                                                    <?if ($arItem['PARAMS']['ICON']):?>
                                                        <span class="parent-item_img">
							                                <img src="<?=$arItem['PARAMS']['ICON']?>" alt="<?= $arItem["TEXT"] ?>">
						                                </span>
                                                    <?endif;?>
                                                    <?= $arItem["TEXT"] ?>
                                                </a>
                                            </li>
                                        <? else: ?>
                                            <li class="<? if ($arItem['PARAMS']['LAST']): ?> last<? endif ?> <? if ($arItem["SELECTED"]): ?> item-selected<? endif ?>">
                                                <a href="<?= $arItem["LINK"] ?>"><?= $arItem["TEXT"] ?></a>
                                            </li>
                                        <? endif ?>

                                    <? else: ?>

                                        <? if ($arItem["DEPTH_LEVEL"] == 1): ?>
                                            <li class="root-item <? if ($arItem["SELECTED"]): ?> root-item-selected<? endif ?>"><a href=""
                                                                                                                                   class=""
                                                                                                                                   title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>">
                                                    <?= $arItem["TEXT"] ?>
                                                </a>
                                            </li>
                                        <? else: ?>
                                            <li><a href="" class="denied"
                                                   title="<?= GetMessage("MENU_ITEM_ACCESS_DENIED") ?>"><?= $arItem["TEXT"] ?></a></li>
                                        <? endif ?>

                                    <? endif ?>

                                <?
                                endif ?>

                                <? $previousLevel = $arItem["DEPTH_LEVEL"]; ?>

                                <?
                                $i++;
                                endforeach ?>

                                <? if ($previousLevel > 1)://close last item tags?>
                                    <?= str_repeat("</ul></li>", ($previousLevel - 1)); ?>
                                <? endif ?>

                            </ul>


        </div>

    </div>

<? endif ?>
*/?>
