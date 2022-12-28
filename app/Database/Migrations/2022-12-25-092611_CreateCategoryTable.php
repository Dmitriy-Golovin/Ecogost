<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCategoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
			'category_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'auto_increment' => true,
			],
			'parent_id' => [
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

		$this->forge->addKey('category_id', true);
        $this->forge->addForeignKey('parent_id', 'category', 'category_id');
		$this->forge->createTable('category');
    }

    public function down()
    {
        $this->forge->dropTable('category');
    }
}
