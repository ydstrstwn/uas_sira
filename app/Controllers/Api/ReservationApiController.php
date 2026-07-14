<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ReservationModel;
use App\Models\RoomModel;
use App\Models\LogModel;

class ReservationApiController extends ResourceController
{
    protected $modelName = 'App\Models\ReservationModel';
    protected $format    = 'json';

    /**
     * GET /api/reservations
     * List all reservations.
     */
    public function index()
    {
        $reservations = $this->model->getDetailedReservations();
        return $this->respond([
            'status'  => 200,
            'message' => 'Reservations retrieved successfully',
            'data'    => $reservations
        ]);
    }

    /**
     * GET /api/reservations/(:num)
     * Get specific reservation.
     */
    public function show($id = null)
    {
        $reservation = $this->model->getDetailedReservation($id);
        if (!$reservation) {
            return $this->failNotFound('Reservation not found with ID: ' . $id);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Reservation details retrieved',
            'data'    => $reservation
        ]);
    }

    /**
     * POST /api/reservations
     * Create a new reservation.
     */
    public function create()
    {
        $roomModel = new RoomModel();
        $logModel = new LogModel();

        // Support both JSON input and raw POST input
        $input = $this->request->getJSON(true) ?: $this->request->getPost();

        // Validation rules
        $rules = [
            'user_id'      => 'required|numeric',
            'room_id'      => 'required|numeric',
            'date'         => 'required|valid_date[Y-m-d]',
            'time_start'   => 'required',
            'time_end'     => 'required',
            'purpose'      => 'required|min_length[3]|max_length[255]',
            'participants' => 'permit_empty|numeric'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userId = $input['user_id'];
        $roomId = $input['room_id'];
        $date = $input['date'];
        $timeStart = $input['time_start'];
        $timeEnd = $input['time_end'];

        // 1. Validation: date in past
        if ($date < date('Y-m-d')) {
            return $this->fail('Tanggal reservasi tidak boleh di masa lampau.', 400);
        }

        // 2. Validation: start >= end time
        if ($timeStart >= $timeEnd) {
            return $this->fail('Jam selesai harus setelah jam mulai.', 400);
        }

        // 3. Validation: check room status
        $room = $roomModel->find($roomId);
        if (!$room || $room['status'] !== 'active') {
            return $this->fail('Ruangan tidak aktif atau tidak ditemukan.', 400);
        }

        // 4. Validation: check conflict
        if ($this->model->isRoomBooked($roomId, $date, $timeStart, $timeEnd)) {
            return $this->fail('Jadwal bentrok! Ruangan sudah dipesan pada waktu tersebut.', 409);
        }

        $reservationData = [
            'user_id'      => $userId,
            'room_id'      => $roomId,
            'date'         => $date,
            'time_start'   => $timeStart,
            'time_end'     => $timeEnd,
            'purpose'      => $input['purpose'],
            'participants' => isset($input['participants']) ? $input['participants'] : 0,
            'notes'        => isset($input['notes']) ? $input['notes'] : '',
            'status'       => 'pending'
        ];

        if ($this->model->insert($reservationData)) {
            $insertedId = $this->model->getInsertID();
            $logModel->logActivity($userId, 'API Create Reservation', 'Created reservation ID: ' . $insertedId . ' via REST API');
            
            return $this->respondCreated([
                'status'  => 201,
                'message' => 'Reservation created successfully',
                'id'      => $insertedId,
                'data'    => $reservationData
            ]);
        }

        return $this->fail('Failed to create reservation', 500);
    }

    /**
     * PUT /api/reservations/(:num)
     * Update an existing reservation.
     */
    public function update($id = null)
    {
        $logModel = new LogModel();
        $reservation = $this->model->find($id);

        if (!$reservation) {
            return $this->failNotFound('Reservation not found with ID: ' . $id);
        }

        $input = $this->request->getJSON(true) ?: $this->request->getRawInput();

        // Extract and merge data
        $date = isset($input['date']) ? $input['date'] : $reservation['date'];
        $timeStart = isset($input['time_start']) ? $input['time_start'] : $reservation['time_start'];
        $timeEnd = isset($input['time_end']) ? $input['time_end'] : $reservation['time_end'];
        $roomId = isset($input['room_id']) ? $input['room_id'] : $reservation['room_id'];
        $status = isset($input['status']) ? $input['status'] : $reservation['status'];

        // Validation rules for update
        $rules = [];
        if (isset($input['date'])) $rules['date'] = 'valid_date[Y-m-d]';
        if (isset($input['participants'])) $rules['participants'] = 'numeric';
        if (isset($input['status'])) $rules['status'] = 'in_list[pending,approved,rejected,cancelled,checkedin,completed]';

        if (!empty($rules) && !$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Conflict check if time, date, or room changed
        if (isset($input['date']) || isset($input['time_start']) || isset($input['time_end']) || isset($input['room_id'])) {
            if ($this->model->isRoomBooked($roomId, $date, $timeStart, $timeEnd, $id)) {
                return $this->fail('Jadwal bentrok! Perubahan waktu bentrok dengan reservasi lain.', 409);
            }
        }

        $updateData = [];
        $fields = ['room_id', 'date', 'time_start', 'time_end', 'purpose', 'participants', 'notes', 'status'];
        foreach ($fields as $field) {
            if (isset($input[$field])) {
                $updateData[$field] = $input[$field];
            }
        }

        if ($this->model->update($id, $updateData)) {
            $logModel->logActivity($reservation['user_id'], 'API Update Reservation', 'Updated reservation ID: ' . $id . ' via REST API');
            
            return $this->respond([
                'status'  => 200,
                'message' => 'Reservation updated successfully',
                'data'    => array_merge($reservation, $updateData)
            ]);
        }

        return $this->fail('Failed to update reservation', 500);
    }

    /**
     * DELETE /api/reservations/(:num)
     * Delete / Cancel a reservation.
     */
    public function delete($id = null)
    {
        $logModel = new LogModel();
        $reservation = $this->model->find($id);

        if (!$reservation) {
            return $this->failNotFound('Reservation not found with ID: ' . $id);
        }

        // Instead of physical deletion, we mark it as cancelled for data consistency
        if ($this->model->update($id, ['status' => 'cancelled'])) {
            $logModel->logActivity($reservation['user_id'], 'API Cancel Reservation', 'Cancelled reservation ID: ' . $id . ' via REST API');
            
            return $this->respond([
                'status'  => 200,
                'message' => 'Reservation cancelled successfully',
                'id'      => $id
            ]);
        }

        return $this->fail('Failed to cancel reservation', 500);
    }
}
