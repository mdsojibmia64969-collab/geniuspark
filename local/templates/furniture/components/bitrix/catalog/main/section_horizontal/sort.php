<?php
/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $arResult
 * @var CatalogProductsViewedComponent $component
 * @var CBitrixComponentTemplate $this
 * @var string $templateName
 * @var string $componentPath
 * @var string $templateFolder
 * @var string $statusFilter
 * @var bool $isFilter
 */

global $APPLICATION;
?>

<div class="catalog_section_option_block">
    <div class="row align-items-center align-items-center justify-content-between no-gutters">

        <div class="col-auto">
            <? if ($isFilter && $arParams['USE_FILTER'] == 'Y') {
                ?>
                <div class="row no-gutters">
                    <div class="col-auto filter-title "><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.2473 1.05414e-06H0.765893C0.545616 -0.00041535 0.343799 0.122562 0.243169 0.31841C0.14115 0.516895 0.159056 0.75591 0.289389 0.937184L4.86204 7.37879C4.86357 7.38101 4.86523 7.38309 4.86676 7.38531C5.03291 7.60961 5.12285 7.88139 5.12327 8.16051V13.4123C5.12229 13.5678 5.18337 13.7173 5.29288 13.8276C5.40253 13.9378 5.5516 14 5.70706 14C5.78604 13.9999 5.86432 13.9842 5.93733 13.9538L8.50681 12.9741C8.73694 12.9038 8.88976 12.6865 8.88976 12.425V8.16051C8.89018 7.88139 8.98012 7.60961 9.14613 7.38531C9.14765 7.38309 9.14932 7.38101 9.15085 7.37879L13.7236 0.937045C13.854 0.75591 13.8719 0.517034 13.7699 0.318549C13.6694 0.122562 13.4674 -0.00041535 13.2473 1.05414e-06Z" fill="#3D4158"/>
                        </svg>
                        <?=GetMessage('K_FILTER_TITLE');?>
                        <div class="filter-close-btn <?=$statusFilter?>">
                            <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.2984 8.719L6.41114 4.81351L10.2984 0.908007L9.48004 0.085797L5.59277 3.9913L1.70551 0.085797L0.887139 0.908007L4.7744 4.81351L0.88714 8.719L1.70551 9.54122L5.59277 5.63572L9.48004 9.54122L10.2984 8.719Z" fill="#3D4158"/>
                            </svg>
                        </div>

                    </div>
                </div>
                <?
            } ?>
        </div>

        <div class="col-auto">
            <div class="catalog_section_sorting_wrp d-flex align-items-center">
                <?
                $arSortData = $APPLICATION->IncludeComponent(
                    "krayt:sort_line",
                    "furniture",
                    array(
                        "SORT_FIELD" => isset($_REQUEST["SORT_FIELD"])?$_REQUEST["SORT_FIELD"]:$arParams["ELEMENT_SORT_FIELD"],
                        "SORT_ORDER" => isset($_REQUEST["SORT_ORDER"])?$_REQUEST["SORT_ORDER"]:$arParams["ELEMENT_SORT_ORDER"],
                        "PAGE_ELEMENT_COUNT" => isset($_REQUEST["CNT_PRODUCT"])?$_REQUEST["CNT_PRODUCT"]:$arParams["PAGE_ELEMENT_COUNT"],
                        "SHOW_PHOTO_INTERER" => $arParams['SHOW_PHOTO_INTERER'],
                        "VIEW_MODE" => isset($_REQUEST["VIEW"])?$_REQUEST["VIEW"]:'card',
                        "FIELDS" => array(
                            array(
                                "NAME" => "shows",
                                "DESCRIPTION" => getMessage('K_TITLE_SORT_POPULAR'),
                                "DEFAULT" => "asc"
                            ),
                            array(
                                "NAME" => "PROPERTY_PRICE_FROM",
                                "DESCRIPTION" => getMessage('K_SORT_PRICE_UP'),
                                "DEFAULT" => "asc",
                                "SHOW_ARROW" => "Y"
                            ),
                            array(
                                "NAME" => "PROPERTY_PRICE_FROM",
                                "DESCRIPTION" => getMessage('K_SORT_PRICE_DOWN'),
                                "DEFAULT" => "desc",
                                "SHOW_ARROW" => "Y"
                            )
                        ),
                        "SHOW_CNT_ITEMS" => "N",
                        "USE_VIEW_MODE" => "N",
                        "COUNT_VARIANTS" => array(
                            $arParams["PAGE_ELEMENT_COUNT"],
                            '40',
                            '80'
                        ),
                        "COMPONENT_TEMPLATE" => "furniture",
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "SECTION_ID" => "",
                        "FILTER_NAME" => "",
                        "USE_FILTER" => $arParams['USE_FILTER'],
                    ),
                    false,
                    array('HIDE_ICONS' => 'Y')
                );
                ?>

            </div>
        </div>
    </div>
</div>
