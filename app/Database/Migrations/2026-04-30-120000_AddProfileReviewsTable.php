<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileReviewsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'profile_id' => ['type' => 'INT', 'unsigned' => true],
            'reviewer'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'rating'     => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'message'    => ['type' => 'TEXT'],
            'is_top'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'     => ['type' => 'ENUM("pending","approved","spam")', 'default' => 'approved'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('profile_id');
        $this->forge->addKey('status');
        $this->forge->addKey('rating');
        $this->forge->createTable('profile_reviews');
    }

    public function down()
    {
        $this->forge->dropTable('profile_reviews', true);
    }
}
