<?php

namespace App\Models;

use CodeIgniter\Model;

class DonationPickupModel extends Model
{
    protected $table            = 'donation_pickups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'donor_name', 'donor_type', 'pickup_location', 'food_description',
        'fridge_id', 'status', 'claimed_by', 'completed_at', 'notes',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'donor_name'       => 'required|max_length[150]',
        'pickup_location'  => 'required|max_length[255]',
        'food_description' => 'required',
        'status'           => 'required|in_list[offered,claimed,delivered]',
    ];
}
