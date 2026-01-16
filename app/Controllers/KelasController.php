<?php

namespace App\Controllers;

use App\Models\KelasModel;
use CodeIgniter\Controller;

class KelasController extends Controller
{
    protected $kelasModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
    }

    // Index Tampilkan Semua Kelas
    public function index()
    {
        $kelas = $this->kelasModel->getAll();

        return view('akademik/kelas', [
            'kelas' => $kelas
        ]);
    }

    // Tambah Kelas
    public function create()
    {
        $nama_kelas = $this->request->getPost('nama_kelas');

        if (!$nama_kelas) {
            return redirect()->back()->with('error', 'Nama kelas wajib diisi');
        }

        $this->kelasModel->save([
            'nama_kelas' => $nama_kelas
        ]);

        return redirect()->to('/akademik/kelas')->with('success', 'Kelas berhasil ditambahkan');
    }

    // Update Kelas
    public function update()
    {
        $id         = $this->request->getPost('id');
        $nama_kelas = $this->request->getPost('nama_kelas');

        if (!$id || !$nama_kelas) {
            return redirect()->back()->with('error', 'Semua field wajib diisi');
        }

        $this->kelasModel->update($id, [
            'nama_kelas' => $nama_kelas
        ]);

        return redirect()->to('/akademik/kelas')->with('success', 'Kelas berhasil diupdate');
    }

    // Hapus Kelas
    public function delete($id = null)
    {
        if (!$id) {
            return redirect()->back()->with('error', 'ID kelas tidak valid');
        }

        $kelas = $this->kelasModel->find($id);
        if (!$kelas) {
            return redirect()->back()->with('error', 'Kelas tidak ditemukan');
        }

        $this->kelasModel->delete($id);

        return redirect()->to('/akademik/kelas')->with('success', 'Kelas berhasil dihapus');
    }
}
