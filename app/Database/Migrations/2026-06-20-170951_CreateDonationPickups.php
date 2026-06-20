<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDonationPickups extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'donor_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'donor_type'       => [
                'type'       => 'ENUM',
                'constraint' => ['business', 'individual'],
                'default'    => 'individual',
            ],
            'pickup_location'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'food_description' => ['type' => 'TEXT'],
            'fridge_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'           => [
                'type'       => 'ENUM',
                'constraint' => ['offered', 'claimed', 'delivered'],
                'default'    => 'offered',
            ],
            'claimed_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'completed_at'     => ['type' => 'DATETIME', 'null' => true],
            'notes'            => ['type' => 'TEXT', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('fridge_id', 'fridges', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('claimed_by', 'volunteers', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('donation_pickups');
    }

    public function down(): void
    {
        $this->forge->dropTable('donation_pickups');
    }
}
