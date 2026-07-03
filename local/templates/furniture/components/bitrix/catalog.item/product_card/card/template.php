<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @global CMain $APPLICATION
 * @var array $arParams
 * @var array $item
 * @var array $actualItem
 * @var array $minOffer
 * @var array $itemIds
 * @var array $price
 * @var array $measureRatio
 * @var bool $haveOffers
 * @var bool $showSubscribe
 * @var array $morePhoto
 * @var bool $showSlider
 * @var bool $itemHasDetailUrl
 * @var string $imgTitle
 * @var string $productTitle
 * @var string $buttonSizeClass
 * @var CatalogSectionComponent $component
 */
$actualItem['CAN_BUY'] = 'Y';

$NOMENKL_MIN_PRICE = null;
if($itemRes = CIBlockElement::GetByID($item['ID'])->GetNext()){
    $CRM_NOMENKL = [];
    $arCrmNomenklDescription = [];
    $nomenklProp = [];

    $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "CRM_NOMENKL"));
    while ($obPr = $resPr->GetNext()) {
        if ($obPr['VALUE']) {
            $nomenklProp[] = $obPr['VALUE'];
        }
    }

    if($nomenklProp){
        usort($nomenklProp, function ($a, $b){
            return $a['SORTK']-$b['SORTK'];
        });

        foreach($nomenklProp as $el){
            $CRM_NOMENKL[] = $el['EL_ID'];
            $arCrmNomenklDescription[] = $el['KOLVO']? $el['KOLVO']: 1;
        }
    }



    $CRM_TKANI = [];
    $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "CRM_TKANI"));
    while ($obPr = $resPr->GetNext()) {
        if($obPr['VALUE']) $CRM_TKANI[] = $obPr['VALUE'];
    }
    $CRM_PRODUCT = [];
    $resPr = CIBlockElement::GetProperty($itemRes['IBLOCK_ID'], $itemRes['ID'], "sort", "asc", array("CODE" => "PRODUCTION"));
    while ($obPr = $resPr->GetNext()) {
        if($obPr['VALUE']) $CRM_PRODUCT[] = $obPr['VALUE'];
    }

	$NOMENKL_DISCOUNT = 0;
	if($CRM_PRODUCT[0]){
		$pRes = CIBlockElement::GetList([], ['ID'=> $CRM_PRODUCT[0]], false,false, ['ID', 'IBLOCK_ID', 'PREVIEW_PICTURE', 'PREVIEW_TEXT', 'DETAIL_PICTURE', 'DETAIL_TEXT']);
		if($obElement = $pRes->GetNextElement()){
			$elProps = $obElement->GetProperties();
			if($elProps['SKIDKA']['VALUE']) $NOMENKL_DISCOUNT = $elProps['SKIDKA']['VALUE'];
		}
	}

    if($CRM_TKANI && $CRM_PRODUCT && !$CRM_NOMENKL) $CRM_NOMENKL = $CRM_PRODUCT;

    if($CRM_NOMENKL && $CRM_TKANI){
        $nomenklArr = [];
        foreach($CRM_NOMENKL as $key => $nomenkl){
            if($iblRes = CIBlockElement::GetByID($nomenkl)->GetNext()){
                $nomenklDisc = 0;
                $resPr = CIBlockElement::GetProperty($iblRes['IBLOCK_ID'], $iblRes['ID'], "sort", "asc", array("CODE" => "SKIDKA"));
                if($obPr = $resPr->GetNext()) {
                    $nomenklDisc = $obPr['VALUE'];
                }
				if($NOMENKL_DISCOUNT) $nomenklDisc = $NOMENKL_DISCOUNT;
                $nomenklOffers = [];
                $offersRes = CIBlockElement::GetList(['SORT'=>'ASC'], ['IBLOCK_ID'=>29, 'ACTIVE'=>'Y', 'PROPERTY_CML2_LINK' => $iblRes['ID']], false,false, ['ID', 'NAME', 'PRICE_2']);
                while($offersResData = $offersRes->Fetch()){
                    $category = null;
                    $resPr = CIBlockElement::GetProperty(29, $offersResData['ID'], "sort", "asc", array("CODE" => "CML2_ATTRIBUTES"));
                    while ($obPr = $resPr->GetNext()) {
                        if($obPr['DESCRIPTION'] == 'КатегорияНью') $category = $obPr['VALUE'];
                    }

                    if($category !== null){
                        $offersResData['CATEGORY'] = $category;
                        if($nomenklDisc){
                            $offersResData['BASE_PRICE'] = $offersResData['PRICE_2'];
                            $offersResData['PRICE'] = round($offersResData['BASE_PRICE'] - $offersResData['BASE_PRICE']*($nomenklDisc/100));
                        }else{
                            $offersResData['PRICE'] = $offersResData['PRICE_2'];
                            $offersResData['BASE_PRICE'] = $offersResData['PRICE'];
                        }

                        $offersResData['ITEM_ID'] = $iblRes['ID'];
                        $offersResData['ITEM_NAME'] = $iblRes['NAME'];

                        if (is_numeric($arCrmNomenklDescription[$key]) && intval($arCrmNomenklDescription[$key]) > 0) {
                            $offersResData['ITEM_QUANTITY'] = intval($arCrmNomenklDescription[$key]);
                        }else{
                            $offersResData['ITEM_QUANTITY'] = 1;
                        }
                        $nomenklArr[] = $offersResData;
                    }
                }
            }
        }
        $arResult['CRM_NOMENKL'] = [];

        foreach($nomenklArr as $el){
            $arResult['CRM_NOMENKL'][$el['CATEGORY']][] = $el;
        }

        $arResult['CRM_TKANI'] = [];
        $tkaniRes = CIBlockElement::GetList(['SORT'=>'ASC'], ['ID'=> $CRM_TKANI], false,false, ['ID', 'NAME', 'PREVIEW_PICTURE', 'PRICE_2', 'PROPERTY_KATRK']);
        while($tkaniResData = $tkaniRes->Fetch()){
            $catSum = 0;
            $catSumBasePrice = 0;
            $nomenklItems = [];

            $basketProps = [];

            if($tkaniResData['PROPERTY_KATRK_VALUE'] && isset($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']])){
                foreach($arResult['CRM_NOMENKL'][$tkaniResData['PROPERTY_KATRK_VALUE']] as $el){
                    $basketProps[] = ' - '.$el['NAME'];
                    $catSum += $el['PRICE'] * $el['ITEM_QUANTITY'];
                    $catSumBasePrice += $el['BASE_PRICE'] * $el['ITEM_QUANTITY'];
                }
            }

            $tkaniResData['PRICE'] = $tkaniResData['PRICE_2']+$catSum;
            $tkaniResData['BASE_PRICE'] = $tkaniResData['PRICE_2']+$catSumBasePrice;

            if($tkaniResData['PREVIEW_PICTURE']) $tkaniResData['PREVIEW_PICTURE'] = CFile::GetPath($tkaniResData['PREVIEW_PICTURE']);
            $arResult['CRM_TKANI'][] = $tkaniResData;

        }

        $minPrice = 0;
        if($arResult['CRM_NOMENKL'][1]){
			$nomSum = 0;
			foreach($arResult['CRM_NOMENKL'][1] as $nItem){
				$nomSum += $nItem['BASE_PRICE'] * $nItem['ITEM_QUANTITY'];
			}
			$minPrice = $nomSum;
			$minPriceKat = 1;
		}
        
        $minPriceEl['BASE_PRICE'] = $minPrice;
        if($NOMENKL_DISCOUNT){
            $minPrice = round($minPrice - $minPrice*($NOMENKL_DISCOUNT/100));
        }

        if($minPrice){
            $NOMENKL_MIN_PRICE = SaleFormatCurrency($minPrice, 'RUB');
            $price['PRINT_RATIO_PRICE'] = SaleFormatCurrency($minPrice, 'RUB');
            $price['PRINT_RATIO_BASE_PRICE'] = SaleFormatCurrency($minPriceEl['BASE_PRICE'], 'RUB');
            $price['RATIO_BASE_PRICE'] = $minPriceEl['BASE_PRICE'];
            $price['RATIO_PRICE'] = $minPrice;
            if($price['RATIO_BASE_PRICE'] != $price['RATIO_PRICE']){
                $arParams['SHOW_DISCOUNT_PERCENT'] = 'Y';
                if($NOMENKL_DISCOUNT){
                    $price['PERCENT'] = $NOMENKL_DISCOUNT;
                }else{
                    $price['PERCENT'] = round((($price['RATIO_BASE_PRICE']-$price['RATIO_PRICE'])/$price['RATIO_BASE_PRICE']) * 100);
                }
            }
        }

    }

    if($CRM_PRODUCT && !$NOMENKL_MIN_PRICE){
        $priceRes = CCatalogProduct::GetOptimalPrice($CRM_PRODUCT[0]);
        $r = ADEApplyNomenklDiscount($priceRes['RESULT_PRICE'], $NOMENKL_DISCOUNT);
        $price['RATIO_PRICE']            = $r['DISCOUNT_PRICE'];
        $price['RATIO_BASE_PRICE']       = $r['BASE_PRICE'];
        $price['PERCENT']                = $r['PERCENT'];
        $price['PRINT_RATIO_PRICE']      = $r['PRINT_RATIO_PRICE'];
        $price['PRINT_RATIO_BASE_PRICE'] = $r['PRINT_RATIO_BASE_PRICE'];
    }
}

if($item['IBLOCK_ID'] == 45){
    if($item['PROPERTIES']['OLD_PRICE']['VALUE']){
        $price['RATIO_BASE_PRICE'] = $item['PROPERTIES']['OLD_PRICE']['VALUE'];
        $price['PRINT_RATIO_BASE_PRICE'] = SaleFormatCurrency($price['RATIO_BASE_PRICE'], 'RUB');
    }
    if($item['PROPERTIES']['DISCOUNT_VALUE']['VALUE']){
        $price['PERCENT'] = $item['PROPERTIES']['DISCOUNT_VALUE']['VALUE'];
    }
}

$item_scu = 'item_scu_' . $this->randString();
//если включен простой режим отображения и у товара есть предложения убираем старую цену
if ($arParams['PRODUCT_DISPLAY_MODE'] === 'N' && $haveOffers)
{
    $arParams['SHOW_OLD_PRICE'] = 'N';
    $arParams['SHOW_DISCOUNT_PERCENT'] = 'N';
}

?>

<div class="product_item product-item">
    <div class="product_item_content">

        <div class="product_item_img">
            <? if ($itemHasDetailUrl): ?>
            <a class="product-item-image-wrapper" href="<?= $item['DETAIL_PAGE_URL'] ?>" title="<?= $imgTitle ?>"
               data-entity="image-wrapper">
                <? else: ?>
                <span class="product-item-image-wrapper embed-responsive" data-entity="image-wrapper">
	<? endif; ?>
                <span class="product-item-image-slider-slide-container slide" id="<?= $itemIds['PICT_SLIDER'] ?>"
                    <?= ($showSlider ? '' : 'style="display: none;"') ?>
                      data-slider-interval="<?= $arParams['SLIDER_INTERVAL'] ?>" data-slider-wrap="true">
                    <?
                    if ($showSlider) {
                        foreach ($morePhoto as $key => $photo) {
                            $file = CFile::ResizeImageGet($photo['ID'], array('width' => '730', 'height' => '730'), BX_RESIZE_IMAGE_PROPORTIONAL, true, Array( ["name" => "sharpen", "precision" => 0]), false, 95);
                            $fileWebp = CKrayt_furniture::ResizeImageGet($photo['ID'], array('width' => '730', 'height' => '730'), BX_RESIZE_IMAGE_PROPORTIONAL, true, Array( "name" => "sharpen", "precision" => 0), false, 95);
                            ?>
                            <span class="product-item-image-slide item <?= ($key == 0 ? 'active' : '') ?>">
                                <picture>
                                     <?if($fileWebp):?>
                                         <source
                                                 <?if($key == 0):?>
                                                     data-srcset='<?=$fileWebp['src']?>'
                                                     srcset="<?=CKrayt_furniture::getSrcBase64Img()?>"
                                                     class="lazy-img"
                                                 <?else:?>
                                                     data-srcset='<?=$fileWebp['src']?>'
                                                 <?endif;?>
                                                 type="image/webp">
                                     <?endif;?>
                                     <img  class="product_item_img-bg embed-responsive-item lazy-img"
                                            <?if($key == 0):?>
                                                src="<?=CKrayt_furniture::getSrcBase64Img()?>"
                                                data-src="<?= $file['src'] ?>"
                                            <?else:?>
                                                data-src="<?= $file['src'] ?>"
                                            <?endif;?>
                                         loading="lazy"
                                           width="<?= $file["width"] ?>" height="<?= $file["height"] ?>"
                                           alt="<?= $productTitle ?>" title="<?= $productTitle ?>">
                                </picture>
                            </span>
                            <?
                        }
                    }
                    ?>
		</span>
                <?
                $fileWebp = false;
                if ($item['PREVIEW_PICTURE']['ID']) {
                    $file = CFile::ResizeImageGet($item['PREVIEW_PICTURE']['ID'], array('width' => '730', 'height' => '730'), BX_RESIZE_IMAGE_PROPORTIONAL, true, Array( ["name" => "sharpen", "precision" => 0]), false, 95);
                    $fileWebp = CKrayt_furniture::ResizeImageGet($item['PREVIEW_PICTURE']['ID'], array('width' => '730', 'height' => '730'), BX_RESIZE_IMAGE_PROPORTIONAL, true, Array( "name" => "sharpen", "precision" => 0), false, 95);
                } else {
                    $file = [];
                    $file['src'] = $item['PREVIEW_PICTURE']['SRC'];
                }
                ?>
                <span class="product-item-image-original embed-responsive-item lazy-bg" id="<?= $itemIds['PICT'] ?>"
                      data-bg-src="<?= $file['src'] ?>"
                      style=" <?= ($showSlider ? 'display: none;' : '') ?>"></span>
                <?
                if ($item['SECOND_PICT']) {
                    $bgImage = !empty($item['PREVIEW_PICTURE_SECOND']) ? $item['PREVIEW_PICTURE_SECOND']['SRC'] : $item['PREVIEW_PICTURE']['SRC'];

                    ?>
                    <span class="product-item-image-alternative" id="<?= $itemIds['SECOND_PICT'] ?>">
                        <picture>
                            <?if($fileWebp):?>
                                <source class="lazy-img" data-srcset='<?=$fileWebp['src']?>' srcset="<?=CKrayt_furniture::getSrcBase64Img()?>" type="image/webp">
                            <?endif;?>
                            <img loading="lazy" class="product_item_img-bg embed-responsive-item lazy-img"
                                 src="<?=CKrayt_furniture::getSrcBase64Img()?>"
                                 data-src="<?= $file['src'] ?>"
                                 width="<?= $file["width"] ?>" height="<?= $file["height"] ?>"
                                 alt="<?= $productTitle ?>" title="<?= $productTitle ?>">
                        </picture>
                    </span>
                    <?
                }

                ?>
                <span class="product-item-image-slider-control-container" id="<?= $itemIds['PICT_SLIDER'] ?>_indicator"
                    <?= ($showSlider ? '' : 'style="display: none;"') ?>>
			<?
            if ($showSlider) {
                foreach ($morePhoto as $key => $photo) {
                    ?>
                    <span class="product-item-image-slider-control<?= ($key == 0 ? ' active' : '') ?>"
                          data-go-to="<?= $key ?>"></span>
                    <?
                }
            }
            ?>
		</span>
                <?
                if ($arParams['SLIDER_PROGRESS'] === 'Y') {
                    ?>
                    <span class="product-item-image-slider-progress-bar-container">
				<span class="product-item-image-slider-progress-bar" id="<?= $itemIds['PICT_SLIDER'] ?>_progress_bar"
                      style="width: 0;"></span>
			</span>
                    <?
                }
                ?>
                    <? if ($itemHasDetailUrl): ?>
            </a>
        <? else: ?>
            </span>
        <? endif; ?>

            <div class="product_card-flags <?= $labelPositionClass ?>" id="<?= $itemIds['STICKER_ID'] ?>"
                <?=(!$item['LABEL'] ? 'style="display: none;"' : '' )?>>
                <?
                if ($item['LABEL']) {
                    ?>
                    <?
                    if (!empty($item['LABEL_ARRAY_VALUE'])) {
                        foreach ($item['LABEL_ARRAY_VALUE'] as $code => $value) {
                            ?>
                            <div class="flag-item <?= strtolower($code); ?><?= (!isset($item['LABEL_PROP_MOBILE'][$code]) ? ' hidden-xs' : '') ?>">
                                <span title="<?= $value ?>"><?= $value ?></span>
                            </div>
                            <?
                        }
                    }
                    ?>
                    <?
                }
                ?>
            </div>

            <div id="<?=$itemIds['BTN_FAST_VIEW']?>" class="fast_view"  data-href="<?= $item['DETAIL_PAGE_URL'] ?>">
                <span class="header-title-search-icon"></span>
            </div>
        </div>

        <div class="product_item_title">
            <? if ($itemHasDetailUrl): ?>
            <a href="<?= $item['DETAIL_PAGE_URL'] ?>" title="<?= $productTitle ?>">
                <? endif; ?>
                <div class="name"><?= $productTitle ?></div>
                <? if ($itemHasDetailUrl): ?>
            </a>
        <? endif; ?>
        </div>

        <div class="product_item_buy_box">
            <div class="row align-items-end">
                <div class="col-md col-12 price-block-col">
                    <div class="product_item__price" data-entity="price-block">
                        <?if($item['IS_NABOR']):?>
                            <?
                            if (!empty($price)) {?>
                                <span id="<?= $itemIds['PRICE'] ?>"><?=Loc::getMessage("K_BCI_TPL_MESS_PRICE_SIMPLE_MODE",['#PRICE#' => $price['PRINT_RATIO_PRICE']]); ?></span>
                                <div class="price-unit">
                                    <?= Loc::getMessage('K_TITLE_MEASURE'); ?> <span
                                            id="<?= $itemIds['QUANTITY_MEASURE'] ?>"><?
                                        echo $measureRatio . ' ' . $actualItem['ITEM_MEASURE']['TITLE']; ?></span>
                                </div>
                            <? }
                            else{?>
                                <span id="<?= $itemIds['PRICE'] ?>" class="not_specified"><?=getMessage('K_NO_PRICE');?>
                                        </span>
                            <?}?>
                        <?else:?>
                            <?
                            if ($arParams['SHOW_OLD_PRICE'] === 'Y') {
                                ?>
                                <div class="old_price product-item-price-old">
                                    <span <?= ($price['RATIO_PRICE'] >= $price['RATIO_BASE_PRICE'] ? 'style="display: none;"' : '') ?> id="<?= $itemIds['PRICE_OLD'] ?>"><?= $price['PRINT_RATIO_BASE_PRICE'] ?></span>
                                </div>
                                <?
                            }
                            ?>
                            <div class="price product-item-price-current">Цена<?=($item['IBLOCK_ID'] == 45)? '': ' от'?>
                                <?
                                if (!empty($price)) {
                                    if ($arParams['PRODUCT_DISPLAY_MODE'] === 'N' && $haveOffers) {
                                        ?>
                                        <span id="<?= $itemIds['PRICE'] ?>">
                                    <? echo Loc::getMessage(
                                        'K_BCI_TPL_MESS_PRICE_SIMPLE_MODE',
                                        array(
                                            '#PRICE#' => $price['PRINT_RATIO_PRICE'],
                                            '#VALUE#' => $measureRatio,
                                            '#UNIT#' => $minOffer['ITEM_MEASURE']['TITLE']
                                        )
                                    ); ?>
                                </span>
                                        <div class="price-unit">
                                        </div>
                                        <?
                                    } else {
                                        ?>
                                        <span id="<?= $itemIds['PRICE'] ?>"><? echo $price['PRINT_RATIO_PRICE']; ?></span>
                                        <div class="price-unit">
                                        <?= Loc::getMessage('K_TITLE_MEASURE'); ?> <span
                                                id="<?= $itemIds['QUANTITY_MEASURE'] ?>"><?
                                            echo $measureRatio . ' ' . $actualItem['ITEM_MEASURE']['TITLE']; ?></span>
                                        </div><?
                                    }
                                }
                                else{?>
                                    <span id="<?= $itemIds['PRICE'] ?>" class="not_specified"><?=getMessage('K_NO_PRICE');?>
                                        </span>
                                <?}
                                ?>
                            </div>
                        <?endif;?>

                    </div>
                </div>
                <div class="col-md-auto col-12 sale-block-col">
                    <?
                    if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y') {
                        ?>
                        <div class="product-item-label-ring"
                             id="<?= $itemIds['DSC_PERC'] ?>"
                            <?= ($price['PERCENT'] > 0 ? '' : 'style="display: none;"') ?>>
                            <span><?= -$price['PERCENT'] ?>%</span>
                        </div>
                        <?
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="product_item__cart product_item__cart-<?= $item['ID']; ?> product-item-info-container product-item-info-container_scu product-item-hidden" data-measure="<?= $item['ITEM_MEASURE']['TITLE'] ?>" data-entity="buttons-block">

        <?
        if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y' && $haveOffers && !empty($item['OFFERS_PROP'])) {
            ?>
            <div class="product-item-info-container" id="<?= $itemIds['PROP_DIV'] ?>">
                <?
                foreach ($arParams['SKU_PROPS'] as $skuProperty) {
                    $propertyId = $skuProperty['ID'];
                    $skuProperty['NAME'] = htmlspecialcharsbx($skuProperty['NAME']);
                    if (!isset($item['SKU_TREE_VALUES'][$propertyId]))
                        continue;
                    ?>
                    <div class="product_item_sku" data-entity="sku-block">
                        <div class="product-item-scu-container" data-entity="sku-line-block">
                            <div class="product-item-scu-block">
                                <div data-entity="select-sku-wrp" class="product-item-scu-list<?
                                if (true || count($skuProperty['VALUES']) > 5){
                                ?> wrapper-select-block" id="<?= $item_scu ?><?
                                } ?>">
                                    <div class="current-img-scu"></div>
                                    <span data-entity="current-sku-val" class="select-val" ><?=Loc::getMessage('K_SKU_SELECT')?> <?=strtolower($skuProperty['NAME']) ?>:</span>
                                    <ul class="product-item-scu-item-list<?
                                    if (true || count($skuProperty['VALUES']) > 5) {
                                        ?> select-block<?
                                    } ?>">
                                        <?
                                        foreach ($skuProperty['VALUES'] as $value) {
                                            if (!isset($item['SKU_TREE_VALUES'][$propertyId][$value['ID']]))
                                                continue;

                                            $value['NAME'] = htmlspecialcharsbx($value['NAME']);

                                            if ($skuProperty['SHOW_MODE'] === 'PICT') {
                                                ?>
                                                <li data-is-pict="1" class="product-item-scu-item-color-container"
                                                    title="<?= $value['NAME'] ?>"
                                                    data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                    data-onevalue="<?= $value['ID'] ?>">
                                                    <div class="product-item-scu-item-color-block product-item-scu-item">
                                                        <div  class="product-item-scu-item-color select-item"
                                                              title="<?= $value['NAME'] ?>"
                                                              style="background-image: url('<?= $value['PICT']['SRC'] ?>');"></div>
                                                        <div class="name_scu"><?= $value['NAME'] ?></div>
                                                    </div>
                                                </li>
                                                <?
                                            } else {
                                                ?>
                                                <li class="product-item-scu-item-text-container"
                                                    title="<?= $value['NAME'] ?>"
                                                    data-treevalue="<?= $propertyId ?>_<?= $value['ID'] ?>"
                                                    data-onevalue="<?= $value['ID'] ?>">
                                                    <div class="product-item-scu-item-text-block product-item-scu-item">
                                                        <div class="product-item-scu-item-text select-item"><?= $value['NAME'] ?></div>
                                                    </div>
                                                </li>
                                                <?
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?
                }
                ?>
            </div>
            <?
            foreach ($arParams['SKU_PROPS'] as $skuProperty) {
                if (!isset($item['OFFERS_PROP'][$skuProperty['CODE']]))
                    continue;

                $skuProps[] = array(
                    'ID' => $skuProperty['ID'],
                    'SHOW_MODE' => $skuProperty['SHOW_MODE'],
                    'VALUES' => $skuProperty['VALUES'],
                    'VALUES_COUNT' => $skuProperty['VALUES_COUNT']
                );
            }

            unset($skuProperty, $value);

            if ($item['OFFERS_PROPS_DISPLAY']) {
                foreach ($item['JS_OFFERS'] as $keyOffer => $jsOffer) {
                    $strProps = '';

                    if (!empty($jsOffer['DISPLAY_PROPERTIES'])) {
                        foreach ($jsOffer['DISPLAY_PROPERTIES'] as $displayProperty) {
                            $strProps .= '<dt>' . $displayProperty['NAME'] . '</dt><dd>'
                                . (is_array($displayProperty['VALUE'])
                                    ? implode(' / ', $displayProperty['VALUE'])
                                    : $displayProperty['VALUE'])
                                . '</dd>';
                        }
                    }

                    $item['JS_OFFERS'][$keyOffer]['DISPLAY_PROPERTIES'] = $strProps;
                }
                unset($jsOffer, $strProps);
            }
        }
        ?>

        <div class="row justify-content-between align-items-center">
            <div class="col-auto pr-0">
                <?
                if (!$haveOffers) {

                    if($item['IS_NABOR']):
                        ?>

                        <div class="product-item-button-container">
                            <a class="btn btn-primary offers-item-link" href="<?= $item['DETAIL_PAGE_URL'] ?>">
                                <span><?= $arParams['MESS_BTN_DETAIL'] ?></span>
                            </a>
                        </div>
                    <?
                    else:

                        if ($actualItem['CAN_BUY']) {
                            ?>

                            <? if ($item['IBLOCK_ID'] == 45) { ?>
                                <div class="product-item-button-container" id="<?= $itemIds['BASKET_ACTIONS'] ?>">
                                    <button data-id="<?= $item['ID'] ?>" data-tkan="<?= $minPriceEl['ID'] ?>"
                                            class="basket_icon btn-primary btn-buy"
                                            id="<?= $itemIds['BUY_LINK'] ?>"
                                            rel="nofollow">
                                        <?= ($arParams['ADD_TO_BASKET_ACTION'] === 'BUY' ? $arParams['MESS_BTN_BUY'] : $arParams['MESS_BTN_ADD_TO_BASKET']) ?>
                                    </button>
                                </div>
                                <?
                                if ($arParams['USE_PRODUCT_QUANTITY']) {
                                    ?>
                                    <div class="product-item-quantity-block" data-entity="quantity-block">
                                        <div class="product-item-amount">
                                            <div class="product-item-amount-field-container">
                                                <span class="product-item-amount-field-btn-minus no-select"
                                                      id="<?= $itemIds['QUANTITY_DOWN'] ?>"></span>
                                                <span class="count_input">
                                                    <input class="product-item-amount-field"
                                                           id="<?= $itemIds['QUANTITY'] ?>" type="text"
                                                           name="<?= $arParams['PRODUCT_QUANTITY_VARIABLE'] ?>"
                                                           data-min="<?= $measureRatio ?>"
                                                           value="<?= $measureRatio ?>">
                                                    <span style="display: none;"
                                                          id="<?= $itemIds['QUANTITY_MEASURE'] ?>_f"><?= $actualItem['ITEM_MEASURE']['TITLE'] ?></span>
                                                </span>
                                                <span class="product-item-amount-field-btn-plus no-select"
                                                      id="<?= $itemIds['QUANTITY_UP'] ?>"></span>
                                                <span class="product-item-amount-description-container"
                                                      style="display: none;">
                                        <span id="<?= $itemIds['QUANTITY_MEASURE'] ?>">
                                            <?= $actualItem['ITEM_MEASURE']['TITLE'] ?>
                                        </span>
                                        <span id="<?= $itemIds['PRICE_TOTAL'] ?>"></span>
                                    </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?
                                }
                                ?>
                            <? } else { ?>
                                <div class="product-item-button-container" style="text-align:left">
                                    <a href="<?= $item['DETAIL_PAGE_URL'] ?>"
                                       class="basket_icon btn-primary btn-buy"
                                     >
                                        <?= Loc::getMessage("DETAIL_PAGE_TITLE"); ?>
                                    </a>
                                </div>

                                <?
                            //}
                    }

                        } else {
                            ?>
                            <div class="product-item-button-container">
                                <?
                                if ($showSubscribe) {
                                    $APPLICATION->IncludeComponent(
                                        'bitrix:catalog.product.subscribe',
                                        'furniture',
                                        array(
                                            'PRODUCT_ID' => $actualItem['ID'],
                                            'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                            'BUTTON_CLASS' => 'btn btn-primary ' . $buttonSizeClass,
                                            'DEFAULT_DISPLAY' => true,
                                            'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                        ),
                                        $component,
                                        array('HIDE_ICONS' => 'Y')
                                    );
                                }else{
                                    ?>
                                    <a class="basket_icon btn btn-not-avaliable"
                                       id="<?= $itemIds['NOT_AVAILABLE_MESS'] ?>" href="javascript:void(0)"
                                       rel="nofollow">
                                        <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                                    </a>
                                <?}?>
                            </div>
                            <?
                        }
                    endif;
                } else {

                    if ($arParams['PRODUCT_DISPLAY_MODE'] === 'Y') {
                        ?>
                        <div class="product-item-button-container">
                            <?
                            if ($showSubscribe) {
                                $APPLICATION->IncludeComponent(
                                    'bitrix:catalog.product.subscribe',
                                    'furniture',
                                    array(
                                        'PRODUCT_ID' => $item['ID'],
                                        'BUTTON_ID' => $itemIds['SUBSCRIBE_LINK'],
                                        'BUTTON_CLASS' => 'btn btn-primary ' . $buttonSizeClass,
                                        'DEFAULT_DISPLAY' => !$actualItem['CAN_BUY'],
                                        'MESS_BTN_SUBSCRIBE' => $arParams['~MESS_BTN_SUBSCRIBE'],
                                    ),
                                    $component,
                                    array('HIDE_ICONS' => 'Y')
                                );
                            }
                            ?>
                            <button class="btn btn-link"
                                    id="<?= $itemIds['NOT_AVAILABLE_MESS'] ?>" href="javascript:void(0)"
                                    rel="nofollow"
                                <?= ($actualItem['CAN_BUY'] ? 'style="display: none;"' : '') ?>>
                                <?= $arParams['MESS_NOT_AVAILABLE'] ?>
                            </button>
                            <div id="<?= $itemIds['BASKET_ACTIONS'] ?>" <?= ($actualItem['CAN_BUY'] ? '' : 'style="display: none;"') ?>>
                                <button data-id="<?=$item['ID']?>" data-tkan="<?=$minPriceEl['ID']?>" class="basket_icon btn-primary btn-buy temp1" id="<?= $itemIds['BUY_LINK'] ?>"
                                        rel="nofollow">
                                    <?= ($arParams['ADD_TO_BASKET_ACTION'] === 'BUY' ? $arParams['MESS_BTN_BUY'] : $arParams['MESS_BTN_ADD_TO_BASKET']) ?>
                                </button>
                            </div>

                        </div>
                        <?
                        if ($arParams['USE_PRODUCT_QUANTITY']) {
                            ?>
                            <div class="product-item-quantity-block" data-entity="quantity-block">
                                <div class="product-item-amount">
                                    <div class="product-item-amount-field-container">
                                                <span class="product-item-amount-field-btn-minus no-select"
                                                      id="<?= $itemIds['QUANTITY_DOWN'] ?>"></span>
                                        <span class="count_input">
                                                    <input class="product-item-amount-field"
                                                           id="<?= $itemIds['QUANTITY'] ?>" type="text"
                                                           name="<?= $arParams['PRODUCT_QUANTITY_VARIABLE'] ?>"
                                                           data-min="<?= $measureRatio ?>"
                                                           value="<?= $measureRatio ?>">
											            <span style="display: none;"
                                                              id="<?= $itemIds['QUANTITY_MEASURE'] ?>_f"><?= $actualItem['ITEM_MEASURE']['TITLE'] ?></span>
                                                </span>
                                        <span class="product-item-amount-field-btn-plus no-select"
                                              id="<?= $itemIds['QUANTITY_UP'] ?>"></span>
                                        <span class="product-item-amount-description-container"
                                              style="display: none;">
											<span id="<?= $itemIds['PRICE_TOTAL'] ?>"></span>
										</span>
                                    </div>
                                </div>
                            </div>
                            <?
                        }
                    } else {
                        ?>
                        <div class="product-item-button-container">
                            <a class="btn btn-primary offers-item-link" href="<?= $item['DETAIL_PAGE_URL'] ?>">
                                <span><?= $arParams['MESS_BTN_DETAIL'] ?></span>
                            </a>
                        </div>
                        <?
                    }
                }
                ?>
            </div>
            <div class="col-auto pl-0">
                <div class="product-item-icon-wrapper">
                    <div class="product-item-icon product-item-icon-favour to_favorites" data-cookieid="<?= $item['ID']; ?>">
                        <svg width="24" height="24" viewBox="0 0 24 24" class="icon-heart" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.9847 8.4199C22.9787 8.34318 22.9719 8.28438 22.9658 8.244C22.6581 4.7587 20.1011 2 16.7826 2C14.8601 2 13.1032 2.90976 11.9528 4.38461C10.8293 2.89984 9.13933 2 7.22699 2C3.91981 2 1.36871 4.74001 1.04024 8.2638C1.03393 8.30487 1.02757 8.35486 1.02177 8.41367C0.965632 8.98297 1.01232 9.73733 1.22928 10.6564C1.69026 12.6093 2.76822 14.3879 4.28861 15.7661L11.3686 21.991C11.7134 22.2942 12.2295 22.2953 12.5756 21.9936L19.7075 15.779C21.3885 14.0296 22.3875 12.4558 22.7837 10.6424C22.9824 9.7317 23.0287 8.98229 22.9847 8.4199ZM20.9932 10.2515C20.6816 11.6778 19.8527 12.9835 18.4438 14.4542L11.9766 20.0852L5.5091 14.399C4.26855 13.2743 3.38693 11.8196 3.01293 10.2354C2.84314 9.51607 2.80903 8.96463 2.84958 8.55378L2.86251 8.4616C3.09824 5.80801 4.92931 3.8327 7.22699 3.8327C8.93753 3.8327 10.3928 4.87592 11.1001 6.55141C11.4153 7.29803 12.4733 7.29803 12.7885 6.55141C13.4816 4.90951 15.0401 3.8327 16.7826 3.8327C19.0804 3.8327 20.9114 5.80814 21.1471 8.46251C21.1534 8.51585 21.1551 8.53063 21.1576 8.56272C21.1879 8.95037 21.1527 9.52037 20.9932 10.2515Z" fill="#5262A6"/>
                        </svg>
                        <svg width="24" height="24" viewBox="0 0 24 24"  class="active-svg-card" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.9847 8.4199C22.9787 8.34318 22.9719 8.28438 22.9658 8.244C22.6581 4.7587 20.1011 2 16.7826 2C14.8601 2 13.1032 2.90976 11.9528 4.38461C10.8293 2.89984 9.13933 2 7.22699 2C3.91981 2 1.36871 4.74001 1.04024 8.2638C1.03393 8.30487 1.02757 8.35486 1.02177 8.41367C0.965632 8.98298 1.01232 9.73733 1.22928 10.6564C1.69026 12.6093 2.76822 14.3879 4.28861 15.7661L11.3686 21.991C11.7134 22.2942 12.2295 22.2953 12.5756 21.9936L19.7075 15.779C21.3885 14.0296 22.3875 12.4558 22.7837 10.6424C22.9824 9.7317 23.0287 8.98229 22.9847 8.4199ZM20.9932 10.2515C20.6816 11.6778 19.8527 12.9835 18.4438 14.4542L11.9766 20.0852L5.5091 14.399C4.26855 13.2743 3.38693 11.8196 3.01293 10.2354C2.84314 9.51607 2.80903 8.96463 2.84958 8.55378L2.86251 8.4616C3.09824 5.80801 4.92931 3.8327 7.22699 3.8327C8.93753 3.8327 10.3928 4.87592 11.1001 6.55141C11.4153 7.29803 12.4733 7.29803 12.7885 6.55141C13.4816 4.90951 15.0401 3.8327 16.7826 3.8327C19.0804 3.8327 20.9114 5.80814 21.1471 8.46251C21.1534 8.51585 21.1551 8.53063 21.1576 8.56272C21.1879 8.95037 21.1527 9.52037 20.9932 10.2515Z" fill="#5262A6"/>
                            <circle cx="8.14998" cy="9.14998" r="6.05" fill="#5262A6"/>
                            <circle cx="15.85" cy="9.14998" r="6.05" fill="#5262A6"/>
                            <path d="M18.6 13.55C18.6 16.8913 15.3413 20.15 12 20.15C8.6587 20.15 5.40002 17.4413 5.40002 14.1C5.40002 10.7587 9.2087 7.5 12.55 7.5C15.8913 7.5 18.6 10.2087 18.6 13.55Z" fill="#5262A6"/>
                        </svg>
                    </div>
                    <div class="product-item-icon product-item-icon-compare add_compare" data-id="<?=$item['ID']?>" id="compare_item_<?=$item['ID']?>">
                        <svg class="active" xmlns="http://www.w3.org/2000/svg" width="12" height="18" viewBox="0 0 12 18" fill="none">
                            <rect y="10" width="2" height="8" rx="1" fill="#606DA6"/>
                            <rect x="5" y="5" width="2" height="13" rx="1" fill="#606DA6"/>
                            <rect x="10" width="2" height="18" rx="1" fill="#606DA6"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?
    if (
        $arParams['DISPLAY_COMPARE']
        && (!$haveOffers || $arParams['PRODUCT_DISPLAY_MODE'] === 'Y')
    ) {
        ?>
        <div style="display: none;" class="product-item-compare-container">
            <div class="product-item-compare">
                <div class="checkbox">
                    <label id="<?= $itemIds['COMPARE_LINK'] ?>">
                        <input type="checkbox" data-entity="compare-checkbox">
                        <span data-entity="compare-title"><?= $arParams['MESS_BTN_COMPARE'] ?></span>
                    </label>
                </div>
            </div>
        </div>
        <?
    }
    ?>
</div>

<script>

</script>
