<?php

namespace App\Models;

use CodeIgniter\Model;

class FacilityModel extends Model
{
    protected $table            = 'facilities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules      = [
        'name' => 'required|min_length[2]|max_length[100]|is_unique[facilities.name,id,{id}]'
    ];
}
