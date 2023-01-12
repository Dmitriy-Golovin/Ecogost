<?php

use App\Models\ProductParameterModel;
use App\Models\CategoryModel;

$categoryModel = new CategoryModel();
$subCategoryList = $categoryModel->getSubCategoryList();
$subCategoryList = map($subCategoryList, 'category_id', 'title');

?>

<form action="<?= current_url() ?>" method="post" enctype="multipart/form-data">

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->title,
		'fieldName' => 'title',
	]) ?>

    <?= view_cell('App\Libraries\Cells\ckeditor\CKEditorCell::renderBase', [
		'labelValue' => $model->description,
		'fieldName' => 'description',
		'rows' => 12,
	]) ?>

    <?= view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderBase', [
		'labelValue' => $model->category_id,
		'fieldName' => 'category_id',
		'data' => $subCategoryList,
	]) ?>

    <?= view_cell('App\Libraries\Cells\upload_file_input\UploadFileInputCell::renderImage', [
		'labelValue' => $model->file,
		'fieldName' => 'file',
		'existUrl' => $model->fileUrl,
		'existFileId' => $model->file_id,
	]) ?>

	<?= view_cell('App\Libraries\Cells\number_input\NumberInputCell::renderBase', [
		'labelValue' => $model->price,
		'fieldName' => 'price',
		'step' => 0.01 ,
	]) ?>

	<?= view_cell('App\Libraries\Cells\number_input\NumberInputCell::renderBase', [
		'labelValue' => $model->stock,
		'fieldName' => 'stock',
		'step' => 1 ,
	]) ?>

	<fieldset>

		<legend>Параметры веса</legend>

		<?= view_cell('App\Libraries\Cells\number_input\NumberInputCell::renderBase', [
			'labelValue' => $model->weight,
			'fieldName' => 'weight',
			'step' => 0.01 ,
		]) ?>

		<?= view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderBase', [
			'labelValue' => $model->weight_measure,
			'fieldName' => 'weight_measure',
			'data' => ProductParameterModel::measureWeightList(),
		]) ?>

	</fieldset>

	<fieldset>
		
		<legend>Параметры объема</legend>

		<?= view_cell('App\Libraries\Cells\number_input\NumberInputCell::renderBase', [
			'labelValue' => $model->volume,
			'fieldName' => 'volume',
			'step' => 0.01 ,
		]) ?>

		<?= view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderBase', [
			'labelValue' => $model->volume_measure,
			'fieldName' => 'volume_measure',
			'data' => ProductParameterModel::measureVolumeList(),
		]) ?>

	</fieldset>

	<span class="base_submit_button">Сохранить</span>

</form>