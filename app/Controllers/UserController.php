<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan halaman admin
    public function admin()
    {
        // hanya super admin boleh akses
        if (session()->get('role') !== 'super_admin') {
            return redirect()->to('/login')->with('error', 'Akses ditolak');
        }

        $data['admins'] = $this->userModel
            ->where('role', 'admin')
            ->findAll();

        return view('users/admin', $data);
    }

    // Menambahkan admin
    public function storeAdmin()
    {
        if (session()->get('role') !== 'super_admin') {
            return redirect()->to('/login');
        }

        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'admin'
        ]);

        return redirect()->to('/users/admin')
            ->with('success', 'Admin berhasil ditambahkan');
    }

    // Update admin
    public function updateAdmin()
    {
        if (session()->get('role') !== 'super_admin') {
            return redirect()->to('/login');
        }

        $this->userModel->update(
            $this->request->getPost('id'),
            [
                'nama'  => $this->request->getPost('nama'),
                'email' => $this->request->getPost('email'),
            ]
        );

        return redirect()->to('/users/admin')
            ->with('success', 'Admin berhasil diperbarui');
    }

    // Delete admin
    public function deleteAdmin($id)
    {
        if (session()->get('role') !== 'super_admin') {
            return redirect()->to('/login');
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users/admin');
        }

        // SUPER ADMIN TIDAK BOLEH DIHAPUS
        if ($user['role'] === 'super_admin') {
            return redirect()->to('/users/admin')
                ->with('error', 'Super Admin tidak bisa dihapus');
        }

        $this->userModel->delete($id);

        return redirect()->to('/users/admin')
            ->with('success', 'Admin berhasil dihapus');
    }
}
