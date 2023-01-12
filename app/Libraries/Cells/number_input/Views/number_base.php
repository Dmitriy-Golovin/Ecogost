<div class="text_container_base">
	<div class="text_title_container"><?= $model->labels[$fieldName] ?></div>
	<input type="number" name="<?= $fieldName ?>" class="base_field" value="<?= $model->{$fieldName} ?>" step="<?= $step ?>">
</div>