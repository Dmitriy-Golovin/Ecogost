<?php

use App\Libraries\Widgets\Widget;
use App\Models\CategoryModel;

?>

<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

<?php Widget::listView([
    'model' => $model,
    'result' => $searchResult,
    'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
        'items' => [
            [
                'label' => 'Категории',
                'active' => true,
            ],
        ]
    ]),
    'title' => $title,
    'actions' => [
        [
            'label' => 'Добавить категорию',
            'url' => '/admin/categories/create',
            'cssClass' => 'create_entity_button',
        ],
    ],
    'pager' => $pager,
    'columns' => [
        'category_id',
        [
            'label' => 'title',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\text_input\TextInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['title'],
                'fieldName' => 'title',
            ])
        ],
        [
            'label' => 'status',
            'style' => 'max-width: 100px',
            'value' => function ($item) {
                return CategoryModel::getStatusLabels()[$item->status];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['status'],
                'fieldName' => 'status',
                'data' => CategoryModel::getStatusLabels(),
            ]),
        ],
        [
            'label' => 'type',
            'style' => 'max-width: 100px',
            'value' => function ($item) {
                return CategoryModel::getTypeLabels()[$item->type];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['type'],
                'fieldName' => 'type',
                'data' => CategoryModel::getTypeLabels(),
            ]),
        ],
        // [
        //     'label' => 'parent',
        //     'style' => 'max-width: 200px',
        // ],
        [
            'label' => 'buttonActions',
            'style' => 'max-width: 30px',
            'value' => function ($item) {
                $viewButton = anchor('admin/categories/details/' . $item->category_id, img([
                        'src' => '/img/eye_icon.png',
                        'class' => 'button_cell_icon'
                    ]), [
                    'class' => 'button_anchor',
                ]);

                $editButton = anchor('admin/categories/edit/' . $item->category_id, img([
                        'src' => '/img/pencil_icon.png',
                        'class' => 'button_cell_icon'
                    ]), [
                    'class' => 'button_anchor',
                ]);

                return '<div class="button_cell">' . $viewButton . $editButton . '</div>';
            }
        ],
	]
]) ?>
    
<?= $this->endSection() ?>

<?= $this->section('script') ?>

    <script src="/js/back/category/list.js"></script>

<?= $this->endSection() ?>