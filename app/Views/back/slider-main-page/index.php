<?php

use App\Libraries\Widgets\Widget;
use App\Models\FileModel;
use App\Models\ImageSliderModel;

?>

<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

<?php Widget::listView([
    'model' => $model,
    'result' => $searchResult,
    'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
        'items' => [
            [
                'label' => 'Изображения слайдера на главной странице',
                'active' => true,
            ],
        ]
    ]),
    'title' => $title,
    'actions' => [
        [
            'label' => 'Добавить изображение',
            'url' => '/admin/slider-main/image-list',
            'cssClass' => 'create_entity_button',
        ],
    ],
    'pager' => $pager,
    'columns' => [
        'image_slider_id',
        [
            'label' => 'file_id',
            'value' => function ($item) {
                if (empty($item->file_id)) {
                    return null;
                }

                return view_cell('App\Libraries\Cells\file\ImageFileCell::renderAdminPreview', [
                    'file' => (object)[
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
            'style' => 'max-width: 30px',
            'value' => function ($item) {
                $deleteButton = anchor('admin/slider-main/delete/' . $item->image_slider_id, img([
                        'src' => '/img/cart_red_icon2.png',
                        'class' => 'button_cell_icon bold_but_list'
                    ]), [
                    'class' => 'button_anchor',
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