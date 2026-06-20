<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'fridge_id', 'type', 'description', 'status',
        'claimed_by', 'completed_at', 'notes',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'fridge_id' => 'required|integer',
        'type'      => 'required|in_list[restock,clean,repair,other]',
        'status'    => 'required|in_list[open,claimed,done]',
    ];

    public function getWithDetails(): array
    {
        return $this->db->table('tasks')
            ->select('tasks.*, fridges.name AS fridge_name, volunteers.name AS claimed_by_name')
            ->join('fridges', 'fridges.id = tasks.fridge_id', 'left')
            ->join('volunteers', 'volunteers.id = tasks.claimed_by', 'left')
            ->orderBy('tasks.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
