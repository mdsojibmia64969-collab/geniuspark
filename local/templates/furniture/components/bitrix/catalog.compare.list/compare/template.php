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
$containerId = "catalog-compare-list".$this->randString();
?>
<div class="emarket-compare-list" id="<?echo $containerId?>">
	<?$frame = $this->createFrame($containerId)->begin('');?>
	<a href="#"
		class="<?if(count($arResult) <= 0) echo 'deactivated';?>"
		name="compare_list"
		title="<?if(count($arResult) <= 0) { echo GetMessage('CATALOG_COMPARE_EMPTY'); } else { echo GetMessage('CP_BCCL_TPL_MESS_COMPARE_PAGE');}?>"
	>
            <span class="icon top-icon-item">
                <svg width="20" height="18" viewBox="0 0 12 18" fill="3D4158" xmlns="http://www.w3.org/2000/svg">
                    <rect y="10" width="2" height="8" rx="1"/>
                    <rect x="5" y="5" width="2" height="13" rx="1"/>
                    <rect x="10" width="2" height="18" rx="1"/>
                </svg>
            </span>
            <div class="btn_sravnenie circle-num <?if(count($arResult) == 0) {?>d-none<?}?>">
                <?if(count($arResult) > 0) {?><?=count($arResult);?><?}?><?if(count($arResult) == 0) {?>0<?}?>
            </div>
        </a>


    <?
    $arSection = array();
    foreach($arResult as $item)
      {

          $nav = CIBlockSection::GetNavChain(false, $item['IBLOCK_SECTION_ID'])->Fetch();

        $arSection[$nav['ID']][] = $item;
      }
    ?>
    <?if(count($arResult) > 0):?>
        <div class="bx_catalog_compare_list">
            <div class="bx_catalog_compare_form" id="open__compare-list">
                <div class="bx-basket-item-list-container">
                    <?
                    $arIds = array();
                    foreach($arSection as $key=>$sect):?>

                        <ul>
                            <?foreach($sect as $item):
				                $arIds[] = $item['PARENT_ID']?$item['PARENT_ID']:$item['ID'];
                                $img = "";
                                ?>
                                <li class="bx-basket-item-list-item">
                                    <div class="bx-basket-item-list-item-img compare_item_img">
                                        <a href="<?=$item['DETAIL_PAGE_URL']?>">
                                            <? if (empty($item['PICTURE'])) {
                                                $item['PICTURE'] = $templateFolder . "/images/no_photo.png";
                                                ?>
                                                <img src="<?= $item['PICTURE'] ?>" alt="" width="65" height="65">
                                                <?
                                            } else {
                                                echo $item['PICTURE'];
                                            }
                                            ?>
                                        </a>
                                    </div>
                                    <div class="bx-basket-item-list-item-content row m-0">
                                        <div class="bx-basket-item-list-item-name col-12 pl-0 compare-prod-name">
                                            <a href="<?= $item['DETAIL_PAGE_URL'] ?>" title="<?=$item['NAME']?>"><?=$item['NAME']?></a>
                                        </div>
                                    </div>
                                    <div class="bx-basket-item-list-item-remove" onclick="delCompareList(<?=$item['PARENT_ID']?$item['PARENT_ID']:$item['ID']?>);return false;" title="<?=\Bitrix\Main\Localization\Loc::getMessage('CATALOG_DELETE')?>"></div>
                                </li>
                            <?endforeach;?>
                            <?if(count($sect) > 1):?>
                                <li class="btn-item">
                                    <a class="btn btn-primary em_button" title="<?=GetMessage("CATALOG_COMPARE")?>"
                                       href="<?=SITE_DIR?>catalog/compare/?SECTION=<?=$key?>"><?=GetMessage("CATALOG_COMPARE")?></a>
                                </li>
                            <?else:?>
                                <li class="btn-item">
                                    <a class="btn btn-primary em_button disabled" title="<?=GetMessage("CATALOG_COMPARE")?>" href="#"><?=GetMessage("CATALOG_COMPARE")?></a>
                                </li>
                            <?endif;?>
                        </ul>
                    <?endforeach;?>
                </div>
            </div>
        </div>
    <?endif;?>
	<script>
		$(function(){
			setCompareProd(<?=CUtil::PhpToJSObject($arIds)?>);
		});
        BX.ready(function() {
            BX.addCustomEvent("updateAllProductCompare", function () {
                setCompareProd(<?=CUtil::PhpToJSObject($arIds)?>);
            });
            BX.message({
                'COMPARE_DATA': <?=CUtil::PhpToJSObject($arIds)?>
            })
        });
	</script>
<?$frame->end();?>
</div>
