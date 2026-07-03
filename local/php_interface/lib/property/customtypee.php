<?php

namespace Custom\Property;

use \Bitrix\Main,
    \Bitrix\Main\Localization\Loc,
    \Bitrix\Main\UserField,
    \Bitrix\Iblock;

class TypeE extends \CIBlockPropertyElementList
{

    const USER_TYPE = 'ECustom';

    public static function GetUserTypeDescription()
    {
        return array(
            "PROPERTY_TYPE" => Iblock\PropertyTable::TYPE_ELEMENT,
            "USER_TYPE" => 'ECustom',
            "DESCRIPTION" => 'Привязка к элементам с описанием',
            "GetPropertyFieldHtml" => array(__CLASS__, "GetPropertyFieldHtml"),
            "GetPropertyFieldHtmlMulty" => array(__CLASS__, "GetPropertyFieldHtmlMulty"),
        );
    }

    //PARAMETERS:
    //$arProperty - b_iblock_property.*
    //$value - array("VALUE","DESCRIPTION") -- here comes HTML form value
    //strHTMLControlName - array("VALUE","DESCRIPTION")
    //return:
    //safe html
    public static function GetPropertyFieldHtml($arProperty, $value, $strHTMLControlName)
    {
        $settings = \CIBlockPropertyElementList::PrepareSettings($arProperty);
        $selfFolderUrl = (defined("SELF_FOLDER_URL") ? SELF_FOLDER_URL : "/bitrix/admin/");

        $windowTableId = 'iblockprop-' . Iblock\PropertyTable::TYPE_ELEMENT . '-' . $arProperty['ID'] . '-' . $arProperty['LINK_IBLOCK_ID'];
        $name = $strHTMLControlName["VALUE"];
        $nameDesc = $strHTMLControlName["DESCRIPTION"];

        $val = $value["VALUE"];
        $description = $value["DESCRIPTION"];

        $dbRes = \CIBlockElement::GetByID($val);
        $arRes = $dbRes->GetNext();

        $html = '<input name="' . $name . '" id="' . $name . '" value="' . htmlspecialcharsbx($val) . '" size="5" type="text">';
        $html .= '<input type="button" value="..." onClick="jsUtils.OpenWindow(\'' . $selfFolderUrl . 'iblock_element_search.php?lang=' . LANGUAGE_ID . '&amp;IBLOCK_ID=' . $arProperty["LINK_IBLOCK_ID"] . '&amp;n=' . $name . '&amp;tableId=' . $windowTableId . '\', 900, 700);">';
        $html .= '&nbsp;<span id="sp_' . md5($name) . '_' . '" >' . $arRes['NAME'] . '</span>';
        $html .= '&nbsp;&nbsp;<span>Описание</span>';
        $html .= '<input name="' . $nameDesc . '" id="' . $nameDesc . '" value="' . htmlspecialcharsbx($description) . '" size="5" type="text">';

        return $html;
    }

    /**
     * @throws Main\ObjectPropertyException
     * @throws Main\SystemException
     * @throws Main\ArgumentException
     */
    public static function GetPropertyFieldHtmlMulty($arProperty, $value, $strHTMLControlName)
    {
        $max_n = 0;
        $arElementNames = [];
        $values = [];
        $arElementIds = [];
        if (is_array($value)) {
            foreach ($value as $property_value_id => $arValue) {
                if (is_array($arValue)) {
                    $values[$property_value_id]['VALUE'] = $arValue["VALUE"];
                    $values[$property_value_id]['DESCRIPTION'] = $arValue["DESCRIPTION"];
                    $arElementIds[] = $arValue["VALUE"];
                } else {
                    $values[$property_value_id] = $arValue;
                    $arElementIds[] = $arValue;
                }

                if (preg_match("/^n(\\d+)$/", $property_value_id, $match)) {
                    if ($match[1] > $max_n)
                        $max_n = intval($match[1]);
                }
            }

            if (!empty($arElementIds)) {
                $arElements = Iblock\ElementTable::getList([
                    'filter' => [
                        'ID' => $arElementIds,
                        'IBLOCK_ID' => $arProperty["LINK_IBLOCK_ID"],
                    ],
                    'select' => [
                        'ID', 'NAME'
                    ]
                ])->fetchAll();
                $arElementNames = array_column($arElements, 'NAME', 'ID');
            }
        }

        if ((int)$arProperty['MULTIPLE_CNT'] > 0) {
            for ($i = 0; $i < $arProperty['MULTIPLE_CNT']; $i++) {
                $values["n" . ($i)]['VALUE'] = "";
                $values["n" . ($i)]['DESCRIPTION'] = "";
            }
        } else {
            if (end($values)['VALUE'] != "" || mb_substr(key($values)['VALUE'], 0, 1) != "n") {
                $values["n" . ($max_n + 1)]['VALUE'] = "";
                $values["n" . ($max_n + 1)]['DESCRIPTION'] = "";
            }
        }

        $tagName = $strHTMLControlName["VALUE"] . "VALUE";
        $selfFolderUrl = (defined("SELF_FOLDER_URL") ? SELF_FOLDER_URL : "/bitrix/admin/");
        $windowTableId = 'iblockprop-' . Iblock\PropertyTable::TYPE_ELEMENT . '-' . $arProperty['ID'] . '-' . $arProperty['LINK_IBLOCK_ID'];
        $html = '<table cellpadding="0" cellspacing="0" border="0" class="nopadding" width="100%" id="tb' . md5($tagName) . '">';
        foreach ($values as $property_value_id => $value) {
            $nameInput = $strHTMLControlName["VALUE"] . "[" . $property_value_id . "][VALUE]";
            $nameDesc = $strHTMLControlName["VALUE"] . "[" . $property_value_id . "][DESCRIPTION]";
            $html .= '<tr><td>';
            $html .= '<input name="' . $nameInput . '" id="' . $nameInput . '" value="' . htmlspecialcharsbx($value['VALUE']) . '" size="5" type="text">';
            $html .= '<input type="button" value="..." onClick="jsUtils.OpenWindow(\'' . $selfFolderUrl . 'iblock_element_search.php?lang=' . LANGUAGE_ID . '&amp;IBLOCK_ID=' . $arProperty["LINK_IBLOCK_ID"] . '&amp;n=' . $nameInput . '&amp;k=' . $property_value_id . '&amp;tableId=' . $windowTableId . '\', 900, 700);">';
            $html .= '&nbsp;<span id="sp_' . md5($tagName) . '_' . '" >' . $arElementNames[$value['VALUE']] . '</span>';
            $html .= '&nbsp;&nbsp;<span>Кол-во</span> &nbsp;';
            $html .= '<input name="' . $nameDesc . '" id="' . $nameDesc . '" value="' . ($value["DESCRIPTION"]) . '" size="5" type="text">';
            $html .= '</td></tr>';
        }

        $html .= '</table>';

        $html .= '<input type="button" value="' . Loc::getMessage("IBLOCK_PROP_ELEMENT_LIST_ADD") . '" onClick="BX.IBlock.Tools.addNewRow(\'tb' . md5($tagName) . '\', -1)">';

        return $html;
    }

}