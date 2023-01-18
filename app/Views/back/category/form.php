<?php

use App\Models\RoleModel;
use App\Models\CategoryModel;

// $categoryModel = new CategoryModel();
// $categoryParentList = $categoryModel->getParentCategoryList($model->category_id);
// $categoryParentList = map($categoryParentList, 'category_id', 'title');

?>

<form action="<?= current_url() ?>" method="post" enctype="multipart/form-data">

	<?= view_cell('App\Libraries\Cells\text_input\TextInputCell::renderBase', [
		'labelValue' => $model->title,
		'fieldName' => 'title',
	]) ?>

	<?= view_cell('App\Libraries\Cells\ckeditor\CKEditorCell::renderBase', [
		'labelValue' => $model->description,
		'fieldName' => 'description',
		'rows' => 20,
	]) ?>

    <?= view_cell('App\Libraries\Cells\upload_file_input\UploadFileInputCell::renderImage', [
		'labelValue' => $model->file,
		'fieldName' => 'file',
		'existUrl' => $model->fileUrl,
		'existFileId' => $model->file_id,
	]) ?>

	<span class="base_submit_button">Сохранить</span>

</form>