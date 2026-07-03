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
$this->setFrameMode(true);
?>
<a class="composite_icons share">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="#5262A6">
        <path d="M14.262 11.564a3.22 3.22 0 00-2.549 1.256L6.77 10.058a3.228 3.228 0 00-.004-2.127l4.94-2.758a3.213 3.213 0 002.554 1.263 3.223 3.223 0 003.218-3.218A3.22 3.22 0 0014.259 0a3.22 3.22 0 00-3.219 3.218c0 .374.064.733.184 1.065L6.286 7.042a3.202 3.202 0 00-2.552-1.264A3.223 3.223 0 00.516 8.996a3.218 3.218 0 005.778 1.951l4.94 2.762c-.119.337-.186.7-.186 1.073A3.223 3.223 0 0014.266 18a3.22 3.22 0 003.218-3.218 3.224 3.224 0 00-3.222-3.218zm0-10.551a2.21 2.21 0 012.21 2.209 2.21 2.21 0 01-2.21 2.209 2.21 2.21 0 01-2.209-2.21c0-1.218.995-2.208 2.21-2.208zM3.737 11.205A2.21 2.21 0 011.53 8.996a2.21 2.21 0 012.208-2.209 2.21 2.21 0 012.21 2.21 2.213 2.213 0 01-2.21 2.208zm10.525 5.782a2.21 2.21 0 01-2.209-2.209 2.21 2.21 0 012.21-2.209 2.21 2.21 0 012.208 2.21 2.21 2.21 0 01-2.209 2.208z"/>
    </svg>
</a>

<div class="catalog-sb-area">
  <div class="sharing__corner"></div>
  <div class="buttons_share">
    <?
    if ($arResult["FB_USE"])
    {
        ?>
        <div class="catalog-sb-item fb">
            <div id="fb-root"></div>
            <script type="text/javascript">
                (function(d, s, id) {
                    BX.remove(BX(id));
                    var js, fjs = d.getElementsByTagName(s)[0];
                    if (d.getElementById(id)) return;
                    js = d.createElement(s); js.id = id;
                    js.src = "https://connect.facebook.net/<?=(mb_strtolower(LANGUAGE_ID)."_".mb_strtoupper(LANGUAGE_ID))?>/sdk.js#xfbml=1&version=v3.0";
                    fjs.parentNode.insertBefore(js, fjs);
                    js.onload = function () {
                        window.FB.XFBML.parse();
                    }
                }(document, 'script', 'facebook-jssdk'))
            </script>
            <div class="fb-like fb-share-button" data-href="<?=$arResult["URL_TO_LIKE"]?>" data-colorscheme="light" data-layout="button_count" data-action="like" data-show-faces="false" data-send="false" style="float:left;">
            </div>
        </div>
        <?
    }
    if ($arResult["TW_USE"])
    {
        ?>
        <div class="catalog-sb-item tw">
        <a href="https://twitter.com/share" class="twitter-share-button" data-lang="<?= LANGUAGE_ID ?>" data-url="<?= $arResult["URL_TO_LIKE"] ?>"<?
        if ($arResult["TITLE"] != '')
            echo ' data-text="'.$arResult["TITLE"].'"';
        if ($arResult["TW_VIA"] != '')
            echo ' data-via="'.$arResult["TW_VIA"].'"';
        if ($arResult["TW_HASHTAGS"] != '')
            echo ' data-hashtags="'.$arResult["TW_HASHTAGS"].'"';
        if ($arResult["TW_RELATED"] != '')
            echo ' data-related="'.$arResult["TW_RELATED"].'"';
        ?>><?= GetMessage("CATALOG_SB_TW_MAKE") ?></a>
        <script type="text/javascript">
            !function (d, s, id)
            {
                BX.remove(BX(id));
                var js, fjs = d.getElementsByTagName(s)[0], p = /^http:/.test(d.location) ? 'http' : 'https';
                if (!d.getElementById(id))
                {
                    js = d.createElement(s);
                    js.id = id;
                    js.src = p + '://platform.twitter.com/widgets.js';
                    fjs.parentNode.insertBefore(js, fjs);
                }
            }(document, 'script', 'twitter-wjs');
        </script>
        </div>
        <?
    }

    if ($arResult["VK_USE"])
    {
        //$APPLICATION->AddHeadString('<script type="text/javascript" src="https://vk.com/js/api/share.js?93" charset="windows-1251"></script>');
        ?>
        <div class="catalog-sb-item vk" id="vk-shared-button-<?$this->randString()?>"></div>
            <script type="text/javascript">
            !function (d, s, id)
            {
                BX.remove(BX(id));
                var js, fjs = d.getElementsByTagName(s)[0], p = /^http:/.test(d.location) ? 'http' : 'https';
                if (!d.getElementById(id))
                {
                    js = d.createElement(s);
                    js.id = id;
                    js.src = p + '://vk.com/js/api/share.js?93';
                    js.onload = function() {
                        var div = document.getElementById("vk-shared-button-<?$this->randString()?>");
                        var button = VK.Share.button({
                                url: "<?=$arResult["URL_TO_LIKE"]?>"<?
                                if($arResult["TITLE"] <> '' )
                                    echo ','.PHP_EOL.'title: "'.$arResult["TITLE"].'"';

                                if($arResult["IMAGE"] <> '' )
                                    echo ','.PHP_EOL.'image: "' . $arResult["IMAGE"].'"';?>
                            },
                            {
                                type: "custom",
                                text: "<div class='button_vk_share'><i class='fa fa-vk'></i><?=GetMessage("CATALOG_SB_VK_SAVE")?><div>"
                            });

                        if (div)
                        {
                            div.innerHTML = button;
                        }
                        else if (document.addEventListener)
                        {
                            document.addEventListener("DOMContentLoaded", function() {
                                div.innerHTML = button;
                            });
                        }
                    };
                    fjs.parentNode.insertBefore(js, fjs);
                }
            }(document, 'script', 'vk-wjs');

            $(document).ready(function () {
                $(document).on('click',".composite_icons.share",function(){
                    $('.catalog-sb-area').toggleClass('active');
                });
                //composite_icons share
                $(document).on('focus',"#sharing__link-input",function(){
                    $(this).select();
                    document.execCommand('copy');
                });
            });

        </script><?
    }

    ?>
</div>
    <div class="sharing__link">
      <div class="sharing__link-placeholder"><?=\Bitrix\Main\Localization\Loc::getMessage('K_LINK_SOC')?></div>
      <input id="sharing__link-input" type="text" readonly="readonly" value="<?=$arResult["URL_TO_LIKE"]?>">
    </div>
</div>
