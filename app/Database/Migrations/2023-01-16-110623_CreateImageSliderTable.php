<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateImageSliderTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
			'image_slider_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'auto_increment' => true,
			],
            'file_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => null,
            ],
            'type' => [
                'type' => 'TINYINT',
                'constraint' => 3,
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

		$this->forge->addKey('image_slider_id', true);
        $this->forge->addForeignKey('file_id', 'file', 'file_id', 'set null', 'cascade');
		$this->forge->createTable('image_slider');
    }

    public function down()
    {
        $this->forge->dropTable('image_slider');
    }
}
