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
$this->setFrameMode(true);
//PR($arResult);

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));

?>
<div class="catalog_section_block">
    <div class="catalog_section_search">
        <input type="text" name="catalog_search" placeholder="<?=GetMessage("SEARCH_PLACEHOLDER");?>">
    </div>

    <?
    if (0 < $arResult["SECTIONS_COUNT"]) {
    ?>
    <?
    $intCurrentDepth = 1;
    $boolFirst = true;
    foreach ($arResult['SECTIONS'] as &$arSection)
    {

    switch ($arSection['RELATIVE_DEPTH_LEVEL']){
        case 1:
            $class = 'catalog_section_content';
            $a_class = 'link_catalog big shine';
            break;
        case 2:
            $class = 'li_box lvl2';
            $a_class = 'link_catalog mini_catalog';
            break;
        case 3:
            $class = 'li_box lvl3';
            $a_class = 'link_catalog mini_catalog';
            break;
        default:
            $class = 'li_box lvl4';
            $a_class = 'link_catalog mini_catalog';
    }
    $this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
    $this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

    if ($intCurrentDepth < $arSection['RELATIVE_DEPTH_LEVEL']) {
        if (0 < $intCurrentDepth)
            echo "\n", str_repeat("\t", $arSection['RELATIVE_DEPTH_LEVEL']), '<div class="catalog_box">';
    } elseif ($intCurrentDepth == $arSection['RELATIVE_DEPTH_LEVEL']) {
        if (!$boolFirst)
            echo '</div>';
    } else {
        while ($intCurrentDepth > $arSection['RELATIVE_DEPTH_LEVEL']) {
            echo '</div>', "\n", str_repeat("\t", $intCurrentDepth), '</div>', "\n", str_repeat("\t", $intCurrentDepth - 1);
            $intCurrentDepth--;
        }
        echo str_repeat("\t", $intCurrentDepth - 1), '</div>';
    }
    //UF_POPULARE_BGCOLOR
    echo(!$boolFirst ? "\n" : ''), str_repeat("\t", $arSection['RELATIVE_DEPTH_LEVEL']);
    ?>
    <div id="<?= $this->GetEditAreaId($arSection['ID']); ?>" class="<? echo $class; ?>">
        <h2>
	        <a class="<?=$a_class?> lazy-bg"
                <?if ($arSection['RELATIVE_DEPTH_LEVEL'] == 1):?>
                    data-bg-src="<?=$arSection['PICTURE']['SRC']?>" style=" <?=($arSection['UF_CATALOG_BGCOLOR'])? 'background-color:'.$arSection['UF_CATALOG_BGCOLOR']: ''?>"
                <?endif;?>
               href="<? echo $arSection["SECTION_PAGE_URL"]; ?>"><? echo $arSection["NAME"]; ?><?
                if ($arParams["COUNT_ELEMENTS"]) {
                    ?> <span>(<? echo $arSection["ELEMENT_CNT"]; ?>)</span><?
                }
                ?>
		        <span class="catalog_slide-dow"></span>
	        </a>
        </h2><?

        $intCurrentDepth = $arSection['RELATIVE_DEPTH_LEVEL'];
        $boolFirst = false;
        }
        unset($arSection);
        while ($intCurrentDepth > 1) {
            echo '</div>', "\n", str_repeat("\t", $intCurrentDepth), '</div>', "\n", str_repeat("\t", $intCurrentDepth - 1);
            $intCurrentDepth--;
        }
        if ($intCurrentDepth > 0) {
            echo '</div>', "\n";
        }
        ?>

        <?
        }
        ?>

        <div id="not_find_category" class="not_find_category">
            <?=GetMessage('FOUND_NOTHING')?>
        </div>
    </div>