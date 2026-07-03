<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}
$this->setFrameMode(true);
$cur = $APPLICATION->GetCurDir();
?>
<?if($arResult["FORM_TYPE"] == "login"):?>
    <a href="<?=SITE_DIR?>auth/" class="icon-box-link">
		<span class="icon-txt">
      <svg xmlns="http://www.w3.org/2000/svg" width="17" height="19" fill="none" viewBox="0 0 17 19">
        <path fill="#3D4158" d="M11.364 8.81a4.868 4.868 0 002.008-3.938A4.877 4.877 0 008.5 0a4.877 4.877 0 00-4.872 4.872c0 1.616.792 3.051 2.008 3.938C2.613 9.966.46 12.897.46 16.32A2.683 2.683 0 003.141 19h10.718a2.683 2.683 0 002.68-2.68c0-3.423-2.153-6.354-5.175-7.51zM5.09 4.872c0-1.88 1.53-3.41 3.41-3.41 1.88 0 3.41 1.53 3.41 3.41 0 1.88-1.53 3.41-3.41 3.41-1.88 0-3.41-1.53-3.41-3.41zm8.769 12.666H3.14a1.22 1.22 0 01-1.218-1.218A6.584 6.584 0 018.5 9.744a6.584 6.584 0 016.577 6.576 1.22 1.22 0 01-1.218 1.218z"/>
      </svg>
    </span>

    </a>
    <?
else:
    ?>
    <a href="" class="icon-box-link user-link" title="">
		<span class="icon-txt">
      <svg xmlns="http://www.w3.org/2000/svg" width="17" height="19" fill="none" viewBox="0 0 17 19">
        <path fill="#3D4158" d="M11.364 8.81a4.868 4.868 0 002.008-3.938A4.877 4.877 0 008.5 0a4.877 4.877 0 00-4.872 4.872c0 1.616.792 3.051 2.008 3.938C2.613 9.966.46 12.897.46 16.32A2.683 2.683 0 003.141 19h10.718a2.683 2.683 0 002.68-2.68c0-3.423-2.153-6.354-5.175-7.51zM5.09 4.872c0-1.88 1.53-3.41 3.41-3.41 1.88 0 3.41 1.53 3.41 3.41 0 1.88-1.53 3.41-3.41 3.41-1.88 0-3.41-1.53-3.41-3.41zm8.769 12.666H3.14a1.22 1.22 0 01-1.218-1.218A6.584 6.584 0 018.5 9.744a6.584 6.584 0 016.577 6.576 1.22 1.22 0 01-1.218 1.218z"/>
      </svg>
    </span>
	    <div class="popup-auth">
		    <a href="<?=$arResult["PROFILE_URL"]?>" class="wrp-btn-login">
			    <span class="icon-txt">
				    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="16" fill="none" viewBox="0 0 17 19">
				     <path fill="#3D4158" d="M11.364 8.81a4.868 4.868 0 002.008-3.938A4.877 4.877 0 008.5 0a4.877 4.877 0 00-4.872 4.872c0 1.616.792 3.051 2.008 3.938C2.613 9.966.46 12.897.46 16.32A2.683 2.683 0 003.141 19h10.718a2.683 2.683 0 002.68-2.68c0-3.423-2.153-6.354-5.175-7.51zM5.09 4.872c0-1.88 1.53-3.41 3.41-3.41 1.88 0 3.41 1.53 3.41 3.41 0 1.88-1.53 3.41-3.41 3.41-1.88 0-3.41-1.53-3.41-3.41zm8.769 12.666H3.14a1.22 1.22 0 01-1.218-1.218A6.584 6.584 0 018.5 9.744a6.584 6.584 0 016.577 6.576 1.22 1.22 0 01-1.218 1.218z"/>
			      </svg>
			    </span>
		    <?=GetMessage("AUTH_PROFILE")?>
		    <a/>
				<a href="<?=$APPLICATION->GetCurPageParam("logout=yes", Array("logout"))?>&<?=bitrix_sessid_get()?>" class="wrp-btn-logout">
        <span class="icon-txt">
          <svg xmlns="http://www.w3.org/2000/svg" width="13" height="16" fill="none" viewBox="0 0 19 19">
            <path fill="#3D4158" d="M9.468 17.39h-7.1a.79.79 0 01-.79-.789V2.4a.79.79 0 01.79-.79h7.1a.788.788 0 100-1.577h-7.1A2.37 2.37 0 000 2.399V16.6a2.37 2.37 0 002.367 2.367h7.101a.788.788 0 100-1.578z"/>
            <path fill="#3D4158" d="M18.765 8.938l-4.798-4.734a.789.789 0 10-1.107 1.124l3.428 3.383H7.101a.788.788 0 100 1.578h9.187l-3.428 3.383a.789.789 0 101.107 1.124l4.798-4.734a.79.79 0 000-1.124z"/>
          </svg>
        </span>
					<?=\Bitrix\Main\Localization\Loc::getMessage('AUTH_LOGOUT_BUTTON')?>
					</a>
				</a>
	    </div>
    </a>

<?endif?>
