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
                    <div class="author col-md-3 col-12">
                        <p class="name"><?if($arComment['UF_NAME']) echo $arComment['UF_NAME']; else echo GetMessage('EMARKET_COMMENTS_ANONYM');?></p>
                        <time datetime="<?=$date_format;?>">
                            <?
                            $arDate = ParseDateTime($date_format, FORMAT_DATETIME);
                            echo ((int)$arDate["DD"]).' '.ToLower(GetMessage("MONTH_".intval($arDate["MM"])."_S")). ' ' .$arDate["YYYY"];
                            ?>
                        </time>
                        <p><?=$arComment['UF_MESS_COMM']?></p>
                        <?if($date_format):?>

                        <?endif;?>
                    </div>
                    <div class="text col-md-9 col-12">
                        <div class="rating_comments">
                            <div class="ec-rating">
                                <?=ec_get_stars($arComment['UF_RATING'])?>
                                <span><?=((int)$arComment['UF_RATING']/2)?></span>
                            </div>

                            <?if($arComment['UF_RATING_LIST']) {?>
                                <a class="ec-rating-list-show" href="#" ><?=GetMessage('EMARKET_COMMENTS_RATING_SHOW')?><i class="mdi mdi-menu-down"></i></a>
                                <div class="ec-rating-list clear">
                                    <?

                                    $decode = json_decode($arComment['UF_RATING_LIST'], true);
                                    foreach($decode as $raiting_code=>$rating_val)
                                    {
                                        ?>
                                        <div class="item">
                                            <?
                                            foreach($arResult['CRITERIA'] as $arCriteria)
                                            {
                                                if($arCriteria['UF_XML_ID'] == $raiting_code)
                                                {
                                                    $arCriteriaAllRait[$arCriteria['UF_NAME']] += (int)$rating_val;
                                                    ?><span><?=$arCriteria['UF_NAME']?>:</span><?
                                                }
                                            }
                                            ?><div class="ec-rating"><?=ec_get_stars($rating_val*2)?></div>
                                        </div>
                                        <?
                                    }
                                    ?>
                                    <div class="clear_both"> </div>
                                </div>
                            <?}?>
                        </div>
                        <div class="msg">
                            <div class="msg-item msg-plus">
                                <span><?=GetMessage('EMARKET_COMMENTS_MESS_ADV_1')?></span> <p><?=$arComment['UF_MESS_ADV']?></p>
                            </div>
                            <div class="msg-item msg-minus">
                                <span><?=GetMessage('EMARKET_COMMENTS_MESS_LIM_1')?></span> <p><?=$arComment['UF_MESS_LIM']?></p>
                            </div>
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
