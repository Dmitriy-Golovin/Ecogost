<?php

namespace App\Database\Seeds;

use App\Models\RoleModel;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use CodeIgniter\Database\Seeder;

class CreateAdminSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        $admin = [
            'first_name' => getenv('admin.first_name'),
            'last_name' => getenv('admin.last_name'),
            'email' => getenv('admin.email'),
            'password_hash' => password_hash(getenv('admin.password'), PASSWORD_DEFAULT),
            'accept_terms' => UserModel::ACCEPT_TERMS,
            'status' => UserModel::STATUS_ACTIVE,
        ];

        if (!$userModel->save($admin)) {
            var_dump($userModel->errors());
        }

        $userId = $userModel->insertID;

        $roleModel = new RoleModel();
        $roleAdmin = $roleModel
            ->where('value', RoleModel::ROLE_ADMIN)
            ->first();

        $userRoleModel = new UserRoleModel();
        $adminRole = [
            'user_id' => $userId,
            'role_id' => $roleAdmin->role_id,
        ];

        if (!$userRoleModel->save($adminRole)) {
            var_dump($userRoleModel->errors());
        }
    }
}
