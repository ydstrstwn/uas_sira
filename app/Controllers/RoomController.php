<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\BuildingModel;
use App\Models\FacilityModel;
use App\Models\RoomFacilityModel;
use App\Models\LogModel;

class RoomController extends BaseController
{
    public function index()
    {
        $roomModel = new RoomModel();
        $buildingModel = new BuildingModel();
        $facilityModel = new FacilityModel();
        $roomFacilityModel = new RoomFacilityModel();

        // Get all rooms with building info
        $rooms = $roomModel->getRoomsWithBuilding();

        // For each room, load its facilities
        foreach ($rooms as &$room) {
            $room['facilities'] = $roomFacilityModel->getFacilitiesByRoom($room['id']);
        }

        $data['rooms'] = $rooms;
        $data['buildings'] = $buildingModel->orderBy('name', 'ASC')->findAll();
        $data['facilities'] = $facilityModel->orderBy('name', 'ASC')->findAll();

        return view('admin/rooms/index', $data);
    }

    public function store()
    {
        $roomModel = new RoomModel();
        $roomFacilityModel = new RoomFacilityModel();
        $logModel = new LogModel();

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'code'        => 'required|min_length[2]|max_length[20]|is_unique[rooms.code]',
            'building_id' => 'required|numeric',
            'capacity'    => 'required|numeric',
            'floor'       => 'required|numeric',
            'status'      => 'required|in_list[active,inactive]',
            'photo'       => 'permit_empty|is_image[photo]|max_size[photo,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $photoPath = null;
        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $newName = $photoFile->getRandomName();
            $photoFile->move(ROOTPATH . 'public/uploads/rooms', $newName);
            $photoPath = 'uploads/rooms/' . $newName;
        }

        $roomData = [
            'name'        => $this->request->getPost('name'),
            'code'        => strtoupper($this->request->getPost('code')),
            'building_id' => $this->request->getPost('building_id'),
            'capacity'    => $this->request->getPost('capacity'),
            'floor'       => $this->request->getPost('floor'),
            'photo'       => $photoPath,
            'status'      => $this->request->getPost('status')
        ];

        if ($roomModel->insert($roomData)) {
            $roomId = $roomModel->getInsertID();

            // Sync facilities
            $facilityIds = $this->request->getPost('facilities') ?: [];
            $roomFacilityModel->syncFacilities($roomId, $facilityIds);

            $logModel->logActivity(session()->get('id'), 'Create Room', 'Created room: ' . $roomData['code'] . ' - ' . $roomData['name']);
            return redirect()->to('admin/rooms')->with('success', 'Ruangan berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan ruangan.');
    }

    public function update($id)
    {
        $roomModel = new RoomModel();
        $roomFacilityModel = new RoomFacilityModel();
        $logModel = new LogModel();

        $room = $roomModel->find($id);
        if (!$room) {
            return redirect()->to('admin/rooms')->with('error', 'Ruangan tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'code'        => "required|min_length[2]|max_length[20]|is_unique[rooms.code,id,{$id}]",
            'building_id' => 'required|numeric',
            'capacity'    => 'required|numeric',
            'floor'       => 'required|numeric',
            'status'      => 'required|in_list[active,inactive]',
            'photo'       => 'permit_empty|is_image[photo]|max_size[photo,2048]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roomData = [
            'name'        => $this->request->getPost('name'),
            'code'        => strtoupper($this->request->getPost('code')),
            'building_id' => $this->request->getPost('building_id'),
            'capacity'    => $this->request->getPost('capacity'),
            'floor'       => $this->request->getPost('floor'),
            'status'      => $this->request->getPost('status')
        ];

        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            // Delete old photo if exists
            if (!empty($room['photo']) && file_exists(ROOTPATH . 'public/' . $room['photo'])) {
                @unlink(ROOTPATH . 'public/' . $room['photo']);
            }

            $newName = $photoFile->getRandomName();
            $photoFile->move(ROOTPATH . 'public/uploads/rooms', $newName);
            $roomData['photo'] = 'uploads/rooms/' . $newName;
        }

        if ($roomModel->update($id, $roomData)) {
            // Sync facilities
            $facilityIds = $this->request->getPost('facilities') ?: [];
            $roomFacilityModel->syncFacilities($id, $facilityIds);

            $logModel->logActivity(session()->get('id'), 'Update Room', 'Updated room ID: ' . $id . ' (' . $roomData['code'] . ')');
            return redirect()->to('admin/rooms')->with('success', 'Ruangan berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui ruangan.');
    }

    public function delete($id)
    {
        $roomModel = new RoomModel();
        $roomFacilityModel = new RoomFacilityModel();
        $logModel = new LogModel();

        // Check if room has any active reservations
        $db = \Config\Database::connect();
        $reservationCount = $db->table('reservations')
                              ->where('room_id', $id)
                              ->whereIn('status', ['pending', 'approved', 'checkedin'])
                              ->countAllResults();

        if ($reservationCount > 0) {
            return redirect()->to('admin/rooms')->with('error', 'Ruangan tidak dapat dihapus karena masih memiliki ' . $reservationCount . ' reservasi aktif.');
        }

        $room = $roomModel->find($id);
        if ($room) {
            // Delete associated photo if exists
            if (!empty($room['photo']) && file_exists(ROOTPATH . 'public/' . $room['photo'])) {
                @unlink(ROOTPATH . 'public/' . $room['photo']);
            }

            // Delete associations first
            $roomFacilityModel->where('room_id', $id)->delete();

            // Delete room
            if ($roomModel->delete($id)) {
                $logModel->logActivity(session()->get('id'), 'Delete Room', 'Deleted room: ' . $room['code']);
                return redirect()->to('admin/rooms')->with('success', 'Ruangan berhasil dihapus.');
            }
        }

        return redirect()->to('admin/rooms')->with('error', 'Gagal menghapus ruangan.');
    }
}
