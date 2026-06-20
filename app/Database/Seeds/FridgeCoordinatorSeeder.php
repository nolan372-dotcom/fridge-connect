<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FridgeCoordinatorSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        // ── Fridges ──────────────────────────────────────────────────────────
        // Based on Funky Town Fridge's Fort Worth network locations.
        $fridges = [
            [
                'name'            => 'Near Southside Fridge',
                'host_location'   => 'Fixture Coffee, 1308 Lipscomb St',
                'area'            => 'Near Southside',
                'status'          => 'low',
                'last_checked_at' => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'notes'           => 'Hosted by Fixture Coffee. High traffic on weekends.',
                'active'          => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'name'            => 'Stop Six Fridge',
                'host_location'   => 'Cavile Place Community Center, 5200 Ramey Ave',
                'area'            => 'Stop Six',
                'status'          => 'empty',
                'last_checked_at' => date('Y-m-d H:i:s', strtotime('-7 hours')),
                'notes'           => 'Very high demand neighborhood. Restocked Tue/Thu/Sat ideally.',
                'active'          => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'name'            => 'Polytechnic Fridge',
                'host_location'   => 'Taqueria Los Compadres, 2600 Rosedale Ave',
                'area'            => 'Polytechnic',
                'status'          => 'stocked',
                'last_checked_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'notes'           => null,
                'active'          => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'name'            => 'Handley Fridge',
                'host_location'   => 'Handley Meadowbrook Community Center, 6201 Beaty St',
                'area'            => 'Handley',
                'status'          => 'needs_cleaning',
                'last_checked_at' => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'notes'           => 'Spill reported this morning. Needs wipe-down before restocking.',
                'active'          => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'name'            => 'Diamond Hill Fridge',
                'host_location'   => 'Diamond Hill Community Center, 1701 NW 37th St',
                'area'            => 'Diamond Hill',
                'status'          => 'out_of_order',
                'last_checked_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'notes'           => 'Compressor making noise. Repair ticket open.',
                'active'          => 1,
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ];

        $this->db->table('fridges')->insertBatch($fridges);

        // ── Volunteers ────────────────────────────────────────────────────────
        $volunteers = [
            [
                'name'       => 'Maria Gonzalez',
                'email'      => 'maria.g@example.com',
                'phone'      => '817-555-0101',
                'status'     => 'active',
                'notes'      => 'Has a truck. Available Tue/Thu/Sat mornings.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'DeShawn Williams',
                'email'      => 'deshawn.w@example.com',
                'phone'      => '817-555-0102',
                'status'     => 'active',
                'notes'      => 'Stop Six area. Prefers cleaning tasks.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Priya Nair',
                'email'      => 'priya.n@example.com',
                'phone'      => '817-555-0103',
                'status'     => 'active',
                'notes'      => 'Works near Near Southside. Flexible schedule.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Carlos Reyes',
                'email'      => 'carlos.r@example.com',
                'phone'      => '817-555-0104',
                'status'     => 'active',
                'notes'      => 'Handyman skills. Good for repair tasks.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name'       => 'Tomoko Bell',
                'email'      => 'tomoko.b@example.com',
                'phone'      => '817-555-0105',
                'status'     => 'inactive',
                'notes'      => 'On leave until July.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $this->db->table('volunteers')->insertBatch($volunteers);

        // Look up inserted IDs
        $fridgeIds    = array_column($this->db->table('fridges')->get()->getResultArray(), 'id', 'name');
        $volunteerIds = array_column($this->db->table('volunteers')->get()->getResultArray(), 'id', 'name');

        // ── Tasks ─────────────────────────────────────────────────────────────
        $tasks = [
            // Open tasks
            [
                'fridge_id'    => $fridgeIds['Near Southside Fridge'],
                'type'         => 'restock',
                'description'  => 'Running low on produce and bread. Bring whatever you can.',
                'status'       => 'open',
                'claimed_by'   => null,
                'completed_at' => null,
                'notes'        => null,
                'created_at'   => date('Y-m-d H:i:s', strtotime('-4 hours')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-4 hours')),
            ],
            [
                'fridge_id'    => $fridgeIds['Stop Six Fridge'],
                'type'         => 'restock',
                'description'  => 'Fridge is empty. Priority restock needed ASAP.',
                'status'       => 'open',
                'claimed_by'   => null,
                'completed_at' => null,
                'notes'        => 'Protein items especially needed.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-6 hours')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-6 hours')),
            ],
            [
                'fridge_id'    => $fridgeIds['Diamond Hill Fridge'],
                'type'         => 'repair',
                'description'  => 'Compressor making rattling noise. May need a service call.',
                'status'       => 'open',
                'claimed_by'   => null,
                'completed_at' => null,
                'notes'        => 'Check if it needs professional repair or just a reset.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-2 days')),
            ],
            // Claimed tasks
            [
                'fridge_id'    => $fridgeIds['Handley Fridge'],
                'type'         => 'clean',
                'description'  => 'Spill on bottom shelf. Full wipe-down needed.',
                'status'       => 'claimed',
                'claimed_by'   => $volunteerIds['DeShawn Williams'],
                'completed_at' => null,
                'notes'        => null,
                'created_at'   => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'fridge_id'    => $fridgeIds['Stop Six Fridge'],
                'type'         => 'restock',
                'description'  => 'Bring dairy and shelf-stable items.',
                'status'       => 'claimed',
                'claimed_by'   => $volunteerIds['Maria Gonzalez'],
                'completed_at' => null,
                'notes'        => 'Maria confirmed pickup at 3 PM.',
                'created_at'   => date('Y-m-d H:i:s', strtotime('-8 hours')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            // Done tasks
            [
                'fridge_id'    => $fridgeIds['Polytechnic Fridge'],
                'type'         => 'restock',
                'description'  => 'Full restock after weekend rush.',
                'status'       => 'done',
                'claimed_by'   => $volunteerIds['Priya Nair'],
                'completed_at' => date('Y-m-d H:i:s', strtotime('-1 hour')),
                'notes'        => null,
                'created_at'   => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-1 hour')),
            ],
            [
                'fridge_id'    => $fridgeIds['Near Southside Fridge'],
                'type'         => 'clean',
                'description'  => 'Routine monthly deep clean.',
                'status'       => 'done',
                'claimed_by'   => $volunteerIds['DeShawn Williams'],
                'completed_at' => date('Y-m-d H:i:s', strtotime('-3 days')),
                'notes'        => null,
                'created_at'   => date('Y-m-d H:i:s', strtotime('-4 days')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
            [
                'fridge_id'    => $fridgeIds['Diamond Hill Fridge'],
                'type'         => 'repair',
                'description'  => 'Door seal was loose — reattached with new adhesive.',
                'status'       => 'done',
                'claimed_by'   => $volunteerIds['Carlos Reyes'],
                'completed_at' => date('Y-m-d H:i:s', strtotime('-1 week')),
                'notes'        => null,
                'created_at'   => date('Y-m-d H:i:s', strtotime('-8 days')),
                'updated_at'   => date('Y-m-d H:i:s', strtotime('-1 week')),
            ],
        ];

        $this->db->table('tasks')->insertBatch($tasks);

        // ── Donation Pickups ──────────────────────────────────────────────────
        $pickups = [
            // Offered (pending claim)
            [
                'donor_name'       => 'HEB on Berry',
                'donor_type'       => 'business',
                'pickup_location'  => '4600 S Hulen St, Fort Worth',
                'food_description' => 'Day-old bakery items and deli salads — approximately 3 boxes.',
                'fridge_id'        => $fridgeIds['Near Southside Fridge'],
                'status'           => 'offered',
                'claimed_by'       => null,
                'completed_at'     => null,
                'notes'            => 'Available for pickup after 6 PM today. Ask for the manager.',
                'created_at'       => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            [
                'donor_name'       => 'Marisol Vega',
                'donor_type'       => 'individual',
                'pickup_location'  => '1423 E Rosedale St, Fort Worth',
                'food_description' => 'Canned goods from pantry cleanout — about 2 grocery bags.',
                'fridge_id'        => null,
                'status'           => 'offered',
                'claimed_by'       => null,
                'completed_at'     => null,
                'notes'            => 'She can leave bags on porch if volunteer calls ahead.',
                'created_at'       => date('Y-m-d H:i:s', strtotime('-5 hours')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-5 hours')),
            ],
            // Claimed
            [
                'donor_name'       => 'Birdcafe Restaurant',
                'donor_type'       => 'business',
                'pickup_location'  => '1336 W Magnolia Ave, Fort Worth',
                'food_description' => 'Surplus prepared food — soups and sandwiches from Sunday brunch.',
                'fridge_id'        => $fridgeIds['Stop Six Fridge'],
                'status'           => 'claimed',
                'claimed_by'       => $volunteerIds['Maria Gonzalez'],
                'completed_at'     => null,
                'notes'            => 'Must pick up by 2 PM or they discard.',
                'created_at'       => date('Y-m-d H:i:s', strtotime('-3 hours')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-30 minutes')),
            ],
            // Delivered
            [
                'donor_name'       => 'Whole Foods Market (University)',
                'donor_type'       => 'business',
                'pickup_location'  => '801 E Lamar Blvd, Arlington',
                'food_description' => 'Imperfect produce — two flats of mixed fruit and vegetables.',
                'fridge_id'        => $fridgeIds['Polytechnic Fridge'],
                'status'           => 'delivered',
                'claimed_by'       => $volunteerIds['Priya Nair'],
                'completed_at'     => date('Y-m-d H:i:s', strtotime('-2 hours')),
                'notes'            => null,
                'created_at'       => date('Y-m-d H:i:s', strtotime('-1 day')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-2 hours')),
            ],
            [
                'donor_name'       => 'James & Linda Okafor',
                'donor_type'       => 'individual',
                'pickup_location'  => '3207 Morningside Ave, Fort Worth',
                'food_description' => 'Homemade tamales (4 dozen, frozen) and rice.',
                'fridge_id'        => $fridgeIds['Near Southside Fridge'],
                'status'           => 'delivered',
                'claimed_by'       => $volunteerIds['DeShawn Williams'],
                'completed_at'     => date('Y-m-d H:i:s', strtotime('-3 days')),
                'notes'            => null,
                'created_at'       => date('Y-m-d H:i:s', strtotime('-4 days')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-3 days')),
            ],
        ];

        $this->db->table('donation_pickups')->insertBatch($pickups);
    }
}
