<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTableUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
            ],
            'email' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'unique' => true, // Membuat email tidak boleh kembar
            ],
            'password' => [
                'type' => 'VARCHAR',
                'constraint' => '255', // Panjang 255 direkomendasikan untuk menampung password_hash
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);

        // Menentukan primary key
        $this->forge->addKey('id', true);

        // Membuat tabel users
        $this->forge->createTable('users');
    }

    public function down()
    {
        // Menghapus tabel users jika rollback
        $this->forge->dropTable('users');
    }
}
