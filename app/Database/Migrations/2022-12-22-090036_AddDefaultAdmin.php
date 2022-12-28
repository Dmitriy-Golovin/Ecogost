<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDefaultAdmin extends Migration
{
    public function up()
    {
        $seeder = \Config\Database::seeder();
        $seeder->call('CreateAdminSeeder');
    }

    public function down()
    {
        return false;
    }
}
