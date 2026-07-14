<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table            = 'reservations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id', 'room_id', 'date', 'time_start', 'time_end', 'purpose',
        'participants', 'notes', 'status', 'checked_in', 'checked_in_at',
        'checked_out', 'checked_out_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'user_id'      => 'required|numeric',
        'room_id'      => 'required|numeric',
        'date'         => 'required|valid_date[Y-m-d]',
        'time_start'   => 'required',
        'time_end'     => 'required',
        'purpose'      => 'required|min_length[3]|max_length[255]',
        'participants' => 'permit_empty|numeric',
        'notes'        => 'permit_empty',
        'status'       => 'required|in_list[pending,approved,rejected,cancelled,checkedin,completed]',
        'checked_in'   => 'permit_empty|in_list[0,1]',
        'checked_out'  => 'permit_empty|in_list[0,1]'
    ];

    /**
     * Get reservations with detailed user and room information.
     */
    public function getDetailedReservations($conditions = [])
    {
        $builder = $this->select('reservations.*, 
                                  users.name as user_name, users.email as user_email, users.nidn_nim as user_id_number, users.role as user_role,
                                  rooms.name as room_name, rooms.code as room_code, rooms.floor as room_floor,
                                  buildings.name as building_name, buildings.code as building_code')
                        ->join('users', 'users.id = reservations.user_id')
                        ->join('rooms', 'rooms.id = reservations.room_id')
                        ->join('buildings', 'buildings.id = rooms.building_id');

        if (!empty($conditions)) {
            $builder->where($conditions);
        }

        return $builder->orderBy('reservations.date', 'DESC')
                       ->orderBy('reservations.time_start', 'ASC')
                       ->findAll();
    }

    /**
     * Get a specific reservation with details.
     */
    public function getDetailedReservation($id)
    {
        return $this->select('reservations.*, 
                              users.name as user_name, users.email as user_email, users.nidn_nim as user_id_number, users.role as user_role,
                              rooms.name as room_name, rooms.code as room_code, rooms.floor as room_floor, rooms.capacity as room_capacity,
                              buildings.name as building_name, buildings.code as building_code, buildings.location as building_location')
                    ->join('users', 'users.id = reservations.user_id')
                    ->join('rooms', 'rooms.id = reservations.room_id')
                    ->join('buildings', 'buildings.id = rooms.building_id')
                    ->find($id);
    }

    /**
     * Check if a room is already reserved at the given date and time range.
     * Excludes a specific reservation ID if editing.
     */
    public function isRoomBooked($roomId, $date, $timeStart, $timeEnd, $excludeReservationId = null)
    {
        $builder = $this->where('room_id', $roomId)
                        ->where('date', $date)
                        ->groupStart()
                            ->whereIn('status', ['pending', 'approved', 'checkedin']) // Conflicting states
                        ->groupEnd();

        // Conflict algorithm: Overlapping time ranges
        // An overlap occurs when: StartTimeA < EndTimeB AND EndTimeA > StartTimeB
        $builder->groupStart()
                    ->groupStart()
                        ->where('time_start <', $timeEnd)
                        ->where('time_end >', $timeStart)
                    ->groupEnd()
                ->groupEnd();

        if ($excludeReservationId !== null) {
            $builder->where('id !=', $excludeReservationId);
        }

        return $builder->countAllResults() > 0;
    }
}
