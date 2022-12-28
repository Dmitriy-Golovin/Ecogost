<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    const ROLE_USER = 1;
    const ROLE_ADMIN = 2;

    const ROLE_USER_LABEL = 'пользователь';
    const ROLE_ADMIN_LABEL = 'админ';

    protected $DBGroup          = 'default';
    protected $table            = 'role';
    protected $primaryKey       = 'role_id';
    protected $useAutoIncrement = true;
    protected $insertID         = 0;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'value',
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
		return 'role';
	}

    public static function getRoleLabels()
    {
        return [
            self::ROLE_USER => self::ROLE_USER_LABEL,
            self::ROLE_ADMIN => self::ROLE_ADMIN_LABEL,
        ];
    }
}
