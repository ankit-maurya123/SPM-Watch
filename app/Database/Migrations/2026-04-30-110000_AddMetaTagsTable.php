<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMetaTagsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'page_key'         => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'page_title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'page_url'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'meta_title'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'meta_description' => ['type' => 'TEXT', 'null' => true],
            'meta_keywords'    => ['type' => 'TEXT', 'null' => true],
            'og_image'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'canonical_url'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'robots'           => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'index, follow'],
            'status'           => ['type' => 'ENUM("active","inactive")', 'default' => 'active'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->createTable('admin_meta_tags');
    }

    public function down()
    {
        $this->forge->dropTable('admin_meta_tags', true);
    }
}
