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