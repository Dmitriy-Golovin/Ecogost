<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('content') ?>

	<div class="create_edit_block">

		<?= view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
			'items' => [
				[
					'label' => 'Товары',
					'url' => '/admin/products',
				],
                [
					'label' => $model->product_id,
					'url' => '/admin/product/details/' . $model->product_id,
				],
				[
					'label' => 'Редактировать товар',
					'active' => true,
				],
			]
		]) ?>

		<div class="create_edit_container">

			<?= $this->include('templates/flash_error') ?>

			<h2 class="list_title">Редактировать товар</h2>

			<?= $this->include('App\Views\back\product\form') ?>

		</div>

	</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/product/save.js"></script>
<?= $this->endSection() ?>