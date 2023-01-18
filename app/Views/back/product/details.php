<?php

use App\Libraries\Widgets\Widget;
use App\Libraries\DateAndTime\DateAndTime;
use App\Models\CategoryModel;
use App\Models\FileModel;
use App\Models\ProductModel;
use App\Models\ProductParameterModel;

$actions = [];

$actions[] = [
	'label' => 'Редактировать',
	'url' => '/admin/products/edit/' . $result->product_id,
	'cssClass' => 'edit_entity_button',
];

if ((int)$result->status === ProductModel::STATUS_ACTIVE) {
    $actions[] = [
        'label' => 'Скрыть',
        'url' => '/admin/products/hide/' . $result->product_id,
        'cssClass' => 'block_entity_button',
    ];
}

if ((int)$result->status === ProductModel::STATUS_DISABLED) {
    $actions[] = [
        'label' => 'Активировать',
        'url' => '/admin/products/activate/' . $result->product_id,
        'cssClass' => 'create_entity_button',
    ];
}

$actions[] = [
    'label' => 'Удалить',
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
            'title' => 'Товар: ' . $result->title,
            'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
                'items' => [
                    [
                        'label' => 'Товары',
                        'url' => '/admin/products',
                    ],
                    [
                        'label' => $result->product_id,
                        'active' => true,
                    ],
                ]
            ]),
            'actions' => $actions,
            'items' => [
                'product_id',
                'title',
                'description',
                [
                    'label' => 'file',
                    'value' => function () use ($result) {
                                if (empty($result->fileUrl)) {
                                    return null;
                                }

                                return view_cell('App\Libraries\Cells\file\ImageFileCell::renderAdminPreview', [
                                    'file' => (object) [
                                        'file_id' => $result->file_id,
                                        'url' => FileModel::preparePathToOpenFile($result->fileUrl, $result->fileType),
                                        'type' => FileModel::TYPE_IMAGE,
                                    ],
                                    'deleteBlock' => false,
                                ]);
                            }
                ],
                [
                    'label' => 'file_secondary',
                    'value' => function () use ($result) {
                        return view_cell('App\Libraries\Cells\file\ImageFileCell::renderFileListUpload', [
                            'formClassCss' => 'upload_product_secondary_file',
                            'action' => '/admin/products/upload-secondary-file/' . $result->product_id,
                            'entityId' => $result->product_id,
                            'fileList' => $result->file_secondary,
                            'fieldName' => 'file_secondary[]',
                            'maxCount' => 9,
                            'deleteBlock' => true,
                        ]);
                    }
                ],
                'price',
                'stock',
                [
                    'label' => 'status',
                    'value' => function ($result) {
                                return ProductModel::getStatusLabels()[$result->status];
                            },
                ],
                [
                    'label' => 'weight',
                    'value' => function ($result) {
                        return (!empty($result->weight))
                            ? $result->weight . ' ' . ProductParameterModel::getMeasureAbbr()[$result->weight_measure]
                            : null;
                    }
                ],
                [
                    'label' => 'volume',
                    'value' => function ($result) {
                        return (!empty($result->volume))
                            ? $result->volume . ' ' . ProductParameterModel::getMeasureAbbr()[$result->volume_measure]
                            : null;
                    }
                ],
			],
		]) ?>

	</div>

	<?php $this->setVar('mainModalNoticeCssClass', ' admin_delete_product'); ?>
	<?php $this->setVar('titleNotice', 'Вы действительно хотите удалить товар?'); ?>
	<?php $this->setVar('acceptNoticeAnchor', '/admin/products/delete/' . $result->product_id); ?>
	<?= $this->include('templates/modal/notice'); ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
    <script src="/js/upCsr.js"></script>
	<script src="/js/back/product/details.js"></script>
<?= $this->endSection() ?>