<?
ini_set('display_errors', 1);
error_reporting(E_ALL);

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

CJSCore::Init(["jquery", "ajax"]);

use Bitrix\Main\Page\Asset;
Asset::getInstance()->addCss("/local/templates/auth_required_message/template_styles.css");
Asset::getInstance()->addCss("/local/templates/sale_block/template_styles.css");
Asset::getInstance()->addJs("/local/templates/sale_block/script.js");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

global $USER;

if ($USER->IsAuthorized()) {
	require($_SERVER["DOCUMENT_ROOT"]."/local/templates/sale_block/index.php");
} else {
	require($_SERVER["DOCUMENT_ROOT"]."/local/templates/auth_required_message/index.php");
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>