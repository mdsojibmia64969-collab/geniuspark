<?php
/**
 * Created by PhpStorm.
 * User: aleksander
 * Date: 07.10.2019
 * Time: 15:14
 */
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
?>

<!--COMMENTS-LIST-->
<div class="ec-comments-list">
    <?if($arResult['COMMENTS']):?>
        <?
        $arCriteriaAllRait = array();

        foreach($arResult['COMMENTS'] as $arComment)
        {
//            if($arComment['UF_PRODUCT'] != $arResult['ID'])
//                continue;

            if($arParams['EMARKET_COMMENT_PREMODERATION'] == 'Y')
            {
                if($arComment['UF_ACTIVE'])
                    $ec_comm_count = true;
                else
                    continue 1;
            }
            else
                $ec_comm_count = true;

            $date = explode('_', $arComment['UF_XML_ID']);
            if(!$date[1])
            {
                $date[1] = time()-rand(100,1000);
            }
            $date_format = date("d.m.Y", $date[1]);
            ?>
            <div class="ec-comment">
                <div class="row">
                    <div class="col-12">
                        <div class="author">
                            <div class="avatar"></div>
                            <div>
                                <p class="name"><?if($arComment['UF_NAME']) echo $arComment['UF_NAME']; else echo GetMessage('EMARKET_COMMENTS_ANONYM');?></p>
                                <time datetime="<?=$date_format;?>">
                                    <?
                                    $arDate = ParseDateTime($date_format, FORMAT_DATETIME);
                                    echo ((int)$arDate["DD"]).' '.ToLower(GetMessage("MONTH_".intval($arDate["MM"])."_S")). ' ' .$arDate["YYYY"];
                                    ?>
                                </time>
                                <p><?=$arComment['UF_MESS_COMM']?></p>
                            </div>
                        </div>
                        <?if($date_format):?>

                        <?endif;?>
                    </div>
                    <div class="text col-12">
                        <div class="rating_comments">
                            <div class="ec-rating">
                                <span class="rating-comment__name">Общая оценка: </span>
                                <span class="rating-comment__value"><?=((int)$arComment['UF_RATING']/2)?></span>
                                <span class="star-block"><?=ec_get_stars($arComment['UF_RATING'])?></span>
                            </div>

                            <?if($arComment['UF_RATING_LIST']) {?>
                                    <?
                                    $decode = json_decode($arComment['UF_RATING_LIST'], true);
                                    foreach($decode as $raiting_code=>$rating_val)
                                    {
                                        ?>
                                        <div class="ec-rating">
                                            <?
                                            foreach($arResult['CRITERIA'] as $arCriteria)
                                            {
                                                if($arCriteria['UF_XML_ID'] == $raiting_code)
                                                {
                                                    $arCriteriaAllRait[$arCriteria['UF_NAME']] += (int)$rating_val;
                                                    ?>
                                                    <span><?=$arCriteria['UF_NAME']?> </span>
                                                    <span><?=$rating_val?></span>
                                                    

                                                    <?
                                                }
                                            }
                                            ?>
                                            <span class="star-block"><?=ec_get_stars($rating_val*2)?></span>
                                        </div>
                                        <?
                                    }
                                    ?>
                            <?}?>
                        </div>

                        <?if($arParams['USE_REVIEWS_UPLOAD_MEDIA'] === 'Y' && $arComment['MEDIA']):?>
                            <div class="es-media-preview-slider-outer">
                                <ul class="es-media-preview-slider">
                                    <?foreach ($arComment['MEDIA'] as $mediaType => $mediaFiles):?>
                                        <?foreach ($mediaFiles as $file):?>
                                            <li>
                                                <?if($mediaType === 'VIDEO'):?>
                                                    <a href="<?=$file['PATH']?>" data-fancybox="es-media-<?=$arComment['ID']?>" data-thumb="data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==" data-media-type="video" data-content-type="<?=$file['CONTENT_TYPE']?>" class="es-media-preview-slider-video-outer es-media-preview-slider-video-link">
                                                        <video width="178" height="100"
                                                               muted preload="auto" loop="" playsinline="" webkit-playsinline="" x5-playsinline=""
                                                               poster="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkWHe+HgAEMQH+yu2y9gAAAABJRU5ErkJggg==">
                                                            <source src="<?=$file['PATH']?>#t=0.001" type="<?=$file['CONTENT_TYPE']?>">
                                                        </video>
                                                    </a>
                                                <?else:?>
                                                    <a href="<?=$file['PATH']?>" data-fancybox="es-media-<?=$arComment['ID']?>" data-thumb="<?=$file['SMALL_PATH']?>" data-media-type="image" class="es-media-preview-slider-image-link">
                                                        <img src="<?=$file['SMALL_PATH']?>" alt="">
                                                    </a>
                                                <?endif;?>
                                            </li>
                                        <?endforeach;?>
                                    <?endforeach;?>
                                </ul>
                            </div>
                            <script>
                                if (document.querySelectorAll("[data-fancybox=\"es-media-<?=$arComment['ID']?>\"]")) {
                                    Fancybox.bind("[data-fancybox=\"es-media-<?=$arComment['ID']?>\"]", {
                                        mainClass: 'es-media-modal',
                                        Thumbs: {
                                            type: "classic",
                                        },
                                        Toolbar: {
                                            display: {
                                                left: [],
                                                middle: [],
                                                right: ['close'],
                                            },
                                        },
                                        on: {
                                            init: function(e) {
                                                // ХЗ почему дублируется =))
                                                setTimeout(function() {
                                                    $('.fancybox-container:not(.es-media-modal)').remove();
                                                }, 100);
                                                setTimeout(function() {
                                                    $('.fancybox-container:not(.es-media-modal)').remove();
                                                }, 500);
                                                setTimeout(function() {
                                                    $('.fancybox-container:not(.es-media-modal)').remove();
                                                    if ('userSlides' in e && e.userSlides.length) {
                                                        e.userSlides.forEach((slide, index) => {
                                                            if (slide.mediaType === 'video') {
                                                                const slideButton = $('.f-thumbs__slide[data-index='+index+'] .f-thumbs__slide__button', e.container);
                                                                slideButton.html('<video ' +
                                                                    'width="178" height="100" ' +
                                                                    'muted preload="auto" loop="" playsinline="" webkit-playsinline="" x5-playsinline="" ' +
                                                                    'poster="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkWHe+HgAEMQH+yu2y9gAAAABJRU5ErkJggg==">' +
                                                                    '<source src="'+slide.src+'#t=0.001" type="'+slide.contentType+'">' +
                                                                '</video>');
                                                            }
                                                        });
                                                    }
                                                }, 1000);
                                            },
                                            destroy: function() {
                                                $('.fancybox-container').remove();
                                            }
                                        }
                                    });
                                }
                            </script>
                        <?endif;?>

                        <div class="msg">
                            <div class="msg-item msg-plus">
                                <span class="msg-item__name"><?=GetMessage('EMARKET_COMMENTS_MESS_ADV_1')?></span> <p><?=$arComment['UF_MESS_ADV']?></p>
                            </div>
                            <?if($arComment['UF_MESS_LIM']):?>
                            <div class="msg-item msg-minus">
                                <span class="msg-item__name"><?=GetMessage('EMARKET_COMMENTS_MESS_LIM_1')?></span> <p><?=$arComment['UF_MESS_LIM']?></p>
                            </div>
                            <?endif?>
                        </div>

                    </div>
                </div>
            </div>
            <?
        }

        if(!$ec_comm_count)
            echo '<span class="no-comment">'.GetMessage('EMARKET_COMMENTS_NOCOMMENT').'</span>';

        $bestComment = $arResult['COMMENTS'][0];
        ?>
    <?endif;?>
</div>
