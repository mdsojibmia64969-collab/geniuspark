<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $mobileColumns
 * @var array $arParams
 * @var string $templateFolder
 */

$usePriceInAdditionalColumn = in_array('PRICE', $arParams['COLUMNS_LIST']) && $arParams['PRICE_DISPLAY_MODE'] === 'Y';
$useSumColumn = in_array('SUM', $arParams['COLUMNS_LIST']);
$useActionColumn = in_array('DELETE', $arParams['COLUMNS_LIST']);

$restoreColSpan = 2 + $usePriceInAdditionalColumn + $useSumColumn + $useActionColumn;

$positionClassMap = array(
	'left' => 'basket-item-label-left',
	'center' => 'basket-item-label-center',
	'right' => 'basket-item-label-right',
	'bottom' => 'basket-item-label-bottom',
	'middle' => 'basket-item-label-middle',
	'top' => 'basket-item-label-top'
);

$discountPositionClass = '';
if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y' && !empty($arParams['DISCOUNT_PERCENT_POSITION']))
{
	foreach (explode('-', $arParams['DISCOUNT_PERCENT_POSITION']) as $pos)
	{
		$discountPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
	}
}

$labelPositionClass = '';
if (!empty($arParams['LABEL_PROP_POSITION']))
{
	foreach (explode('-', $arParams['LABEL_PROP_POSITION']) as $pos)
	{
		$labelPositionClass .= isset($positionClassMap[$pos]) ? ' '.$positionClassMap[$pos] : '';
	}
}


?>
<script id="basket-item-template" type="text/html">
	<tr class="basket-items-list-item-container{{#SHOW_RESTORE}} basket-items-list-item-container-expend{{/SHOW_RESTORE}} {{#IS_BUILD_PRICE_ROW}}basket-items-list-item-build-price{{/IS_BUILD_PRICE_ROW}}"
        id="basket-item-{{ID}}" data-entity="basket-item" data-id-buld="{{ID_BUILD}}" data-id="{{ID}}">
            {{#SHOW_RESTORE}}
                <td class="basket-items-list-item-notification" colspan="<?=$restoreColSpan?>">
                    <div class="basket-items-list-item-notification-inner basket-items-list-item-notification-removed" id="basket-item-height-aligner-{{ID}}">
                        {{#SHOW_LOADING}}
                            <div class="basket-items-list-item-overlay"></div>
                        {{/SHOW_LOADING}}
                        <div class="basket-items-list-item-removed-container">
                            <div>
                                <?=Loc::getMessage('SBB_GOOD_CAP')?> <strong>{{NAME}}</strong> <?=Loc::getMessage('SBB_BASKET_ITEM_DELETED')?>.
                            </div>
                            <div class="basket-items-list-item-removed-block">
                                <a href="javascript:void(0)" data-entity="basket-item-restore-button">
                                    <?=Loc::getMessage('SBB_BASKET_ITEM_RESTORE')?>
                                </a>
                                <span class="basket-items-list-item-clear-btn" data-entity="basket-item-close-restore-button"></span>
                            </div>
                        </div>
                    </div>
                </td>
            {{/SHOW_RESTORE}}
            {{^SHOW_RESTORE}}
                <td class="basket-items-list-item-descriptions">
                    <div class="{{#IS_BUILD_PRICE_ROW}}is-build {{/IS_BUILD_PRICE_ROW}}basket-items-list-item-descriptions-inner" id="basket-item-height-aligner-{{ID}}">

                        <?
                        if (in_array('PREVIEW_PICTURE', $arParams['COLUMNS_LIST']))
                        {
                            ?>
                                {{#DETAIL_PAGE_URL}}
                                    <a href="{{DETAIL_PAGE_URL}}" class="basket-item-image-link">
                                {{/DETAIL_PAGE_URL}}
                      <div class="basket-item-block-image<?=(!isset($mobileColumns['PREVIEW_PICTURE']) ? '  ' : '')?>">

                                <img class="basket-item-image" alt="{{NAME}}"
                                    src="{{{IMAGE_URL}}}{{^IMAGE_URL}}<?=$templateFolder?>/images/no_photo.png{{/IMAGE_URL}}">

                                {{#SHOW_LABEL}}
                                    <div class="basket-item-label-text basket-item-label-big <?=$labelPositionClass?>">
                                        {{#LABEL_VALUES}}
                                            <div{{#HIDE_MOBILE}} class=" "{{/HIDE_MOBILE}}>
                                                <span title="{{NAME}}">{{NAME}}</span>
                                            </div>
                                        {{/LABEL_VALUES}}
                                    </div>
                                {{/SHOW_LABEL}}

                                <?
                                if ($arParams['SHOW_DISCOUNT_PERCENT'] === 'Y')
                                {
                                    ?>
                                    {{#DISCOUNT_PRICE_PERCENT}}
                                        <div class="basket-item-label-ring basket-item-label-small <?=$discountPositionClass?>">
                                            -{{DISCOUNT_PRICE_PERCENT_FORMATED}}
                                        </div>
                                    {{/DISCOUNT_PRICE_PERCENT}}
                                    <?
                                }
                                ?>

                    </div>
                                {{#DETAIL_PAGE_URL}}
                                    </a>
                                {{/DETAIL_PAGE_URL}}
                            <?
                        }
                        ?>
                    {{#COLUMN_LIST}}
                    {{#IS_IMAGE}}
                    <div class="basket-item-property-custom basket-item-property-custom-photo
                                                            {{#HIDE_MOBILE}} {{/HIDE_MOBILE}}"
                         data-entity="basket-item-property">
                        <div class="basket-item-property-custom-value">
                            {{#VALUE}}
                            <span>
                                <img class="basket-item-custom-block-photo-item"
                                     src="{{{IMAGE_SRC}}}" data-image-index="{{INDEX}}"
                                     data-column-property-code="{{CODE}}">
                            </span>
                            {{/VALUE}}
                        </div>
                    </div>
                    {{/IS_IMAGE}}
                    {{/COLUMN_LIST}}
                        <div class="basket-item-block-info">
                            <?
                            if (isset($mobileColumns['DELETE']))
                            {
                                ?>
                                <span class="basket-item-actions-remove" style="display: none;" data-entity="basket-item-delete"></span>
                                <?
                            }
                            ?>
                                <h2 class="basket-item-info-name">
                                    {{#DETAIL_PAGE_URL}}
                                    <a href="{{DETAIL_PAGE_URL}}" class="basket-item-info-name-link">
                                        {{/DETAIL_PAGE_URL}}

                                        <span data-entity="basket-item-name">{{NAME}}</span>

                                        {{#DETAIL_PAGE_URL}}
                                    </a>
                                    {{/DETAIL_PAGE_URL}}
                                </h2>
                            {{#COLUMN_LIST}}
                                {{#IS_TEXT}}
                                <div class="basket-item-property-custom basket-item-property-custom-text
                                                                {{#HIDE_MOBILE}} {{/HIDE_MOBILE}}"
                                     data-entity="basket-item-property">
                                    <div class="basket-item-property-custom-name">{{NAME}}</div>
                                    <div class="basket-item-property-custom-value"
                                         data-column-property-code="{{CODE}}"
                                         data-entity="basket-item-property-column-value">
                                        {{VALUE}}
                                    </div>
                                </div>
                                {{/IS_TEXT}}
                            {{/COLUMN_LIST}}
                            {{#NOT_AVAILABLE}}
                                <div class="basket-items-list-item-warning-container">
                                    <div class="alert alert-warning text-center">
                                        <?=Loc::getMessage('SBB_BASKET_ITEM_NOT_AVAILABLE')?>.
                                    </div>
                                </div>
                            {{/NOT_AVAILABLE}}
                            {{#DELAYED}}
                                {{^IS_BUILD_PRICE_ROW}}
                                    <div class="basket-items-list-item-warning-container">
                                        <div class="alert alert-warning text-center">
                                            <?=Loc::getMessage('SBB_BASKET_ITEM_DELAYED')?>.
                                            <a href="javascript:void(0)" data-entity="basket-item-remove-delayed">
                                                <?=Loc::getMessage('SBB_BASKET_ITEM_REMOVE_DELAYED')?>
                                            </a>
                                        </div>
                                    </div>
                                {{/IS_BUILD_PRICE_ROW}}
                            {{/DELAYED}}
                            {{#WARNINGS.length}}
                                <div class="basket-items-list-item-warning-container">
                                    <div class="alert alert-warning alert-dismissable" data-entity="basket-item-warning-node">
                                        <span class="close" data-entity="basket-item-warning-close">&times;</span>
                                            {{#WARNINGS}}
                                                <div data-entity="basket-item-warning-text">{{{.}}}</div>
                                            {{/WARNINGS}}
                                    </div>
                                </div>
                            {{/WARNINGS.length}}
                            <div class="basket-item-block-properties">
                                {{#IS_BUILD_PRICE_ROW}}
                                    <div class="build-price-wrp" style="display: flex;">
                                        <div class="btn-wrap">
                                            <div data-entity="build-price-action" class="build-price-btn {{ACTIVE}}">
                                                <button data-entity="build-price-btn " class="{{ACTIVE}}">
                                                </button>
                                            </div>
                                        </div>
                                        {{#BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
                                        <div class="popupBtnPrice">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="8" cy="8" r="8" fill="#999DB4"></circle>
                                                <path d="M7.22 9.68C7.22 9.32 7.3 9.02333 7.46 8.79C7.62667 8.55 7.86667 8.29 8.18 8.01C8.42 7.79667 8.59667 7.61333 8.71 7.46C8.83 7.3 8.89 7.12 8.89 6.92C8.89 6.64 8.77667 6.41333 8.55 6.24C8.32333 6.06667 8.02 5.98 7.64 5.98C6.92 5.98 6.37667 6.23667 6.01 6.75L5.04 6.12C5.32667 5.72667 5.69667 5.42667 6.15 5.22C6.60333 5.00667 7.13667 4.9 7.75 4.9C8.49667 4.9 9.09 5.06333 9.53 5.39C9.97667 5.71 10.2 6.15333 10.2 6.72C10.2 6.99333 10.1533 7.23333 10.06 7.44C9.97333 7.64667 9.86667 7.82333 9.74 7.97C9.61333 8.11 9.44667 8.27333 9.24 8.46C8.98667 8.68667 8.79667 8.88667 8.67 9.06C8.55 9.23333 8.49 9.44 8.49 9.68H7.22ZM7.86 12.07C7.62667 12.07 7.43333 11.9967 7.28 11.85C7.13333 11.6967 7.06 11.51 7.06 11.29C7.06 11.07 7.13333 10.8867 7.28 10.74C7.43333 10.5933 7.62667 10.52 7.86 10.52C8.08667 10.52 8.27333 10.5933 8.42 10.74C8.57333 10.8867 8.65 11.07 8.65 11.29C8.65 11.51 8.57333 11.6967 8.42 11.85C8.27333 11.9967 8.08667 12.07 7.86 12.07Z" fill="white"></path>
                                            </svg>
                                            <div class="popupBuildPrice">
                                                {{BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
                                            </div>
                                        </div>
                                        {{/BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
                                    </div>
                                    {{/IS_BUILD_PRICE_ROW}}
                                <?
                                if (!empty($arParams['PRODUCT_BLOCKS_ORDER']))
                                {
                                    foreach ($arParams['PRODUCT_BLOCKS_ORDER'] as $blockName)
                                    {

                                        switch (trim((string)$blockName))
                                        {
                                            case 'props':
                                                if (in_array('PROPS', $arParams['COLUMNS_LIST']))
                                                {
                                                    ?>
                                                    {{#PROPS}}
                                                        <div class="basket-item-property<?=(!isset($mobileColumns['PROPS']) ? ' ' : '')?>">
                                                            <div class="basket-item-property-name">
                                                                {{{NAME}}}
                                                            </div>
                                                            <div class="basket-item-property-value" data-entity="basket-item-property-value" data-property-code="{{CODE}}">{{{VALUE}}}</div>
                                                        </div>
                                                    {{/PROPS}}
                                                    <?
                                                }

                                                break;
                                            case 'sku':
                                                ?>
                                                {{#SKU_BLOCK_LIST}}
                                                    {{#IS_IMAGE}}
                                                        <div class="basket-item-property basket-item-property-scu-image"
                                                            data-entity="basket-item-sku-block">
                                                            <div class="basket-item-property-name">{{NAME}}</div>
                                                            <div class="basket-item-property-value">
                                                                <ul class="basket-item-scu-list">
                                                                    {{#SKU_VALUES_LIST}}
                                                                        <li class="basket-item-scu-item{{#SELECTED}} selected{{/SELECTED}}
                                                                            {{#NOT_AVAILABLE_OFFER}} not-available{{/NOT_AVAILABLE_OFFER}}"
                                                                            title="{{NAME}}"
                                                                            data-entity="basket-item-sku-field"
                                                                            data-initial="{{#SELECTED}}true{{/SELECTED}}{{^SELECTED}}false{{/SELECTED}}"
                                                                            data-value-id="{{VALUE_ID}}"
                                                                            data-sku-name="{{NAME}}"
                                                                            data-property="{{PROP_CODE}}">
                                                                                    <span class="basket-item-scu-item-inner"
                                                                                        style="background-image: url({{PICT}});"></span>
                                                                        </li>
                                                                    {{/SKU_VALUES_LIST}}
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    {{/IS_IMAGE}}

                                                    {{^IS_IMAGE}}
                                                        <div class="basket-item-property basket-item-property-scu-text"
                                                            data-entity="basket-item-sku-block">
                                                            <div class="basket-item-property-name">{{NAME}}</div>
                                                            <div class="basket-item-property-value">
                                                                <ul class="basket-item-scu-list">
                                                                    {{#SKU_VALUES_LIST}}
                                                                        <li class="basket-item-scu-item{{#SELECTED}} selected{{/SELECTED}}
                                                                            {{#NOT_AVAILABLE_OFFER}} not-available{{/NOT_AVAILABLE_OFFER}}"
                                                                            title="{{NAME}}"
                                                                            data-entity="basket-item-sku-field"
                                                                            data-initial="{{#SELECTED}}true{{/SELECTED}}{{^SELECTED}}false{{/SELECTED}}"
                                                                            data-value-id="{{VALUE_ID}}"
                                                                            data-sku-name="{{NAME}}"
                                                                            data-property="{{PROP_CODE}}">
                                                                            <span class="basket-item-scu-item-inner">{{NAME}}</span>
                                                                        </li>
                                                                    {{/SKU_VALUES_LIST}}
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    {{/IS_IMAGE}}
                                                {{/SKU_BLOCK_LIST}}

                                                {{#HAS_SIMILAR_ITEMS}}
                                                    <div class="basket-items-list-item-double" data-entity="basket-item-sku-notification">
                                                        <div class="alert alert-info alert-dismissable text-center">
                                                            {{#USE_FILTER}}
                                                                <a href="javascript:void(0)"
                                                                    class="basket-items-list-item-double-anchor"
                                                                    data-entity="basket-item-show-similar-link">
                                                            {{/USE_FILTER}}
                                                            <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P1')?>{{#USE_FILTER}}</a>{{/USE_FILTER}}
                                                            <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P2')?>
                                                            {{SIMILAR_ITEMS_QUANTITY}} {{MEASURE_TEXT}}
                                                            <br>
                                                            <a href="javascript:void(0)" class="basket-items-list-item-double-anchor"
                                                                data-entity="basket-item-merge-sku-link">
                                                                <?=Loc::getMessage('SBB_BASKET_ITEM_SIMILAR_P3')?>
                                                                {{TOTAL_SIMILAR_ITEMS_QUANTITY}} {{MEASURE_TEXT}}?
                                                            </a>
                                                        </div>
                                                    </div>
                                                {{/HAS_SIMILAR_ITEMS}}
                                                <?
                                                break;
                                            case 'columns':
                                                ?>
                                                {{#COLUMN_LIST}}
                                                    {{#IS_IMAGE}}
                                                        <div class="basket-item-property-custom basket-item-property-custom-photo
                                                            {{#HIDE_MOBILE}} {{/HIDE_MOBILE}}"
                                                            data-entity="basket-item-property">
                                                        </div>
                                                    {{/IS_IMAGE}}


                                                    {{#IS_HTML}}
                                                <div class="basket-item-property-custom basket-item-property-custom-text
                                                            {{#HIDE_MOBILE}} {{/HIDE_MOBILE}}"
                                                     data-entity="basket-item-property">
                                                    <div class="basket-item-property-custom-name">{{NAME}}</div>
                                                    <div class="basket-item-property-custom-value"
                                                         data-column-property-code="{{CODE}}"
                                                         data-entity="basket-item-property-column-value">
                                                        {{{VALUE}}}
                                                    </div>
                                                </div>
                                                {{/IS_HTML}}




                                                    {{#IS_LINK}}
                                                        <div class="basket-item-property-custom basket-item-property-custom-text
                                                            {{#HIDE_MOBILE}} {{/HIDE_MOBILE}}"
                                                            data-entity="basket-item-property">
                                                            <div class="basket-item-property-custom-name">{{NAME}}</div>
                                                            <div class="basket-item-property-custom-value"
                                                                data-column-property-code="{{CODE}}"
                                                                data-entity="basket-item-property-column-value">
                                                                {{#VALUE}}
                                                                {{{LINK}}}{{^IS_LAST}}<br>{{/IS_LAST}}
                                                                {{/VALUE}}
                                                            </div>
                                                        </div>
                                                    {{/IS_LINK}}
                                                {{/COLUMN_LIST}}
                                                <?
                                                break;
                                        }
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        {{#SHOW_LOADING}}
                            <div class="basket-items-list-item-overlay"></div>
                        {{/SHOW_LOADING}}
                    </div>

                </td>
                <?
                if ($usePriceInAdditionalColumn)
                {
                    ?>
                    <td class="basket-items-list-item-price basket-items-list-item-price-for-one<?=(!isset($mobileColumns['PRICE']) ? ' ' : '')?>">
                        <div class="basket-item-block-price">
                            <div class="basket-item-price-current">
                                <span class="basket-item-price-current-text" id="basket-item-price-{{ID}}">
                                    {{{PRICE_FORMATED}}}
                                </span>
                            </div>

                            {{#SHOW_DISCOUNT_PRICE}}
                            <div class="basket-item-price-old">
                                <span class="basket-item-price-old-text">
                                    {{{FULL_PRICE_FORMATED}}}
                                </span>
                            </div>
                            {{/SHOW_DISCOUNT_PRICE}}

                            <div class="basket-item-price-title">
                                <?=Loc::getMessage('SBB_BASKET_ITEM_PRICE_FOR')?> {{MEASURE_RATIO}} {{MEASURE_TEXT}}
                            </div>
                            {{#SHOW_LOADING}}
                                <div class="basket-items-list-item-overlay"></div>
                            {{/SHOW_LOADING}}
                        </div>
                    </td>
                    <?
                }
                ?>
                <td class="basket-items-list-item-amount">
                    <div class="basket-item-block-amount{{#NOT_AVAILABLE}} disabled{{/NOT_AVAILABLE}}"
                        data-entity="basket-item-quantity-block">
                        <span class="basket-item-amount-btn-minus" data-entity="basket-item-quantity-minus"></span>
                        <div class="basket-item-amount-filed-block">
                            <input type="text" class="basket-item-amount-filed" value="{{QUANTITY}}"
                                {{#NOT_AVAILABLE}} disabled="disabled"{{/NOT_AVAILABLE}}
                                data-value="{{QUANTITY}}" data-entity="basket-item-quantity-field"
                                id="basket-item-quantity-{{ID}}">
                        </div>
                        <span class="basket-item-amount-btn-plus" data-entity="basket-item-quantity-plus"></span>
                        <div class="basket-item-amount-field-description">
                            <?
                            if ($arParams['PRICE_DISPLAY_MODE'] === 'Y')
                            {
                                ?>
                                {{MEASURE_TEXT}}
                                <?
                            }
                            else
                            {
                                ?>
                                {{#SHOW_PRICE_FOR}}
                                    {{MEASURE_RATIO}} {{MEASURE_TEXT}} =
                                    <span id="basket-item-price-{{ID}}">{{{PRICE_FORMATED}}}</span>
                                {{/SHOW_PRICE_FOR}}
                                {{^SHOW_PRICE_FOR}}
                                    {{MEASURE_TEXT}}
                                {{/SHOW_PRICE_FOR}}
                                <?
                            }
                            ?>
                        </div>
                        {{#SHOW_LOADING}}
                            <div class="basket-items-list-item-overlay"></div>
                        {{/SHOW_LOADING}}
                    </div>
                </td>
                <?
                if ($useSumColumn)
                {
                    ?>
                    <td class="basket-items-list-item-price<?=(!isset($mobileColumns['SUM']) ? '  ' : '')?>">
                        <div class="basket-item-block-price">
                            <div class="basket-item-price-current">
                                <span class="basket-item-price-current-text" id="basket-item-sum-price-{{ID}}">
                                    {{{SUM_PRICE_FORMATED}}}
                                </span>
                            </div>

                            {{#SHOW_DISCOUNT_PRICE}}
                            <div class="basket-item-price-old">
                                    <span class="basket-item-price-old-text" id="basket-item-sum-price-old-{{ID}}">
                                        {{{SUM_FULL_PRICE_FORMATED}}}
                                    </span>
                            </div>
                            {{/SHOW_DISCOUNT_PRICE}}

                            {{#SHOW_DISCOUNT_PRICE}}
                                <div class="basket-item-price-difference">
                                    <?=Loc::getMessage('SBB_BASKET_ITEM_ECONOMY')?>
                                    <span id="basket-item-sum-price-difference-{{ID}}" style="white-space: nowrap;">
                                        {{{SUM_DISCOUNT_PRICE_FORMATED}}}
                                    </span>
                                </div>
                            {{/SHOW_DISCOUNT_PRICE}}
                            {{#SHOW_LOADING}}
                                <div class="basket-items-list-item-overlay"></div>
                            {{/SHOW_LOADING}}
                        </div>
                    </td>
                    <?
                }

                if ($useActionColumn)
                {
                    ?>
                    {{#IS_BUILD_PRICE_ROW}}
                        <td class="basket-items-list-item-remove ">

                        </td>
                    {{/IS_BUILD_PRICE_ROW}}
                    {{^IS_BUILD_PRICE_ROW}}
                        <td class="basket-items-list-item-remove ">
                            <div class="basket-item-block-actions">
                                <span class="basket-item-actions-remove" data-entity="basket-item-delete"></span>
                                {{#SHOW_LOADING}}
                                    <div class="basket-items-list-item-overlay"></div>
                                {{/SHOW_LOADING}}
                            </div>
                        </td>
                    {{/IS_BUILD_PRICE_ROW}}
                    <?
                }
                ?>
            {{/SHOW_RESTORE}}
	</tr>
</script>
<script id="basket-item-template-build" type="text/html">
    {{#BUILD_PRICE_PRODUCT}}
    <tr class="basket-items-list-item-container" id="basket-item-{{BUILD_PRICE_PRODUCT.ID}}" data-entity="basket-item" data-id="{{BUILD_PRICE_PRODUCT.ID}}">
        <td>
        <div>
        <div class="build-price-wrp" style="display: flex;">
        <div class="btn-wrap">
        <div class="build-price-btn {{BUILD_PRICE_PRODUCT.ACTIVE}}">
        <button data-entity="build-price-btn">
        </button>
        </div>
        <span>
        {{BUILD_PRICE_PRODUCT.NAME}}
        </span>
            {{#BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
                <div class="popupBtnPrice">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="8" cy="8" r="8" fill="#999DB4"></circle>
                        <path d="M7.22 9.68C7.22 9.32 7.3 9.02333 7.46 8.79C7.62667 8.55 7.86667 8.29 8.18 8.01C8.42 7.79667 8.59667 7.61333 8.71 7.46C8.83 7.3 8.89 7.12 8.89 6.92C8.89 6.64 8.77667 6.41333 8.55 6.24C8.32333 6.06667 8.02 5.98 7.64 5.98C6.92 5.98 6.37667 6.23667 6.01 6.75L5.04 6.12C5.32667 5.72667 5.69667 5.42667 6.15 5.22C6.60333 5.00667 7.13667 4.9 7.75 4.9C8.49667 4.9 9.09 5.06333 9.53 5.39C9.97667 5.71 10.2 6.15333 10.2 6.72C10.2 6.99333 10.1533 7.23333 10.06 7.44C9.97333 7.64667 9.86667 7.82333 9.74 7.97C9.61333 8.11 9.44667 8.27333 9.24 8.46C8.98667 8.68667 8.79667 8.88667 8.67 9.06C8.55 9.23333 8.49 9.44 8.49 9.68H7.22ZM7.86 12.07C7.62667 12.07 7.43333 11.9967 7.28 11.85C7.13333 11.6967 7.06 11.51 7.06 11.29C7.06 11.07 7.13333 10.8867 7.28 10.74C7.43333 10.5933 7.62667 10.52 7.86 10.52C8.08667 10.52 8.27333 10.5933 8.42 10.74C8.57333 10.8867 8.65 11.07 8.65 11.29C8.65 11.51 8.57333 11.6967 8.42 11.85C8.27333 11.9967 8.08667 12.07 7.86 12.07Z" fill="white"></path>
                        </svg>
                        <div class="popupBuildPrice">
                        {{BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
                        </div>
                </div>
            {{/BUILD_PRICE_PRODUCT.DETAIL_TEXT}}
            </div>
            <div class="bottomSpacingBuild"></div>
                <div data-entity="build-price" class="build-price-price">{{{BUILD_PRICE_PRODUCT.SUM_PRICE_FORMATED}}}
                </div>
            </div>
            </div>
            </td>
            </tr>
                {{/BUILD_PRICE_PRODUCT}}
</script>