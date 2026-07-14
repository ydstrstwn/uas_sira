<?php

namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table            = 'logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'action', 'description'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Helper method to write system logs.
     */
    public function logActivity($userId, $action, $description)
    {
        return $this->insert([
            'user_id'     => $userId,
            'action'      => $action,
            'description' => $description
        ]);
    }

    /**
     * Get detailed logs with user info.
     */
    public function getDetailedLogs($limit = 100)
    {
        return $this->select('logs.*, users.name as user_name, users.role as user_role, users.email as user_email')
                    ->join('users', 'users.id = logs.user_id', 'left')
                    ->orderBy('logs.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
