<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
global $DB;
$DB->Query('UPDATE b_sender_contact SET CONSENT_STATUS = "A"');