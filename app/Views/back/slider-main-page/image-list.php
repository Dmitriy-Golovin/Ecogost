<?php

use App\Libraries\Widgets\Widget;
use App\Models\FileModel;
use App\Models\ImageSliderModel;

?>

<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

<?= $this->include('templates/flash_error') ?>

<?php Widget::listView([
    'model' => $model,
    'result' => $searchResult,
    'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
        'items' => [
            [
                'label' => 'Слайдер изображений основной страницы',
                'url' => '/admin/slider-main',
            ],
            [
                'label' => $title,
                'active' => true,
            ],
        ]
    ]),
    'title' => $title,
    'pager' => $pager,
    'columns' => [
        'file_id',
        [
            'label' => 'file_id',
            'style' => 'min-width: 200px',
            'value' => function ($item) {
                if (empty($item->file_id)) {
                    return null;
                }

                return view_cell('App\Libraries\Cells\file\ImageFileCell::renderAdminPreview', [
                    'file' => (object) [
                        'file_id' => $item->file_id,
                        'url' => FileModel::preparePathToOpenFile($item->url, FileModel::TYPE_IMAGE),
                        'type' => FileModel::TYPE_IMAGE,
                    ],
                    'deleteBlock' => false,
                ]);
            },
        ],
        [
            'label' => 'related_item',
            'style' => 'max-width: 100px',
            'value' => function($item) {
                return FileModel::getRalatedItemLabels()[$item->related_item];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilterString', [
                'labelValue' => $model::getLabels()['related_item'],
                'fieldName' => 'related_item',
                'data' => ImageSliderModel::getEntityListlabels(),
            ]),

        ],
        'title',

        [
            'label' => 'buttonActions',
            // 'style' => 'max-width: 30px',
            'value' => function ($item) {
                $deleteButton = anchor('admin/slider-main/add/' . $item->file_id, 'Добавить', [
                    'class' => 'create_entity_button',
                ]);

                return '<div class="button_cell">' . $deleteButton . '</div>';
            }
        ],
	]
]) ?>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <script src="/js/back/product/list.js"></script>

<?= $this->endSection() ?>