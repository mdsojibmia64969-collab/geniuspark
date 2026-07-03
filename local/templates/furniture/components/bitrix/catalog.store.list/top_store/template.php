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
if(strlen($arResult["ERROR_MESSAGE"])>0)
    ShowError($arResult["ERROR_MESSAGE"]);
$arPlacemarks = array();
$gpsN = '';
$gpsS = '';
$arJsOb = [];
use Bitrix\Main\Localization\Loc;
?>
<? if(is_array($arResult["STORES"]) && !empty($arResult["STORES"])){?>
    <div class="block_chose_city">
        <div class="header_icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="22" fill="none" viewBox="0 0 18 22">
            <path fill="#3D4158" d="M17.155 5.719C16.363 3.214 14.28 1.176 11.717.4 9.008-.42 6.122.036 3.92 1.622 1.735 3.198.43 5.722.43 8.372c0 1.83.592 3.567 1.711 5.025L9.002 22l6.861-8.603c1.675-2.184 2.146-4.982 1.292-7.678zm-8.153 7.167c-2.545 0-4.616-2.025-4.616-4.514 0-2.488 2.071-4.513 4.616-4.513 2.545 0 4.616 2.025 4.616 4.513 0 2.489-2.071 4.514-4.616 4.514z"/>
            <path fill="#3D4158" d="M9.003 5.157c-1.817 0-3.296 1.438-3.296 3.215 0 1.778 1.479 3.224 3.296 3.224 1.818 0 3.297-1.446 3.297-3.224 0-1.777-1.479-3.215-3.297-3.215z"/>
          </svg>
        </div>

        <div class="block_chose_city_select_wrap">
            <select name="" id="store_list-styler" class="store_list">

                <?foreach($arResult["STORES"] as $pid=>$arProperty):
                    $arJsOb[$arProperty['ID']] =  $arProperty;
                    ?>
                    <option value="<?=$arProperty["ID"]?>"
                            title="<?=$arProperty["ADDRESS"]?>"><?=$arProperty["ADDRESS"]?>
                    </option>
                <?endforeach;?>

            </select>
        </div>
    </div>

    <script>
        if(citySelect['cityObj'])
            citySelect.cityObj = <?=CUtil::PhpToJSObject($arJsOb)?>;
    </script>
<? } ?>
