<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?></main>

<div class="mail-subscribe-container lazy-bg"  data-bg-src="<?=SITE_DIR?>include/sofaNew.png">
    <div class="mail-subscribe w1200">
        <div class="subscribe-row row justify-content-center align-items-center">
            <div class="subscribe-col col-lg-5 col-12">
                <div class="subscribe-title">
                    <div class="subscribe-title-icon">
                        <img src="<?=SITE_DIR?>include/icon_mail.svg" alt="">
                    </div>
                    <div class="subscribe-title-text">
                        <?php $APPLICATION->IncludeFile(SITE_DIR . 'include/subscribe-title.php') ?>
                    </div>
                </div>
            </div>
            <div class="subscribe-col col-lg-7 col-12">
                <? $APPLICATION->IncludeComponent(
                "bitrix:sender.subscribe",
                "subscribe",
                array(
                    "AJAX_MODE" => "Y",
                    "AJAX_OPTION_ADDITIONAL" => "",
                    "AJAX_OPTION_HISTORY" => "N",
                    "AJAX_OPTION_JUMP" => "N",
                    "AJAX_OPTION_STYLE" => "Y",
                    "CACHE_TIME" => "3600",
                    "CACHE_TYPE" => "A",
                    "CONFIRMATION" => "N",
                    "HIDE_MAILINGS" => "Y",
                    "SET_TITLE" => "N",
                    "SHOW_HIDDEN" => "N",
                    "USER_CONSENT" => "Y",
                    "USER_CONSENT_ID" => "1",
                    "USER_CONSENT_IS_CHECKED" => "Y",
                    "USER_CONSENT_IS_LOADED" => "Y",
                    "USE_PERSONALIZATION" => "N",
                    "COMPONENT_TEMPLATE" => "subscribe"
                ),
                false
            ); ?>
            </div>
        </div>
    </div>
</div>

<div class="btn-back-mobile d-none">
    <a href="" class="btn-back" onclick="javascript:history.back(); return false;"><i
                class="return"></i><span><?= GetMessage("FOOTER_BACK"); ?></span></a>
</div>

    <a href="#" class="scrollup d-none" style="display: block;" id="upbutton">
        <span class="circle">
            <span class="circle-in">
                <span class="arrow-in"></span>
            </span>
        </span>
    </a>
<footer class="footer">
    <div class="footer-top">
        <div class="w1200">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 footer-col">
                    <div class="footer-title">
                        <?php $APPLICATION->IncludeFile(SITE_DIR . 'include/footer/footer_title_1.php') ?></div>
                    <div class="footer-menu-catalog">
                        <? $APPLICATION->IncludeComponent(
                    "bitrix:menu",
                    "bottom_menu",
                    array(
                        "ROOT_MENU_TYPE" => "bottom",
                        "MAX_LEVEL" => "5",
                        "CHILD_MENU_TYPE" => "bottom",
                        "USE_EXT" => "N",
                        "DELAY" => "N",
                        "ALLOW_MULTI_SELECT" => "N",
                        "MENU_CACHE_TYPE" => "A",
                        "MENU_CACHE_TIME" => "3600",
                        "MENU_CACHE_USE_GROUPS" => "N",
                        "MENU_CACHE_GET_VARS" => array(
                        ),
                        "COMPONENT_TEMPLATE" => "bottom_menu"
                    ),
                    false
                ); ?>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 footer-col">
                    <div class="footer-title">
                        <?php $APPLICATION->IncludeFile(SITE_DIR . 'include/footer/footer_title_2.php') ?></div>
                    <div class="footer-menu-bottom">
                        <? $APPLICATION->IncludeComponent(
	"bitrix:menu",
	"bottom_menu",
	array(
		"ROOT_MENU_TYPE" => "top",
		"MAX_LEVEL" => "4",
		"CHILD_MENU_TYPE" => "top",
		"USE_EXT" => "N",
		"DELAY" => "N",
		"ALLOW_MULTI_SELECT" => "N",
		"MENU_CACHE_TYPE" => "A",
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_USE_GROUPS" => "N",
		"MENU_CACHE_GET_VARS" => array(
		),
		"COMPONENT_TEMPLATE" => "bottom_menu"
	),
	false
); ?>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 footer-col">
                    <div class="footer-title">
                        <?php $APPLICATION->IncludeFile(SITE_DIR . 'include/footer/footer_title_3.php') ?></div>
                    <div class="footer-menu footer-contacts">
                        <div class="footer-contact-item">
                            <span class="footer_subtitle"><?=\Bitrix\Main\Localization\Loc::getMessage('K_PHONE')?></span> <span><a href="tel:+74952492923">+7 (495) 249-29-23</a></span>
                        </div>
                        <div class="footer-contact-item">
							<span class="footer_subtitle"><?=\Bitrix\Main\Localization\Loc::getMessage('K_EMAIL')?></span> <a href="mailto:Info@geniuspark.ru">Info@geniuspark.ru</a>
                        </div>
                        <div class="footer-contact-item">
                            <span class="footer_subtitle"><?=\Bitrix\Main\Localization\Loc::getMessage('K_ADRESS')?></span> <span>141825, Московская область, г. Дмитров, 4-й км автодороги Дмитров-Орудьево-Жуковка, д. 7, стр. 2</span>
                        </div>
                        <div class="footer-contact-item">
                            <span class="footer_subtitle"><?=\Bitrix\Main\Localization\Loc::getMessage('K_SHEDULE')?></span><span>Пн.-Пт. с 9:00 до 18:00, Сб.-Вс. выходной</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 footer-col">
                    <div class="footer-title">
                        <?php $APPLICATION->IncludeFile(SITE_DIR . 'include/footer/footer_title_4.php') ?></div>
                        <div class="footer-menu footer-social">
                            <? $APPLICATION->IncludeComponent(
	"krayt:social.networks", 
	".default", 
	array(
		"COMPONENT_TEMPLATE" => ".default",
		"LINK_TO_VK" => "https://vk.com/geniuspark_mebel",
		"LINK_TO_INST" => "#",
		"LINK_TO_FACEBOOK" => "#",
		"LINK_TO_TEL" => "",
		"LINK_TO_WHATSAPP" => "",
		"LINK_TO_VIBER" => ""
	),
	false
); ?>

                    </div>
                </div>
            </div>

            <div class="c-footer d-none">
                <div class="footer-left">
                    <a class="footer-logo" href="<?= SITE_DIR ?>"></a>
                    <br><br>
                       
                            <div class="copyright">
                                &nbsp;
                                <?/*<a href="https://krayt.shop/?utm_source=demo_shop" target="_blank"><?=\Bitrix\Main\Localization\Loc::getMessage('K_KRAYT')?></a>*/?>
                                </div>
                    
                </div>
                <div class="footer-right">
                    <div class="footer-right-block">
                        <? $APPLICATION->IncludeComponent(
                            "bitrix:menu",
                            "bottom_menu",
                            array(
                                "ROOT_MENU_TYPE" => "bottom",
                                "MAX_LEVEL" => "1",
                                "CHILD_MENU_TYPE" => "bottom",
                                "USE_EXT" => "N",
                                "DELAY" => "N",
                                "ALLOW_MULTI_SELECT" => "N",
                                "MENU_CACHE_TYPE" => "A",
                                "MENU_CACHE_TIME" => "3600",
                                "MENU_CACHE_USE_GROUPS" => "N",
                                "MENU_CACHE_GET_VARS" => array("")
                            ),
                            false
                        ); ?>
                    </div>
                    <div class="footer-right-block">
                        <div class="sub-right-block">
                            <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/rezhim.php")); ?>
                        </div>
                        <div class="sub-right-block">
                            <div class="footer-middle-round">
                                <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/rabota.php")); ?>
                            </div>
                        </div>
                    </div>
                    <div class="footer-right-block social">
                        <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/socset.php")); ?>
                    </div>
                    <div class="footer-right-block contacts">
                        <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/contact.php")); ?>
                        <div class="phone">
                            <div class="phone_mobile">
                                <div class="contain">
                                    <div><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/tel_one.php")); ?></div>
                                    <div><?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/tel_two.php")); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
	      <div id="bx-composite-banner" class="composit-footer">

	      </div>
        <div class="w1200">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-auto col-8">
                    <div class="footer-bottom-copyright">
                        <span><?php $APPLICATION->IncludeFile(SITE_DIR.'include/footer/copy_1.php') ?></span>
                    </div>
                </div>
                <div class="col-lg-auto col-4">
                    <div class="footer-bottom-copyright footer-bottom-copyright-second">
                        &nbsp;
                        <?/*<span><a target="_blank" href="https://krayt.shop/"><?=\Bitrix\Main\Localization\Loc::getMessage('K_KRAYT')?></a></span>*/?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="left_panel">
    <div class="head">
	    <div class="logo_wrapper_left_menu">
	      <i class="close-btn"></i>
	      <a href="<?= SITE_DIR ?>" class="logo">
           <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/logo.php")); ?>
        </a>
	    </div>
      <div class="auth_form_and_close">
	      <a href="<?= SITE_DIR ?>favorite/" class="top-icon favorit_icon_box">
		      <?
		      $mas_forewer_cookie = explode("|", $_COOKIE['FOREVER']);
		      $mas_ok = array();
		      foreach ($mas_forewer_cookie as $value) {
			      if (!empty($value)) {
				      $mas_ok[] = $value;
			      }
		      }
		      ?>
		      <span class="icon top-icon-item">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="3d4158" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M19.9861 6.64575C19.9807 6.57601 19.9745 6.52255 19.969 6.48584C19.6892 3.31739 17.3646 0.809479 14.3478 0.809479C12.6001 0.809479 11.0029 1.63653 9.95712 2.97731C8.93572 1.62751 7.39939 0.809479 5.6609 0.809479C2.65437 0.809479 0.33519 3.3004 0.0365841 6.50384C0.0308439 6.54118 0.0250647 6.58663 0.0197931 6.64009C-0.0312436 7.15764 0.0112024 7.84341 0.208438 8.67898C0.627509 10.4543 1.60748 12.0712 2.98965 13.3241L9.42598 18.9831C9.73946 19.2587 10.2086 19.2598 10.5233 18.9855L17.0068 13.3358C18.535 11.7454 19.4432 10.3148 19.8033 8.66621C19.984 7.8383 20.0261 7.15701 19.9861 6.64575ZM18.1756 8.31086C17.8924 9.60744 17.1388 10.7945 15.858 12.1315L9.97871 17.2506L4.09918 12.0813C2.97141 11.0589 2.16994 9.73642 1.82994 8.29622C1.67558 7.64227 1.64457 7.14096 1.68144 6.76746L1.69319 6.68366C1.90749 4.27131 3.5721 2.47557 5.6609 2.47557C7.21594 2.47557 8.53895 3.42395 9.18192 4.94713C9.46846 5.62587 10.4303 5.62587 10.7169 4.94713C11.3469 3.45449 12.7638 2.47557 14.3478 2.47557C16.4367 2.47557 18.1012 4.27143 18.3155 6.68448C18.3213 6.73298 18.3229 6.74642 18.3251 6.77558C18.3526 7.128 18.3207 7.64618 18.1756 8.31086Z"/>
                                    </svg>
                                </span>
		      <span class="circle-num<?= (count($mas_ok) == 0 ? ' d-none' : '') ?>"><?= count($mas_ok); ?></span>
	      </a>
	      <div class="top-icon compare_icon_box" id="open__compare">
		      <? $APPLICATION->IncludeComponent(
			      "bitrix:main.include",
			      "",
			      Array(
				      "AREA_FILE_RECURSIVE" => "Y",
				      "AREA_FILE_SHOW" => "file",
				      "AREA_FILE_SUFFIX" => "inc",
				      "COMPOSITE_FRAME_MODE" => "A",
				      "COMPOSITE_FRAME_TYPE" => "AUTO",
				      "EDIT_TEMPLATE" => "",
				      "PATH" => SITE_DIR . "include/header/bitrix_catalog_compare_list.php"
			      )
		      ); ?>

	      </div>
        <div class="auth_form">
          <? $APPLICATION->IncludeComponent(
              "bitrix:system.auth.form",
              "top_auth",
              array(
                  "FORGOT_PASSWORD_URL" => "",
                  "PROFILE_URL" => SITE_DIR . "personal",
                  "REGISTER_URL" => SITE_DIR . "personal/",
                  "SHOW_ERRORS" => "N",
                  "COMPONENT_TEMPLATE" => "top_auth"
              ),
              false
          ); ?>
        </div>
      </div>
    </div>
    <div class="content">
        <div class="content-box">

          <div class="search">
              <? $APPLICATION->IncludeComponent(
                  "bitrix:main.include",
                  "",
                  Array(
                      "AREA_FILE_RECURSIVE" => "Y",
                      "AREA_FILE_SHOW" => "file",
                      "AREA_FILE_SUFFIX" => "inc",
                      "COMPOSITE_FRAME_MODE" => "A",
                      "COMPOSITE_FRAME_TYPE" => "AUTO",
                      "EDIT_TEMPLATE" => "",
                      "PATH" => SITE_DIR . "include/footer/bitrix_search_title_mobile.php"
                  )
              ); ?>
          </div>

            <? $APPLICATION->IncludeComponent("bitrix:menu", "menu_catalog-mobile", Array(
                "ROOT_MENU_TYPE" => "catalog_top",
                "MAX_LEVEL" => "5",
                "CHILD_MENU_TYPE" => "catalog_top",
                "USE_EXT" => "Y",
                "DELAY" => "N",
                "ALLOW_MULTI_SELECT" => "Y",
                "MENU_CACHE_TYPE" => "A",
                "MENU_CACHE_TIME" => "3600",
                "MENU_CACHE_USE_GROUPS" => "N",
                "MENU_CACHE_GET_VARS" => "",
            ),
                false,
                array('HIDE_ICONS' => 'Y')
            ); ?>

            <? $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "top_menu",
                array(
                    "ROOT_MENU_TYPE" => "top",
                    "MAX_LEVEL" => "4",
                    "CHILD_MENU_TYPE" => "top",
                    "USE_EXT" => "N",
                    "DELAY" => "N",
                    "ALLOW_MULTI_SELECT" => "N",
                    "MENU_CACHE_TYPE" => "A",
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_USE_GROUPS" => "N",
                    "MENU_CACHE_GET_VARS" => array("")
                ),
                false
            ); ?>

        </div>
    </div>
		<div class="contacts-wrapper-mobile-menu">
		<div class="contacts-title-mobile-menu col-auto">
			<h2><?=\Bitrix\Main\Localization\Loc::getMessage('K_TITLE_KONTACKT')?></h2>
		</div>
    <div class="mobile_stores">
    <?$APPLICATION->IncludeComponent(
        "bitrix:catalog.store.list",
        "top_store",
        array(
            "CACHE_TIME" => "36000000",
            "CACHE_TYPE" => "A",
            "MAP_TYPE" => "0",
            "PATH_TO_ELEMENT" => "#store_id#",
            "PHONE" => "Y",
            "SCHEDULE" => "Y",
            "SET_TITLE" => "N",
            "TITLE" => "",
            "COMPONENT_TEMPLATE" => "top_store"
        ),
        false,
        [
            "HIDE_ICONS"=> "Y"
        ]
    );?>
    </div>
    <div class="contact-item">
        <span class="header_icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 20 20">
            <path fill="#3D4158" d="M18.421 13.168c-1.234 0-2.442-.192-3.587-.57-.56-.193-1.194-.044-1.561.33l-2.27 1.715C8.396 13.253 6.728 11.586 5.357 9l1.668-2.217c.42-.42.57-1.035.39-1.61a11.43 11.43 0 01-.574-3.594A1.58 1.58 0 005.263 0H1.58A1.58 1.58 0 000 1.579C0 11.736 8.264 20 18.421 20A1.58 1.58 0 0020 18.421v-3.674a1.58 1.58 0 00-1.579-1.579z"/>
          </svg>
        </span>
        <span>
        <a href="" class="change_PHONE"></a>
        </span>
    </div>
    <div class="contact-item">
         <span class="header_icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 20 20">
                <path fill="#3D4158" d="M10 0C4.478 0 0 4.478 0 10c0 5.523 4.478 10 10 10 5.523 0 10-4.477 10-10 0-5.522-4.477-10-10-10zm6.458 10.833H10A.833.833 0 019.167 10V3.542a.833.833 0 111.666 0v5.625h5.625a.833.833 0 110 1.666z"/>
              </svg>
         </span>
        <span class="change_SCHEDULE"></span>
    </div>
    <div class="contact-item">
          <span class="header_icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 20 20">
                <path fill="#3D4158" d="M13.257 10.103L20 14.365V5.66l-6.743 4.443zM0 5.66v8.705l6.742-4.262L0 5.66zM18.75 3.125H1.25c-.624 0-1.119.465-1.212 1.064L10 10.752l9.963-6.563c-.094-.599-.59-1.064-1.213-1.064zM12.113 10.858l-1.77 1.165a.625.625 0 01-.687 0l-1.768-1.167L.04 15.82c.096.594.589 1.055 1.21 1.055h17.5c.621 0 1.114-.461 1.21-1.055l-7.848-4.962z"/>
              </svg>
          </span>
        <span><a href="mailto:furniture@mail.ru" class="change_EMAIL"></a></span>
    </div>
</div>

<div class="col-auto social-mobile-left-menu">
	<? $APPLICATION->IncludeComponent(
		"krayt:social.networks",
		".default",
		array(
			"COMPONENT_TEMPLATE" => ".default",
			"LINK_TO_VK" => "#",
			"LINK_TO_INST" => "#",
			"LINK_TO_FACEBOOK" => "#",
			"LINK_TO_TEL" => "",
			"LINK_TO_WHATSAPP" => "",
			"LINK_TO_VIBER" => ""
		),
		false
	); ?>
</div>
</div>

<div id="loader-modal">
  <div class="wrapper_loader">
    <div class="preloader"></div>
    <svg class="svg1" width="30" height="20" viewBox="0 0 30 20" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M29.1211 5.60547H26.4844V2.96875C26.4844 1.51486 25.3015 0.332031 23.8477 0.332031H6.15234C4.69846 0.332031 3.51562 1.51486 3.51562 2.96875V5.60547H0.878906C0.393516 5.60547 0 5.99898 0 6.48438V17.0312C0 17.5166 0.393516 17.9102 0.878906 17.9102H3.51562V18.7891C3.51562 19.2745 3.90914 19.668 4.39453 19.668C4.87992 19.668 5.27344 19.2745 5.27344 18.7891V17.9102H24.7266V18.7891C24.7266 19.2745 25.1201 19.668 25.6055 19.668C26.0909 19.668 26.4844 19.2745 26.4844 18.7891V17.9102H29.1211C29.6065 17.9102 30 17.5166 30 17.0312V6.48438C30 5.99898 29.6065 5.60547 29.1211 5.60547ZM24.7266 2.96875V5.60547H23.8477C23.3623 5.60547 22.9688 5.99898 22.9688 6.48438V9.12109H15.8789V2.08984H23.8477C24.3323 2.08984 24.7266 2.48412 24.7266 2.96875ZM5.27344 12.6367V10.8789H14.1211V12.6367H5.27344ZM15.8789 10.8789H24.7266V12.6367H15.8789V10.8789ZM5.27344 2.96875C5.27344 2.48412 5.66772 2.08984 6.15234 2.08984H14.1211V9.12109H7.03125V6.48438C7.03125 5.99898 6.63773 5.60547 6.15234 5.60547H5.27344V2.96875ZM28.2422 16.1523H1.75781V7.36328H5.27344V9.12109H4.39453C3.90914 9.12109 3.51562 9.51461 3.51562 10V13.5156C3.51562 14.001 3.90914 14.3945 4.39453 14.3945H25.6055C26.0909 14.3945 26.4844 14.001 26.4844 13.5156V10C26.4844 9.51461 26.0909 9.12109 25.6055 9.12109H24.7266V7.36328H28.2422V16.1523Z" fill="#3D4158"/>
    </svg>
    <svg class="svg2" xmlns="http://www.w3.org/2000/svg" width="28" height="30" fill="none" viewBox="0 0 28 30">
      <path fill="#3D4158" d="M17.516 15.82a.879.879 0 00.879-.879v-3.515a.879.879 0 00-1.758 0v3.515c0 .486.393.88.879.88z"/>
      <path fill="#3D4158" d="M26.305 0H1.695a.879.879 0 000 1.758h.88v25.605c0 .486.393.88.878.88H6.09v.878a.879.879 0 001.758 0v-.879h12.304v.88a.879.879 0 001.758 0v-.88h2.637a.879.879 0 00.879-.879V1.758h.879a.879.879 0 000-1.758zm-2.637 5.273V22.97h-8.79V5.273h8.79zM4.332 22.97V8.789h8.79v14.18h-8.79zm8.79-15.938h-8.79V5.273h8.79v1.758zm-8.79 19.453v-1.757h19.336v1.757H4.332zM23.668 3.516H4.332V1.758h19.336v1.758z"/>
    </svg>
    <svg class="svg3" width="30" height="26" viewBox="0 0 30 26" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M29.1211 0.695312H0.878906C0.393516 0.695312 0 1.08883 0 1.57422C0 2.05961 0.393516 2.45312 0.878906 2.45312H1.81641V22.668C1.81641 23.1534 2.20992 23.5469 2.69531 23.5469H5.33203V24.4258C5.33203 24.9112 5.72555 25.3047 6.21094 25.3047C6.69633 25.3047 7.08984 24.9112 7.08984 24.4258V23.5469H22.9102V24.4258C22.9102 24.9112 23.3037 25.3047 23.7891 25.3047C24.2745 25.3047 24.668 24.9112 24.668 24.4258V23.5469H27.3047C27.7901 23.5469 28.1836 23.1534 28.1836 22.668V2.45312H29.1211C29.6065 2.45312 30 2.05961 30 1.57422C30 1.08883 29.6065 0.695312 29.1211 0.695312ZM26.4258 9.48438V14.7578H15.8789V9.48438H26.4258ZM14.1211 14.7578H3.57422V9.48438H14.1211V14.7578ZM3.57422 16.5156H14.1211V21.7891H3.57422V16.5156ZM15.8789 21.7891V16.5156H26.4258V21.7891H15.8789ZM26.4258 7.72656H3.57422V2.45312H26.4258V7.72656Z" fill="#3D4158"/>
    </svg>
  </div>
</div>
<div class="product_card_fast" id="FastViewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
        <div class="modal-dialog modal-dialog-centered product_card_wrp">
            <div class="modal-content">
                <div class="product_card__content">
                    <div class="product_card">
                        <div class="product_row">
                            <div class="container_wrp">
                                <div id="FastViewModal_content" class="clearfix">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal"></button>
            </div>
        </div>
    </div>
<div class="overflow"></div>
<?php $APPLICATION->IncludeFile(SITE_DIR . 'include/metrica.php') ?>
<?php $APPLICATION->IncludeFile(SITE_DIR . 'include/personal_cookie.php') ?>
</body>
</html>