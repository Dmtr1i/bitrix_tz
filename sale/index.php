<?

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
use Bitrix\Main\Page\Asset;
Asset::getInstance()->addCss("/local/templates/auth_required_message/template_styles.css");
Asset::getInstance()->addCss("/local/templates/sale_block/template_styles.css");
global $USER;

if ($USER->IsAuthorized()) {
	require($_SERVER["DOCUMENT_ROOT"]."/local/templates/sale_block/index.php");
} else {
	require($_SERVER["DOCUMENT_ROOT"]."/local/templates/auth_required_message/index.php");
}

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>