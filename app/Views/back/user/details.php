<?php

use App\Libraries\Widgets\Widget;
use App\Libraries\DateAndTime\DateAndTime;
use App\Models\RoleModel;
use App\Models\UserModel;

$actions = [];

$actions[] = [
	'label' => 'Редактировать',
	'url' => '/admin/users/edit/' . $result->user_id,
	'cssClass' => 'edit_entity_button',
];

if ((int)$user->user_id !== (int)$result->user_id) {
    // if ((int)$result->status === UserModel::STATUS_ACTIVE) {
    //     $actions[] = [
    //         'label' => 'Блокировать',
    //         'url' => '/admin/users/block/' . $result->user_id,
    //         'cssClass' => 'block_entity_button',
    //     ];
    // } else {
    //     $actions[] = [
    //         'label' => 'Разблокировать',
    //         'url' => '/admin/users/unblock/' . $result->user_id,
    //         'cssClass' => 'create_entity_button',
    //     ];
    // }

    if (is_null($result->deleted_at)) {
        $actions[] = [
            'label' => 'Удалить',
            'url' => '/admin/users/delete/' . $result->user_id,
            'cssClass' => 'delete_entity_button',
        ];
    } else {
        $actions[] = [
            'label' => 'Восстановить',
            'url' => '/admin/users/restore/' . $result->user_id,
            'cssClass' => 'create_entity_button',
        ];
    }
}

?>

<?= $this->extend('App\Views\back\layouts\main') ?>

<?= $this->section('content') ?>

	<div class="details_content">

		<?= $this->include('templates/flash_error') ?>

		<?php Widget::detailsView([
			'model' => $model,
			'result' => $result,
			'title' => 'Пользователь: ' . $result->first_name . ' ' . $result->last_name,
			'breadCrumbs' => view_cell('App\Libraries\Cells\bread_crumbs\BreadCrumbsCell::renderBase', [
				'items' => [
					[
						'label' => 'Пользователи',
						'url' => '/admin/users',
					],
					[
						'label' => $result->user_id,
						'active' => true,
					],
				]
			]),
			'actions' => $actions,
			'items' => [
				'user_id',
				'first_name',
				'last_name',
				'email',

				[
					'label' => 'role',
					'value' => function ($result) {
						return RoleModel::getRoleLabels()[$result->role];
					},
				],

				[
					'label' => 'status',
					'value' => function ($result) {
						return UserModel::getStatusLabels()[$result->status];
					}
				],

				[
					'label' => 'deleted_at',
					'value' => function ($result) {
						$value = (is_null($result->deleted_at))
							? UserModel::ACCOUNT_IS_NOT_DELETED
							: UserModel::ACCOUNT_IS_DELETED;

						return UserModel::getAccountDeletedLabel()[$value];
					}
				],

				[
					'label' => 'created_at',
					'value' => function ($result) {
						return DateAndTime::getFullDate($result->created_at, config('App')->mainOffsetSeconds);
					}
				]
			],
		]) ?>

	</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
	<script src="/js/hidInTok.js"></script>
	<script src="/js/back/user/details.js"></script>
<?= $this->endSection() ?>