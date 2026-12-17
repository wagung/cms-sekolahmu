<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGtkDirectoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'nik' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'gender' => [
                'type'       => 'ENUM',
                'constraint' => ['L', 'P'],
                'default'    => 'L',
            ],
            'gtk_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Guru', 'Tenaga Kependidikan'],
                'default'    => 'Guru',
            ],
            'subject_or_role' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'photo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('nik', true); // NIK sebagai Primary Key
        $this->forge->addKey(['gtk_type', 'is_active']);
        $this->forge->createTable('gtk_directory', true);
    }

    public function down()
    {
        $this->forge->dropTable('gtk_directory', true);
    }
}
