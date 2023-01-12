<?php

$formActiveCssClass = (count($fileList) >= $maxCount)
    ? ' not_active'
    : '';

?>

<form action="<?= $action ?>" class="<?= $formClassCss ?><?= $formActiveCssClass ?>" method="post" enctype="multipart/form-data">
    <label for="upload_file_list" class="upload_file_label">Загрузить</label>
    <input id="upload_file_list" type="file" name="<?= $fieldName ?>" multiple="true" hidden>
</form>

<div class="file_list_container">

    <?php foreach ($fileList as $file) : ?>

        <div class="image_file_container_admin_preview main_file_image_container image_preview_container thumbnail_image_container<?= (!empty($cssClass)) ? $cssClass : '' ?>" data-file_id="<?= $file->file_id ?>" data-file_type="<?= $file->fileType ?>" data-entity_id="<?= $entityId ?>" data-load_type="exist">
            <img class="image_file" src="<?= $file->fileUrl ?>">
            <?php if ($deleteBlock) : ?>
                <div class="image_template_delete_file_container">
                    <img class="image_template_delete_file_icon" src="/img/close_slide_modal.png">
                </div>
            <?php endif ?>
        </div>

    <?php endforeach ?>

</div>