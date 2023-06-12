<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangePriceColumnOfProduct extends Migration
{
    public function up()
    {
        $fields = [
            'price' => [
                'name' => 'price',
                'type' => 'DECIMAL',
                'constraint' => '8,2'
            ],
        ];

        $this->forge->modifyColumn('product', $fields);
    }

    public function down()
    {
        $fields = [
            'price' => [
                'name' => 'price',
                'type' => 'DECIMAL',
                'constraint' => '6,2'
            ],
        ];

        $this->forge->modifyColumn('product', $fields);
    }
}
