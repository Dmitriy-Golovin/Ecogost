<?php

use App\Libraries\Widgets\Widget;
use App\Models\RoleModel;
use App\Models\UserModel;

?>

<?= $this->extend('back/layouts/main') ?>

<?= $this->section('content') ?>

<?php Widget::listView([
    'model' => $model,
    'result' => $searchResult,
    'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
        'items' => [
            [
                'label' => 'Пользователи',
                'active' => true,
            ],
        ]
    ]),
    'title' => $title,
    'actions' => [
        [
            'label' => 'Добавить пользователя',
            'url' => '/admin/users/create',
            'cssClass' => 'create_entity_button',
        ],
    ],
    'pager' => $pager,
    'columns' => [
        'user_id',
        [
            'label' => 'first_name',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\text_input\TextInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['first_name'],
                'fieldName' => 'first_name',
            ])
        ],
        [
            'label' => 'last_name',
            'style' => 'max-width: 200px',
            'filter' => view_cell('App\Libraries\Cells\text_input\TextInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['last_name'],
                'fieldName' => 'last_name',
            ])
        ],
        'email',
        [
            'label' => 'role',
            'style' => 'max-width: 70px',
            'value' => function ($item) {
                return RoleModel::getRoleLabels()[$item->role];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['role'],
                'fieldName' => 'role',
                'data' => RoleModel::getRoleLabels(),
            ]),
        ],
        [
            'label' => 'status',
            'style' => 'max-width: 70px',
            'value' => function ($item) {
                return UserModel::getStatusLabels()[$item->status];
            },
            'filter' => view_cell('App\Libraries\Cells\select_input\SelectInputCell::renderFilter', [
                'labelValue' => $model::getLabels()['status'],
                'fieldName' => 'status',
                'data' => UserModel::getStatusLabels(),
            ]),
        ],
        [
            'label' => 'buttonActions',
            'style' => 'max-width: 30px',
            'value' => function ($item) {
                $viewButton = anchor('admin/users/details/' . $item->user_id, img([
                        'src' => '/img/eye_icon.png',
                        'class' => 'button_cell_icon'
                    ]), [
                    'class' => 'button_anchor',
                ]);

                $editButton = anchor('admin/users/edit/' . $item->user_id, img([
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

    <script src="/js/back/user/list.js"></script>

<?= $this->endSection() ?>