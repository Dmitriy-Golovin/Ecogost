<?php

use App\Models\RoleModel;

?>

<form action="<?= current_url() ?>" method="post">

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->first_name,
		'fieldName' => 'first_name',
	]) ?>

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->last_name,
		'fieldName' => 'last_name',
	]) ?>

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->email,
		'fieldName' => 'email',
	]) ?>

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->password,
		'fieldName' => 'password',
		'type' => 'password',
	]) ?>

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->repeat_password,
		'fieldName' => 'repeat_password',
		'type' => 'password',
	]) ?>

	<?= view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderBase', [
		'labelValue' => $model->role,
		'fieldName' => 'role',
		'data' => RoleModel::getRoleLabels(),
	]) ?>

	<span class="base_submit_button">Сохранить</span>

</form>