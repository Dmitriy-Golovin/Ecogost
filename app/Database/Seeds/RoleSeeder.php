<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\RoleModel;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roleModel = new RoleModel();

        $adminRole = [
            'title' => RoleModel::ROLE_ADMIN_LABEL,
            'value' => RoleModel::ROLE_ADMIN,
        ];

        if (!$roleModel->save($adminRole)) {
            var_dump($roleModel->errors());
        }

        $userRole = [
            'title' => RoleModel::ROLE_USER_LABEL,
            'value' => RoleModel::ROLE_USER,
        ];

        if (!$roleModel->save($userRole)) {
            var_dump(777);
        }
    }
}
