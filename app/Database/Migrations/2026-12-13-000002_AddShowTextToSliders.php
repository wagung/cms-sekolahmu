<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddShowTextToSliders extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('show_text', 'sliders')) {
            $this->forge->addColumn('sliders', [
                'show_text' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'after'      => 'is_active',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('show_text', 'sliders')) {
            $this->forge->dropColumn('sliders', 'show_text');
        }
    }
}
