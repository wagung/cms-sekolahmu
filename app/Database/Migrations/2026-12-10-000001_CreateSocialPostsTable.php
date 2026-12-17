<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSocialPostsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'platform'   => ['type' => 'ENUM', 'constraint' => ['Instagram', 'TikTok', 'Facebook', 'YouTube'], 'default' => 'Instagram'],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 180],
            'post_url'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'thumbnail'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'caption'    => ['type' => 'TEXT', 'null' => true],
            'posted_at'  => ['type' => 'DATE', 'null' => true],
            'author_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['platform', 'is_active']);
        $this->forge->createTable('social_posts', true);
    }

    public function down()
    {
        $this->forge->dropTable('social_posts', true);
    }
}
