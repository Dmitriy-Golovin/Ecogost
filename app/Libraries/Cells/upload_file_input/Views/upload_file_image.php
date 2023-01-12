<?php

use App\Models\FileModel;

?>

<div id="upload_file_image_field_container" class="text_container_base">
	<div class="text_title_container"><?= $model->labels[$fieldName] ?></div>
	<div class="field_image_container<?= (!empty($existFileId)) ? ' not_active' : '' ?>">
		<label for="upload_file_image" class="upload_file_label">Загрузить</label>
		<input id="upload_file_image" type="file" name="<?= $fieldName ?>" accept="image/*" hidden>
		<input id="delete_file_image" type="text" name="delete_file" value="0" hidden>
	</div>

	<div class="image_preview_container<?= (empty($existFileId)) ? ' not_active' : '' ?>">

		<?php if (!empty($existFileId)) : ?>

			<?= view_cell('App\Libraries\Cells\file\ImageFileCell::renderAdminPreview', [
					'file' => (object)[
						'file_id' => $existFileId,
						'url' => FileModel::preparePathToOpenFile($existUrl, FileModel::TYPE_IMAGE),
						'type' => FileModel::TYPE_IMAGE,
					],
					'deleteBlock' => true,
					'cssClass' => ' details_delete_file'
				]) ?>

		<?php endif ?>

	</div>

	<?= view_cell('App\Libraries\Cells\file\ImageFileCell::renderTemplateForLoad', []) ?>

	<script src="/js/back/upload_file_image.js"></script>
</div>