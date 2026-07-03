<?
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

use Bitrix\Main\Localization\Loc;

CJSCore::Init(array("popup"));

if (!empty($arResult["errorMessage"]))
{
	if (!is_array($arResult["errorMessage"]))
	{
		ShowError($arResult["errorMessage"]);
	}
	else
	{
		foreach ($arResult["errorMessage"] as $errorMessage)
		{
			ShowError($errorMessage);
		}
	}
}
else
{
	if ($arParams['REFRESHED_COMPONENT_MODE'] === 'Y')
	{
		$wrapperId = str_shuffle(substr($arResult['SIGNED_PARAMS'],0,10));
		?>
		<div class="bx-sap">
			<div class="bx-sap_wrapper" id="bx-sap<?=$wrapperId?>">
				<?
				if ($arParams['SELL_VALUES_FROM_VAR'] != 'Y')
				{
					if ($arParams['SELL_SHOW_FIXED_VALUES'] === 'Y')
					{
						?>
								<h3 class="mb-2"><?= Loc::getMessage("SAP_FIXED_PAYMENT") ?></h3>
								<div class="sale-accountpay-fixedpay-container">
									<div class="sale-accountpay-fixedpay-list">
										<?
										foreach ($arParams["SELL_TOTAL"] as $valueChanging)
										{
											?>
											<div class="sale-accountpay-fixedpay-item"><?=CUtil::JSEscape(htmlspecialcharsbx($valueChanging))?></div>
											<?
										}
										?>
									</div>
								</div>
						<?
					}
					?>
						<div class="form-horizontal">
							<h3 class="my-2"><?=Loc::getMessage("SAP_SUM")?></h3>
							<div class="form_group">
								<div class='input-group'>
									<?
									/*$inputElement = "<input type='text' placeholder='0.00' class='form-control sale-accountpay-input text-right' value='0.00' " ."name=".CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"]))." " .($arParams['SELL_USER_INPUT'] === 'N' ? "disabled" :""). ">";
									$tempCurrencyRow = trim(str_replace("#", "", $arResult['FORMATED_CURRENCY']));
									$labelWrapper = "
										<div class='input-group-append'>
											<span class='input-group-text' id='inputGroupPrepend'>".$tempCurrencyRow."</span>
										</div>";
									$currencyRow = str_replace($tempCurrencyRow, $labelWrapper, $arResult['FORMATED_CURRENCY']);
									$currencyRow = str_replace($tempCurrencyRow, $labelWrapper, $arResult['FORMATED_CURRENCY']);
									$currencyRow = str_replace("#", $inputElement, $currencyRow);
									echo $currencyRow;
									*/?>
                                    <?
                                    $inputElement = "
										<input type='text' placeholder='0.00' 
											class='form-control sale-accountpay-input text-right' value='0.00' "
                                        ."name=".CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"]))." "
                                        .($arParams['SELL_USER_INPUT'] === 'N' ? "disabled" :"").
                                        ">";
                                    $tempCurrencyRow = trim(str_replace("", "", $arResult['FORMATED_CURRENCY']));
                                    $labelWrapper = "
										<div class='input-group-append'>
											<span class='input-group-text' id='inputGroupPrepend'>".$tempCurrencyRow."</span>
										</div>";

                                    $currencyRow = str_replace($tempCurrencyRow, $labelWrapper, $arResult['FORMATED_CURRENCY']);
                                    $currencyRow = str_replace($tempCurrencyRow, $labelWrapper, $arResult['FORMATED_CURRENCY']);
                                    //$currencyRow = str_replace("#", $inputElement, $currencyRow, $countt);
                                    $currencyRow = substr_replace($currencyRow, $inputElement, 0, 1);

                                    echo $currencyRow;
                                    ?>
								</div>
							</div>
						</div>
				<?
				}
				else
				{
					if ($arParams['SELL_SHOW_RESULT_SUM'] === 'Y')
					{
						?>
						<div class="mb-3">
							<div class="col">
								<h3 class="mb-2"><?=Loc::getMessage("SAP_SUM")?></h3>
								<h2 class="mb-2"><?=SaleFormatCurrency($arResult["SELL_VAR_PRICE_VALUE"], $arParams['SELL_CURRENCY'])?></h2>
							</div>
						</div>
						<?
					}
					?>
					<div class="sale-accountpay-input-wrapper">
							<input type="hidden" name="<?=CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"]))?>" class="sale-accountpay-input" value="<?=CUtil::JSEscape(htmlspecialcharsbx($arResult["SELL_VAR_PRICE_VALUE"]))?>">
					</div>
					<?
				}
				?>
				<div class="sale-accountpay-pp-wrapper">
						<h3 class="mb-2"><?=Loc::getMessage("SAP_TYPE_PAYMENT_TITLE")?></h3>
						<div class="row sale-accountpay-pp">
							<?
							foreach ($arResult['PAYSYSTEMS_LIST'] as $key => $paySystem)
							{
							?>
								<div class="sale-accountpay-pp-company col-sm-4 col-6 <?= ($key == 0) ? 'bx-selected' :""?>">
									<div class="sale-accountpay-pp-company-graf-container">
										<input type="checkbox" class="sale-accountpay-pp-company-checkbox" name="PAY_SYSTEM_ID" value="<?=$paySystem['ID']?>" <?= ($key == 0) ? "checked='checked'" :""?>>
										<?
										if (isset($paySystem['LOGOTIP']))
										{
										?>
											<div class="sale-accountpay-pp-company-image" style="background-image: url(<?=$paySystem['LOGOTIP']?>);">
											</div>
										<?
										}
										?>
									</div>
									<div class="sale-accountpay-pp-company-smalltitle"><?=CUtil::JSEscape(htmlspecialcharsbx($paySystem['NAME']))?></div>
								</div>
							<?
							}
							?>
						</div>
					</div>
				<div class="sale-account-pay-btn-wrapper">
						<a href="" class="btn-primary sale-account-pay-button"><?=Loc::getMessage("SAP_BUTTON")?></a>
				</div>
            </div>
		</div>
		<?
		$javascriptParams = array(
			"alertMessages" => array("wrongInput" => Loc::getMessage('SAP_ERROR_INPUT')),
			"url" => CUtil::JSEscape($this->__component->GetPath().'/ajax.php'),
			"templateFolder" => CUtil::JSEscape($templateFolder),
			"templateName" => $this->__component->GetTemplateName(),
			"signedParams" => $arResult['SIGNED_PARAMS'],
			"wrapperId" => $wrapperId
		);
		$javascriptParams = CUtil::PhpToJSObject($javascriptParams);
		?>
		<script>
			var sc = new BX.saleAccountPay(<?=$javascriptParams?>);
		</script>
	<?
	}
	else
	{
		?>
		<h3><?=Loc::getMessage("SAP_BUY_MONEY")?></h3>
		<form method="post" name="buyMoney" action="">
			<?
			foreach($arResult["AMOUNT_TO_SHOW"] as $value)
			{
				?>
				<input type="radio" name="<?=CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"]))?>"
					value="<?=$value["ID"]?>" id="<?=CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"])).$value["ID"]?>">
				<label for="<?=CUtil::JSEscape(htmlspecialcharsbx($arParams["VAR"])).$value["ID"]?>"><?=$value["NAME"]?></label>
				<br />
				<?
			}
			?>
			<input type="submit" class="btn btn-primary" name="button" value="<?=GetMessage("SAP_BUTTON")?>">
		</form>
		<?
	}
}
