<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}?>
<?php
$this->setFrameMode(true);
?>

<script type="text/javascript">
    var params_def = {
        id: '<?=$arParams['ELEMENT_ID']?>',
        signedParameters:'<?=$this->getComponent()->getSignedParameters()?>'
    }
</script>

 <div id="OneClickEmodal" class="emodal_form">
    <div class="emodal-title">
        <span><?=$arParams['K_ONE_FORM_TITLE']?></span>
        <a href="#" onclick="oneClick.close(); return false;" id="close_onebay" class="mdi mdi-close"></a>
      </div>
        <div class="emodal_content">
            <form>

                <div class="form_inputs">
                  <input type="hidden" name="method" value="sendMsg">
                  <input type="hidden" name="name_comp" value="krayt:one.click">
                  <input type="text"  id="one_click_name" placeholder="<?=GetMessage('K_INPUT_PL_NAME')?>" name="name" value="" size="0">
                  <input type="text" id="one_click_phone" class="input_phone" placeholder="<?=GetMessage('K_INPUT_PL_PHONE')?>" name="phone" value="" size="0">
                </div>

                <?if ($arParams['USER_CONSENT'] == 'Y'):?>
                    <div class="pk_wrp">
                    <?$APPLICATION->IncludeComponent(
                        "bitrix:main.userconsent.request",
                        "user-consent",
                        array(
                            "LABEL_TEXT" => ($arParams['LABEL_TEXT'])? $arParams['LABEL_TEXT'] : '',
                            "ID" => $arParams["USER_CONSENT_ID"],
                            "IS_CHECKED" => $arParams["USER_CONSENT_IS_CHECKED"],
                            "INPUT_NAME" => "pk",
                            "AUTO_SAVE" => "Y",
                            "IS_LOADED" => $arParams["USER_CONSENT_IS_LOADED"],
                            "REPLACE" => array(
                                "button_caption" => $arParams['K_ONE_BTN_SEND'],
                                "fields" => array(
                                    rtrim(GetMessage("K_INPUT_PL_NAME"), ":"),
                                    rtrim(GetMessage("K_INPUT_PL_PHONE"), ":"),

                                )
                            ),
                        )
                    );?></div>
                <?endif;?>

                <input type="button" id="one-click-btn-send" onclick="oneClick.sendMsg(this);return false;" name="web_form_submit" value="<?=$arParams['K_ONE_BTN_SEND']?>" class="btn btn_blue">
             </form>
             <div id="wrp_msg">
                <span></span>
             </div>
        </div>
</div>
 <div class="background"></div>
