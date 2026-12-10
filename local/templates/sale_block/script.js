// Запрос к серверу для получения скидки
function get_sale() {
	BX.ajax({
		url: "/local/requests_to_server/get_discount.php",
		method: "GET",
		dataType: "json", // ожидаем JSON
		timeout: 30,
		onsuccess: function(data) {
			if (data.status) {
				
				// Отображение результата на странице
				$("#sale_code").html(data.data.message);
			} else {
				console.error("Ошибка:", data.message);
			}
		},
		onfailure: function(error) {
			console.error("Ошибка:", error);
		}
	});
}

BX.ready(() => {
	
	// Запрос к серверу для проверки скидки
	$('#sale_check').on('submit', function (e) {
		e.preventDefault();
		BX.ajax({
			url: "/local/requests_to_server/check_discount.php",
			method: "POST",
			dataType: "json", // ожидаем JSON
			data: $("#sale_check").serialize(),
			timeout: 30,
			onsuccess: function(data) {
				if (data.status) {
				
					// Отображение результата на странице
					$("#sale_code_result").html(data.data.message);
				} else {
					console.error("Ошибка:", data.message);
				}
			},
			onfailure: function(error) {
				console.error("Ошибка:", error);
			}
		});
	});
});