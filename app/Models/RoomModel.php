<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table            = 'rooms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'code', 'building_id', 'capacity', 'floor', 'photo', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    // Validation
    protected $validationRules      = [
        'name'        => 'required|min_length[3]|max_length[100]',
        'code'        => 'required|min_length[2]|max_length[20]|is_unique[rooms.code,id,{id}]',
        'building_id' => 'required|numeric',
        'capacity'    => 'required|numeric',
        'floor'       => 'required|numeric',
        'photo'       => 'permit_empty|max_length[255]',
        'status'      => 'required|in_list[active,inactive]'
    ];

    /**
     * Get rooms with building details.
     */
    public function getRoomsWithBuilding()
    {
        return $this->select('rooms.*, buildings.name as building_name, buildings.code as building_code')
                    ->join('buildings', 'buildings.id = rooms.building_id')
                    ->findAll();
    }

    /**
     * Get a specific room with building details.
     */
    public function getRoomWithBuilding($id)
    {
        return $this->select('rooms.*, buildings.name as building_name, buildings.code as building_code, buildings.location as building_location')
                    ->join('buildings', 'buildings.id = rooms.building_id')
                    ->find($id);
    }
}
