<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
    die();

if(\Bitrix\Main\Loader::includeModule("krayt.furniture")){

    $ID_CATALOG_BLOCK = CKrayt_furniture::getCatalogIblock();
    $ID_CATALOG_BLOCK_TYPE = CKrayt_furniture::getCatalogIblockType();
}
else{
    return false;
}

$curPage = $APPLICATION->GetCurPage();
//CJSCore::Init(array("jquery3","ajax"));
?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no"/>
        <link rel="preload" href="<?=SITE_TEMPLATE_PATH?>/fonts/Montserrat/Montserrat-Regular.otf" crossorigin="anonymous" as="font" type="font/otf">
        <link rel="preload" href="<?=SITE_TEMPLATE_PATH?>/fonts/Montserrat/Montserrat-SemiBold.otf" crossorigin="anonymous" as="font" type="font/otf">
        <link rel="preload" href="<?=SITE_TEMPLATE_PATH?>/fonts/Montserrat/Montserrat-ExtraBold.otf" crossorigin="anonymous" as="font" type="font/otf">
        <link rel="preload" href="<?=SITE_TEMPLATE_PATH?>/fonts/Montserrat/Montserrat-Bold.ttf" crossorigin="anonymous" as="font" type="font/ttf">
        <title><? $APPLICATION->ShowTitle() ?></title>
        <link rel="shortcut icon" type="image/x-icon" href="<?= SITE_TEMPLATE_PATH ?>/images/favicon.ico"/>
        <?=CKrayt_furniture::getStyleLabelProp(SITE_ID)?>
        <?
        use Bitrix\Main\Page\Asset;

        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/bootstrap_v4.css");
        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/mCustomScrollbar.css");

        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/swiper.min.css");
      //  Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/jquery.fancybox.css");
        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/js/slick/slick.css");
        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/js/jQueryFormStyler/jquery.formstyler.css");
        Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/js/jQueryFormStyler/jquery.formstyler.theme.css");
      //  Asset::getInstance()->addCss(SITE_TEMPLATE_PATH."/css/jquery.scrolling-tabs.css");

        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery-3.3.1.min.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/boostrap_min_tab_modal.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/mCustomScrollbar.min.js");

        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/slick/slick.min.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jQueryFormStyler/jquery.formstyler.min.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.cookie.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.nicescroll.js");
        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/popper.js");

        Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/script.js");


        ?>


        <? $APPLICATION->ShowHead(); ?>
        <script>
            BX.message({
                'SITE_TEMPLATE_PATH': '<?=SITE_TEMPLATE_PATH?>'
            });
        </script>
    </head>
<body>
<? $APPLICATION->ShowPanel() ?>
    <header class="header">
	    <?php
	    $APPLICATION->IncludeComponent(
	"bitrix:search.title", 
	"search", 
	array(
		"CATEGORY_0" => array(
			0 => "iblock_catalog",
		),
		"CATEGORY_0_iblock_catalog" => array(
			0 => "37",
		),
		"CATEGORY_0_TITLE" => "",
		"CHECK_DATES" => "N",
		"CONTAINER_ID" => "title-search",
		"INPUT_ID" => "title-search-input",
		"NUM_CATEGORIES" => "1",
		"ORDER" => "date",
		"PAGE" => "#SITE_DIR#catalog/search.php",
		"SHOW_INPUT" => "Y",
		"SHOW_OTHERS" => "Y",
		"TOP_COUNT" => "10",
		"USE_LANGUAGE_GUESS" => "N",
		"SHOW_PREVIEW" => "Y",
		"COMPONENT_TEMPLATE" => "search",
		"CATEGORY_OTHERS_TITLE" => "",
		//"CATEGORY_0_iblock_content" => array(
		//	0 => "11",
		//	1 => "15",
		//),
		//"CATEGORY_0_iblock_offers" => array(
		//	0 => "3",
		//)
	),
	false
); ?>
        <div class="header-wrapper pt-3 pb-3">
            <div class="w1200">
                <div class="header-row row align-items-center justify-content-between">
                    <div class="col-auto logo-wrapper">
	                    <div class="catalog-nav-box">
		                    <a href="#" class="opener_left_block">
			                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="17" fill="none" viewBox="0 0 26 17">
				                    <path fill="#5262A6" d="M0 0h26v3H0zM0 7h26v3H0zM0 14h26v3H0z"/>
			                    </svg>
		                    </a>
	                    </div>
                        <a href="<?= SITE_DIR ?>" class="logo">
                            <?php $APPLICATION->IncludeComponent("bitrix:main.include", "", Array("AREA_FILE_SHOW" => "file", "PATH" => SITE_DIR . "include/logo.php")); ?>
                        </a>
                    </div>
                    <div class="col-auto top-nav-wrapper-col">
                        <nav class="top-nav-wrapper">
                            <? $APPLICATION->IncludeComponent(
	"bitrix:menu",
	"top_menu",
	array(
		"ROOT_MENU_TYPE" => "top",
		"MAX_LEVEL" => "4",
		"CHILD_MENU_TYPE" => "top_links",
		"USE_EXT" => "N",
		"DELAY" => "N",
		"ALLOW_MULTI_SELECT" => "N",
		"MENU_CACHE_TYPE" => "A",
		"MENU_CACHE_TIME" => "3600",
		"MENU_CACHE_USE_GROUPS" => "N",
		"MENU_CACHE_GET_VARS" => array(
		),
		"COMPONENT_TEMPLATE" => "top_menu"
	),
	false
); ?>
                        </nav>
                    </div>
                    <div class="col-auto phone-wrapper">
                        <div class="phone">
                            <div class="phone_mobile">
                                <div class="contain">
                                    <div class="header-phone">
                                        <a href="" class="change_PHONE">&nbsp;</a>
                                    </div>
                                    <div class="header-timejob">
                                        <p class="change_SCHEDULE">&nbsp;</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto top-icon-col">
                        <div class="top-icon-wrapper d-flex align-items-center justify-content-between">
	                        <div class="phone-mobile-header">
		                        <a href="" class="change_PHONE"></a>
		                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
			                        <g clip-path="url(#clip0)">
				                        <path d="M12.7598 20.0001C12.7103 20.0001 12.6607 19.9999 12.6106 19.9994C11.0694 19.9858 9.48851 19.5269 7.91205 18.6353C6.67421 17.9353 5.42992 16.9638 4.21383 15.7476C1.44276 12.9766 0.0252734 10.1646 0.000782083 7.38994C-0.0147642 5.63149 0.185072 3.07323 2.09149 1.16677C2.83642 0.42184 3.76576 0.00767551 4.70826 0.000605464L4.73334 0.000488281H4.73986C5.8806 0.000488281 6.93982 0.624645 7.50488 1.63062L8.14189 2.76468L8.15274 2.7873C8.47656 3.46188 8.63507 3.98003 8.66671 4.46735C8.71198 5.16448 8.48691 5.76773 7.99779 6.26049L6.22766 8.0953C6.49078 8.82309 7.16407 10.3923 8.44351 11.6745C9.71007 12.9383 11.237 13.583 11.9604 13.8366L13.7348 11.995C14.232 11.4987 14.8219 11.2618 15.4873 11.2908C15.9985 11.3131 16.5374 11.4842 17.2346 11.8455L17.2578 11.858L18.3699 12.4827C19.3778 13.0488 20.0024 14.111 20 15.2547L19.9999 15.2822C19.9928 16.2218 19.5787 17.1511 18.8338 17.896C18.0058 18.724 16.9618 19.3136 15.7307 19.6485C14.8621 19.8848 13.8888 20.0001 12.7598 20.0001ZM4.73932 1.56293C4.73822 1.56293 4.73717 1.56293 4.73607 1.56293L4.71967 1.56301C4.19043 1.56699 3.64928 1.81862 3.19633 2.27158C1.70521 3.76269 1.5501 5.89898 1.56315 7.37611C1.58393 9.72677 2.84743 12.1716 5.31859 14.6428C7.81545 17.1397 10.2735 18.4162 12.6244 18.437C14.0962 18.4501 16.2266 18.2935 17.7289 16.7912C18.1819 16.3382 18.4335 15.7971 18.4375 15.2675L18.4376 15.2486C18.4388 14.6731 18.1196 14.1341 17.6047 13.8449L16.5043 13.2268C15.4193 12.6668 15.1076 12.8341 14.8436 13.0958L12.4366 15.5942L11.9979 15.4842C11.8916 15.4576 9.372 14.8086 7.33926 12.7798L7.3382 12.7788C5.31418 10.7508 4.61346 8.201 4.5846 8.09343L4.47019 7.66669L6.88674 5.16198C7.11509 4.93316 7.29262 4.61493 6.75479 3.48559L6.14266 2.39579C5.85388 1.88186 5.3164 1.56293 4.73932 1.56293ZM17.2542 2.74628C15.4836 0.975647 13.1294 0.000527342 10.6253 0.000527342V1.56297C14.933 1.56297 18.4376 5.06753 18.4376 9.37518H20C20 6.87109 19.0249 4.51688 17.2542 2.74628ZM10.6253 6.25026V7.8127C11.4869 7.8127 12.1878 8.51361 12.1878 9.37514H13.7502C13.7502 7.65208 12.3484 6.25026 10.6253 6.25026ZM10.6253 3.12537V4.68781C13.2099 4.68781 15.3127 6.79055 15.3127 9.37514H16.8751C16.8751 5.92902 14.0715 3.12537 10.6253 3.12537Z" fill="#3D4158"/>
			                        </g>
			                        <defs>
				                        <clipPath id="clip0">
					                        <rect width="20" height="20" fill="white"/>
				                        </clipPath>
			                        </defs>
		                        </svg>
	                        </div>
                            <div class="top-auth d-flex align-items-center justify-content-between">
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

                            <div class="panel_box d-flex align-items-center justify-content-between ">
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
			                            "PATH" => SITE_DIR . "include/header/bitrix_search_title.php"
		                            )
	                            ); ?>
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
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                                <div class="top-icon basket_icon_box" id="open__basket">
                                    <? $APPLICATION->IncludeComponent(
                                        "bitrix:sale.basket.basket.line",
                                        "mini_basket",
                                        array(
                                            "HIDE_ON_BASKET_PAGES" => "Y",
                                            "PATH_TO_BASKET" => SITE_DIR."personal/cart/",
                                            "PATH_TO_ORDER" => SITE_DIR."personal/order/make/",
                                            "PATH_TO_PERSONAL" => SITE_DIR."personal/",
                                            "PATH_TO_PROFILE" => SITE_DIR."personal/",
                                            "PATH_TO_REGISTER" => SITE_DIR."login/",
                                            "POSITION_FIXED" => "N",
                                            "POSITION_HORIZONTAL" => "right",
                                            "POSITION_VERTICAL" => "top",
                                            "SHOW_AUTHOR" => "Y",
                                            "SHOW_DELAY" => "N",
                                            "SHOW_EMPTY_VALUES" => "Y",
                                            "SHOW_IMAGE" => "Y",
                                            "SHOW_NOTAVAIL" => "N",
                                            "SHOW_NUM_PRODUCTS" => "Y",
                                            "SHOW_PERSONAL_LINK" => "N",
                                            "SHOW_PRICE" => "Y",
                                            "SHOW_PRODUCTS" => "Y",
                                            "SHOW_SUMMARY" => "Y",
                                            "SHOW_TOTAL_PRICE" => "Y",
                                            "COMPONENT_TEMPLATE" => "mini_basket",
                                            "PATH_TO_AUTHORIZE" => "",
                                            "SHOW_SUBSCRIBE" => "N",
                                            "SHOW_REGISTRATION" => "Y",
                                            "MAX_IMAGE_SIZE" => "70"
                                        ),
                                        false
                                    ); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="catalog-wrapper">
            <div class="hamburger">
                <div class="hamburger-wrapper">
                <button class="humburger_btn"></button>
                    <div class="catalog-section">
                        <? $APPLICATION->IncludeComponent(
                            "bitrix:main.include",
                            "ajax",
                            Array(
                                "AREA_FILE_RECURSIVE" => "Y",
                                "AREA_FILE_SHOW" => "file",
                                "AREA_FILE_SUFFIX" => "inc",
                                "COMPOSITE_FRAME_MODE" => "A",
                                "COMPOSITE_FRAME_TYPE" => "AUTO",
                                "JS_EVENT_AJAX" => '',
                                "PATH" => SITE_DIR . "include/header/header_full_catalog.php"
                            )
                        ); ?>
                    </div>
                    <div data-bg-src="<?=SITE_DIR?>include/sofa_contacts.png"  class="contacts-section lazy-bg">
                      <div class="contacts-section_title">
                        <?=Bitrix\Main\Localization\Loc::getMessage('K_TITLE_KONTACKT')?>
                      </div>
                      <div class="contacts-section_content">
                        <div class="contacts-section_top">
                          <div class="contact-item">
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
                                    <path fill="#3D4158" d="M10 0C4.478 0 0 4.478 0 10c0 5.523 4.478 10 10 10 5.523 0 10-4.477 10-10 0-5.522-4.477-10-10-10zm6.458 10.833H10A.833.833 0 019.167 10V3.542a.833.833 0 111.666 0v5.625h5.625a.833.833 0 110 1.666z"/>
                                  </svg>
                                </span>
                              <span class="change_SCHEDULE"></span>
                          </div>
                          <div class="contact-item">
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
                        <div class="contacts-section_bottom">
                          <div class="social-item">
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
                      </div>
                    </div>
                </div>
            </div>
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
                    "PATH" => SITE_DIR . "include/header/left_menu_catalog.php"
                )
            ); ?>
        </div>
    </header>


<main>
<?
if ($curPage != SITE_DIR."index.php" && !(substr_count($curPage, '/catalog/') == 1)) { //-catalog sections
    ?>
    <?if($APPLICATION->GetProperty("BREADCRUMBS") != "N"):?>
        <? $APPLICATION->IncludeComponent(
            "bitrix:breadcrumb",
            "main",
            Array(
                "PATH" => "",
                "SITE_ID" => "ss",
                "START_FROM" => "0"
            )
        ); ?>
    <?endif;?>
<?}?>
