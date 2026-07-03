<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
global $USER;
?>

<div class="ask-popup ask-popup_type_form askPopup">
    <div class="ask-popup__container">
        <h3 class="form-ask__title"><?=$arParams['QUESTION_PRODUCT_FORM_NAME']?></h3>
        <button type="button" class="ask-popup__close"></button>

        <div class="alert alert-danger"></div>

        <form name="form-ask" class="form-ask">
            <fieldset class="form-ask__enter-block">
                <label class="form-ask__label">
                    <input class="form-ask__input" name="name" type="text" placeholder="Имя" value="<?=$USER->GetFirstName()?>">
                </label>
                <label class="form-ask__label">
                    <input class="form-ask__input input_phone" name="phone" type="text" placeholder="Телефон">
                </label>
                <label class="form-ask__label">
                    <input class="form-ask__input" name="email" type="email" placeholder="E-mail" value="<?=$USER->GetEmail()?>">
                </label>
                <label class="form-ask__label">
                    <textarea class="form-ask__textarea" name="ask" placeholder="Ваш вопрос"></textarea>
                </label>

                <?php if($arResult['USE_CAPTCHA']):?>
                    <?php
                    $dynamicArea = new \Bitrix\Main\Composite\StaticArea("modal_captcha_call");
                    $dynamicArea->startDynamicArea();
                    ?>
                    <div class="form-ask-captcha">
                        <input type="hidden" id="captcha_code_form_ask" name="captcha_code" value="<?=$arResult["capCode"]?>">
                        <div class="form-ask-captcha-base">
                            <input type="text" class="form-ask__input" id="captcha_word_form_ask" name="captcha_word" placeholder="Проверочный код">
                            <img src="/bitrix/tools/captcha.php?captcha_code=<?=$arResult["capCode"]?>" width="150" height="44" id="captcha_img_form_ask">
                        </div>
                    </div>
                    <?php
                    $dynamicArea->finishDynamicArea();
                    ?>
                <?php endif?>

            </fieldset>
            <fieldset class="form-ask__btn-block">
                <button class="form-ask__submit" type="submit"><?=$arParams['QUESTION_PRODUCT_SUBMIT_FORM_BTN']?></button>
            </fieldset>
        </form>
        <div class="question-form-msg">
            <span><?=$arParams['QUESTION_PRODUCT_SUCCESS_TEXT']?></span>
        </div>
    </div>
</div>

<script>
    var params_def2 = {
        signedParameters2: '<?=CUtil::JSEscape($this->getComponent()->getSignedParameters())?>'
    }

    document.addEventListener("DOMContentLoaded", ready);
    if (typeof popupAsk === 'undefined') {
        let popupAsk;
    }

    function ready(){
        // modal
        class NewPopup {
            constructor(popup){
                this._popup = popup.popupElement;
                this._buttonClosePopup = this._popup.querySelector('.ask-popup__close');
                this._popupContainer = this._popup.querySelector('.ask-popup__container');
                this._keyClose = popup.keyClose;
                this._form = this._popup.querySelector('form');
                this.wrapperClickOverlay = (e) => this._clickOverlay.call(this, e);
                this.wrapperClickButtonClose = (e) => this._clickButtonClose.call(this, e);
                this.wrapperHandleEscClose = (e) => this._handleEscClose.call(this, e);

                $(".askPopup input[name='phone']").mask("+7 (000) 000-00-00",{
                    placeholder: "+7 (___) ___-__-__"
                });

                $('.askPopup input[type=text], .askPopup input[type=email], .askPopup textarea').keyup(function(){
                    if ($('.askPopup .alert').hasClass('view')) {
                        $('.askPopup .alert').removeClass('view');
                    }
                });
            }

            submit(e) {
                e.preventDefault();

                const formData = {};
                $.map($(this._form).serializeArray(), function(n, i){
                    formData[n['name']] = n['value'];
                })

                const inputs = this._form.querySelectorAll('input, textarea, button');
                inputs.forEach(item => item.disabled = true);

                var request = BX.ajax.runComponentAction('a-de:form.question.product', 'sendMsg', {
                    mode:'class',
                    signedParameters:params_def2.signedParameters2,
                    data: {
                        params: formData
                    },
                });

                request.then(function (response) {
                    inputs.forEach(item => item.disabled = false);

                    const data = response.data;

                    if (data.status === 'success') {
                        $('.askPopup').addClass('form-success-send');
                    } else if (data.status === 'errors') {
                        $('.askPopup .alert').html('<p>'+(Object.values(data.errors) || []).join('</p><p>')+'</p>');
                        $('.askPopup .alert').addClass('view');
                    }

                }, function (response) {
                    inputs.forEach(item => item.disabled = false);
                    if (Array.isArray(response.errors) && response.errors.length && response.errors[0].message) {
                        $('.askPopup .alert').html(response.errors[0].message);
                        $('.askPopup .alert').addClass('view');
                    } else if (response.status === 'error') {
                        $('.askPopup .alert').html('Ошибка');
                        $('.askPopup .alert').addClass('view');
                    }
                });
            }

            open(){
                this._popup.classList.add('ask-popup_opened');
                document.addEventListener('keydown', this.wrapperHandleEscClose);
            }

            close(){
                this._popup.classList.remove('ask-popup_opened');
                document.removeEventListener('keydown', this.wrapperHandleEscClose);

            }

            _handleEscClose(e){
                if(e.key === this._keyClose){
                    this.close();
                }
            }

            _clickOverlay(e){
                if(e.target === this._popup){
                    this.close();
                }
            }

            _clickButtonClose(e){
                if(e.target === this._buttonClosePopup){
                    this.close();
                }
            }

            setEventListeners(){
                this._popup.addEventListener('mousedown', this.wrapperClickOverlay);
                this._popup.addEventListener('click', this.wrapperClickButtonClose);
                this._form.addEventListener('submit', this.submit.bind(this));
            }
        }

        let arrayPopupAsk = {
            popupElement: document.querySelector('.askPopup'),
            buttonOpenPopup: Array.from(document.querySelectorAll('.product-detail_btn-ask')),
            keyClose: 'Escape'
        }

        if(arrayPopupAsk.popupElement && arrayPopupAsk.buttonOpenPopup.length > 0){
            popupAsk = new NewPopup(arrayPopupAsk);
            popupAsk.setEventListeners();
        }
    }
</script>