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

$buttonId = $this->randString();

?>
<div class="bx-subscribe" id="sender-subscribe">
<?
$frame = $this->createFrame("sender-subscribe", false)->begin();
$newMess = $arResult['MESSAGE']['TEXT'];
if ($arResult['MESSAGE']['CODE'] == 'message_confirm') {
	$newMess = GetMessage('sender_subscr_note_confirm');
}
?>
	<?if(isset($arResult['MESSAGE'])): CJSCore::Init(array("popup"));?>
		<div id="sender-subscribe-response-cont" style="display: none;">
			<div class="bx_subscribe_response_container">
				<table>
					<tr>
                        <div style="font-size: 22px;font-weight: bold;margin-bottom: 40px; text-align: center"><?=GetMessage('subscr_form_response_'.$arResult['MESSAGE']['TYPE'])?></div>
                        <td style="margin-bottom: 50px; width: 63px; height: 63px" ><img style="width: 100%" src="<?=($this->GetFolder().'/images/'.($arResult['MESSAGE']['TYPE']=='ERROR' ? 'icon_alert.png' : 'icon_ok-2.svg'))?>" alt=""></td>
						<td style="text-align: center">
							<div style="font-size: 14px; color: #3D4158; padding-bottom: 40px"><?=$newMess?></div>
							<div class="btn-sub-alert-form">
								<?=\Bitrix\Main\Localization\Loc::getMessage('K_SENDER_CLOSE')?>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<script>
			BX.ready(function(){
				var oPopup = BX.PopupWindowManager.create('sender_subscribe_component', window.body, {
					autoHide: true,
					offsetTop: 1,
					offsetLeft: 0,
					lightShadow: true,
					closeIcon: true,
					closeByEsc: true,
					overlay: {
					}
				});
				oPopup.setContent(BX('sender-subscribe-response-cont'));
				oPopup.show();
				$('.btn-sub-alert-form').click(function () {
				    $('#sender_subscribe_component').css('display', 'none');
				    $('#sender_subscribe_component').css('background-color', '');
				    $('#popup-window-overlay-sender_subscribe_component').css('display', 'none');
				})
			});
		</script>
	<?endif;?>

	<script>
		(function () {
			var btn = BX('bx_subscribe_btn_<?=$buttonId?>');
			var form = BX('bx_subscribe_subform_<?=$buttonId?>');

			if(!btn)
			{
				return;
			}

			function mailSender()
			{
				setTimeout(function() {
					if(!btn)
					{
						return;
					}

					var btn_span = btn.querySelector("span");
					var btn_subscribe_width = btn_span.style.width;
					BX.addClass(btn, "send");
					btn_span.outterHTML = "<span><i class='fa fa-check'></i> <?=GetMessage("subscr_form_button_sent")?></span>";
					if(btn_subscribe_width)
					{
						btn.querySelector("span").style["min-width"] = btn_subscribe_width+"px";
					}
				}, 400);
			}

			BX.ready(function()
			{
				BX.bind(btn, 'click', function() {
					setTimeout(mailSender, 250);
					return false;
				});
			});

			BX.bind(form, 'submit', function () {
				btn.disabled=true;
				setTimeout(function () {
					btn.disabled=false;
				}, 2000);

				return true;
			});
		})();
        BX.ready(function(){
            BX.addCustomEvent(
                'main-user-consent-request-refused',
                function(res){
                    if(res)
                    {
                        if(res.formNode.name == 'form_<?=$buttonId?>')
                        {
                            var btn = BX('bx_subscribe_btn_<?=$buttonId?>');
                            if(btn)
                                btn.disabled=true;
                        }
                    }
                }
            );
            BX.addCustomEvent(
                'main-user-consent-request-accepted',
                function(res){
                    if(res)
                    {
                        if(res.formNode.name == 'form_<?=$buttonId?>')
                        {
                            var btn = BX('bx_subscribe_btn_<?=$buttonId?>');
                            if(btn)
                                btn.disabled=false
                        }
                    }
                }
            );
        });
	</script>

	<form id="bx_subscribe_subform_<?=$buttonId?>" name="form_<?=$buttonId?>" role="form" method="post" action="<?=$arResult["FORM_ACTION"]?>">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="sender_subscription" value="add">

        <div class="subform-row row no-gutters">
            <div class="subform-col col-sm-auto col">
                <div class="bx-input-group">
                    <input class="bx-form-control" type="email" name="SENDER_SUBSCRIBE_EMAIL" value="<?=$arResult["EMAIL"]?>" title="<?=GetMessage("subscr_form_email_title")?>" placeholder="<?=htmlspecialcharsbx(GetMessage('subscr_form_email_title'))?>">
                </div>
            </div>
            <div class="subform-col col-auto">
                <div class="bx_subscribe_submit_container">
                    <button class="sender-btn btn-subscribe btn-primary" id="bx_subscribe_btn_<?=$buttonId?>">
                        <span class="d-sm-inline-block"><?=GetMessage("subscr_form_button")?></span>
                    </button>
                </div>
            </div>

            <div class="subform-col col-12" style="text-align: left;">
                <?if ($arParams['USER_CONSENT'] == 'Y'):?>
                    <div class="bx_subscribe_checkbox_container bx-sender-subscribe-agreement">
                        <?$APPLICATION->IncludeComponent(
                                "bitrix:main.userconsent.request",
                                "user-consent",
                                array(
                                    "ID" => "1",
                                    "IS_CHECKED" => "Y",
                                    "AUTO_SAVE" => "Y",
                                    "IS_LOADED" => "N",
                                    "ORIGIN_ID" => "sender/sub",
                                    "ORIGINATOR_ID" => "",
                                    "REPLACE" => array(
                                        "button_caption" => GetMessage("subscr_form_button"),
                                        "fields" => array(
                                            0 => GetMessage("subscr_form_email_title"),
                                        ),
                                    ),
                                    "COMPONENT_TEMPLATE" => "user-consent"
                                ),
                                false
                            );?>
                    </div>
                <?endif;?>
            </div>
        </div>

		<div style="<?=($arParams['HIDE_MAILINGS'] <> 'Y' ? '' : 'display: none;')?>">
			<?if(count($arResult["RUBRICS"])>0):?>
				<div class="bx-subscribe-desc"><?=GetMessage("subscr_form_title_desc")?></div>
			<?endif;?>
			<?foreach($arResult["RUBRICS"] as $itemID => $itemValue):?>
			<div class="bx_subscribe_checkbox_container">
				<input type="checkbox" name="SENDER_SUBSCRIBE_RUB_ID[]" id="SENDER_SUBSCRIBE_RUB_ID_<?=$itemValue["ID"]?>" value="<?=$itemValue["ID"]?>"<?if($itemValue["CHECKED"]) echo " checked"?>>
				<label for="SENDER_SUBSCRIBE_RUB_ID_<?=$itemValue["ID"]?>"><?=htmlspecialcharsbx($itemValue["NAME"])?></label>
			</div>
			<?endforeach;?>
		</div>


	</form>
<?
$frame->beginStub();
?>
	<?if(isset($arResult['MESSAGE'])): CJSCore::Init(array("popup"));?>
		<div id="sender-subscribe-response-cont" style="display: none;">
			<div class="bx_subscribe_response_container">
				<table>
					<tr>
						<td style="padding-right: 40px; padding-bottom: 0px;"><img src="<?=($this->GetFolder().'/images/'.($arResult['MESSAGE']['TYPE']=='ERROR' ? 'icon-alert.png' : 'icon-ok.png'))?>" alt=""></td>
						<td>
							<div style="font-size: 22px;font-weight: bold;margin-bottom: 10px;"><?=GetMessage('subscr_form_response_'.$arResult['MESSAGE']['TYPE'])?></div>
							<div style="font-size: 16px;"><?=htmlspecialcharsbx($arResult['MESSAGE']['TEXT'])?></div>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<script>
			BX.ready(function(){
				var oPopup = BX.PopupWindowManager.create('sender_subscribe_component', window.body, {
					autoHide: true,
					offsetTop: 1,
					offsetLeft: 0,
					lightShadow: true,
					closeIcon: true,
					closeByEsc: true,
					overlay: {
						backgroundColor: 'rgba(57,60,67,0.82)', opacity: '80'
					}
				});
				oPopup.setContent(BX('sender-subscribe-response-cont'));
				oPopup.show();
			});
		</script>
	<?endif;?>

	<script>
		(function () {
			var btn = BX('bx_subscribe_btn_<?=$buttonId?>');
			var form = BX('bx_subscribe_subform_<?=$buttonId?>');

			if(!btn)
			{
				return;
			}

			function mailSender()
			{
				setTimeout(function() {
					if(!btn)
					{
						return;
					}

					var btn_span = btn.querySelector("span");
					var btn_subscribe_width = btn_span.style.width;
					BX.addClass(btn, "send");
					btn_span.outterHTML = "<span><i class='fa fa-check'></i> <?=GetMessage("subscr_form_button_sent")?></span>";
					if(btn_subscribe_width)
					{
						btn.querySelector("span").style["min-width"] = btn_subscribe_width+"px";
					}
				}, 400);
			}

			BX.ready(function()
			{
				BX.bind(btn, 'click', function() {
					setTimeout(mailSender, 250);
					return false;
				});
			});

			BX.bind(form, 'submit', function () {
				btn.disabled=true;
				setTimeout(function () {
					btn.disabled=false;
				}, 2000);

				return true;
			});
		})();
	</script>

	<form id="bx_subscribe_subform_<?=$buttonId?>" role="form" method="post" action="<?=$arResult["FORM_ACTION"]?>">
		<?=bitrix_sessid_post()?>
		<input type="hidden" name="sender_subscription" value="add">
        <div class="subform-row row">
            <div class="subform-col col">
                <div class="bx-input-group">
                    <input class="bx-form-control" type="email" name="SENDER_SUBSCRIBE_EMAIL" value="" title="<?=GetMessage("subscr_form_email_title")?>" placeholder="<?=htmlspecialcharsbx(GetMessage('subscr_form_email_title'))?>">
                </div></div>
            <div class="subform-col col-auto pl-0">
                <div class="bx_subscribe_submit_container">
                    <button class="sender-btn btn-subscribe btn-primary" id="bx_subscribe_btn_<?=$buttonId?>"><span><?=GetMessage("subscr_form_button")?></span></button>
                </div>
            </div>
        </div>

		<div style="<?=($arParams['HIDE_MAILINGS'] <> 'Y' ? '' : 'display: none;')?>">
			<?if(count($arResult["RUBRICS"])>0):?>
				<div class="bx-subscribe-desc"><?=GetMessage("subscr_form_title_desc")?></div>
			<?endif;?>
			<?foreach($arResult["RUBRICS"] as $itemID => $itemValue):?>
				<div class="bx_subscribe_checkbox_container">
					<input type="checkbox" name="SENDER_SUBSCRIBE_RUB_ID[]" id="SENDER_SUBSCRIBE_RUB_ID_<?=$itemValue["ID"]?>" value="<?=$itemValue["ID"]?>">
					<label for="SENDER_SUBSCRIBE_RUB_ID_<?=$itemValue["ID"]?>"><?=htmlspecialcharsbx($itemValue["NAME"])?></label>
				</div>
			<?endforeach;?>
		</div>

		<?if ($arParams['USER_CONSENT_USE'] == 'Y'):?>
		<div class="bx_subscribe_checkbox_container bx-sender-subscribe-agreement">
			<?$APPLICATION->IncludeComponent(
				"bitrix:main.userconsent.request",
				"",
				array(
					"ID" => $arParams["USER_CONSENT_ID"],
					"IS_CHECKED" => $arParams["USER_CONSENT_IS_CHECKED"],
					"AUTO_SAVE" => "Y",
                    "IS_LOADED" => $arParams["USER_CONSENT_IS_LOADED"],
					"ORIGIN_ID" => "sender/sub",
					"ORIGINATOR_ID" => "",
					"REPLACE" => array(
						"button_caption" => GetMessage("subscr_form_button"),
						"fields" => array(GetMessage("subscr_form_email_title"))
					),
				)
			);?>
		</div>
		<?endif;?>

	</form>
<?
$frame->end();
?>
</div>
