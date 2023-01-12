<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
			'product_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'auto_increment' => true,
			],
			'category_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'default' => null,
			],
            'title' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
			],
            'description' => [
				'type' => 'TEXT',
			],
			'status' => [
				'type' => 'TINYINT',
				'constraint' => 1,
			],
            'price' => [
                'type' => 'DECIMAL',
                'constraint' => '6,2',
            ],
            'stock' => [
                'type' => 'INT',
                'constraint' => 11,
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

		$this->forge->addKey('product_id', true);
		$this->forge->addForeignKey('category_id', 'category', 'category_id', 'set null', 'set null');
		$this->forge->createTable('product');
    }

    public function down()
    {
        $this->forge->dropTable('product');
    }
}
