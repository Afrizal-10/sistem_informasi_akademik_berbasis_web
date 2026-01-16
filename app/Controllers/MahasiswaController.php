<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    protected $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    // Index Tampilkan Semua Mahasiswa
    public function index()
    {
        // hanya admin & super admin
        if (!in_array(session()->get('role'), ['admin', 'super_admin'])) {
            return redirect()->to('/login')->with('error', 'Akses ditolak');
        }

        $data['mahasiswas'] = $this->mahasiswaModel->findAll();
        return view('users/mahasiswa', $data);
    }

    // Tambah Mahasiswa
    public function store()
    {
        $this->mahasiswaModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'npm'      => $this->request->getPost('npm'),
            'prodi'    => $this->request->getPost('prodi'),
            'angkatan' => $this->request->getPost('angkatan'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()->to('/users/mahasiswa')
            ->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    // Update Mahasiswa
    public function update()
    {
        $this->mahasiswaModel->update(
            $this->request->getPost('id'),
            [
                'nama'     => $this->request->getPost('nama'),
                'email'    => $this->request->getPost('email'),
                'npm'      => $this->request->getPost('npm'),
                'prodi'    => $this->request->getPost('prodi'),
                'angkatan' => $this->request->getPost('angkatan'),
            ]
        );

        return redirect()->to('/users/mahasiswa')
            ->with('success', 'Mahasiswa berhasil diperbarui');
    }
    // Hapus Mahasiswa
    public function delete($id)
    {
        $this->mahasiswaModel->delete($id);

        return redirect()->to('/users/mahasiswa')
            ->with('success', 'Mahasiswa berhasil dihapus');
    }
}
