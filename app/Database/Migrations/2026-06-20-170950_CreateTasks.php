<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTasks extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'fridge_id'    => ['type' => 'INT', 'unsigned' => true],
            'type'         => [
                'type'       => 'ENUM',
                'constraint' => ['restock', 'clean', 'repair', 'other'],
                'default'    => 'restock',
            ],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'status'       => [
                'type'       => 'ENUM',
                'constraint' => ['open', 'claimed', 'done'],
                'default'    => 'open',
            ],
            'claimed_by'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'completed_at' => ['type' => 'DATETIME', 'null' => true],
            'notes'        => ['type' => 'TEXT', 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('fridge_id', 'fridges', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('claimed_by', 'volunteers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('tasks');
    }

    public function down(): void
    {
        $this->forge->dropTable('tasks');
    }
}
