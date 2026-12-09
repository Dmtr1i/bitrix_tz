<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

if (is_null($_GET["userId"])) {
	die();
}

function generate_key($lentgth = 10) {
	$chars = "abcdefghijklmnopqrstuvwxyz0123456789";
    $key = "";

    for ($i = 0; $i < $lentgth; $i++) {
        $key .= $chars[random_int(0, strlen($chars) - 1)];
    }
	return $key;
}

CModule::IncludeModule("iblock");

global $USER;

$el = new CIBlockElement;

$infoblock_id = 4;

$arOrder = ["SORT" => "ASC", "ID" => "DESC"];
$arFilter = [
    "IBLOCK_ID" => $infoblock_id,
    "user_id" => $_GET["userId"],
];
$arSelect = [
    "ID",
    "IBLOCK_ID",
    "user_id",
    "code",
    "discount_value",
    "time_create",
];

$res = \CIBlockElement::GetList($arOrder, $arFilter, false, false, $arSelect);

$status = true;

if ($res->SelectedRowsCount() == 0) {
	$code = generate_key();
	$discount = random_int(1, 50);
	$time_create = time();
	$arLoadProductArray = [
		"IBLOCK_ID" => $infoblock_id, // ID инфоблока
		"NAME"      => "Купон для пользователя " . $userId, // Обязательное поле!
        "ACTIVE"    => "Y",
        "PROPERTY_VALUES" => [
            "user_id" => $userId,
            "code" => $code,
            "discount_value" => $discount,
            "time_create" => $time_create,
        ]
	];
	$productId = $el->Add($arLoadProductArray);
	if ($productId) {
		$data = ["message" => "Ваш купон на скидку $discount%: $code"];
	} else {
		$status = false;
		$data = ["message" => "error in code create"];
	}
} else {
	$data = [];
}
echo json_encode(["status" => $status, "data" => $data]);