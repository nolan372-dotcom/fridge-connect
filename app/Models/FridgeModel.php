<?php

namespace App\Models;

use CodeIgniter\Model;

class FridgeModel extends Model
{
    protected $table            = 'fridges';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'host_location', 'area', 'status',
        'last_checked_at', 'notes', 'active',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name'          => 'required|max_length[100]',
        'host_location' => 'required|max_length[255]',
        'status'        => 'required|in_list[stocked,low,empty,needs_cleaning,out_of_order]',
    ];
}
