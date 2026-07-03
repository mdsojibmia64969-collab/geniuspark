<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

use Bitrix\Main\Web;
use Bitrix\Main\Application;
use Bitrix\Main\Localization\Loc;

use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter;
CModule::IncludeModule("iblock");

Loc::loadMessages(__FILE__);

class FormQuestionProductComponent extends \CBitrixComponent implements \Bitrix\Main\Engine\Contract\Controllerable
{
    public function sendMsgAction($params = []) {
        $errors = [];
        $useCaptcha = $this->arParams["QUESTION_PRODUCT_USE_CAPTCHA"] === 'Y';
        $elementId = $this->arParams["ELEMENT_ID"];
        $iblockId = $this->arParams["QUESTION_PRODUCT_IBLOCK"];
        $eventMessageId = $this->arParams["QUESTION_PRODUCT_EVENT_MESSAGE_ID"];

        $product =   CIBlockElement::GetByID($elementId)->Fetch();

        if (!$product) {
            throw new Error('Не передан ID товара или товар не найден');
        }

        if (!$iblockId) {
            throw new Error('Не выбран инфоблок');
        }

        if ($useCaptcha) {
            $captcha_code = $params["captcha_code"];
            $captcha_word = $params["captcha_word"];

            include_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/classes/general/captcha.php");
            $cpt = new CCaptcha();
            $captchaPass = COption::GetOptionString("main", "captcha_password", "");
            if (!$cpt->CheckCodeCrypt($captcha_word, $captcha_code, $captchaPass)) {
                $errors['captcha_word'] = 'Неправильный проверочный код';
            }
        }

        $name = $params['name'];
        $phone = $params['phone'];
        $email = $params['email'];
        $ask = $params['ask'];

        if(strlen($name) < 2) {
            $errors['name'] = 'Имя должно содержать больше 2 символов';
        }

        if(strlen($phone) != 18) {
            $errors['phone'] = 'Некорректный номер телефона';
        }

        if (count($errors)) {
            return [
                'status' => 'errors',
                'errors' => $errors
            ];
        }

        // добавление заявки
        $arFields = array(
            "ACTIVE"            => "N",
            "DATE_ACTIVE_FROM"  => ConvertTimeStamp(time(), "FULL"),
            "NAME"              => "{$name}, {$phone}",
            "IBLOCK_ID"         => $iblockId,
        );
        $oElement = new CIBlockElement();
        $idElement = $oElement->Add($arFields, false, false, true);

        CIBlockElement::SetPropertyValueCode($idElement, "PRODUCT", $product['ID']);
        CIBlockElement::SetPropertyValueCode($idElement, "NAME", $name);
        CIBlockElement::SetPropertyValueCode($idElement, "PHONE", $phone);
        CIBlockElement::SetPropertyValueCode($idElement, "EMAIL", $email);
        CIBlockElement::SetPropertyValueCode($idElement, "ASK", $ask);

        if ($oElement->LAST_ERROR) {
            throw new Error($oElement->LAST_ERROR);
        }
        if ( ! $idElement) {
            throw new Error('Не удалось сохранить вопрос');
        }

        if ($eventMessageId) {
            $arEventFields = array(
                "PRODUCT"  => $product['NAME'],
                "NAME" => $name,
                "PHONE" => $phone,
                "EMAIL" => $email,
                "ASK" => $ask,
            );
            $event = CEvent::Send($eventMessageId, SITE_ID, $arEventFields);
        }

        return ['status' => 'success'];
    }

    public function configureActions()
    {
        return [
            'sendMsg' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod(
                        [ActionFilter\HttpMethod::METHOD_POST]
                    ),
                    new ActionFilter\Csrf(),
                ],
                'postfilters' => []
            ]
        ];
    }

    protected function listKeysSignedParameters()
    {
        return [
            'ELEMENT_ID',
            'QUESTION_PRODUCT_USE_CAPTCHA',
            'QUESTION_PRODUCT_IBLOCK',
            'QUESTION_PRODUCT_EVENT_MESSAGE_ID'
        ];
    }

    public function executeComponent()
    {
        global $APPLICATION, $USER;
        $request = Application::getInstance()->getContext()->getRequest();
        $method =  $request->get('method');
        $name_comp =  $request->get('name_comp');

        if($request->isAjaxRequest()&& $this->getName() == $name_comp)
        {
            $APPLICATION->RestartBuffer();
            if($method)
            {
                if(method_exists($this,$method))
                {
                    $this->$method($USER, $request, $this->arParams);

                }else{
                    return $this->ResJson(array(
                        'error' => true,
                        'msg' => "Not params"
                    ));
                }
            }else
            {
                return $this->ResJson(array(
                    'error' => true,
                    'msg' => "Not params"
                ));
            }
        } else {
            $useCaptcha = $this->arParams["QUESTION_PRODUCT_USE_CAPTCHA"] === 'Y';

            $this->arResult['USE_CAPTCHA'] = $useCaptcha;

            if ($this->arResult['USE_CAPTCHA']) {
                $this->arResult["capCode"] =  htmlspecialcharsbx($APPLICATION->CaptchaGetCode());
            }
        }

        $tpl = "";
        $this->includeComponentTemplate($tpl);
        return $this->arResult;
    }

    public function  ResJson($arRes)
    {
        return $arRes;

    }
}