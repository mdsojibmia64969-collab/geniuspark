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

                    <a id="left-menu--<?=$section['PARAMS']['ID']?>" class="osn_menu_li-link" href="<?= $section['LINK'] ?>">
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
                        <div class="submenu_box">
                            <div class="submenu_box-container">
                                <div class="sub_menu_catalog-box">
                                    <div class="sub_menu_catalog_title"><?= $section['TEXT'] ?></div>
                                    <ul class="sub_menu_catalog">
                                        <? foreach ($section['CHILD'] as $sectionChild): ?>
                                            <li class="<?=($sectionChild['SELECTED'])?'select':''?>">
                                                    <a class="sub_menu_catalog-link"
                                                       href="<?= $sectionChild['LINK']?>"><?= $sectionChild['TEXT'] ?></a>
                                                <? if (!empty($sectionChild['CHILD'])): ?>
                                                    <a class="open_top-menu"><i class="in-menu"></i></a>
                                                    <div class="sub_menu_catalog_in_box">
                                                        <div class="sub_menu_catalog_title"><?= $sectionChild['TEXT'] ?></div>
                                                        <ul class="sub_menu_catalog_in">
                                                            <? foreach ($sectionChild['CHILD'] as $sectionChild3): ?>
                                                                <li class="<?=($sectionChild3['SELECTED'])?'select':''?>">
                                                                    <a class="sub_menu_catalog_in_link" href="<?= $sectionChild3['LINK']?>"><?= $sectionChild3['TEXT'] ?></a>
                                                                    <? if (!empty($sectionChild3['CHILD'])): ?>
                                                                        <a class="open_top-menu"><i class="in-menu"></i></a>
                                                                        <div class="sub_menu_catalog_in_box">
                                                                            <div class="sub_menu_catalog_title"><?= $sectionChild3['TEXT'] ?></div>
                                                                            <ul class="sub_menu_catalog_in">
                                                                                <? foreach ($sectionChild3['CHILD'] as $sectionChild4): ?>
                                                                                    <li class="<?=($sectionChild4['SELECTED'])?'select':''?>">
                                                                                        <a class="sub_menu_catalog_in_link" href="<?= $sectionChild4['LINK']?>"><?= $sectionChild4['TEXT'] ?></a>
                                                                                        <? if (!empty($sectionChild4['CHILD'])): ?>
                                                                                            <a class="open_top-menu"><i class="in-menu"></i></a>
                                                                                            <div class="sub_menu_catalog_in_box">
                                                                                                <div class="sub_menu_catalog_title"><?= $sectionChild4['TEXT'] ?></div>
                                                                                                <ul class="sub_menu_catalog_in">
                                                                                                    <? foreach ($sectionChild4['CHILD'] as $sectionChild5): ?>
                                                                                                        <li class="<?=($sectionChild5['SELECTED'])?'select':''?>">
                                                                                                            <a class="sub_menu_catalog_in_link" href="<?= $sectionChild5['LINK']?>"><?= $sectionChild5['TEXT'] ?></a>
                                                                                                        </li>
                                                                                                    <? endforeach; ?>
                                                                                                </ul>
                                                                                            </div>
                                                                                        <? endif; ?>
                                                                                    </li>
                                                                                <? endforeach; ?>
                                                                            </ul>
                                                                        </div>
                                                                    <? endif; ?>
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
                    <? endif; ?>
                </li>
                <? $i++; ?>
            <? endforeach; ?>
        </ul>
    </div>
<? endif; ?>
