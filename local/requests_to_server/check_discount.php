<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

global $APPLICATION;

global $USER;

if (!$USER->IsAuthorized()) {
	die();
}

echo json_encode(check_discount($_POST["sale_code"]));