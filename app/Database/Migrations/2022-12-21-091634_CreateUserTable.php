<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
			'user_id' => [
				'type' => 'INT',
				'constraint' => 11,
				'auto_increment' => true,
			],
			'first_name' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
			],
			'last_name' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
			],
			'email' => [
				'type' => 'VARCHAR',
				'constraint' => 255
			],
			'password_hash' => [
				'type' => 'VARCHAR',
				'constraint' => 255
			],
			'accept_terms' => [
				'type' => 'TINYINT',
				'constraint' => 1,
			],
			'veryfication_token' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
				'default' => null
			],
			'number_phone' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
				'default' => null,
			],
			'status' => [
				'type' => 'TINYINT',
				'constraint' => 1,
			],
			'token' => [
				'type' => 'VARCHAR',
				'constraint' => 255,
				'default' => null,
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

		$this->forge->addKey('user_id', true);
		$this->forge->createTable('user');
    }

    public function down()
    {
        $this->forge->dropTable('user');
    }
}
