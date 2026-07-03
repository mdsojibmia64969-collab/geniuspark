<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

$this->setFrameMode(true);
include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/captcha.php");
use Bitrix\Main\Localization\Loc;
$this->addExternalJS($templateFolder  . "/assets/sliders/fancybox/fancybox.js");
$this->addExternalJS($templateFolder  . "/assets/sliders/script.js");
$this->addExternalCSS($templateFolder  . "/assets/sliders/fancybox/fancybox.css");
$this->addExternalCSS($templateFolder  . "/assets/sliders/style.css");

$this->addExternalJS($templateFolder  . "/assets/upload/script.js");
$this->addExternalCSS($templateFolder  . "/assets/upload/style.css");
//create Captcha
$cpt = new CCaptcha();
$captchaPass = COption::GetOptionString("main", "captcha_password", "");
if(strlen($captchaPass) <= 0)
{
    $captchaPass = randString(10);
    COption::SetOptionString("main", "captcha_password", $captchaPass);
}
$cpt->SetCodeCrypt($captchaPass);

//def
$ec_comm_bool = false;


function ec_get_stars($rating)
{
    $rating = intval($rating);
    for($i=1; $i<=10; $i++)
    {
        if(($i == $rating) && ($i%2))
        {
            echo '<div class="star half"></div>';
            $i++;
            continue;
        }
        if(!($i%2))
        {
            if($i < $rating)
            {
                echo '<div class="star"></div>';
            }
            elseif($i == $rating)
            {
                echo '<div class="star"></div>';
            }
            elseif($i > $rating)
            {
                echo '<div class="star empty"></div>';
            }
        }
    }
}
?>

<script>
    window.ecCommentFormData = new FormData();
</script>

<input id="ec_this_folder" type="hidden" value="<?=$this->GetFolder();?>">
<input id="ec_this_id" type="hidden" value="<?=$arResult['ID'];?>">
<input id="ec_this_iblock" type="hidden" value="<?=$arParams['IBLOCK_ID']?>">
<input id="ec_this_hlblock_pc" type="hidden" value="<?=$arParams['HLBLOCK_PROP_CODE']?>">
<input id="ec_property_rating" name="PROPERTIES_RATING" type="hidden" value="<?=$arParams['PROPERTIES_RATING']?>">

<?if ($arResult['COMMENTS']) {?>
<div class="wrap-rating-comments">
	<div class="rating">
		<div class="all_rating"><?=GetMessage('ALL_RATING')?></div>
        <div class="wrapper-of-stars-list">
		<div class="stars-list d-flex"><?=ec_get_stars($arResult['RATING'])?></div>
		<div class="count-rating"><?=((int)$arResult['RATING']/2)?></div>
        </div>
	</div>
	<div>
		<span class="btn btn-green-border ec_comment_show btn-comments-with" href="#"><?=GetMessage('EMARKET_COMMENTS_BT_SHOW')?></span>
	</div>
</div>
<?}?>

<div class="emarket-comments">
	<!--COMMENTS-HEAD-->

		<h2><?=GetMessage('EMARKET_COMMENTS_TITLE')?> (<?=count($arResult['COMMENTS']);?>)</h2>
	<? if (empty($arResult['COMMENTS'])) {?>
	<div class="reviews-header">
        <div class="reviews-header-row row align-items-center">
	          <div class="noComBlock">
			          <div class="noComSvg col-12 d-flex justify-content-center">
				          <svg width="69" height="69" viewBox="0 0 69 69" fill="none" xmlns="http://www.w3.org/2000/svg">
					          <path d="M59.5664 29.1094C58.8226 29.1094 58.2188 29.7132 58.2188 30.457C58.2188 31.2009 58.8226 31.8047 59.5664 31.8047C60.3102 31.8047 60.9141 31.2009 60.9141 30.457C60.9141 29.7132 60.3102 29.1094 59.5664 29.1094Z" fill="#8F919E"/>
					          <path d="M37.1953 15.6328C37.9392 15.6328 38.543 15.029 38.543 14.2852C38.543 13.5413 37.9392 12.9375 37.1953 12.9375C36.4515 12.9375 35.8477 13.5413 35.8477 14.2852C35.8477 15.029 36.4515 15.6328 37.1953 15.6328Z" fill="#8F919E"/>
					          <path d="M64.957 21.0234H46.6289V8.89453C46.6289 6.66511 44.8154 4.85156 42.5859 4.85156H4.04297C1.81355 4.85156 0 6.66511 0 8.89453V35.8477C0 38.0771 1.81355 39.8906 4.04297 39.8906H8.08594V46.6289C8.08594 47.836 9.54467 48.4235 10.3864 47.5817L18.0775 39.8906H22.3711V52.0195C22.3711 54.249 24.1846 56.0625 26.4141 56.0625H50.9225L58.6136 63.7536C59.4564 64.5964 60.9141 64.0052 60.9141 62.8008V56.0625H64.957C67.1865 56.0625 69 54.249 69 52.0195V25.0664C69 22.837 67.1865 21.0234 64.957 21.0234ZM9.43359 23.7172H22.6027C22.4532 24.1394 22.3711 24.5926 22.3711 25.0648V29.1094H9.43359C8.68922 29.1094 8.08594 29.7127 8.08594 30.457C8.08594 31.2014 8.68922 31.8047 9.43359 31.8047H22.3711V37.1953H17.5195C17.1621 37.1953 16.8194 37.3374 16.5667 37.5901L10.7812 43.3751V38.543C10.7812 37.7986 10.178 37.1953 9.43359 37.1953H4.04297C3.29965 37.1953 2.69531 36.591 2.69531 35.8477V8.89453C2.69531 8.15121 3.29965 7.54688 4.04297 7.54688H42.5859C43.3293 7.54688 43.9336 8.15121 43.9336 8.89453V21.0234C42.0374 21.0234 11.3324 21.0234 9.43359 21.0234C8.68922 21.0234 8.08594 21.6267 8.08594 22.3711C8.08594 23.1155 8.68922 23.7172 9.43359 23.7172ZM66.3047 52.0195C66.3047 52.7628 65.7003 53.3672 64.957 53.3672H59.5664C58.822 53.3672 58.2188 53.9705 58.2188 54.7148V59.5469L52.4333 53.762C52.1806 53.5093 51.8379 53.3672 51.4805 53.3672H26.4141C25.6707 53.3672 25.0664 52.7623 25.0664 52.0195V25.0664C25.0664 24.3231 25.6707 23.7188 26.4141 23.7188H64.957C65.7003 23.7188 66.3047 24.3231 66.3047 25.0664V52.0195Z" fill="#8F919E"/>
					          <path d="M9.43359 15.6328H31.8047C32.5491 15.6328 33.1523 15.0295 33.1523 14.2852C33.1523 13.5408 32.5491 12.9375 31.8047 12.9375H9.43359C8.68922 12.9375 8.08594 13.5408 8.08594 14.2852C8.08594 15.0295 8.68922 15.6328 9.43359 15.6328Z" fill="#8F919E"/>
					          <path d="M31.8047 31.8047H54.1758C54.9202 31.8047 55.5234 31.2014 55.5234 30.457C55.5234 29.7127 54.9202 29.1094 54.1758 29.1094H31.8047C31.0603 29.1094 30.457 29.7127 30.457 30.457C30.457 31.2014 31.0603 31.8047 31.8047 31.8047Z" fill="#8F919E"/>
					          <path d="M59.5664 37.1953H31.8047C31.0603 37.1953 30.457 37.7986 30.457 38.543C30.457 39.2873 31.0603 39.8906 31.8047 39.8906H59.5664C60.3108 39.8906 60.9141 39.2873 60.9141 38.543C60.9141 37.7986 60.3108 37.1953 59.5664 37.1953Z" fill="#8F919E"/>
					          <path d="M59.5664 45.2812H31.8047C31.0603 45.2812 30.457 45.8845 30.457 46.6289C30.457 47.3733 31.0603 47.9766 31.8047 47.9766H59.5664C60.3108 47.9766 60.9141 47.3733 60.9141 46.6289C60.9141 45.8845 60.3108 45.2812 59.5664 45.2812Z" fill="#8F919E"/>
				          </svg>
			          </div>
			        <div class="title-comments col-12 d-flex justify-content-center">
				        <?=Loc::getMessage('K_NOT_COMMENTS')?>
			        </div>
		          <div class="">
			          <span class="btn btn-green-border ec_comment_show" href="#"><?=GetMessage('EMARKET_COMMENTS_BT_SHOW')?></span>
		          </div>
	          </div>
        </div>
    </div>
	<?}?>

    <!--COMMENTS-ADD-->
    <div class="ec-comments-add">
        <div class="ec-left row">
            <div class="col-lg-6 col-md-7 col-12">
                <span><?=GetMessage('EMARKET_COMMENTS_USER_NAME')?></span>
                <input class="ec-input-param" placeholder="<? echo $placeholder ;?>" name="UF_NAME" type="text" value="<?=$USER->GetLogin();?>">
                <input class="ec-input-param"  id="EMARKET_COMMENT_PREMODERATION" name="EMARKET_COMMENT_PREMODERATION" type="hidden" value="<?=$arParams['EMARKET_COMMENT_PREMODERATION']?>">

                <span><?=GetMessage('EMARKET_COMMENTS_MESS_CITY')?></span>
                <input class="ec-input-param" name="UF_MESS_COMM" >

                <span><?=GetMessage('EMARKET_COMMENTS_MESS_ADV')?></span>
                <textarea class="ec-input-param" name="UF_MESS_ADV"></textarea>

                <span class="not-required"><?=GetMessage('EMARKET_COMMENTS_MESS_LIM')?></span>
                <textarea class="ec-input-param" name="UF_MESS_LIM"></textarea>

                <?if($arParams['USE_REVIEWS_UPLOAD_MEDIA'] === 'Y'):?>
                    <span class="not-required">Добавьте фото и видео</span>
                    <?require_once dirname(__FILE__) . '/upload_form.php'?>
                <?endif;?>

                <div class="ec-comments-captcha_title">
                    <span><?=GetMessage('EMARKET_COMMENTS_TITLE_CAPTCHA')?></span>
                </div>

                <div class="ec-comments-captcha">
                    <a href="#" id="ec_reload_captcha"></a>
                    <input type="hidden" id="captcha_code" name="captcha_code" value="<?=htmlspecialchars($cpt->GetCodeCrypt());?>">
                    <div class="row m-0">
                        <input type="text" class="ec-input-param col" id="captcha_word" name="captcha_word">
                        <img class="col-auto pr-0" src="/bitrix/tools/captcha.php?captcha_code=<?=htmlspecialchars($cpt->GetCodeCrypt());?>" id="captcha_img">
                    </div>
                </div>
            </div>

            <div class="comments_rating col-lg-6 col-md-5 col-12">
                <span><?=GetMessage('EMARKET_COMMENTS_MARK_PRODUCT')?></span>
                <?if($arResult['CRITERIA'] && is_array($arResult['CRITERIA'])):?>
                <div class="ec-rating">
                    <?foreach($arResult['CRITERIA'] as $arCriteria) {?>
                        <div class="ec-criteria"
                             data-code="<?=$arCriteria['UF_XML_ID']?>"
                             data-id="<?=$arCriteria['ID']?>">
                            <span><?=$arCriteria['UF_NAME']?>:</span>
                            <div class="ec-criteria-rating">
                                <a class="star empty"></a>
                                <a class="star empty"></a>
                                <a class="star empty"></a>
                                <a class="star empty"></a>
                                <a class="star empty"></a>
                            </div>
                            <div class="ec-criteria-val">0</div>
                        </div>
                    <?}?>
                    <div class="ec-criteria-full">
                        <span><?=GetMessage('EMARKET_COMMENTS_RATING_OVERALL')?>:</span>
                        <input type="hidden" class="ec-input-param" name="UF_RATING" id="UF_RATING" value='0'>
                        <input type="hidden" class="ec-input-param" name="UF_RATING_LIST" value='0'>
                        <div class="ec-criteria-rating">
                            <a class="star empty"></a>
                            <a class="star empty"></a>
                            <a class="star empty"></a>
                            <a class="star empty"></a>
                            <a class="star empty"></a>
                        </div>
                        <div class="ec-criteria-val">0</div>
                    </div>
                    <div class="error-rating"><?=GetMessage('K_ERROR_RATING')?></div>
                </div>
                <?endif;?>
            </div>
            <div style="clear: both;"></div>
            <div class="required_fields">
                <p><span></span><?=GetMessage('EMARKET_COMMENTS_REQUIRED')?></p>
            </div>
            <div class="ec_comments_new_buttons">
                <a id="ec_comment_add" class="ec-button btn btn-primary orange" href="#"><?=GetMessage('EMARKET_COMMENTS_BT_ADD')?></a>
                <a id="ec_comment_cancel" class="ec-button ec-button_2 btn btn-green-border orange" href="#"><?=GetMessage('EMARKET_COMMENTS_BT_CANCEL')?></a>
            </div>
        </div>
    </div>
    <!--COMMENTS-LIST-->
    <div id="comment_list_wrp">
        <?$component->commentListTpl()?>
    </div>
</div>
<script>
    BX.message({EMARKET_COMMENTS_DOST:'<?=Loc::getMessage("EMARKET_COMMENTS_DOST")?>'});
    BX.message({EMARKET_COMMENTS_NED:'<?=Loc::getMessage("EMARKET_COMMENTS_NED")?>'});
    BX.message({EMARKET_COMMENTS_COM:'<?=Loc::getMessage("EMARKET_COMMENTS_COM")?>'});
    BX.message({EMARKET_COMMENTS_NOW:'<?=Loc::getMessage("EMARKET_COMMENTS_NOW")?>'});
    BX.message({
        MODAL_MODERATION_TITLE:'<?=Loc::getMessage("K_MODAL_MODERATION_TITLE")?>',
        MODAL_MODERATION_TEXT:'<?=Loc::getMessage("K_MODAL_MODERATION_TEXT")?>'

    });
</script>
<?$this->SetViewTarget("better_review", 52);?>

<h2><?=GetMessage('EMARKET_COMMENTS_REV')?> </h2>
<div class="item_info_section">
    <?if(empty($bestComment)) {?>
        <p><?=Loc::getMessage('K_NOT_REVIEWS')?></p>
        <a id="comment_show" class="not_com btn btn_blue link tab_link" href="#tab_4"><?=GetMessage("TEXT_REVIEV")?></a>
    <?}?>
    <?if(!empty($bestComment)) {?>
        <div class="author">
            <p class="name">
                <?if($bestComment['UF_NAME']) echo $bestComment['UF_NAME']; else echo GetMessage('EMARKET_COMMENTS_ANONYM');?>
            </p>

            <time datetime="<?=$date_format;?>">
                <?echo ((int)$arDate["DD"]).' '.ToLower(GetMessage("MONTH_".intval($arDate["MM"])."_S")).$arDate["YYYY"];?>
            </time>

            <!-- <?if($bestComment['UF_TERM_OF_USE']) {?>
			<span>
                            <?=GetMessage('EMARKET_COMMENTS_TERM_OF_USE')?>:
                            <?=$bestComment['UF_TERM_OF_USE']?>
			</span>
                    <?}?> !-->
        </div>
        <div class="bx_item_rating big">
            <span><?=GetMessage('EMARKET_COMMENTS_RATING_OVERALL')?>:</span>
            <div class="rating">
                <?=ec_get_stars($arResult['RATING'])?>
            </div>
            <span><?=((int)$arResult['RATING']/2.0)?></span>
        </div>

        <?foreach($arCriteriaAllRait as $name=>$rating_val) {?>
            <div class="bx_item_rating">
                <b class="small"><?=$name?>:</b>
                <?=ec_get_stars($rating_val*2/count($arResult['COMMENTS']))?>
                <span><?=round($rating_val/count($arResult['COMMENTS']), 2)?></span>
            </div>
        <?}?>
        <div class="best-comment">
            <div class="msg">
                <span><?=GetMessage('EMARKET_COMMENTS_MESS_ADV_1')?></span><p><?=$bestComment['UF_MESS_ADV']?></p>
                <span><?=GetMessage('EMARKET_COMMENTS_MESS_LIM_1')?></span><p><?=$bestComment['UF_MESS_LIM']?></p>
            </div>
        </div>
        <div class="row">
            <a class="col-xs-6 link tab_link" href="#tab_4"><?=GetMessage("TEXT_SHOW_ALL")?></a>
            <div class="col-xs-6">
                <a id="comment_show" class="btn btn_blue link tab_link" href="#tab_4"><?=GetMessage("TEXT_REVIEV")?></a>
            </div>
        </div>

    <?}?>
</div>

<?$this->EndViewTarget();?>
<?if(is_array($arResult['COMMENTS']) && count($arResult['COMMENTS']) > 0):?>
<script>
    $(function (){
      var cntWrpComments  = $("#comments-tab").find('[data-entity="comments-cnt"]');
      if(cntWrpComments.length)
      {
          cntWrpComments.text(" (<?=count($arResult['COMMENTS'])?>)");
      }
    });
</script>
<?endif;?>