<?
$arProps = array();
$arJson = array();
if(is_array($_POST['PROPFV']))
{

    foreach($_POST['PROPFV'] as $k=>$v)
    {
        if(intval($k) > 0  && $v)
        {
            $arProps[$k] = $v;
        }
    }
}

if(count($arProps) > 0 )
{
    $arJson["PROP"] = $arProps;
}
if($arJson["PROP"] && is_array($arJson["PROP"]))
    {
        foreach ($arJson["PROP"] as $kP=>$pp)
        {
            if(empty($pp))
            {
                unset($arJson["PROP"][$kP]);
            }
        }
    }
$arPrice = array();
if(intval($_POST['PRICE_FROM']) > 0)
{
    $arPrice['PRICE_FROM'] = intval($_POST['PRICE_FROM']);
}
if(intval($_POST['PRICE_TO']) > 0)
{
    $arPrice['PRICE_TO'] = intval($_POST['PRICE_TO']);
}

if($_POST['ID'] && $arPrice['PRICE_TO'] > 0 && $arPrice['PRICE_TO'] > 0 &&  $arPrice['PRICE_TO'] <= $arPrice['PRICE_FROM'])
{
    $error = new _CIBlockError(2, 'PRICE_FROM_TO', 'Цена от не может быть меньше или равна цене до.');
}
if(!$error)
{
    if(count($arPrice) > 0)
    $arJson["PRICE"] = $arPrice;
    $_POST['PREVIEW_TEXT'] =  \Bitrix\Main\Web\Json::encode($arJson);
}
