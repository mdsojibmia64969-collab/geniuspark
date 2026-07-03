<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
?>
<section class="news_in_glav">
	<div class="w1200">
		<div class="subtitle_box">Статьи</div>
		<div class="article-home">
			<?foreach($arResult["ITEMS"] as $arItem):?>
				<?
				$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
				$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
				?>

					<div class="article-home__item" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
						<div class="article-home__pic">
							<a class="article-home__link-image" href="<?=$arItem["DETAIL_PAGE_URL"]?>" title="<?=$arItem["NAME"]?>">
								<img
									src="<?=$arItem["PREVIEW_PICTURE"]["SRC"]?>"
									alt="<?=$arItem["PREVIEW_PICTURE"]["ALT"]?>"
									title="<?=$arItem["PREVIEW_PICTURE"]["TITLE"]?>"
									class="article-home__image">
							</a>
						</div>
						<div class="article-home__content">
							<h3 class="article-home__title">
								<a href="<?=$arItem["DETAIL_PAGE_URL"]?>" title="<?=$arItem["NAME"]?>">
									<?=$arItem["NAME"]?>
								</a>
							</h3>
							<div class="article-home__text"><?=$arItem["PREVIEW_TEXT"]?></div>
							<div class="article-home__btn">
							<a href="<?=$arItem["DETAIL_PAGE_URL"]?>" class="new-btn" title="<?=$arItem["NAME"]?>">Прочитать</a>
							</div>
						</div>
					</div>
			<?endforeach;?>
		</div>
		<div class="link-block-wrapper text-center">
            <a href="/articles/" class="new-btn">
                <span>Все статьи</span>
			</a>
        </div>

	</div>
</section>
