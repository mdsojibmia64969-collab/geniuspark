<div class="product-item-detail-tab-content tab-pane"
     id="nabor-tab" role="tabpanel" aria-labelledby="description-tab">
    <?

    $OFFERS_IBLOCK_ID = $arResult['CATALOGS'][$arResult['IBLOCK_ID']]['IBLOCK_ID'];
    $APPLICATION->IncludeComponent(
        'krayt:nabor.element',
        '',
        array(
                "OBJ_NAME_ELEMENT" => $obName,
              "CURRENCY_ELEMENT" => $price['CURRENCY'],
            'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
            'IBLOCK_ID' => $arParams['IBLOCK_ID'],
            'ELEMENT_ID' => $arResult['ID'],
            "PRICE_CODE" => $arParams['PRICE_CODE'],
            "INCLUDE_SUBSECTIONS" => "Y",
            "PAGE_ELEMENT_COUNT" => 50,
            'SHOW_PRODUCTS_'.$arParams['IBLOCK_ID'] => 'Y',
            'PROPERTY_CODE_'.$arParams['IBLOCK_ID'] =>  [
                0 =>  $arParams['NABOR_PROPERTY_1'],
                1 =>  $arParams['NABOR_PROPERTY_2'],
                2 =>  $arParams['NABOR_PROPERTY_3'],
                3 =>  $arParams['NABOR_PROPERTY_4'],
                4 =>  $arParams['NABOR_PROPERTY_5'],
            ],
            "SHOW_PROPERTY" => [
                0 =>  $arParams['NABOR_PROPERTY_1'],
                1 =>  $arParams['NABOR_PROPERTY_2'],
                2 =>  $arParams['NABOR_PROPERTY_3'],
                3 =>  $arParams['NABOR_PROPERTY_4'],
                4 =>  $arParams['NABOR_PROPERTY_5'],
            ],
            "PRODUCT_DISPLAY_MODE" => "Y",
            "NABOR_PROPERTY_ACTUCUL" => $arParams['NABOR_PROPERTY_ACTUCUL'],
            'PROPERTY_CODE_'.$OFFERS_IBLOCK_ID => $arParams['OFFER_TREE_PROPS'],
             'OFFER_TREE_PROPS_'.$OFFERS_IBLOCK_ID => $arParams['OFFER_TREE_PROPS'],
            'OFFERS_PROPERTY_CODE' => $arParams['OFFER_TREE_PROPS'],
            "USE_PRODUCT_QUANTITY" => "Y",
            'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
            'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
            'MESS_SHOW_MAX_QUANTITY' => (isset($arParams['~MESS_SHOW_MAX_QUANTITY']) ? $arParams['~MESS_SHOW_MAX_QUANTITY'] : ''),
            'RELATIVE_QUANTITY_FACTOR' => (isset($arParams['RELATIVE_QUANTITY_FACTOR']) ? $arParams['RELATIVE_QUANTITY_FACTOR'] : ''),
            'MESS_RELATIVE_QUANTITY_MANY' => (isset($arParams['~MESS_RELATIVE_QUANTITY_MANY']) ? $arParams['~MESS_RELATIVE_QUANTITY_MANY'] : ''),
            'MESS_RELATIVE_QUANTITY_FEW' => (isset($arParams['~MESS_RELATIVE_QUANTITY_FEW']) ? $arParams['~MESS_RELATIVE_QUANTITY_FEW'] : ''),
            "PRODUCT_BLOCKS_ORDER" => [
                    'price',
                 //   'quantityLimit',
                    'quantity',
                    'buttons'
            ]
        ),
        $component,
        array('HIDE_ICONS' => 'Y')
    );
    ?>
</div>