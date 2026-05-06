<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminPanelTables extends Migration
{
    public function up()
    {
        // ============ admin_users ============
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM("super_admin","admin","editor")', 'default' => 'admin'],
            'avatar'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('admin_users');

        // ============ admin_categories ============
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'icon'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'color'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'red'],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'status'      => ['type' => 'ENUM("active","inactive")', 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->createTable('admin_categories');

        // ============ admin_locations ============
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'zone'       => ['type' => 'ENUM("north","south","east","west","central")', 'default' => 'central'],
            'sort_order' => ['type' => 'INT', 'default' => 0],
            'status'     => ['type' => 'ENUM("active","inactive")', 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->addKey('zone');
        $this->forge->createTable('admin_locations');

        // ============ admin_profiles ============
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'age'         => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
            'category_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'location_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'phone'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'whatsapp'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'gallery'     => ['type' => 'TEXT', 'null' => true],
            'badge'       => ['type' => 'ENUM("none","NEW","TOP","VIP")', 'default' => 'none'],
            'tone'        => ['type' => 'ENUM("red","amber","rose","orange")', 'default' => 'red'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'height'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'ethnicity'   => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'rate'        => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'is_featured' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_verified' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'  => ['type' => 'INT', 'default' => 0],
            'views'       => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'status'      => ['type' => 'ENUM("active","inactive","draft")', 'default' => 'active'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->addKey('is_featured');
        $this->forge->addKey('category_id');
        $this->forge->addKey('location_id');
        $this->forge->createTable('admin_profiles');

        // ============ admin_blogs ============
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220, 'unique' => true],
            'excerpt'      => ['type' => 'TEXT', 'null' => true],
            'content'      => ['type' => 'LONGTEXT', 'null' => true],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'category'     => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'mins_read'    => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
            'is_featured'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'       => ['type' => 'ENUM("draft","published")', 'default' => 'draft'],
            'published_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->addKey('is_featured');
        $this->forge->createTable('admin_blogs');

        // ============ admin_inquiries ============
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'profile_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'     => ['type' => 'ENUM("new","read","replied","spam")', 'default' => 'new'],
            'notes'      => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('status');
        $this->forge->createTable('admin_inquiries');

        // ============ admin_panel_settings ============
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'setting_key'   => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'setting_value' => ['type' => 'TEXT', 'null' => true],
            'type'          => ['type' => 'ENUM("string","number","boolean","json","html")', 'default' => 'string'],
            'group_name'    => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'general'],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('admin_panel_settings');

        // ============ Seed default admin user (admin@bangaloreweb.local / admin123) ============
        $this->db->table('admin_users')->insert([
            'name'          => 'Super Admin',
            'email'         => 'admin@bangaloreweb.local',
            'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
            'role'          => 'super_admin',
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('admin_panel_settings', true);
        $this->forge->dropTable('admin_inquiries', true);
        $this->forge->dropTable('admin_blogs', true);
        $this->forge->dropTable('admin_profiles', true);
        $this->forge->dropTable('admin_locations', true);
        $this->forge->dropTable('admin_categories', true);
        $this->forge->dropTable('admin_users', true);
    }
}
