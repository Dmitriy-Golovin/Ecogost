<?php

use App\Libraries\Widgets\Widget;
use App\Models\CategoryModel;
use App\Models\ProductModel;

$categoryModel = new CategoryModel();
$subCategoryList = map($categoryModel->getSubCategoryList(), 'category_id', 'title');

?>

<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

<?php Widget::listView([
    'model' => $model,
    'result' => $searchResult,
    'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
        'items' => [
            [
                'label' => 'Товары',
                'active' => true,
            ],
        ]
    ]),
    'title' => $title,
    'actions' => [
        [
            'label' => 'Добавить товар',
            'url' => '/admin/products/create',
            'cssClass' => 'create_entity_button',
        ],
    ],
    'pager' => $pager,
    'columns' => [
        'product_id',
        [
            'label' => 'title',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\text_input\TextInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['title'],
                'fieldName' => 'title',
            ])
        ],
        [
            'label' => 'category',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['category'],
                'fieldName' => 'category_id',
                'data' => $subCategoryList,
            ]),
        ],
        [
            'label' => 'status',
            'style' => 'max-width: 100px',
            'value' => function ($item) {
                return ProductModel::getStatusLabels()[$item->status];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['status'],
                'fieldName' => 'status',
                'data' => ProductModel::getStatusLabels(),
            ]),
        ],
        [
            'label' => 'price',
            'style' => 'max-width: 100px',
            'filter' => view_cell('App\Libraries\Cells\range_input\RangeInputCell::renderNumeric', [
                'labelValue' => $model::getLabels()['price'],
                'fromFieldName' => 'price_from',
                'toFieldName' => 'price_to',
                'step' => 0.01,
            ])
        ],
        [
            'label' => 'stock',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\range_input\RangeInputCell::renderNumeric', [
                'labelValue' => $model::getLabels()['stock'],
                'fromFieldName' => 'stock_from',
                'toFieldName' => 'stock_to',
                'step' => 1,
            ])
        ],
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

    <script src="/js/back/product/list.js"></script>

<?= $this->endSection() ?>