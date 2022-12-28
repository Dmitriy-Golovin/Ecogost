<?php

namespace App\Forms\back\user;

use App\Forms\BaseForm;
use App\Models\RoleModel;
use App\Models\UserModel;
use App\Models\UserRoleModel;

class UserSaveForm extends BaseForm
{
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';

    public $labels;

    public $user_id;
    public $first_name;
    public $last_name;
    public $email;
    public $password;
    public $repeat_password;
    public $role;

    protected $validationRules = [
        'user_id' => 'permit_empty|integer',
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'email' => 'required|valid_email',
        'password' => 'permit_empty|string|min_length[6]|max_length[24]',
        'repeat_password' => 'permit_empty|string|matches[password]',
        'role' => 'required|integer|in_list[1,2]',
    ];

    protected $cleanValidationRules = false;

	public function __construct()
	{
		parent::__construct();
		$this->labels = UserModel::getLabels();
	}

    public function save()
    {
        $userData = [];

        if ($this->scenario === self::SCENARIO_CREATE) {
            if (empty($this->password) || empty($this->repeat_password)) {
                $this->setError('', 'Введите и повторите пароль');
                return false;
            }

            $userData['password_hash'] = password_hash($this->password, PASSWORD_DEFAULT);
        }

        if ($this->scenario === self::SCENARIO_UPDATE) {
            $userData['user_id'] = $this->user_id;

            if (!empty($this->password)) {
                if (empty($this->repeat_password)) {
                    $this->setError('', 'Введите пароль повторно');
                    return false;
                }

                $userData['password_hash'] = password_hash($this->password, PASSWORD_DEFAULT);
            }
        }

        $userData['first_name'] = $this->first_name;
        $userData['last_name'] = $this->last_name;
        $userData['email'] = $this->email;
        $userData['status'] = UserModel::STATUS_ACTIVE;
        $userData['accept_terms'] = UserModel::ACCEPT_TERMS;
        $userModel = new UserModel();
        $userModel->db->transBegin();

        if (!$userModel->save($userData)) {
            $this->setError('', 'Не удалось сохранить пользователя');
            $userModel->db->transRollback();
            return false;
        }

        $this->user_id = (empty($this->user_id))
            ? $userModel->insertID
            : $this->user_id;

        $roleModel = new RoleModel();
        $role = $roleModel
            ->where('value', $this->role)
            ->first();

        $userRoleModel = new UserRoleModel();
        $userRoleData = [
            'user_id' => $this->user_id,
            'role_id' => $role->role_id,
        ];

        if ($this->scenario === self::SCENARIO_UPDATE) {
            $existUserRole = $userRoleModel
                ->where('user_id', $this->user_id)
                ->first();

            if (!empty($existUserRole)) {
                $userRoleData['user_role_id'] = $existUserRole->user_role_id;
            }
        }

        if (!$userRoleModel->save($userRoleData)) {
            $this->setError('', 'Не удалось сохранить роль');
            $userModel->db->transRollback();
            return false;
        }

        $userModel->db->transCommit();
        return true;
    }
}