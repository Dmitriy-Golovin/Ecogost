<?php

namespace App\Forms\back\user;

use App\Forms\BaseForm;
use App\Models\RoleModel;
use App\Models\UserModel;
use App\Libraries\DateAndTime\DateAndTime;
use App\Models\UserRoleModel;

class UserSearchForm extends BaseForm
{
	public $first_name;
	public $last_name;
	public $role;
	public $status;
	public $date_from;
	public $date_to;
	public $deleted_at;

	protected $validationRules = [
		'first_name' => 'permit_empty|string',
		'last_name' => 'permit_empty|string',
		'role' => 'permit_empty|integer|in_list[1,2]',
		'status' => 'permit_empty|integer|in_list[1,2]',
		'deleted_at' => 'permit_empty|integer|in_list[1,2]',
		'date_from' => 'permit_empty|valid_date[d-m-Y]',
		'date_to' => 'permit_empty|valid_date[d-m-Y]',
	];

	public function search()
	{;
		$model = new UserModel();

		$users = $model;
		$users = $users
			->select(UserModel::table() . '.*')
            ->select('roleTable.value as role')
            ->join(UserRoleModel::table() . ' as userRoleTable', 'userRoleTable.user_id = ' . UserModel::table() . '.user_id')
            ->join(RoleModel::table() . ' as roleTable', 'roleTable.role_id = userRoleTable.role_id');

		if (!empty($this->first_name)) {
			$users->like('first_name', $this->first_name);
		}

		if (!empty($this->last_name)) {
			$users->like('last_name', $this->last_name);
		}

		if (!empty($this->role)) {
			$users->where('roleTable.value', $this->role);
		}

		if (!empty($this->status)) {
			$users->where('status', $this->status);
		}

		if (!empty($this->date_from)) {
			$date = DateAndTime::createFromFormat('j-m-Y H:i', $this->date_from . '00:00');
			$users->where(UserModel::table() . '.created_at >=', $date->getTimestamp());
		}

		if (!empty($this->date_to)) {
			$date = DateAndTime::createFromFormat('j-m-Y H:i', $this->date_to . '00:00');
			$users->where(UserModel::table() . '.created_at <=', $date->getTimestamp() + DAY - 1);
		}

		if (!empty($this->deleted_at)) {
			if ((int)$this->deleted_at === UserModel::ACCOUNT_IS_NOT_DELETED) {
				$users->where(UserModel::table() . '.deleted_at', null);
			} else if ((int)$this->deleted_at === UserModel::ACCOUNT_IS_DELETED) {
				$users->where(UserModel::table() . '.deleted_at is not null');
			}
		}
		
		$users = $users->orderBy('user_id', 'ASC')
			->withDeleted()
			->paginate(20, 'default');

		return [
			'searchResult' => $users,
			'pager' => $model->pager,
			'model' => $model,
			'form' => $this,
		];
	}
}