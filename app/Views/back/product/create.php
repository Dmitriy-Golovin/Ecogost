<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('additional') ?>

	<link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css" rel="stylesheet">

<?= $this->endSection() ?>

<?= $this->section('style') ?>

<?= link_tag('css/back_main_bootstrap.css', 'stylesheet', 'text/css'); ?>

<?= $this->endSection() ?>

<?= $this->section('content') ?>

	<div class="create_edit_block">

		<?= view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
			'items' => [
				[
					'label' => 'Товары',
					'url' => '/admin/products',
				],
				[
					'label' => 'Добавить товар',
					'active' => true,
				],
			]
		]) ?>

		<div class="create_edit_container">

			<?= $this->include('templates/flash_error') ?>

			<h2 class="list_title">Добавить товар</h2>

			<?= $this->include('App\Views\back\product\form') ?>

		</div>

	</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/product/save.js"></script>
<?= $this->endSection() ?>