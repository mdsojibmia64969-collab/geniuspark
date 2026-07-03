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

$themeClass = isset($arParams['TEMPLATE_THEME']) ? ' bx-'.$arParams['TEMPLATE_THEME'] : '';

$templateData = array(
	'CURRENCIES' => CUtil::PhpToJSObject($arResult['CURRENCIES'], false, true, true)
);
$curJsId = $this->randString();
?>
<!---->
<div class="slider">


<div class="row catalog-set-constructor_section w1200">
	<div class="col">
		<div id="bx-set-const-<?=$curJsId?>" class="catalog-set-constructor 11 catalog-set-wrapper">
			<h2 class="subtitle_box"><?=GetMessage("CATALOG_SET_BUY_SET")?></h2>
			<div class="row align-items-center set_wrapper">

				<div class="col-lg-3 col-12 catalog-set-constructor-product-item_main">
					<div class="catalog-set-constructor-product-item-container">
						<?if ($arResult["ELEMENT"]["DETAIL_PICTURE"]["src"]):?>
							<img src="<?=$arResult["ELEMENT"]["DETAIL_PICTURE"]["src"]?>" class="catalog-set-constructor-product-item-image" alt="">
						<?else:?>
							<img src="<?=$this->GetFolder().'/images/no_foto.png'?>" class="catalog-set-constructor-product-item-image" alt="">
						<?endif?>

						<div class="catalog-set-constructor-product-info">
							<div class="catalog-set-constructor-product-name"><?=$arResult["ELEMENT"]["NAME"]?></div>
                    <div class="price-block-col">
											<span class="catalog-set-constructor-product-new-price">
													<span>
														<?=$arResult["ELEMENT"]["PRICE_PRINT_DISCOUNT_VALUE"]?>
													</span>
													<?if (!($arResult["ELEMENT"]["PRICE_VALUE"] == $arResult["ELEMENT"]["PRICE_DISCOUNT_VALUE"])):?>
															<span class="catalog-set-constructor-product-old-price"><?=$arResult["ELEMENT"]["PRICE_PRINT_VALUE"]?></span>
													<?endif?>
											</span>
											<?if (!($arResult["ELEMENT"]["PRICE_VALUE"] == $arResult["ELEMENT"]["PRICE_DISCOUNT_VALUE"])):?>
												<div class="product-item-label-ring">
													<span>-<?=$arResult["ELEMENT"]['PRICE_DISCOUNT_PERCENT']?>%</span>
												</div>
											<?endif?>
                    </div>
						</div>
					</div>
                    <div class="plus" style="font-size: 40px;display: flex;align-items: center;color:#474747;">+</div>
				</div>

				<div class="col-lg-8 col-12">
					<div class="catalog-set-constructor-items-list">

						<table class="catalog-set-constructor-items-list-table">
							<tbody data-role="set-items">
							<?foreach($arResult["SET_ITEMS"]["DEFAULT"] as $key => $arItem):?>
								<tr
									data-id="<?=$arItem["ID"]?>"
									data-img="<?=$arItem["DETAIL_PICTURE"]["src"]?>"
									data-url="<?=$arItem["DETAIL_PAGE_URL"]?>"
									data-name="<?=$arItem["NAME"]?>"
                                    data-price="<?=$arItem["PRICE_DISCOUNT_VALUE"]?>"
                                    data-print-price='<?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"]/*$print_price*/?>'
                                    data-old-price="<?=$arItem["PRICE_VALUE"]?>"
                                    data-print-old-price='<?=$arItem["PRICE_PRINT_VALUE"]?>'
									data-diff-price="<?=$arItem["PRICE_DISCOUNT_DIFFERENCE_VALUE"]?>"
									data-measure="<?=$arItem["MEASURE"]["SYMBOL_RUS"];?>"
									data-quantity="<?=$arItem["BASKET_QUANTITY"];?>"
								>
									<td class="catalog-set-constructor-items-list-table-cell-img">
										<?if ($arItem["DETAIL_PICTURE"]["src"]):?>
											<img src="<?=$arItem["DETAIL_PICTURE"]["src"]?>" class="img-responsive" alt="">
										<?else:?>
											<img src="<?=$this->GetFolder().'/images/no_foto.png'?>" class="img-responsive" alt="">
										<?endif?>
									</td>
									<td class="catalog-set-constructor-items-list-table-cell-name">
										<a class="" target="_blank" href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a>
                                        <span class="catalog-set-constructor-product-new-price catalog-set-constructor-product-new-price-mobile">
											<span class="catalog-set-constructor-product-new-price_price">
												<?if ($arItem["PRICE_VALUE"] != $arItem["PRICE_DISCOUNT_VALUE"]):?>
                                                    <span class="catalog-set-constructor-product-old-price"><?=$arItem["PRICE_PRINT_VALUE"]?></span>
                                                <?endif?>
                                                <?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"]?>
											</span>&nbsp;x&nbsp;<span class="catalog-set-constructor-product-new-price_price_count"><?=$arItem["BASKET_QUANTITY"];?> <?=$arItem["MEASURE"]["SYMBOL_RUS"];?></span>
										</span>
									</td>
									<td class="catalog-set-constructor-items-list-table-cell-price">
										<span class="catalog-set-constructor-product-new-price">
											<span class="catalog-set-constructor-product-new-price_price">
												<?if ($arItem["PRICE_VALUE"] != $arItem["PRICE_DISCOUNT_VALUE"]):?>
													<span class="catalog-set-constructor-product-old-price"><?=$arItem["PRICE_PRINT_VALUE"]?></span>
												<?endif?>
												<?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"]?>
											</span>&nbsp;x&nbsp;<span class="catalog-set-constructor-product-new-price_price_count"><?=$arItem["BASKET_QUANTITY"];?> <?=$arItem["MEASURE"]["SYMBOL_RUS"];?></span>
										</span>
									</td>
									<td class="catalog-set-constructor-items-list-table-cell-del">
										<span class="catalog-set-constructor-items-list-table-cell-delete-btn" data-role="set-delete-btn"></span>
									</td>
								</tr>
							<?endforeach?>
							</tbody>
						</table>
						<div class="catalog-set-constructor-items-list-table empty-set"
                             style="display: none;"
                             data-set-message="empty-set"></div>
					</div>
				</div>

			</div>
            <div class="row set_total_price">
                <div class="col-lg-3 d-lg-block d-none"></div>
                <div class="col-lg-9 col-12 set-sum">
                    <div class="row align-items-center justify-content-center">
                        <div class="col">
                            <table class="catalog-set-constructor-result-table">
                                <tr>
                                    <td class="catalog-set-constructor-result-table-title" colspan="3"><?=GetMessage("CATALOG_SET_SET_PRICE")?>:</td>
                                    <td>
                                        <div class="catalog-set-constructor-result-table-value set-price">
                                            <span data-role="set-price"><?=$arResult["SET_ITEMS"]["PRICE"]?></span>
                                        </div>
                                        <div class="catalog-set-constructor-result-table-value set-old-price"
                                             style="display: <?=($arResult['SHOW_DEFAULT_SET_DISCOUNT'] ? 'flex' : 'none'); ?>;">
                                            <span data-role="set-old-price"><?=$arResult["SET_ITEMS"]["OLD_PRICE"]?></span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                            <div class="catalog-set-constructor-result-table-value"
                                 style="display: <?=($arResult['SHOW_DEFAULT_SET_DISCOUNT'] ? 'flex' : 'none'); ?>;">
                                <div class="set-diff-price">
                                    <span><?=GetMessage("CATALOG_SET_ECONOMY_PRICE")?></span>
                                    <span data-role="set-diff-price"><?=$arResult["SET_ITEMS"]["PRICE_DISCOUNT_DIFFERENCE"]?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto text-sm-right text-center">
                            <div class="catalog-set-constructor-result-btn-container" style="display: none;">
						<span class="catalog-set-constructor-result-price border-primary" data-role="set-price-duplicate">
							<?=$arResult["SET_ITEMS"]["PRICE"]?>
						</span>
                            </div>
                            <div class="catalog-set-constructor-result-btn-container">
                                <a href="javascript:void(0)" data-role="set-buy-btn"
                                   class="btn btn-primary add_to_basket basket_icon"
                                    >
                                    <span class="img_basket"></span>
                                    <span><?=GetMessage("CATALOG_SET_BUY")?></span>
                                </a>
                                <?if($arResult["ELEMENT"]["CAN_BUY"]):?>
                                    <div class="btn-primary btn-loader" style="display: none;">
                                        <span class="loader-btn-detail"></span>
                                    </div>
                                    <a href="<?=$arParams['BASKET_URL']?>" class="btn-primary path_to_basket basket_icon"
                                       style="display: none;">
                                        <span class="fa fa-check"></span>
                                        <span><?=GetMessage("CATALOG_SET_PATH")?></span>
                                    </a>
                                <?endif;?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<div class="row" data-role="slider-parent-container"<?=(empty($arResult["SET_ITEMS"]["OTHER"]) ? 'style="display:none;"' : '')?>>
				<div class="col">
					<div class="catalog-set-constructor-slider">
                        <div class="title-set">
                            <h3>
                                <span class="fa fa-angle-up"></span>
                                <div><?=GetMessage('CATALOG_SET_CONSTRUCT')?></div>
                            </h3>
                        </div>
						<div class="catalog-set-constructor-slider-box">
							<div class="catalog-set-constructor-slider-container swiper-container">
								<div class="swiper-wrapper catalog-set-constructor-slider-slide catalog-set-constructor-slider-slide-<?=$curJsId?>" data-role="set-other-items">
									<?
									$first = true;
									foreach($arResult["SET_ITEMS"]["OTHER"] as $key => $arItem):?>
										<div class="swiper-slide catalog-set-constructor-slider-item-container catalog-set-constructor-slider-item-container-<?=$curJsId?>"
											data-id="<?=$arItem["ID"]?>"
											data-img="<?=$arItem["DETAIL_PICTURE"]["src"]?>"
											data-url="<?=$arItem["DETAIL_PAGE_URL"]?>"
											data-name="<?=$arItem["NAME"]?>"
                                             data-price="<?=$arItem["PRICE_DISCOUNT_VALUE"]?>"
                                             data-print-price='<?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"]/*$print_price*/?>'
                                             data-old-price="<?=$arItem["PRICE_VALUE"]?>"
                                             data-print-old-price='<?=$arItem["PRICE_PRINT_VALUE"]?>'
											data-diff-price="<?=$arItem["PRICE_DISCOUNT_DIFFERENCE_VALUE"]?>"
											data-measure="<?=$arItem["MEASURE"]["SYMBOL_RUS"];?>"
											data-quantity="<?=$arItem["BASKET_QUANTITY"];?>"<?
										if (!$arItem['CAN_BUY'] && $first)
										{
											echo 'data-not-avail="yes"';
											$first = false;
										}
										?>
										>
											<div class="catalog-set-constructor-slider-item">
												<div class="catalog-set-constructor-slider-item-img">
													<div class="catalog-set-constructor-slider-item-img-container">
														<?if ($arItem["DETAIL_PICTURE"]["src"]):?>
															<img src="<?=$arItem["DETAIL_PICTURE"]["src"]?>" class="img-responsive" alt=""/>
														<?else:?>
															<img src="<?=$this->GetFolder().'/images/no_foto.png'?>" class="img-responsive"/>
														<?endif?>
													</div>
												</div>
												<div class="catalog-set-constructor-slider-item-title">
													<a target="_blank" href="<?=$arItem["DETAIL_PAGE_URL"]?>"><?=$arItem["NAME"]?></a>
												</div>



												<div class="wrap-price-detail-card">
												<div class="catalog-set-constructor-slider-item-price">
													<div class="catalog-set-constructor-product-new-price">
														<?if ($arItem["PRICE_VALUE"] != $arItem["PRICE_DISCOUNT_VALUE"]):?>
															<div class="catalog-set-constructor-product-old-price"><?=$arItem["PRICE_PRINT_VALUE"]?></div>
														<?endif?>
														<span>
															<?=$arItem["PRICE_PRINT_DISCOUNT_VALUE"]?>
														</span>
														 <!-- x <span>
															<?=$arItem["BASKET_QUANTITY"];?> <?=$arItem["MEASURE"]["SYMBOL_RUS"];?>
														</span> -->
                          </div>
												</div>
												<div class="catalog-set-constructor-slider-item-add-btn">
													<?
													if ($arItem['CAN_BUY'])
													{
														?><a href="javascript:void(0)" data-role="set-add-btn" class="btn-primary">
															<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 14 14">
															  <path fill="#fff" d="M7.667 14V7.667H14V6.333H7.667V0H6.333v6.333H0v1.334h6.333V14h1.334z"/>
															</svg>
															<!-- <span><?=GetMessage("CATALOG_SET_BUTTON_ADD")?></span> -->
                            </a><?
													}
													else
													{
														?><span class="catalog-set-constructor-slider-item-notavailable">
															<!-- <?=GetMessage('CATALOG_SET_MESS_NOT_AVAILABLE');?> -->
															<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" viewBox="0 0 30 30">
															  <circle cx="15" cy="15" r="13.5" fill="#F5F5F5" stroke="#D3D3D3" stroke-width="3"/>
															  <path fill="#D3D3D3" d="M25.031 5.45l1.94 2.6L4.528 24.795 2.59 22.196z"/>
															</svg>
														</span><?
													}
													?>
												</div>
											</div>
											</div>
										</div>
									<?endforeach?>
								</div>

							</div>
							<div class="swiper-button swiper-button-next button-next_<?=$curJsId?>"></div>
							<div class="swiper-button swiper-button-prev button-prev_<?=$curJsId?>"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?
		$arJsParams = array(
			"numSliderItems" => count($arResult["SET_ITEMS"]["OTHER"]),
			"numSetItems" => count($arResult["SET_ITEMS"]["DEFAULT"]),
			"jsId" => $curJsId,
			"parentContId" => "bx-set-const-".$curJsId,
			"ajaxPath" => $this->GetFolder().'/ajax.php',
			"canBuy" => $arResult["ELEMENT"]["CAN_BUY"],
			"currency" => $arResult["ELEMENT"]["PRICE_CURRENCY"],
			"mainElementPrice" => $arResult["ELEMENT"]["PRICE_DISCOUNT_VALUE"],
			"mainElementOldPrice" => $arResult["ELEMENT"]["PRICE_VALUE"],
			"mainElementDiffPrice" => $arResult["ELEMENT"]["PRICE_DISCOUNT_DIFFERENCE_VALUE"],
			"mainElementBasketQuantity" => $arResult["ELEMENT"]["BASKET_QUANTITY"],
			"lid" => SITE_ID,
			"iblockId" => $arParams["IBLOCK_ID"],
			"basketUrl" => $arParams["BASKET_URL"],
			"setIds" => $arResult["DEFAULT_SET_IDS"],
			"offersCartProps" => $arParams["OFFERS_CART_PROPERTIES"],
			"itemsRatio" => $arResult["BASKET_QUANTITY"],
			"noFotoSrc" => $this->GetFolder().'/images/no_foto.png',
			"messages" => array(
				"EMPTY_SET" => GetMessage('CT_BCE_CATALOG_MESS_EMPTY_SET'),
				"ADD_BUTTON" => GetMessage("CATALOG_SET_BUTTON_ADD")
			)
		);
		?>
		<script type="text/javascript">
			BX.ready(function(){
				new BX.Catalog.SetConstructor(<?=CUtil::PhpToJSObject($arJsParams, false, true, true)?>);
			});
		</script>
	</div>
</div>
</div>
<!--/-->
