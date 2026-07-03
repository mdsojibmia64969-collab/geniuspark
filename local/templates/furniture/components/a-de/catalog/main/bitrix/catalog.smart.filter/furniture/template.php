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

?>
<div id="wrp_filter" class="smart-filter mb-4 <?if ($arParams["FILTER_VIEW_MODE"] == "HORIZONTAL") echo "smart-filter-horizontal"?>">
    <div class="shine-wrp"><div class="shine-filter"></div></div>
    <div class="smart-filter-section">

        <div class="smart-filter-title d-none"><?echo GetMessage("CT_BCSF_FILTER_TITLE")?></div>

        <form name="<?echo $arResult["FILTER_NAME"]."_form"?>" action="<?echo $arResult["FORM_ACTION"]?>" method="get" class="smart-filter-form">

            <?foreach($arResult["HIDDEN"] as $arItem):?>
                <input type="hidden" name="<?echo $arItem["CONTROL_NAME"]?>" id="<?echo $arItem["CONTROL_ID"]?>" value="<?echo $arItem["HTML_VALUE"]?>" />
            <?endforeach;?>

            <div class="w1200">
                <div class="tab-content">

                    <div class="param_item_list row"><?
                        foreach($arResult["ITEMS"] as $key=>$arItem){
                            foreach ($arItem["VALUES"] as $val => $ar){
                                if($ar['CHECKED']) {?>

                                        <div id="row_<?=$ar["CONTROL_ID"];?>" class="param_item d-flex align-items-center">
                                            <span><?=$arItem['NAME']?>: <?=$ar['VALUE']?></span>
                                            <span dait-inputid="<?=$ar["CONTROL_ID"];?>" class="del_param">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                                        <path d="M10.1178 10.033L7.16025 7.07544L10.1178 4.11784L9.49519 3.49519L6.5376 6.45279L3.58 3.49519L2.95735 4.11784L5.91495 7.07544L2.95735 10.033L3.58 10.6557L6.5376 7.69809L9.49519 10.6557L10.1178 10.033Z" fill="#3D4158"/>
                                                    </svg>
                                                </span>
                                        </div>
                                    <?
                                }
                            }
                        }
                        ?>
                    </div>
                            <div class="tab-pane <?if($arParams['CURRENT_TAB'] == '#characteristics'):?> active <?endif;?> bx-filter-tab" id="characteristics" role="tabpanel"
                         aria-labelledby="characteristics-tab">
                        <div class="row smart-filter-parameters-row">
                            <div class="prop_block_4 <?if ($arParams["FILTER_VIEW_MODE"] == "HORIZONTAL"):?>col-6 col-sm-6 col-md-6 col-lg-3<?else:?>col-lg-12<?endif?>">
                                <?foreach($arResult["ITEMS"] as $key=>$arItem)//prices
                                {
                                    $key = $arItem["ENCODED_ID"];
                                    if(isset($arItem["PRICE"])):
                                        if ($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0)
                                            continue;

                                        $step_num = 4;
                                        $step = ($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"]) / $step_num;
                                        $prices = array();
                                        if (Bitrix\Main\Loader::includeModule("currency"))
                                        {
                                            for ($i = 0; $i < $step_num; $i++)
                                            {
                                                $prices[$i] = CCurrencyLang::CurrencyFormat($arItem["VALUES"]["MIN"]["VALUE"] + $step*$i, $arItem["VALUES"]["MIN"]["CURRENCY"], false);
                                            }
                                            $prices[$step_num] = CCurrencyLang::CurrencyFormat($arItem["VALUES"]["MAX"]["VALUE"], $arItem["VALUES"]["MAX"]["CURRENCY"], false);
                                        }
                                        else
                                        {
                                            $precision = $arItem["DECIMALS"]? $arItem["DECIMALS"]: 0;
                                            for ($i = 0; $i < $step_num; $i++)
                                            {
                                                $prices[$i] = number_format($arItem["VALUES"]["MIN"]["VALUE"] + $step*$i, $precision, ".", "");
                                            }
                                            $prices[$step_num] = number_format($arItem["VALUES"]["MAX"]["VALUE"], $precision, ".", "");
                                        }
                                        ?>

                                        <div class=" mb-2 smart-filter-parameters-box bx-active">
                                            <span class="smart-filter-container-modef"></span>

                                            <div class="smart-filter-parameters-box-title" onclick="smartFilter.hideFilterProps(this)">
                                                <span class="smart-filter-parameters-box-title-text"><?=$arItem["NAME"]?></span>
                                                <span data-role="prop_angle" class="smart-filter-angle smart-filter-angle-up">
                              									<span  class="smart-filter-angles"></span>
                              								</span>
                                            </div>

                                            <div class="smart-filter-block" data-role="bx_filter_block">
                                                <div class="smart-filter-parameters-box-container">
                                                    <div class="smart-filter-input-group-number">
                                                        <div class="d-flex justify-content-between">
                                                            <div class="smart-filter-form-group">
                                                                <div class="smart-filter-input-container">
                                                                    <input
                                                                            class="min-price smart-filter-form-control"
                                                                            type="number"
                                                                            name="<?echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"]?>"
                                                                            id="<?echo $arItem["VALUES"]["MIN"]["CONTROL_ID"]?>"
                                                                            value="<?echo $arItem["VALUES"]["MIN"]["HTML_VALUE"]?>"
                                                                            size="5"
                                                                            placeholder="<?=$arItem["VALUES"]["MIN"]["VALUE"]?>"
                                                                            onkeyup="smartFilter.keyup(this)"
                                                                    />
                                                                </div>
                                                            </div>

                                                            <div class="smart-filter-form-group">
                                                                <div class="smart-filter-input-container">
                                                                    <input
                                                                            class="max-price smart-filter-form-control"
                                                                            type="number"
                                                                            name="<?echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"]?>"
                                                                            id="<?echo $arItem["VALUES"]["MAX"]["CONTROL_ID"]?>"
                                                                            value="<?echo $arItem["VALUES"]["MAX"]["HTML_VALUE"]?>"
                                                                            size="5"
                                                                            placeholder="<?=$arItem["VALUES"]["MAX"]["VALUE"]?>"
                                                                            onkeyup="smartFilter.keyup(this)"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="smart-filter-slider-track-container">
                                                            <div class="smart-filter-slider-track" id="drag_track_<?=$key?>">
                                                                <div class="smart-filter-slider-price-bar-vd" style="left: 0;right: 0;" id="colorUnavailableActive_<?=$key?>"></div>
                                                                <div class="smart-filter-slider-price-bar-vn" style="left: 0;right: 0;" id="colorAvailableInactive_<?=$key?>"></div>
                                                                <div class="smart-filter-slider-price-bar-v"  style="left: 0;right: 0;" id="colorAvailableActive_<?=$key?>"></div>
                                                                <div class="smart-filter-slider-range" id="drag_tracker_<?=$key?>"  style="left: 0; right: 0;">
                                                                    <a class="smart-filter-slider-handle left"  style="left:0;" href="javascript:void(0)" id="left_slider_<?=$key?>"></a>
                                                                    <a class="smart-filter-slider-handle right" style="right:0;" href="javascript:void(0)" id="right_slider_<?=$key?>"></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?

                                    $arJsParams = array(
                                        "leftSlider" => 'left_slider_'.$key,
                                        "rightSlider" => 'right_slider_'.$key,
                                        "tracker" => "drag_tracker_".$key,
                                        "trackerWrap" => "drag_track_".$key,
                                        "minInputId" => $arItem["VALUES"]["MIN"]["CONTROL_ID"],
                                        "maxInputId" => $arItem["VALUES"]["MAX"]["CONTROL_ID"],
                                        "minPrice" => $arItem["VALUES"]["MIN"]["VALUE"],
                                        "maxPrice" => $arItem["VALUES"]["MAX"]["VALUE"],
                                        "curMinPrice" => $arItem["VALUES"]["MIN"]["HTML_VALUE"],
                                        "curMaxPrice" => $arItem["VALUES"]["MAX"]["HTML_VALUE"],
                                        "fltMinPrice" => intval($arItem["VALUES"]["MIN"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MIN"]["FILTERED_VALUE"] : $arItem["VALUES"]["MIN"]["VALUE"] ,
                                        "fltMaxPrice" => intval($arItem["VALUES"]["MAX"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MAX"]["FILTERED_VALUE"] : $arItem["VALUES"]["MAX"]["VALUE"],
                                        "precision" => $precision,
                                        "colorUnavailableActive" => 'colorUnavailableActive_'.$key,
                                        "colorAvailableActive" => 'colorAvailableActive_'.$key,
                                        "colorAvailableInactive" => 'colorAvailableInactive_'.$key,
                                    );
                                    ?>
                                        <script type="text/javascript">
                                            BX.ready(function(){
                                                window['trackBar<?=$key?>'] = new BX.Iblock.SmartFilter(<?=CUtil::PhpToJSObject($arJsParams)?>);
                                            });
                                        </script>
                                    <?endif;
                                }

                                //not prices
                                $count = 1;
                                foreach($arResult["ITEMS"] as $key=>$arItem)
                                {
                                if (empty($arItem["VALUES"]) || isset($arItem["PRICE"]))
                                    continue;
                                if ($arItem["DISPLAY_TYPE"] == "A" && ( $arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0))
                                    continue;
                                if ( (isset($arParams['BRAND_PROPERTY']) && $arItem['CODE'] == $arParams['BRAND_PROPERTY']) || (isset($arParams['COLLECTION_PROPERTY']) && $arItem['CODE'] == $arParams['COLLECTION_PROPERTY']) )
                                    continue;


                                //echo 'count=', $count, '; props_cnt=', $arResult['PROPS_COUNT'], '; props_ost= ', $arResult['PROPS_COUNT_OST'], '<br>';
                                if (($count == $arResult['PROPS_COUNT'] && $arResult['PROPS_COUNT_OST'] <= 0) || ($count == $arResult['PROPS_COUNT'] + 1))
                                {
                                ?>
                            </div>
                            <div class="prop_block_4 <?if ($arParams["FILTER_VIEW_MODE"] == "HORIZONTAL"):?>col-6 col-sm-6 col-md-6 col-lg-3<?else:?>col-lg-12<?endif?>">
                                <?
                                $count = 1;
                                $arResult['PROPS_COUNT_OST']--;
                                }
                                else
                                {
                                    $count++;
                                }
                                ?>
                                <? $show = true;
                                if($arItem["DISPLAY_TYPE"] == 'H'){
                                    foreach ($arItem['VALUES'] as $VALUE) {
                                        if (isset($VALUE['CHECKED']) && $VALUE['CHECKED'] == 1)
                                            $show = false;
                                    }
                                }?>
                                <div class=" mb-2 smart-filter-parameters-box <?if ($arItem["DISPLAY_EXPANDED"]== "Y" && $show):?>bx-active<?endif?>">
                                    <span class="smart-filter-container-modef"></span>

                                    <div class="smart-filter-parameters-box-title" onclick="smartFilter.hideFilterProps(this)">

                                        <span class="smart-filter-parameters-box-title-text"><?=$arItem["NAME"]?></span>

                                        <span data-role="prop_angle" class="smart-filter-angle smart-filter-angle-<?if ($arItem["DISPLAY_EXPANDED"]== "Y"):?>up<?else:?>down<?endif?>">
								<span  class="smart-filter-angles"></span>
							</span>

                                        <?if ($arItem["FILTER_HINT"] <> ""):?>
                                            <span class="smart-filter-hint">
									<span class="smart-filter-hint-icon">?</span>
									<span class="smart-filter-hint-popup">
										<span class="smart-filter-hint-popup-angle"></span>
										<span class="smart-filter-hint-popup-content">

										</span>	<?=$arItem["FILTER_HINT"]?></span>
								</span>
                                        <?endif?>
                                    </div>

                                    <div class="smart-filter-block" data-role="bx_filter_block">
                                        <div class="smart-filter-parameters-box-container">
                                            <?
                                            $arCur = current($arItem["VALUES"]);
                                            switch ($arItem["DISPLAY_TYPE"])
                                            {
                                            //region NUMBERS_WITH_SLIDER +
                                            case "A":
                                                ?>
                                                <div class="smart-filter-input-group-number">
                                                    <div class="d-flex justify-content-between">

                                                        <div class="smart-filter-form-group">
                                                            <div class="smart-filter-input-container">
                                                                <input class="min-price smart-filter-form-control"
                                                                       type="number"
                                                                       name="<?echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"]?>"
                                                                       id="<?echo $arItem["VALUES"]["MIN"]["CONTROL_ID"]?>"
                                                                       value="<?=$arItem["VALUES"]["MIN"]["HTML_VALUE"]?>"
                                                                       size="5"
                                                                       placeholder="<?=$arItem["VALUES"]["MIN"]["VALUE"]?>"
                                                                       onkeyup="smartFilter.keyup(this)"
                                                                />
                                                            </div>
                                                        </div>

                                                        <div class="smart-filter-form-group">
                                                            <div class="smart-filter-input-container">
                                                                <input
                                                                        class="max-price smart-filter-form-control"
                                                                        type="number"
                                                                        name="<?echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"]?>"
                                                                        id="<?echo $arItem["VALUES"]["MAX"]["CONTROL_ID"]?>"
                                                                        value="<?=$arItem["VALUES"]["MAX"]["HTML_VALUE"]?>"
                                                                        size="5"
                                                                        placeholder="<?=$arItem["VALUES"]["MAX"]["VALUE"]?>"
                                                                        onkeyup="smartFilter.keyup(this)"
                                                                />
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="smart-filter-slider-track-container">
                                                        <div class="smart-filter-slider-track" id="drag_track_<?=$key?>">
                                                            <div class="smart-filter-slider-price-bar-vd" style="left: 0;right: 0;" id="colorUnavailableActive_<?=$key?>"></div>
                                                            <div class="smart-filter-slider-price-bar-vn" style="left: 0;right: 0;" id="colorAvailableInactive_<?=$key?>"></div>
                                                            <div class="smart-filter-slider-price-bar-v"  style="left: 0;right: 0;" id="colorAvailableActive_<?=$key?>"></div>
                                                            <div class="smart-filter-slider-range" 	id="drag_tracker_<?=$key?>"  style="left: 0;right: 0;">
                                                                <a class="smart-filter-slider-handle left"  style="left:0;" href="javascript:void(0)" id="left_slider_<?=$key?>"></a>
                                                                <a class="smart-filter-slider-handle right" style="right:0;" href="javascript:void(0)" id="right_slider_<?=$key?>"></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?
                                            $arJsParams = array(
                                                "leftSlider" => 'left_slider_'.$key,
                                                "rightSlider" => 'right_slider_'.$key,
                                                "tracker" => "drag_tracker_".$key,
                                                "trackerWrap" => "drag_track_".$key,
                                                "minInputId" => $arItem["VALUES"]["MIN"]["CONTROL_ID"],
                                                "maxInputId" => $arItem["VALUES"]["MAX"]["CONTROL_ID"],
                                                "minPrice" => $arItem["VALUES"]["MIN"]["VALUE"],
                                                "maxPrice" => $arItem["VALUES"]["MAX"]["VALUE"],
                                                "curMinPrice" => $arItem["VALUES"]["MIN"]["HTML_VALUE"],
                                                "curMaxPrice" => $arItem["VALUES"]["MAX"]["HTML_VALUE"],
                                                "fltMinPrice" => intval($arItem["VALUES"]["MIN"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MIN"]["FILTERED_VALUE"] : $arItem["VALUES"]["MIN"]["VALUE"] ,
                                                "fltMaxPrice" => intval($arItem["VALUES"]["MAX"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MAX"]["FILTERED_VALUE"] : $arItem["VALUES"]["MAX"]["VALUE"],
                                                "precision" => $arItem["DECIMALS"]? $arItem["DECIMALS"]: 0,
                                                "colorUnavailableActive" => 'colorUnavailableActive_'.$key,
                                                "colorAvailableActive" => 'colorAvailableActive_'.$key,
                                                "colorAvailableInactive" => 'colorAvailableInactive_'.$key,
                                            );
                                            ?>
                                                <script type="text/javascript">
                                                    BX.ready(function(){
                                                        window['trackBar<?=$key?>'] = new BX.Iblock.SmartFilter(<?=CUtil::PhpToJSObject($arJsParams)?>);
                                                    });
                                                </script>
                                                <?

                                                break;

                                            //endregion

                                            //region NUMBERS +
                                            case "B":
                                                ?>
                                                <div class="smart-filter-input-group-number">
                                                    <div class="d-flex justify-content-between">
                                                        <div class="smart-filter-form-group">
                                                            <div class="smart-filter-input-container">
                                                                <input
                                                                        class="min-price smart-filter-form-control"
                                                                        type="number"
                                                                        name="<?echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"]?>"
                                                                        id="<?echo $arItem["VALUES"]["MIN"]["CONTROL_ID"]?>"
                                                                        value="<?echo $arItem["VALUES"]["MIN"]["HTML_VALUE"]?>"
                                                                        size="5"
                                                                        placeholder="<?=$arItem["VALUES"]["MIN"]["VALUE"]?>"
                                                                        onkeyup="smartFilter.keyup(this)"
                                                                />
                                                            </div>
                                                        </div>

                                                        <div class="smart-filter-form-group">
                                                            <div class="smart-filter-input-container">
                                                                <input
                                                                        class="max-price smart-filter-form-control"
                                                                        type="number"
                                                                        name="<?echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"]?>"
                                                                        id="<?echo $arItem["VALUES"]["MAX"]["CONTROL_ID"]?>"
                                                                        value="<?echo $arItem["VALUES"]["MAX"]["HTML_VALUE"]?>"
                                                                        size="5"
                                                                        placeholder="<?=$arItem["VALUES"]["MAX"]["VALUE"]?>"
                                                                        onkeyup="smartFilter.keyup(this)"
                                                                />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?
                                                break;
                                            //endregion

                                            //region CHECKBOXES_WITH_PICTURES +
                                            case "G":
                                                ?>
                                                <div class="smart-filter-parameters-box-padding">
                                                    <div class="smart-filter-input-group-checkbox-pictures">
                                                        <?foreach ($arItem["VALUES"] as $val => $ar):?>
                                                            <input
                                                                    style="display: none"
                                                                    type="checkbox"
                                                                    name="<?=$ar["CONTROL_NAME"]?>"
                                                                    id="<?=$ar["CONTROL_ID"]?>"
                                                                    value="<?=$ar["HTML_VALUE"]?>"
                                                                <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                            />
                                                            <?
                                                            $class = "";
                                                            if ($ar["CHECKED"])
                                                                $class.= " bx-active";
                                                            if ($ar["DISABLED"])
                                                                $class.= " disabled";
                                                            ?>
                                                            <label for="<?=$ar["CONTROL_ID"]?>"
                                                                   data-role="label_<?=$ar["CONTROL_ID"]?>"
                                                                   class="smart-filter-checkbox-label<?=$class?>"
                                                                   onclick="smartFilter.keyup(BX('<?=CUtil::JSEscape($ar["CONTROL_ID"])?>')); BX.toggleClass(this, 'bx-active');">
												<span class="smart-filter-checkbox-btn bx-color-sl country">
													<?if (isset($ar["FILE"]) && !empty($ar["FILE"]["SRC"])):?>
                                                        <span class="smart-filter-checkbox-btn-image" style="background-image: url('<?=$ar["FILE"]["SRC"]?>');"></span>
                                                    <?endif?>
												</span>
                                                            </label>
                                                        <?endforeach?>
                                                        <div style="clear: both;"></div>
                                                    </div>
                                                </div>
                                                <?
                                                break;
                                            //endregion

                                            //region CHECKBOXES_WITH_PICTURES_AND_LABELS +
                                            case "H":
                                                ?>
                                                <div class="position-relative">
                                                    <div class="smart-filter-input-group-checkbox-pictures-text-wrp">
                                                        <!--                                        <div class="smart-filter-input-group-checkbox-pictures-text-overflow">-->
                                                        <div class="smart-filter-input-group-checkbox-pictures-text">
                                                            <?foreach ($arItem["VALUES"] as $val => $ar):?>
                                                                <input
                                                                        style="display: none"
                                                                        type="checkbox"
                                                                        name="<?=$ar["CONTROL_NAME"]?>"
                                                                        id="<?=$ar["CONTROL_ID"]?>"
                                                                        value="<?=$ar["HTML_VALUE"]?>"
                                                                    <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                                />
                                                                <?
                                                                $class = "";
                                                                if ($ar["CHECKED"])
                                                                    $class.= " bx-active";
                                                                if ($ar["DISABLED"])
                                                                    $class.= " disabled";
                                                                ?>
                                                                <label for="<?=$ar["CONTROL_ID"]?>"
                                                                       data-role="label_<?=$ar["CONTROL_ID"]?>"
                                                                       class="smart-filter-checkbox-label<?=$class?>"
                                                                       onclick="smartFilter.keyup(BX('<?=CUtil::JSEscape($ar["CONTROL_ID"])?>')); BX.toggleClass(this, 'bx-active');">
											<span class="smart-filter-checkbox-btn color">
												<?if (isset($ar["FILE"]) && !empty($ar["FILE"]["SRC"])):?>
                                                    <span class="smart-filter-checkbox-btn-image" style="background-image:url('<?=$ar["FILE"]["SRC"]?>');"></span>
                                                <?endif?>
											</span>
                                                                    <span class="smart-filter-checkbox-text" title="<?=$ar["VALUE"];?>">
												<?=$ar["VALUE"];
                                                if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
                                                    ?> (<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
                                                endif;?>
											</span>
                                                                </label>
                                                            <?endforeach?>
                                                        </div>
                                                        <!--                                        </div>-->
                                                    </div>
                                                </div>
                                                <?
                                                break;
                                            //endregion

                                            //region DROPDOWN +
                                            case "P":
                                                ?>
                                                <? $checkedItemExist = false; ?>
                                                <div class="smart-filter-input-group-dropdown">
                                                    <div class="smart-filter-dropdown-block" onclick="smartFilter.showDropDownPopup(this, '<?=CUtil::JSEscape($key)?>')">
                                                        <div class="smart-filter-dropdown-text" data-role="currentOption">
                                                            <?foreach ($arItem["VALUES"] as $val => $ar)
                                                            {
                                                                if ($ar["CHECKED"])
                                                                {
                                                                    echo $ar["VALUE"];
                                                                    $checkedItemExist = true;
                                                                }
                                                            }
                                                            if (!$checkedItemExist)
                                                            {
                                                                echo GetMessage("CT_BCSF_FILTER_ALL");
                                                            }
                                                            ?>
                                                        </div>
                                                        <div class="smart-filter-dropdown-arrow"></div>
                                                        <input
                                                                style="display: none"
                                                                type="radio"
                                                                name="<?=$arCur["CONTROL_NAME_ALT"]?>"
                                                                id="<? echo "all_".$arCur["CONTROL_ID"] ?>"
                                                                value=""
                                                        />
                                                        <?foreach ($arItem["VALUES"] as $val => $ar):?>
                                                            <input
                                                                    style="display: none"
                                                                    type="radio"
                                                                    name="<?=$ar["CONTROL_NAME_ALT"]?>"
                                                                    id="<?=$ar["CONTROL_ID"]?>"
                                                                    value="<? echo $ar["HTML_VALUE_ALT"] ?>"
                                                                <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                            />
                                                        <?endforeach?>

                                                        <div class="smart-filter-dropdown-popup" data-role="dropdownContent" style="display: none;">
                                                            <ul>
                                                                <li>
                                                                    <label for="<?="all_".$arCur["CONTROL_ID"]?>"
                                                                           class="smart-filter-dropdown-label"
                                                                           data-role="label_<?="all_".$arCur["CONTROL_ID"]?>"
                                                                           onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape("all_".$arCur["CONTROL_ID"])?>')">
                                                                        <?=GetMessage("CT_BCSF_FILTER_ALL"); ?>
                                                                    </label>
                                                                </li>
                                                                <?foreach ($arItem["VALUES"] as $val => $ar):
                                                                    $class = "";
                                                                    if ($ar["CHECKED"])
                                                                        $class.= " selected";
                                                                    if ($ar["DISABLED"])
                                                                        $class.= " disabled";
                                                                    ?>
                                                                    <li>
                                                                        <label for="<?=$ar["CONTROL_ID"]?>"
                                                                               class="smart-filter-dropdown-label<?=$class?>"
                                                                               data-role="label_<?=$ar["CONTROL_ID"]?>"
                                                                               onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape($ar["CONTROL_ID"])?>')">
                                                                            <?=$ar["VALUE"]?>
                                                                        </label>
                                                                    </li>
                                                                <?endforeach?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?
                                                break;
                                            //endregion

                                            //region DROPDOWN_WITH_PICTURES_AND_LABELS
                                            case "R":
                                                ?>
                                                <div class="smart-filter-input-group-dropdown">
                                                    <div class="smart-filter-dropdown-block" onclick="smartFilter.showDropDownPopup(this, '<?=CUtil::JSEscape($key)?>')">
                                                        <div class="smart-filter-input-group-dropdown-flex" data-role="currentOption">
                                                            <?
                                                            $checkedItemExist = false;
                                                            foreach ($arItem["VALUES"] as $val => $ar):
                                                                if ($ar["CHECKED"])
                                                                {
                                                                    ?>
                                                                    <?if (isset($ar["FILE"]) && !empty($ar["FILE"]["SRC"])):?>
                                                                    <span class="smart-filter-checkbox-btn-image" style="background-image:url('<?=$ar["FILE"]["SRC"]?>');"></span>
                                                                <?endif?>
                                                                    <span class="smart-filter-dropdown-text"><?=$ar["VALUE"]?></span>
                                                                    <?
                                                                    $checkedItemExist = true;
                                                                }
                                                            endforeach;
                                                            if (!$checkedItemExist)
                                                            {
                                                                ?>
                                                                <span class="smart-filter-checkbox-btn-image all"></span>
                                                                <span class="smart-filter-dropdown-text"><?=GetMessage("CT_BCSF_FILTER_ALL");?></span>
                                                                <?
                                                            }
                                                            ?>
                                                        </div>

                                                        <div class="smart-filter-dropdown-arrow"></div>

                                                        <input
                                                                style="display: none"
                                                                type="radio"
                                                                name="<?=$arCur["CONTROL_NAME_ALT"]?>"
                                                                id="<? echo "all_".$arCur["CONTROL_ID"] ?>"
                                                                value=""
                                                        />
                                                        <?foreach ($arItem["VALUES"] as $val => $ar):?>
                                                            <input
                                                                    style="display: none"
                                                                    type="radio"
                                                                    name="<?=$ar["CONTROL_NAME_ALT"]?>"
                                                                    id="<?=$ar["CONTROL_ID"]?>"
                                                                    value="<?=$ar["HTML_VALUE_ALT"]?>"
                                                                <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                            />
                                                        <?endforeach?>

                                                        <div class="smart-filter-dropdown-popup" data-role="dropdownContent" style="display: none">
                                                            <ul>
                                                                <li style="border-bottom: 1px solid #e5e5e5;padding-bottom: 5px;margin-bottom: 5px;">
                                                                    <label for="<?="all_".$arCur["CONTROL_ID"]?>"
                                                                           class="smart-filter-param-label"
                                                                           data-role="label_<?="all_".$arCur["CONTROL_ID"]?>"
                                                                           onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape("all_".$arCur["CONTROL_ID"])?>')">
                                                                        <span class="smart-filter-checkbox-btn-image all"></span>
                                                                        <span class="smart-filter-dropdown-text"><?=GetMessage("CT_BCSF_FILTER_ALL"); ?></span>
                                                                    </label>
                                                                </li>
                                                                <?
                                                                foreach ($arItem["VALUES"] as $val => $ar):
                                                                    $class = "";
                                                                    if ($ar["CHECKED"])
                                                                        $class.= " selected";
                                                                    if ($ar["DISABLED"])
                                                                        $class.= " disabled";
                                                                    ?>
                                                                    <li>
                                                                        <label for="<?=$ar["CONTROL_ID"]?>"
                                                                               data-role="label_<?=$ar["CONTROL_ID"]?>"
                                                                               class="smart-filter-param-label<?=$class?>"
                                                                               onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape($ar["CONTROL_ID"])?>')">
                                                                            <?if (isset($ar["FILE"]) && !empty($ar["FILE"]["SRC"])):?>
                                                                                <span class="smart-filter-checkbox-btn-image" style="background-image:url('<?=$ar["FILE"]["SRC"]?>');"></span>
                                                                            <?endif?>
                                                                            <span class="smart-filter-dropdown-text"><?=$ar["VALUE"]?></span>
                                                                        </label>
                                                                    </li>
                                                                <?endforeach?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?
                                                break;
                                            //endregion

                                            //region RADIO_BUTTONS
                                            case "K":
                                                ?>
                                                <div class="smart-filter-parameters-box-padding">
                                                    <div class="radio m-0">
                                                        <label class="smart-filter-param-label position-relative" for="<? echo "all_".$arCur["CONTROL_ID"] ?>">
												<span class="smart-filter-input-checkbox">
													<input class="form-check-input radio-check"
                                                           type="radio" value=""
                                                           name="<? echo $arCur["CONTROL_NAME_ALT"] ?>"
                                                           id="<? echo "all_".$arCur["CONTROL_ID"] ?>"
                                                           onclick="smartFilter.click(this)"
                                                    />
													<span class="smart-filter-param-text"><? echo GetMessage("CT_BCSF_FILTER_ALL"); ?></span>
												</span>
                                                        </label>
                                                    </div>
                                                    <?foreach($arItem["VALUES"] as $val => $ar):?>
                                                        <div class="radio m-0">
                                                            <label data-role="label_<?=$ar["CONTROL_ID"]?>" class="smart-filter-param-label position-relative" for="<? echo $ar["CONTROL_ID"] ?>">
													<span class="smart-filter-input-checkbox <? echo $ar["DISABLED"] ? 'disabled': '' ?>">
														<input class="form-check-input radio-check"
                                                               type="radio"
                                                               value="<? echo $ar["HTML_VALUE_ALT"] ?>"
                                                               name="<? echo $ar["CONTROL_NAME_ALT"] ?>"
                                                               id="<? echo $ar["CONTROL_ID"] ?>"
															<? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
															onclick="smartFilter.click(this)"
                                                        />
														<span class="smart-filter-param-text" title="<?=$ar["VALUE"];?>"><?=$ar["VALUE"];?><?
                                                            if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
                                                                ?>&nbsp;(<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
                                                            endif;?></span>
													</span>
                                                            </label>
                                                        </div>
                                                    <?endforeach;?>
                                                </div>
                                                <?
                                                break;

                                            //endregion

                                            //region CALENDAR
                                            case "U":
                                            ?>

                                            <div class="smart-filter-input-container smart-filter-calendar-container">
                                                <?$APPLICATION->IncludeComponent(
                                                    'bitrix:main.calendar',
                                                    '',
                                                    array(
                                                        'FORM_NAME' => $arResult["FILTER_NAME"]."_form",
                                                        'SHOW_INPUT' => 'Y',
                                                        'INPUT_ADDITIONAL_ATTR' => 'class="calendar" placeholder="'.FormatDate("SHORT", $arItem["VALUES"]["MIN"]["VALUE"]).'" onkeyup="smartFilter.keyup(this)" onchange="smartFilter.keyup(this)"',
                                                        'INPUT_NAME' => $arItem["VALUES"]["MIN"]["CONTROL_NAME"],
                                                        'INPUT_VALUE' => $arItem["VALUES"]["MIN"]["HTML_VALUE"],
                                                        'SHOW_TIME' => 'N',
                                                        'HIDE_TIMEBAR' => 'Y',
                                                    ),
                                                    null,
                                                    array('HIDE_ICONS' => 'Y')
                                                );?>
                                            </div></div>
                                        <div class="smart-filter-input-container smart-filter-calendar-container">
                                            <?$APPLICATION->IncludeComponent(
                                                'bitrix:main.calendar',
                                                '',
                                                array(
                                                    'FORM_NAME' => $arResult["FILTER_NAME"]."_form",
                                                    'SHOW_INPUT' => 'Y',
                                                    'INPUT_ADDITIONAL_ATTR' => 'class="calendar" placeholder="'.FormatDate("SHORT", $arItem["VALUES"]["MAX"]["VALUE"]).'" onkeyup="smartFilter.keyup(this)" onchange="smartFilter.keyup(this)"',
                                                    'INPUT_NAME' => $arItem["VALUES"]["MAX"]["CONTROL_NAME"],
                                                    'INPUT_VALUE' => $arItem["VALUES"]["MAX"]["HTML_VALUE"],
                                                    'SHOW_TIME' => 'N',
                                                    'HIDE_TIMEBAR' => 'Y',
                                                ),
                                                null,
                                                array('HIDE_ICONS' => 'Y')
                                            );?>
                                        </div></div>

                                    <?
                                    break;
                                    //endregion

                                            //region CHECKBOXES +
                                            default:
                                                ?>
                                                <div class="smart-filter-parameters-box-padding">
                                                    <div class="smart-filter-input-group-checkbox-list">
                                                        <?foreach($arItem["VALUES"] as $val => $ar):?>
                                                            <div class="form-group form-check">
                                                                <input
                                                                        type="checkbox"
                                                                        value="<? echo $ar["HTML_VALUE"] ?>"
                                                                        name="<? echo $ar["CONTROL_NAME"] ?>"
                                                                        id="<? echo $ar["CONTROL_ID"] ?>"
                                                                        class="form-check-input"
                                                                    <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                                    <? echo $ar["DISABLED"] ? 'disabled': '' ?>
                                                                        onclick="smartFilter.click(this)"
                                                                />
                                                                <label data-role="label_<?=$ar["CONTROL_ID"]?>" class="smart-filter-checkbox-text form-check-label" for="<? echo $ar["CONTROL_ID"] ?>">
                                                                    <?=$ar["VALUE"];
                                                                    if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
                                                                        ?>&nbsp;(<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
                                                                    endif;?>
                                                                </label>
                                                            </div>
                                                        <?endforeach;?>
                                                    </div>
                                                </div>
                                            <?
                                            //endregion
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <?

                                }
                                ?>
                            </div>
                         </div>
                </div>
            <!--//tab brands and collection -->
                <?if($arParams['BRAND_PROPERTY'] && $arParams['COLLECTION_PROPERTY']):?>
                    <div class=" tab-pane <?if($arParams['CURRENT_TAB'] == '#brands'):?> active <?endif;?> bx-filter-tab brends_and_collection" id="brands" role="tabpanel"
                         aria-labelledby="brands-tab">
                       <div class="row">
                           <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 brends_block">
                               <?
                               //brands
                               foreach($arResult["ITEMS"] as $key=>$arItem)
                               {
                                   if (empty($arItem["VALUES"]) || isset($arItem["PRICE"]))
                                       continue;
                                   if ($arItem["DISPLAY_TYPE"] == "A" && ($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0))
                                       continue;
                                   if (isset($arParams['BRAND_PROPERTY']) && $arItem['CODE'] != $arParams['BRAND_PROPERTY'])
                                       continue;
                                   ?>
                                   <div class="brends_block_title"><?=$arItem['NAME']?></div>
                                   <div class="scroll-js-wrp">
                                       <div class="smart-filter-input-group-checkbox-list row">

                                           <?foreach($arItem["VALUES"] as $val => $ar):?>
                                               <div class="js-wrp-col col-sm-6 col-md-6 col-lg-6 <? echo $ar["DISABLED"] ? 'disabled': '' ?>">
                                                   <div class="form-group form-check">
                                                       <input
                                                               type="checkbox"
                                                               value="<? echo $ar["HTML_VALUE"] ?>"
                                                               name="<? echo $ar["CONTROL_NAME"] ?>"
                                                               id="<? echo $ar["CONTROL_ID"] ?>"
                                                               class="form-check-input"
                                                           <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                           <? echo $ar["DISABLED"] ? 'disabled': '' ?>
                                                               onclick="smartFilter.click(this)"
                                                       />
                                                       <label data-role="label_<?=$ar["CONTROL_ID"]?>" class="smart-filter-checkbox-text form-check-label" for="<? echo $ar["CONTROL_ID"] ?>">
                                                           <?=$ar["VALUE"];
                                                           if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
                                                               ?>&nbsp;(<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
                                                           endif;?>
                                                       </label>
                                                   </div>
                                               </div>
                                           <?endforeach;?>
                                       </div>
                                   </div>

                               <?}?>
                           </div>

                           <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 collection_block">
                               <?
                               //collections
                               foreach($arResult["ITEMS"] as $key=>$arItem)
                               {
                                   if (empty($arItem["VALUES"]) || isset($arItem["PRICE"]))
                                       continue;
                                   if ($arItem["DISPLAY_TYPE"] == "A" && ($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0))
                                       continue;
                                   if (isset($arParams['COLLECTION_PROPERTY']) && $arItem['CODE'] != $arParams['COLLECTION_PROPERTY'])
                                       continue;
                                   ?>
                                   <div class="collection_block_title"><?=$arItem['NAME']?></div>
                                   <div class="scroll-js-wrp">
                                       <div class="smart-filter-input-group-checkbox-list row">
                                           <?foreach($arItem["VALUES"] as $val => $ar):?>
                                               <div class="js-wrp-col col-sm-6 col-md-6 col-lg-6 <? echo $ar["DISABLED"] ? 'disabled': '' ?>">
                                                   <div class="form-group form-check">
                                                       <input
                                                               type="checkbox"
                                                               value="<? echo $ar["HTML_VALUE"] ?>"
                                                               name="<? echo $ar["CONTROL_NAME"] ?>"
                                                               id="<? echo $ar["CONTROL_ID"] ?>"
                                                               class="form-check-input"
                                                           <? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
                                                           <? echo $ar["DISABLED"] ? 'disabled': '' ?>
                                                               onclick="smartFilter.click(this)"
                                                       />
                                                       <label data-role="label_<?=$ar["CONTROL_ID"]?>" class="smart-filter-checkbox-text form-check-label" for="<? echo $ar["CONTROL_ID"] ?>">
                                                           <?=$ar["VALUE"];
                                                           if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
                                                               ?>&nbsp;(<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
                                                           endif;?>
                                                       </label>
                                                   </div>
                                               </div>
                                           <?endforeach;?>
                                       </div>
                                   </div>
                               <?}?>
                           </div>
                       </div>
                    </div>
                <?endif;?>
            <!--//end tab brands and collection -->
            </div><!--//row-->
    </div>

    <div class="smart-filter-button-box">
        <div class="smart-filter-block w1200">
            <div class="smart-filter-parameters-box-container row align-items-center">
                <div class="col-auto pr-0">
                    <button
                            class="btn-outline-primary"
                            type="submit"
                            id="del_filter"
                            name="del_filter"
                            value="<?=GetMessage("CT_BCSF_DEL_FILTER")?>"><?=GetMessage("CT_BCSF_DEL_FILTER")?></button>
                </div>
                <div class="col-auto">
                    <div id="modef" class="btn btn-primary">
                        <a href="<?echo $arResult["FILTER_URL"]?>" target="" id="set_filter">
                            <?echo GetMessage("CT_BCSF_FILTER_SHOW")?>
                            <span id="modef_text" style="display: none;"><?echo GetMessage("CT_BCSF_FILTER_COUNT", array("#ELEMENT_COUNT#" => '<span id="modef_num">'.intval($arResult["ELEMENT_COUNT"]).'</span>'));?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>

</div>
</div>

<script type="text/javascript">
    var smartFilter = new JCSmartFilter('<?echo CUtil::JSEscape($arResult["FORM_ACTION"])?>', '<?=CUtil::JSEscape($arParams["FILTER_VIEW_MODE"])?>', <?=CUtil::PhpToJSObject($arResult["JS_FILTER_PARAMS"])?>);
</script>
