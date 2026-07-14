<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomFacilityModel extends Model
{
    protected $table            = 'room_facilities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['room_id', 'facility_id'];

    protected $useTimestamps = false;

    /**
     * Get facilities by room ID.
     */
    public function getFacilitiesByRoom($roomId)
    {
        return $this->select('facilities.*')
                    ->join('facilities', 'facilities.id = room_facilities.facility_id')
                    ->where('room_facilities.room_id', $roomId)
                    ->findAll();
    }

    /**
     * Sync room facilities.
     */
    public function syncFacilities($roomId, array $facilityIds)
    {
        // Delete existing associations
        $this->where('room_id', $roomId)->delete();

        // Insert new ones
        if (!empty($facilityIds)) {
            $data = [];
            foreach ($facilityIds as $facilityId) {
                $data[] = [
                    'room_id'     => $roomId,
                    'facility_id' => $facilityId
                ];
            }
            $this->insertBatch($data);
        }
    }
}
