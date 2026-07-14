<?php

namespace App\Controllers;

use App\Models\FacilityModel;
use App\Models\LogModel;

class FacilityController extends BaseController
{
    public function index()
    {
        $facilityModel = new FacilityModel();
        $data['facilities'] = $facilityModel->orderBy('name', 'ASC')->findAll();
        return view('admin/facilities/index', $data);
    }

    public function store()
    {
        $facilityModel = new FacilityModel();
        $logModel = new LogModel();

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[facilities.name]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $facilityData = [
            'name' => $this->request->getPost('name')
        ];

        if ($facilityModel->insert($facilityData)) {
            $logModel->logActivity(session()->get('id'), 'Create Facility', 'Created facility: ' . $facilityData['name']);
            return redirect()->to('admin/facilities')->with('success', 'Fasilitas berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan fasilitas.');
    }

    public function update($id)
    {
        $facilityModel = new FacilityModel();
        $logModel = new LogModel();

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[facilities.name,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $facilityData = [
            'name' => $this->request->getPost('name')
        ];

        if ($facilityModel->update($id, $facilityData)) {
            $logModel->logActivity(session()->get('id'), 'Update Facility', 'Updated facility ID: ' . $id . ' to ' . $facilityData['name']);
            return redirect()->to('admin/facilities')->with('success', 'Fasilitas berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui fasilitas.');
    }

    public function delete($id)
    {
        $facilityModel = new FacilityModel();
        $logModel = new LogModel();

        // Check if facility is associated with any rooms
        $db = \Config\Database::connect();
        $roomCount = $db->table('room_facilities')->where('facility_id', $id)->countAllResults();

        if ($roomCount > 0) {
            return redirect()->to('admin/facilities')->with('error', 'Fasilitas tidak dapat dihapus karena masih dikaitkan dengan ' . $roomCount . ' ruangan.');
        }

        $facility = $facilityModel->find($id);
        if ($facility && $facilityModel->delete($id)) {
            $logModel->logActivity(session()->get('id'), 'Delete Facility', 'Deleted facility: ' . $facility['name']);
            return redirect()->to('admin/facilities')->with('success', 'Fasilitas berhasil dihapus.');
        }

        return redirect()->to('admin/facilities')->with('error', 'Gagal menghapus fasilitas.');
    }
}
