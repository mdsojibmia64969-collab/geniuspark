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
if (strlen($arResult["ERROR_MESSAGE"]) > 0)
	ShowError($arResult["ERROR_MESSAGE"]);
$gpsN = '';
$gpsS = '';
?>
<? if (is_array($arResult["STORES"]) && !empty($arResult["STORES"])):?>

    <div class="row accordion">
        <div class="col-lg-12 d-lg-block">
            <div id="storesTabList">
                <div class="nav-tabs_accord accordion_tabs" id="storesTab" role="tablist">
                    <?
                    $i = 1;
                    foreach ($arResult["STORES"] as $pid => $arProperty):
                        ?>
                        <div class="nav-item_accord box_shadow">
                            <button class="nav-link_accord nav_accordion"
                                    id="store_<?= $arProperty["ID"] ?>-tab"
                                    data-target="#store_<?= $arProperty["ID"] ?>"
                                    aria-controls="store_<?= $arProperty["ID"] ?>"
                                    aria-selected="<?= ($i == 1 ? 'true' : 'false') ?>">
                                <div class="store-item">
                                    <div class="catalog-stores-item-title mb-2">
                                        <? if ($arProperty["ADDRESS"] != ''): ?>
                                            <div class="catalog-stores-address"><?= $arProperty["ADDRESS"] ?></div>
                                        <? elseif ($arProperty["TITLE"] != ''): ?>
                                            <div class="catalog-stores-address"><?= $arProperty["TITLE"] ?></div>
                                        <? else: ?>
                                            <div class="catalog-stores-item-address"><?= $arProperty["DESCRIPTION"] ?></div>
                                        <? endif; ?>
                                        <?if(isset($arProperty["METROES"]) && !empty($arProperty['METROES'])):?>
                                            <? foreach ($arProperty['METROES'] as $metro):?>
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

                                        <?if (isset($arProperty["CATS"]) && !empty($arProperty["CATS"])):?>
                                            <div class="catalog-stores-item-description">
                                                <? foreach ($arProperty["CATS"] as $CAT):?>
                                                    <span><?=$CAT?></span>
                                                <?endforeach;?>
                                            </div>
                                        <?endif;?>
                                    </div>

                                    <? if (isset($arProperty["PHONE"]) || isset($arProperty["SCHEDULE"]) || $arProperty["EMAIL"]) { ?>
                                        <div class="catalog-stores-item-info">
                                            <? if (isset($arProperty["SCHEDULE"]) && $arProperty["PHONE"] != ''): ?>
                                                <div class="catalog-stores-item-schhedule">
                                                    <div
                                                            class="subtitle text-muted"><?= \Bitrix\Main\Localization\Loc::getMessage('S_SCHEDULE') ?></div>
                                                    <div style="font-size: 12px;"><?= $arProperty["SCHEDULE"] ?></div>
                                                </div>
                                            <? endif; ?>
                                            <? if (isset($arProperty["PHONE"]) && $arProperty["PHONE"] != ''): ?>
                                                <div class="catalog-stores-item-phone" itemprop="telephone">
                                                    <div
                                                            class="subtitle text-muted"><?= \Bitrix\Main\Localization\Loc::getMessage('S_PHONE') ?></div>
                                                    <a href="tel:<?= $arProperty['PHONE_URL']; ?>"
                                                       style="font-size: 12px;"><?= $arProperty["PHONE"] ?></a>
                                                </div>
                                            <? endif; ?>
                                            <?if($arProperty["EMAIL"]):?>
                                                <div class="catalog-stores-item-email" itemprop="email">
                                                    <div
                                                            class="subtitle text-muted"><?= \Bitrix\Main\Localization\Loc::getMessage('S_EMAIL') ?></div>
                                                    <a href="mailto:<?= $arProperty["EMAIL"]; ?>"
                                                       style="font-size: 12px;"><?= $arProperty["EMAIL"] ?></a>
                                                </div>
                                            <?endif;?>
                                        </div>
                                    <? } ?>

                                    <?if (isset($arProperty["CATS"])):?>
                                        <div class="catalog-stores-item-payment">
                                            <div class="accept_payment text-muted">
                                                <?=GetMessage('STORES_PAYMENT_TITLE');?>
                                            </div>
                                            <div class="payments_description">
                                                <?if($arProperty["PAYMENTS"]):?>
                                                    <?=implode(', ',$arProperty["PAYMENTS"])?>
                                                <?endif;?>
                                            </div>
                                        </div>
                                    <?endif;?>

                                </div>
                                <?if(isset($arProperty["MAP_STRING"]) || (isset($arProperty["GPS_S"]) && isset($arProperty["GPS_N"])) ):?>
                                    <div class="open_map">
																			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 16 16">
																			  <path fill="#5262A6" d="M13.8 4.159A5.938 5.938 0 009.933.292c-1.928-.598-3.98-.266-5.545.888a6.123 6.123 0 00-2.482 4.91c0 1.33.421 2.593 1.217 3.654L8.002 16l4.879-6.257c1.19-1.588 1.526-3.623.919-5.584zM8.002 9.371A3.286 3.286 0 014.72 6.09a3.286 3.286 0 013.282-3.282 3.286 3.286 0 013.282 3.282 3.286 3.286 0 01-3.282 3.282z"/>
																			  <path fill="#5262A6" d="M8.003 3.75A2.342 2.342 0 005.658 6.09a2.347 2.347 0 002.345 2.344 2.347 2.347 0 002.344-2.344 2.342 2.342 0 00-2.344-2.338z"/>
																			</svg>
                                        <span><?=GetMessage('TITLE_WATCH_ON_MAP')?></span>
                                    </div>
                                <?endif;?>
                            </button>

                            <div class="tab-pane accordion_content">
                                <div class="tab-content box_shadow" >

                                    <?if(isset($arProperty["MAP_STRING"])):?>
                                        <?=$arProperty["MAP_STRING"]?>
                                    <?else:?>
                                        <? if ($arProperty["GPS_S"] != 0 && $arProperty["GPS_N"] != 0) {
                                            $gpsN = substr(doubleval($arProperty["GPS_N"]), 0, 15);
                                            $gpsS = substr(doubleval($arProperty["GPS_S"]), 0, 15);
                                        }
                                        ?>
                                        <?
                                        if ($arResult['VIEW_MAP']) {
                                            if ($arResult["MAP"] == 0) {
                                                $APPLICATION->IncludeComponent("bitrix:map.yandex.view", "map", array(
                                                    "INIT_MAP_TYPE" => "MAP",
                                                    "MAP_DATA" => serialize(array(
                                                        "yandex_lat" => $gpsN,
                                                        "yandex_lon" => $gpsS,
                                                        "yandex_scale" => 12,
                                                        "PLACEMARKS" => array(0 => array("LON" => $gpsS, "LAT" => $gpsN, "TEXT" => $arResult["ADDRESS"]))
                                                    )),
                                                    "MAP_WIDTH" => "100%",
                                                    "MAP_HEIGHT" => "558",
                                                    "CONTROLS" => array(
                                                        0 => "ZOOM",
                                                    ),
                                                    "OPTIONS" => array(
                                                        0 => "ENABLE_SCROLL_ZOOM",
                                                        1 => "ENABLE_DBLCLICK_ZOOM",
                                                        2 => "ENABLE_DRAGGING",
                                                    ),
                                                    "MAP_ID" => "ymap_" . $arProperty["ID"]
                                                ),
                                                    $component,
                                                    array("HIDE_ICONS" => "Y")
                                                );
                                            } else {
                                                $APPLICATION->IncludeComponent("bitrix:map.google.view", ".default", array(
                                                    "INIT_MAP_TYPE" => "MAP",
                                                    "MAP_DATA" => serialize(array("google_lat" => $gpsN, "google_lon" => $gpsS, "google_scale" => 10, "PLACEMARKS" => array(0 => array("LON" => $gpsS, "LAT" => $gpsN, "TEXT" => $arResult["ADDRESS"])))),
                                                    "MAP_WIDTH" => "100%",
                                                    "MAP_HEIGHT" => "558",
                                                    "CONTROLS" => array(
                                                        0 => "ZOOM",
                                                    ),
                                                    "OPTIONS" => array(
                                                        0 => "ENABLE_SCROLL_ZOOM",
                                                        1 => "ENABLE_DBLCLICK_ZOOM",
                                                        2 => "ENABLE_DRAGGING",
                                                    ),
                                                    "MAP_ID" => ""
                                                ),
                                                    $component,
                                                    array("HIDE_ICONS" => "Y")
                                                );
                                            }
                                        }
                                        ?>
                                    <?endif;?>

                                </div>
                            </div>
                        </div>
                        <? $i++;
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div>
<?endif;?>
