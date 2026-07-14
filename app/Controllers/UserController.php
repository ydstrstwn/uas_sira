<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->orderBy('role', 'ASC')->findAll();
        return view('admin/users/index', $data);
    }

    public function store()
    {
        $userModel = new UserModel();
        $logModel = new LogModel();

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'nidn_nim' => 'required|min_length[3]|max_length[50]|is_unique[users.nidn_nim]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,staff,dosen,mahasiswa]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $password = $this->request->getPost('password');
        
        $userData = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'nidn_nim' => $this->request->getPost('nidn_nim'),
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => $this->request->getPost('role'),
            'active'   => 1
        ];

        if ($userModel->insert($userData)) {
            $logModel->logActivity(session()->get('id'), 'Create User', 'Created new user: ' . $userData['email'] . ' (' . $userData['role'] . ')');
            return redirect()->to('admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan pengguna.');
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $logModel = new LogModel();

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => "required|valid_email|is_unique[users.email,id,{$id}]",
            'nidn_nim' => "required|min_length[3]|max_length[50]|is_unique[users.nidn_nim,id,{$id}]",
            'role'     => 'required|in_list[admin,staff,dosen,mahasiswa]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userData = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'nidn_nim' => $this->request->getPost('nidn_nim'),
            'role'     => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
            }
            $userData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if ($userModel->update($id, $userData)) {
            $logModel->logActivity(session()->get('id'), 'Update User', 'Updated user ID: ' . $id . ' (' . $userData['email'] . ')');
            return redirect()->to('admin/users')->with('success', 'Pengguna berhasil diperbarui.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengguna.');
    }

    public function delete($id)
    {
        // Prevent deleting self
        if ((int)$id === (int)session()->get('id')) {
            return redirect()->to('admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $logModel = new LogModel();

        $user = $userModel->find($id);
        if ($user && $userModel->delete($id)) {
            $logModel->logActivity(session()->get('id'), 'Delete User', 'Deleted user: ' . $user['email']);
            return redirect()->to('admin/users')->with('success', 'Pengguna berhasil dihapus.');
        }

        return redirect()->to('admin/users')->with('error', 'Gagal menghapus pengguna.');
    }

    public function resetPassword($id)
    {
        $userModel = new UserModel();
        $logModel = new LogModel();

        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $defaultPassword = 'password123';
        $hashed = password_hash($defaultPassword, PASSWORD_BCRYPT);

        // Update bypassing model validation to reset easily
        if ($userModel->db->table('users')->where('id', $id)->update(['password' => $hashed])) {
            $logModel->logActivity(session()->get('id'), 'Reset Password', 'Reset password for user: ' . $user['email']);
            return redirect()->to('admin/users')->with('success', 'Password untuk ' . $user['name'] . ' telah direset menjadi "' . $defaultPassword . '".');
        }

        return redirect()->to('admin/users')->with('error', 'Gagal mereset password.');
    }

    public function toggleActive($id)
    {
        if ((int)$id === (int)session()->get('id')) {
            return redirect()->to('admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $userModel = new UserModel();
        $logModel = new LogModel();

        $user = $userModel->find($id);
        if (!$user) {
            return redirect()->to('admin/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $newStatus = (int)$user['active'] === 1 ? 0 : 1;

        if ($userModel->db->table('users')->where('id', $id)->update(['active' => $newStatus])) {
            $statusText = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
            $logModel->logActivity(session()->get('id'), 'Toggle User Status', 'Toggled status of user ' . $user['email'] . ' to ' . $statusText);
            return redirect()->to('admin/users')->with('success', 'Status pengguna ' . $user['name'] . ' berhasil ' . $statusText . '.');
        }

        return redirect()->to('admin/users')->with('error', 'Gagal mengubah status pengguna.');
    }
}
