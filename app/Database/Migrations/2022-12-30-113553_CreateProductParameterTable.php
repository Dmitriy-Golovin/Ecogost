<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductParameterTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
			'product_parameter_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'auto_increment' => true,
			],
            'product_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => null,
            ],
            'parameter' => [
                'type' => 'TINYINT',
                'constraint' => 1,
            ],
            'value' => [
                'type' => 'DOUBLE',
                // 'constraint' => 11,
            ],
            'measure_unit' => [
                'type' => 'TINYINT',
                'constraint' => 1,
            ],
			'created_at' => [
				'type' => 'INT',
				'constraint' => 11,
			],
			'updated_at' => [
				'type' => 'INT',
				'constraint' => 11,
			],
			'deleted_at' => [
				'type' => 'INT',
				'constraint' => 11,
				'default' => null
			],
		]);

		$this->forge->addKey('product_parameter_id', true);
        $this->forge->addForeignKey('product_id', 'product', 'product_id', 'set null', 'cascade');
		$this->forge->createTable('product_parameter');
    }

    public function down()
    {
        $this->forge->dropTable('product_parameter');
    }
}
