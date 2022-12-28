<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('content') ?>

	<div class="create_edit_block">

		<?= view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
			'items' => [
				[
					'label' => 'Пользователи',
					'url' => '/admin/users',
				],
                [
					'label' => $model->user_id,
					'url' => '/admin/users/details/' . $model->user_id,
				],
				[
					'label' => 'Редактировать пользователя',
					'active' => true,
				],
			]
		]) ?>

		<div class="create_edit_container">

			<?= $this->include('templates/flash_error') ?>

			<h2 class="list_title">Редактировать пользователя</h2>

			<?= $this->include('App\Views\back\user\form') ?>

		</div>

	</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/user/save.js"></script>
<?= $this->endSection() ?>