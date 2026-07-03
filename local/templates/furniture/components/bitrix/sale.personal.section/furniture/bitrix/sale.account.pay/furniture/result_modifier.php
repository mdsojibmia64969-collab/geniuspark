<?php

foreach ($arResult['PAYSYSTEMS_LIST'] as &$pay)
{

    $resM = Bitrix\Sale\PaySystem\Manager::getById($pay['ID']);

    if($resM['LOGOTIP'])
    {
        $pay['LOGOTIP'] = CFile::GetPath($resM['LOGOTIP']);
    }

}