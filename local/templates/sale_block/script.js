let user_id = -1;
function get_sale() {
	if (user_id < 0) {
		console.error("Для получения скидки необходимо авторизоваться ");
		return;
	}
	BX.ajax({
		url: '/local/requests_to_server/get_discount.php?userId=' + encodeURIComponent(user_id),
		method: 'GET',
		dataType: 'json', // ожидаем JSON
		timeout: 30,
		onsuccess: function(data) {
			console.log('Успех:', data);
		},
		onfailure: function(error) {
			console.error('Ошибка:', error);
		}
	});
}
BX.ready(() => {
	user_id = $("#user_id").val();
	console.log(user_id);
});