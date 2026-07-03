<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
<?php if ($arResult["ITEMS"]): ?>
    <div class="home-slider">
    <?php foreach ($arResult["ITEMS"] as $key => $arItem): ?>
        <?php
        $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
        $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

        $video = $arItem['PROPERTIES']['VIDEO']['VALUE'] ? $arItem['PROPERTIES']['VIDEO']['VALUE']['path'] : '';

        $slideLink = '';
        if ($arItem['PROPERTIES']['LINK']['VALUE']) {
            $slideLink = str_replace('#SITE_DIR#', SITE_DIR, $arItem['PROPERTIES']['LINK']['VALUE']);
        }

		if(is_array($arItem['PROPERTIES']['TEXT']['VALUE'])){
            $arItem['PROPERTIES']['TEXT']['VALUE'] = $arItem['PROPERTIES']['TEXT']['VALUE']['TEXT'];
        }
        $text = htmlspecialchars_decode($arItem['PROPERTIES']['TEXT']['VALUE']);

        $buttonText = $arItem['PROPERTIES']['BUTTON_TEXT']['VALUE'];
        $buttonLink = $slideLink ?: '#';
        if ($arItem['PROPERTIES']['BUTTON_LINK']['VALUE']) {
            $buttonLink = str_replace('#SITE_DIR#', SITE_DIR, $arItem['PROPERTIES']['BUTTON_LINK']['VALUE']);
        }

        $textAreaPosition = 'NO';
        $textAreaPositionEnum = CIBlockPropertyEnum::GetByID($arItem['PROPERTIES']['TEXT_AREA_POSITION']['VALUE_ENUM_ID']);
        if ($textAreaPositionEnum) {
            $textAreaPosition = mb_strtolower($textAreaPositionEnum['XML_ID']);
        }

        ?>

    <div
        class="home-slider-slide<?= $textAreaPosition !== 'NO' ? " home-slider-slide-with-text home-slider-slide-text-{$textAreaPosition}" : '' ?>"
        id="<?= $this->GetEditAreaId($arItem['ID']); ?>">

        <?php if ($textAreaPosition !== 'NO'): ?>
            <div class="home-slider-slide-text">
                <?php if ($text): ?>
                    <div class="home-slider-slide-text-text">
                        <?= $text ?>
                    </div>
                <?php endif; ?>
                <?php if ($buttonText): ?>
                    <a class="home-slider-slide-text-button btn-primary" href="<?=$buttonLink?>">
                        <?= $buttonText ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif ?>

        <?php if ($slideLink): ?>
        <a href="<?= $slideLink ?>" class="home-slider-slide-image home-slider-slide-link">
        <?php else: ?>
        <div class="home-slider-slide-image">
    <?php endif; ?>

        <?if($video):?>

            <video class="home-slider-slide-video" loop muted preload="metadata" playsinline>
                <source src="<?=$video?>" type="video/mp4" />
            </video>

        <?else:?>

            <picture>
                <?php $mobileItem = CIBlockFormatProperties::GetDisplayValue(
                    $arItem,
                    $arItem["PROPERTIES"]["MOBILE_BANNER"]
                );
                ?>
                <?php if ($key == 0): ?>
                    <?php if ($mobileItem): ?>
                        <source media="(max-width: 768px)"
                                data-srcset="<?= $mobileItem["FILE_VALUE"]["SRC"] ?>"
                                srcset="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgDTD2qgAAAAASUVORK5CYII=">
                    <?php endif; ?>
                    <?= $arItem['PREVIEW_PICTURE_WEBP_LAZY'] ?>
                    <img loading="lazy"
                         data-src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"
                         src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgDTD2qgAAAAASUVORK5CYII="
                         alt="<?= $arItem["PREVIEW_PICTURE"]["ALT"] ?>"
                         title="<?= $arItem["PREVIEW_PICTURE"]["TITLE"] ?>"
                    />
                <?php else: ?>
                    <?php if ($mobileItem): ?>
                        <source media="(max-width: 768px)"
                                data-srcset="<?= $mobileItem["FILE_VALUE"]["SRC"] ?>"
                                srcset="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgDTD2qgAAAAASUVORK5CYII=">
                    <?php endif; ?>
                    <?= $arItem['PREVIEW_PICTURE_WEBP_LAZY'] ?>
                    <img loading="lazy"
                         data-src="<?= $arItem["PREVIEW_PICTURE"]["SRC"] ?>"
                         src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAoMBgDTD2qgAAAAASUVORK5CYII="
                         alt="<?= $arItem["PREVIEW_PICTURE"]["ALT"] ?>"
                         title="<?= $arItem["PREVIEW_PICTURE"]["TITLE"] ?>"
                    />

                <?php endif; ?>
            </picture>

        <?endif;?>

        <?php if ($slideLink): ?>
            </a>
        <?php else: ?>
            </div>
        <?php endif ?>

        </div>

    <?php endforeach; ?>
    </div>
<?php endif; ?>

