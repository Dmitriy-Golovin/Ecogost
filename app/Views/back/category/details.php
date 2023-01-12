<?php

use App\Libraries\Widgets\Widget;
use App\Libraries\DateAndTime\DateAndTime;
use App\Models\CategoryModel;
use App\Models\FileModel;

$actions = [];

$actions[] = [
	'label' => 'Редактировать',
	'url' => '/admin/categories/edit/' . $result->category_id,
	'cssClass' => 'edit_entity_button',
];

$actions[] = [
    'label' => 'Удалить',
    // 'url' => '/admin/categories/delete/' . $result->category_id,
    'cssClass' => 'delete_entity_button',
];

?>

<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('content') ?>

	<div class="details_content">

		<?= $this->include('templates/flash_error') ?>

		<?php Widget::detailsView([
			'model' => $model,
			'result' => $result,
			'title' => 'Категория: ' . $result->title,
			'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
				'items' => [
					[
						'label' => 'Категории',
						'url' => '/admin/categories',
					],
					[
						'label' => $result->category_id,
						'active' => true,
					],
				]
			]),
			'actions' => $actions,
			'items' => [
				'category_id',
				'title',
				'description',
                [
                    'label' => 'file',
                    'value' => function () use ($result) {
                        if (empty($result->fileUrl)) {
                            return null;
                        }
    
                        return view_cell('App\Libraries\Cells\file\ImageFileCell::renderAdminPreview', [
                            'file' => (object)[
                                'file_id' => $result->file_id,
                                'url' => FileModel::preparePathToOpenFile($result->fileUrl, $result->fileType),
                                'type' => FileModel::TYPE_IMAGE,
                            ],
                            'deleteBlock' => false,
                            // 'cssClass' => ' admin_details_delete_file_holiday'
                        ]);
                    }
                ],
                [
					'label' => 'status',
					'value' => function ($result) {
						return CategoryModel::getStatusLabels()[$result->status];
					},
				],
				[
					'label' => 'type',
					'value' => function ($result) {
						return CategoryModel::getTypeLabels()[$result->type];
					},
				],
                'parent',
				[
					'label' => 'created_at',
					'value' => function ($result) {
						return DateAndTime::getFullDate($result->created_at, config('App')->mainOffsetSeconds);
					}
				]
			],
		]) ?>

	</div>

	<?php $this->setVar('mainModalNoticeCssClass', ' admin_delete_category'); ?>
	<?php $this->setVar('titleNotice', 'Вы действительно хотите удалить категорию, все подкатегории и товары будут удалены?'); ?>
	<?php $this->setVar('acceptNoticeAnchor', '/admin/categories/delete/' . $result->category_id); ?>
	<?= $this->include('templates/modal/notice'); ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/category/details.js"></script>
<?= $this->endSection() ?>