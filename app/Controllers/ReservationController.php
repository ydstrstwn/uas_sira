<?php

namespace App\Controllers;

use App\Models\ReservationModel;
use App\Models\RoomModel;
use App\Models\LogModel;

class ReservationController extends BaseController
{
    public function index()
    {
        $reservationModel = new ReservationModel();
        $roomModel = new RoomModel();

        $session = session();
        $userId = $session->get('id');
        $role = $session->get('role');

        // Fetch rooms for booking form (only active ones)
        $data['rooms'] = $roomModel->select('rooms.*, buildings.name as building_name')
                                   ->join('buildings', 'buildings.id = rooms.building_id')
                                   ->where('rooms.status', 'active')
                                   ->orderBy('rooms.name', 'ASC')
                                   ->findAll();

        // Fetch reservations based on role
        if (in_array($role, ['admin', 'staff'])) {
            $data['reservations'] = $reservationModel->getDetailedReservations();
        } else {
            $data['reservations'] = $reservationModel->getDetailedReservations(['reservations.user_id' => $userId]);
        }

        return view('reservations/index', $data);
    }

    public function store()
    {
        $reservationModel = new ReservationModel();
        $roomModel = new RoomModel();
        $logModel = new LogModel();

        $session = session();
        $userId = $session->get('id');

        $rules = [
            'room_id'      => 'required|numeric',
            'date'         => 'required|valid_date[Y-m-d]',
            'time_start'   => 'required',
            'time_end'     => 'required',
            'purpose'      => 'required|min_length[3]|max_length[255]',
            'participants' => 'permit_empty|numeric',
            'notes'        => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roomId = $this->request->getPost('room_id');
        $date = $this->request->getPost('date');
        $timeStart = $this->request->getPost('time_start');
        $timeEnd = $this->request->getPost('time_end');

        // 1. Validation: date must not be in the past
        $today = date('Y-m-d');
        if ($date < $today) {
            return redirect()->back()->withInput()->with('error', 'Tanggal reservasi tidak boleh di masa lampau.');
        }

        // 2. Validation: start time must be before end time
        if ($timeStart >= $timeEnd) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        // 3. Validation: Check room status
        $room = $roomModel->find($roomId);
        if (!$room || $room['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Ruangan tidak aktif atau tidak ditemukan.');
        }

        // 4. Validation: Schedule conflict check (Validasi Bentrok Jadwal)
        if ($reservationModel->isRoomBooked($roomId, $date, $timeStart, $timeEnd)) {
            return redirect()->back()->withInput()->with('error', 'Jadwal bentrok! Ruangan ini sudah memiliki reservasi pada tanggal dan jam tersebut.');
        }

        $reservationData = [
            'user_id'      => $userId,
            'room_id'      => $roomId,
            'date'         => $date,
            'time_start'   => $timeStart,
            'time_end'     => $timeEnd,
            'purpose'      => $this->request->getPost('purpose'),
            'participants' => $this->request->getPost('participants') ?: 0,
            'notes'        => $this->request->getPost('notes') ?: '',
            'status'       => 'pending'
        ];

        if ($reservationModel->insert($reservationData)) {
            $resId = $reservationModel->getInsertID();
            $logModel->logActivity($userId, 'Create Reservation', 'Requested room booking: Room ID ' . $roomId . ' for ' . $date . ' (' . $timeStart . '-' . $timeEnd . ')');
            return redirect()->to('reservations')->with('success', 'Pengajuan reservasi berhasil dikirim. Menunggu persetujuan petugas.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal mengajukan reservasi.');
    }

    public function cancel($id)
    {
        $reservationModel = new ReservationModel();
        $logModel = new LogModel();

        $session = session();
        $userId = $session->get('id');
        $role = $session->get('role');

        $reservation = $reservationModel->find($id);
        if (!$reservation) {
            return redirect()->to('reservations')->with('error', 'Reservasi tidak ditemukan.');
        }

        // Check permission: only the owner or an admin/staff can cancel
        if ($reservation['user_id'] != $userId && !in_array($role, ['admin', 'staff'])) {
            return redirect()->to('reservations')->with('error', 'Anda tidak memiliki wewenang untuk membatalkan reservasi ini.');
        }

        // Check if cancellable (only pending or approved)
        if (!in_array($reservation['status'], ['pending', 'approved'])) {
            return redirect()->to('reservations')->with('error', 'Reservasi dengan status ini tidak dapat dibatalkan.');
        }

        if ($reservationModel->update($id, ['status' => 'cancelled'])) {
            $logModel->logActivity($userId, 'Cancel Reservation', 'Cancelled reservation ID: ' . $id);
            return redirect()->to('reservations')->with('success', 'Reservasi berhasil dibatalkan.');
        }

        return redirect()->to('reservations')->with('error', 'Gagal membatalkan reservasi.');
    }

    // Task 8 workflows: Approval list
    public function approvalList()
    {
        $reservationModel = new ReservationModel();
        $data['reservations'] = $reservationModel->getDetailedReservations(['reservations.status' => 'pending']);
        return view('reservations/approval', $data);
    }

    // Approve
    public function approve($id)
    {
        $reservationModel = new ReservationModel();
        $logModel = new LogModel();

        $reservation = $reservationModel->find($id);
        if (!$reservation || $reservation['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Reservasi tidak ditemukan atau tidak dalam status pending.');
        }

        if ($reservationModel->update($id, ['status' => 'approved'])) {
            $logModel->logActivity(session()->get('id'), 'Approve Reservation', 'Approved reservation ID: ' . $id);
            return redirect()->back()->with('success', 'Reservasi berhasil disetujui.');
        }

        return redirect()->back()->with('error', 'Gagal menyetujui reservasi.');
    }

    // Reject
    public function reject($id)
    {
        $reservationModel = new ReservationModel();
        $logModel = new LogModel();

        $reservation = $reservationModel->find($id);
        if (!$reservation || $reservation['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Reservasi tidak ditemukan atau tidak dalam status pending.');
        }

        if ($reservationModel->update($id, ['status' => 'rejected'])) {
            $logModel->logActivity(session()->get('id'), 'Reject Reservation', 'Rejected reservation ID: ' . $id);
            return redirect()->back()->with('success', 'Reservasi ditolak.');
        }

        return redirect()->back()->with('error', 'Gagal menolak reservasi.');
    }

    // Check In
    public function checkin($id)
    {
        $reservationModel = new ReservationModel();
        $logModel = new LogModel();

        $session = session();
        $userId = $session->get('id');
        $role   = $session->get('role');

        $reservation = $reservationModel->find($id);
        if (!$reservation || $reservation['status'] !== 'approved') {
            return redirect()->back()->with('error', 'Check-in hanya dapat dilakukan untuk reservasi yang disetujui.');
        }

        // Hanya pemilik reservasi atau admin/staff yang boleh check-in
        if ($reservation['user_id'] != $userId && !in_array($role, ['admin', 'staff'])) {
            return redirect()->to('reservations')->with('error', 'Anda tidak memiliki wewenang untuk melakukan check-in reservasi ini.');
        }

        $today = date('Y-m-d');
        if ($reservation['date'] !== $today) {
            return redirect()->back()->with('error', 'Check-in hanya dapat dilakukan pada tanggal reservasi (' . $reservation['date'] . ').');
        }

        $checkinData = [
            'status'        => 'checkedin',
            'checked_in'    => 1,
            'checked_in_at' => date('Y-m-d H:i:s')
        ];

        if ($reservationModel->update($id, $checkinData)) {
            $logModel->logActivity(session()->get('id'), 'Check In', 'Checked in for reservation ID: ' . $id);
            return redirect()->back()->with('success', 'Check-in berhasil.');
        }

        return redirect()->back()->with('error', 'Gagal melakukan check-in.');
    }

    // Check Out
    public function checkout($id)
    {
        $reservationModel = new ReservationModel();
        $logModel = new LogModel();

        $session = session();
        $userId = $session->get('id');
        $role   = $session->get('role');

        $reservation = $reservationModel->find($id);
        if (!$reservation || $reservation['status'] !== 'checkedin') {
            return redirect()->back()->with('error', 'Check-out hanya dapat dilakukan setelah check-in.');
        }

        // Hanya pemilik reservasi atau admin/staff yang boleh check-out
        if ($reservation['user_id'] != $userId && !in_array($role, ['admin', 'staff'])) {
            return redirect()->to('reservations')->with('error', 'Anda tidak memiliki wewenang untuk melakukan check-out reservasi ini.');
        }

        $checkoutData = [
            'status'         => 'completed',
            'checked_out'    => 1,
            'checked_out_at' => date('Y-m-d H:i:s')
        ];

        if ($reservationModel->update($id, $checkoutData)) {
            $logModel->logActivity(session()->get('id'), 'Check Out', 'Checked out for reservation ID: ' . $id);
            return redirect()->back()->with('success', 'Check-out berhasil. Reservasi selesai.');
        }

        return redirect()->back()->with('error', 'Gagal melakukan check-out.');
    }

    // Detail view
    public function view($id)
    {
        $reservationModel = new ReservationModel();
        $data['reservation'] = $reservationModel->getDetailedReservation($id);

        if (!$data['reservation']) {
            return redirect()->to('reservations')->with('error', 'Reservasi tidak ditemukan.');
        }

        return view('reservations/view', $data);
    }
}
