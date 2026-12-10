function get_sale() {
	BX.ajax({
		url: "/local/requests_to_server/get_discount.php",
		method: "GET",
		dataType: "json", // ожидаем JSON
		timeout: 30,
		onsuccess: function(data) {
			console.log(data);
			if (data.status) {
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