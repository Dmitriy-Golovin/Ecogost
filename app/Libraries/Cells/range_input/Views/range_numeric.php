<div class="range_container">
	<div class="range_title_container"><?= $labelValue ?></div>
	<div class="range_field_container">
		<div class="range_from_container range_main_container">
			<label>от</label>
			<input type="number" name="<?= $fromFieldName ?>" class="filter_range_field" step="<?= $step ?>">
		</div>
		<div class="range_to_container range_main_container">
			<label>до</label>
			<input type="number" name="<?= $toFieldName ?>" class="filter_range_field" step="<?= $step ?>">
		</div>
	</div>
</div>