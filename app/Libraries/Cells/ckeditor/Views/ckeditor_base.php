<div class="text_container_base">
	<div class="text_title_container"><?= $model->labels[$fieldName] ?></div>
	<textarea id="ckeditor" name="<?= $fieldName ?>" class="base_textarea_field" rows="<?= (!empty($rows)) ? $rows : '6' ?>"><?= $model->{$fieldName} ?></textarea>
</div>
<script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="https://cdn.ckeditor.com/4.15.1/standard/ckeditor.js"></script>
<script>
    let editor = CKEDITOR.replace('ckeditor');

    editor.config.removePlugins = 'spellchecker, about, save, newpage, print, templates, scayt, flash, pagebreak, smiley, preview, find, image, horizontalrule, specialchar, source, anchor';
    // editor.config.toolbar = 'bold';
</script>