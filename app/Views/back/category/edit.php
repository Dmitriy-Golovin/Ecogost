<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('content') ?>

	<div class="create_edit_block">

		<?= view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
			'items' => [
				[
					'label' => 'Категории',
					'url' => '/admin/categories',
				],
                [
					'label' => $model->category_id,
					'url' => '/admin/categories/details/' . $model->category_id,
				],
				[
					'label' => 'Редактировать категорию',
					'active' => true,
				],
			]
		]) ?>

		<div class="create_edit_container">

			<?= $this->include('templates/flash_error') ?>

			<h2 class="list_title">Редактировать категорию</h2>

			<?= $this->include('App\Views\back\category\form') ?>

		</div>

	</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/category/save.js"></script>
<?= $this->endSection() ?>