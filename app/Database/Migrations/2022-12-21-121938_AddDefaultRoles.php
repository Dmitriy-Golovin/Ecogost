<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDefaultRoles extends Migration
{
    public function up()
    {
        $seeder = \Config\Database::seeder();
        $seeder->call('RoleSeeder');
    }

    public function down()
    {
        return false;
    }
}
