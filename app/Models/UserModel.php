<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    const ACCEPT_TERMS = 1;
    const NOT_ACCEPT_TERMS = 2;

    const STATUS_ACTIVE = 1;
    const STATUS_BLOCKED = 2;

    const STATUS_ACTIVE_LABEL = 'активный';
    const STATUS_BLOCKED_LABEL = 'заблокированный';

    const ACCOUNT_IS_NOT_DELETED = 1;
    const ACCOUNT_IS_DELETED = 2;

    protected $DBGroup          = 'default';
    protected $table            = 'user';
    protected $primaryKey       = 'user_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'first_name',
        'last_name',
        'email',
        'password_hash',
        'accept_terms',
        'veryfication_token',
        'number_phone',
        'status',
        'token',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'int';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public static function table()
	{
		return 'user';
	}

    public static function getLabels()
    {
        return [
            'user_id' => 'ID',
            'first_name' => 'Имя',
            'last_name' => 'Фамилия',
            'email' => 'Email',
            'password' => 'Пароль',
            'repeat_password' => 'Повторите пароль',
            'role' => 'Роль',
            'status' => 'Статус',
            'created_at' => 'Дата регистрации',
            'deleted_at' => 'Профиль удален',
        ];
    }

    public static function getStatusLabels()
    {
        return [
            self::STATUS_ACTIVE => self::STATUS_ACTIVE_LABEL,
            self::STATUS_BLOCKED => self::STATUS_BLOCKED_LABEL,
        ];
    }

    public static function getAccountDeletedLabel()
	{
		return [
			self::ACCOUNT_IS_NOT_DELETED => 'Нет',
			self::ACCOUNT_IS_DELETED => 'Удален',
		];
	}

    public function getUserData($userId, $withDeleted = false)
    {
        $user = $this
            ->select(self::table() . '.*')
            ->select('roleTable.value as role')
            ->join(UserRoleModel::table() . ' as userRoleTable', 'userRoleTable.user_id = ' . UserModel::table() . '.user_id')
            ->join(RoleModel::table() . ' as roleTable', 'roleTable.role_id = userRoleTable.role_id')
            ->where(self::table() . '.user_id', $userId);

        if ($withDeleted) {
            $user->withDeleted();
        }

        $user = $user->get()->getRowObject();

        return $user;
    }
}
