<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFridges extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'host_location'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'area'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'status'          => [
                'type'       => 'ENUM',
                'constraint' => ['stocked', 'low', 'empty', 'needs_cleaning', 'out_of_order'],
                'default'    => 'stocked',
            ],
            'last_checked_at' => ['type' => 'DATETIME', 'null' => true],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'active'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->createTable('fridges');
    }

    public function down(): void
    {
        $this->forge->dropTable('fridges');
    }
}
