<?
CModule::IncludeModule("iblock");

function generate_key($lentgth = 10) {
	$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $key = "";

    for ($i = 0; $i < $lentgth; $i++) {
        $key .= $chars[random_int(0, strlen($chars) - 1)];
    }
	return $key;
}

function register_code($infoblock_id) {
	global $USER;
	$el = new CIBlockElement;
	$status = true;
	$code = generate_key();
	$discount = random_int(1, 50);
	$arLoadProductArray = [
		"IBLOCK_ID" => $infoblock_id, // ID инфоблока
		"NAME"      => "Купон для пользователя " . $USER->GetID(), // Обязательное поле!
        "ACTIVE"    => "Y",
        "PROPERTY_VALUES" => [
            "user_id" => $USER->GetID(),
            "code" => $code,
            "discount_value" => $discount,
        ]
	];
	$productId = $el->Add($arLoadProductArray);
	if ($productId) {
		$data = ["message" => "Ваш купон на скидку $discount%: $code"];
	} else {
		$status = false;
		$data = ["message" => "error in code create"];
	}
	return ["status" => $status, "data" => $data];
}

function get_code($infoblock_id) {
	$res = load_code_db($infoblock_id);
	if ($res->SelectedRowsCount() == 0) {
		$data = register_code($infoblock_id);
	} else {
		if ($ob = $res->GetNextElement()) {
			$fields = $ob->GetFields();

			$data = ["status" => true, "data" => ["message" => "Ваш купон на скидку ".$fields["PROPERTY_DISCOUNT_VALUE_VALUE"]."%: ".$fields["PROPERTY_CODE_VALUE"]]];
		}
	}
	return $data;
}

function load_code_db($infoblock_id) {
	global $USER;
	$arOrder = ["SORT" => "ASC", "ID" => "DESC"];
	$arFilter = [
		"IBLOCK_ID" => $infoblock_id,
		"PROPERTY_user_id" => intval($USER->GetID()),
		">=DATE_CREATE" => date('d.m.Y H:i:s', time() - 1 * 3600),
	];
	$arSelect = [
		"ID",
		"IBLOCK_ID",
		"DATE_CREATE",
		"PROPERTY_user_id",
		"PROPERTY_code",
		"PROPERTY_discount_value",
	];

	$res = \CIBlockElement::GetList($arOrder, $arFilter, false, false, $arSelect);
	return $res;
}