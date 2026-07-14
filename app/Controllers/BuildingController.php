<?php

namespace App\Controllers;

use App\Models\BuildingModel;
use App\Models\LogModel;

class BuildingController extends BaseController
{
    public function index()
    {
        $buildingModel = new BuildingModel();
        $data['buildings'] = $buildingModel->orderBy('name', 'ASC')->findAll();
        return view('admin/buildings/index', $data);
    }

    public function store()
    {
        $buildingModel = new BuildingModel();
        $logModel = new LogModel();

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'code'        => 'required|min_length[2]|max_length[10]|is_unique[buildings.code]',
            'location'    => 'required|max_length[255]',
            'description' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $buildingData = [
            'name'        => $this->request->getPost('name'),
            'code'        => strtoupper($this->request->getPost('code')),
            'location'    => $this->request->getPost('location'),
            'description' => $this->request->getPost('description')
        ];

        if ($buildingModel->insert($buildingData)) {
            $logModel->logActivity(session()->get('id'), 'Create Building', 'Created building: ' . $buildingData['code'] . ' - ' . $buildingData['name']);
            return redirect()->to('admin/buildings')->with('success', 'Gedung berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan gedung.');
    }

    public function update($id)
    {
        $buildingModel = new BuildingModel();
        $logModel = new LogModel();

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'code'        => "required|min_length[2]|max_length[10]|is_unique[buildings.code,id,{$id}]",
            'location'    => 'required|max_length[255]',
            'description' => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $buildingData = [
            'name'        => $this->request->getPost('name'),
            'code'        => strtoupper($this->request->getPost('code')),
            'location'    => $this->request->getPost('location'),
            'description' => $this->request->getPost('description')
        ];

        if ($buildingModel->update($id, $buildingData)) {
            $logModel->logActivity(session()->get('id'), 'Update Building', 'Updated building ID: ' . $id . ' (' . $buildingData['code'] . ')');
            return redirect()->to('admin/buildings')->with('success', 'Gedung berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui gedung.');
    }

    public function delete($id)
    {
        $buildingModel = new BuildingModel();
        $logModel = new LogModel();

        // Check if building is in use by any rooms
        $db = \Config\Database::connect();
        $roomCount = $db->table('rooms')->where('building_id', $id)->countAllResults();

        if ($roomCount > 0) {
            return redirect()->to('admin/buildings')->with('error', 'Gedung tidak dapat dihapus karena masih digunakan oleh ' . $roomCount . ' ruangan.');
        }

        $building = $buildingModel->find($id);
        if ($building && $buildingModel->delete($id)) {
            $logModel->logActivity(session()->get('id'), 'Delete Building', 'Deleted building: ' . $building['code']);
            return redirect()->to('admin/buildings')->with('success', 'Gedung berhasil dihapus.');
        }

        return redirect()->to('admin/buildings')->with('error', 'Gagal menghapus gedung.');
    }
}
