<?

// Функции необходимые для работы

use Bitrix\Iblock\IblockTable;
use Bitrix\Main\Loader;

if (!Loader::includeModule('iblock')) {
    die('iblock module not installed');
}

CModule::IncludeModule("iblock");

// Создание уникального ключа
function generate_key($lentgth = 10) {
	$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $key = "";

    for ($i = 0; $i < $lentgth; $i++) {
        $key .= $chars[random_int(0, strlen($chars) - 1)];
    }
	return $key;
}

// Добавление кода в БД
function register_code() {
	global $USER;
	$infoblock_id = get_infoblock_id();
	
	// Создание элемента
	$el = new CIBlockElement;
	$status = true;
	
	// Создание уникального кода
	do {
		$code = generate_key();
		$arFilter = [
			"IBLOCK_ID" => $infoblock_id,
			"PROPERTY_code" => $code,
		];
	} while (load_code_db($arFilter)->SelectedRowsCount() != 0);
	
	$discount = random_int(1, 50);
	
	// Заполнение полей
	$arLoadProductArray = [
		"IBLOCK_ID" => $infoblock_id,
		"NAME"      => "Купон для пользователя " . $USER->GetID(),
        "ACTIVE"    => "Y",
        "PROPERTY_VALUES" => [
            "user_id" => $USER->GetID(),
            "code" => $code,
            "discount_value" => $discount,
        ]
	];
	
	// Запись в БД
	$productId = $el->Add($arLoadProductArray);
	if ($productId) {
		$data = ["message" => "Ваш купон на скидку $discount%: $code"];
	} else {
		$status = false;
		$data = ["message" => "error in code create"];
	}
	return ["status" => $status, "data" => $data];
}

// Получение кода
function get_code() {
	global $USER;
	$infoblock_id = get_infoblock_id();
	
	// Фильтры для запроса к БД
	$arFilter = [
		"IBLOCK_ID" => $infoblock_id,
		"PROPERTY_user_id" => intval($USER->GetID()),
		">=DATE_CREATE" => date('d.m.Y H:i:s', time() - 1 * 3600),
	];
	
	// Обращение к БД
	$res = load_code_db($arFilter);
	if ($res->SelectedRowsCount() == 0) {
		
		// Создание кода при его отсутствии
		$data = register_code();
	} else {
		if ($ob = $res->GetNextElement()) {
			$fields = $ob->GetFields();

			$data = ["status" => true, "data" => ["message" => "Ваш купон на скидку ".$fields["PROPERTY_DISCOUNT_VALUE_VALUE"]."%: ".$fields["PROPERTY_CODE_VALUE"]]];
		}
	}
	return $data;
}

// Получение кода из БД
function load_code_db($arFilter) {
	$arOrder = ["SORT" => "ASC", "ID" => "DESC"];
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

// Проверка актуальности кода
function check_discount($discount_code) {
	global $USER;
	$infoblock_id = get_infoblock_id();
	
	// Фильтры для запроса к БД
	$arFilter = [
		"IBLOCK_ID" => $infoblock_id,
		"PROPERTY_user_id" => intval($USER->GetID()),
		">=DATE_CREATE" => date('d.m.Y H:i:s', time() - 3 * 3600),
		"PROPERTY_code" => $discount_code,
	];
	
	// Запрос к БД
	$res = load_code_db($arFilter);
	if ($res->SelectedRowsCount() == 0) {
		$data = ["status" => true, "data" => ["message" => "Скидка недоступна"]];
	} else {
		if ($ob = $res->GetNextElement()) {
			$fields = $ob->GetFields();
			$data = ["status" => true, "data" => ["message" => "Скидка ".$fields["PROPERTY_DISCOUNT_VALUE_VALUE"]."%"]];
		}
	}
	return $data;
}

// Получение ID инфоблока
function get_infoblock_id() {
	$infoblock_id = IblockTable::resolveIdByCode('sale_code', 's1');
	
	if ($infoblock_id === null) {
		if (!create_infoblock()) {
            die("Ошибка создания инфоблока");
        }
        $infoblock_id = IblockTable::resolveIdByCode('sale_code', 's1');
	}
	
	if ($infoblock_id === null) {
        die("Ошибка получения инфоблока");
    }
	return $infoblock_id;
}

// Создание инфоблока
function create_infoblock() {
	$iblock = new CIBlock;
	
	$arFields = [
		'IBLOCK_TYPE_ID' => 'services',
		'NAME'           => 'Коды скидок',
		'CODE'           => 'sale_code',
		'API_CODE'       => 'SaleCode',
		'ACTIVE'         => 'Y',
		'LID'            => ['s1'],
		'WORKFLOW'       => 'N',
		'GROUP_ID'       => [
			2 => 'R',
		],
	];

	$iblockId = $iblock->Add($arFields);

	if (!$iblockId) {
		return false;
	}
	
	// Дополнительные свойства инфоблока
	$properties = [
		[
			'NAME'          => 'ID пользователя',
			'CODE'          => 'user_id',
			'PROPERTY_TYPE' => 'N',
			'SORT'          => 100,
		],
		[
			'NAME'          => 'Код купона',
			'CODE'          => 'code',
			'PROPERTY_TYPE' => 'S',
			'SORT'          => 200,
		],
		[
			'NAME'          => 'Размер скидки',
			'CODE'          => 'discount_value',
			'PROPERTY_TYPE' => 'N',
			'SORT'          => 300,
		],
	];

	$ibp = new CIBlockProperty;

	foreach ($properties as $propFields) {
		$propFields['IBLOCK_ID'] = $iblockId;
		$propId = $ibp->Add($propFields);
		
		if (!$propId) {
			echo "Ошибка создания свойства {$propFields['CODE']}: " . $ibp->getLastError() . "<br>";
		}
	}
	
	return true;
}