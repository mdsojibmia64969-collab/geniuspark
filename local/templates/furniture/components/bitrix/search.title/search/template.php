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
$this->setFrameMode(true); ?>
<?
$INPUT_ID = trim($arParams["~INPUT_ID"]);
if (strlen($INPUT_ID) <= 0)
    $INPUT_ID = "title-search-input";
$INPUT_ID = CUtil::JSEscape($INPUT_ID);

$CONTAINER_ID = trim($arParams["~CONTAINER_ID"]);
if (strlen($CONTAINER_ID) <= 0)
    $CONTAINER_ID = "title-search";
$CONTAINER_ID = CUtil::JSEscape($CONTAINER_ID);

if ($arParams["SHOW_INPUT"] !== "N"):?>
    <div id="<? echo $CONTAINER_ID ?>" class="search_wrapper-right">
        <div class="search-title">
          <button class="header-icon-search">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.0023 13.7714L9.15547 7.92456L15.0023 2.07774L13.7714 0.846825L7.92456 6.69365L2.07774 0.846825L0.846825 2.07774L6.69365 7.92456L0.846825 13.7714L2.07774 15.0023L7.92456 9.15547L13.7714 15.0023L15.0023 13.7714Z" fill="#3D4158"/>
            </svg>
          </button>
          <?=GetMessage('CT_BST_SEARCH_BUTTON');?>
        </div>
        <div class="search-close-bnt"></div>
        <div class="search_form">
            <form action="<? echo $arResult["FORM_ACTION"] ?>">
                <input class="header-search-input" id="<? echo $INPUT_ID ?>" type="text" name="q" value=""
                       maxlength="50" autocomplete="off"
                       placeholder="<?= GetMessage("CT_BST_SEARCH_PLACEHOLDER"); ?>"/>
                <input class="header-search-submit" name="s" type="submit" value=""/>
            </form>
        </div>

    </div>
<? endif ?>
<script>
    BX.ready(function () {
        new JCTitleSearchDesktop({
            'AJAX_PAGE': '<?echo CUtil::JSEscape(POST_FORM_ACTION_URI)?>',
            'CONTAINER_ID': '<?echo $CONTAINER_ID?>',
            'INPUT_ID': '<?echo $INPUT_ID?>',
            'MIN_QUERY_LEN': 2
        });
    });
</script>
