<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMatrimonialTables extends Migration
{
    public function up()
    {
        // ---------------- users ----------------
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'profile_code'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'unique' => true],
            'name'           => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'          => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'phone'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password_hash'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'gender'         => ['type' => 'ENUM("male","female")', 'null' => true],
            'dob'            => ['type' => 'DATE', 'null' => true],
            'profile_for'    => ['type' => 'ENUM("self","son","daughter","brother","sister","relative")', 'null' => true],
            'religion'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'caste'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'mother_tongue'  => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'marital_status' => ['type' => 'ENUM("never_married","divorced","widowed","awaiting_divorce")', 'default' => 'never_married'],
            'city'           => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Bangalore'],
            'state'          => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Karnataka'],
            'country'        => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'India'],
            'is_verified'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_premium'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'last_login_at'  => ['type' => 'DATETIME', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('gender');
        $this->forge->addKey('religion');
        $this->forge->addKey('city');
        $this->forge->createTable('users');

        // ---------------- profiles (extended) ----------------
        $this->forge->addField([
            'user_id'           => ['type' => 'INT', 'unsigned' => true],
            'about'             => ['type' => 'TEXT', 'null' => true],
            'height_cm'         => ['type' => 'SMALLINT', 'null' => true],
            'weight_kg'         => ['type' => 'SMALLINT', 'null' => true],
            'body_type'         => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'complexion'        => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'physical_status'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'eating_habits'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'drinking_habits'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'smoking_habits'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'education'         => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'education_detail'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'occupation'        => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'employed_in'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'annual_income'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'family_type'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'family_status'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'family_values'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'father_occupation' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'mother_occupation' => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'brothers'          => ['type' => 'TINYINT', 'default' => 0],
            'sisters'           => ['type' => 'TINYINT', 'default' => 0],
            'profile_views'     => ['type' => 'INT', 'default' => 0],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('profiles');

        // ---------------- partner_preferences ----------------
        $this->forge->addField([
            'user_id'        => ['type' => 'INT', 'unsigned' => true],
            'age_min'        => ['type' => 'TINYINT', 'default' => 21],
            'age_max'        => ['type' => 'TINYINT', 'default' => 35],
            'height_min_cm'  => ['type' => 'SMALLINT', 'null' => true],
            'height_max_cm'  => ['type' => 'SMALLINT', 'null' => true],
            'religion'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'caste'          => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'mother_tongue'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'marital_status' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'education'      => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'occupation'     => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'income_min'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'city'           => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'country'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'about'          => ['type' => 'TEXT', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_preferences');

        // ---------------- horoscope ----------------
        $this->forge->addField([
            'user_id'         => ['type' => 'INT', 'unsigned' => true],
            'time_of_birth'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'place_of_birth'  => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'gotra'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'star'            => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'raasi'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'manglik'         => ['type' => 'ENUM("yes","no","partial","unknown")', 'default' => 'unknown'],
            'horoscope_match' => ['type' => 'ENUM("must","good_to_have","not_required")', 'default' => 'good_to_have'],
            'horoscope_file'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('horoscope');

        // ---------------- photos ----------------
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'file_path'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_primary' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_approved'=> ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('photos');

        // ---------------- interests ----------------
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'sender_id'   => ['type' => 'INT', 'unsigned' => true],
            'receiver_id' => ['type' => 'INT', 'unsigned' => true],
            'status'      => ['type' => 'ENUM("pending","accepted","rejected","cancelled")', 'default' => 'pending'],
            'message'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['sender_id', 'receiver_id']);
        $this->forge->addForeignKey('sender_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('receiver_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('interests');

        // ---------------- messages ----------------
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'sender_id'   => ['type' => 'INT', 'unsigned' => true],
            'receiver_id' => ['type' => 'INT', 'unsigned' => true],
            'body'        => ['type' => 'TEXT'],
            'is_read'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['sender_id', 'receiver_id']);
        $this->forge->addForeignKey('sender_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('receiver_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('messages');

        // ---------------- plans ----------------
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'duration_days' => ['type' => 'SMALLINT'],
            'features'      => ['type' => 'TEXT', 'null' => true],
            'is_popular'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'    => ['type' => 'TINYINT', 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('plans');

        // ---------------- subscriptions ----------------
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'unsigned' => true],
            'plan_id'    => ['type' => 'INT', 'unsigned' => true],
            'amount'     => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'starts_at'  => ['type' => 'DATETIME', 'null' => true],
            'expires_at' => ['type' => 'DATETIME', 'null' => true],
            'status'     => ['type' => 'ENUM("active","expired","cancelled","pending")', 'default' => 'pending'],
            'txn_id'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('plan_id', 'plans', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('subscriptions');

        // ---------------- admins ----------------
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 80],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM("super","staff")', 'default' => 'staff'],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'last_login_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('admins');

        // ---------------- blog_posts (SEO content) ----------------
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'title'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'             => ['type' => 'VARCHAR', 'constraint' => 220, 'unique' => true],
            'excerpt'          => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'body'             => ['type' => 'LONGTEXT'],
            'cover_image'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'meta_title'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'meta_description' => ['type' => 'VARCHAR', 'constraint' => 320, 'null' => true],
            'meta_keywords'    => ['type' => 'VARCHAR', 'constraint' => 320, 'null' => true],
            'author'           => ['type' => 'VARCHAR', 'constraint' => 100, 'default' => 'Editorial'],
            'is_published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'published_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('blog_posts');

        // ---------------- testimonials ----------------
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'couple'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'city'       => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'photo'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'quote'      => ['type' => 'TEXT'],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order' => ['type' => 'TINYINT', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('testimonials');

        // ---------------- contact_messages ----------------
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'is_read'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('contact_messages');

        // ---------------- site_settings ----------------
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'key_name'   => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'value_text' => ['type' => 'TEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('site_settings');
    }

    public function down()
    {
        foreach ([
            'site_settings', 'contact_messages', 'testimonials', 'blog_posts',
            'admins', 'subscriptions', 'plans', 'messages', 'interests',
            'photos', 'horoscope', 'partner_preferences', 'profiles', 'users',
        ] as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
