<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfilePivotTables extends Migration
{
    public function up()
    {
        // ============ admin_category_profiles ============
        $this->forge->addField([
            'category_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'profile_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey(['category_id', 'profile_id']);
        $this->forge->addKey('profile_id');
        $this->forge->addForeignKey('category_id', 'admin_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('profile_id',  'admin_profiles',   'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('admin_category_profiles');

        // ============ admin_location_profiles ============
        $this->forge->addField([
            'location_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'profile_id'  => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey(['location_id', 'profile_id']);
        $this->forge->addKey('profile_id');
        $this->forge->addForeignKey('location_id', 'admin_locations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('profile_id',  'admin_profiles',  'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('admin_location_profiles');
    }

    public function down()
    {
        $this->forge->dropTable('admin_location_profiles', true);
        $this->forge->dropTable('admin_category_profiles', true);
    }
}
