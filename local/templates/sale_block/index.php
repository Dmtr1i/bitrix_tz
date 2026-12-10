<div class="sale_block">
	<input type="hidden" name="user_id" id="user_id" value="<?=$USER->GetID()?>">
	<span>Вам доступна персональная акция!</span>
	<a href="javascript:void(0)" onclick="get_sale()">Получить скидку!</a>
	<span id="sale_code"></span>
</div>