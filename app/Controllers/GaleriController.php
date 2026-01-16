<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\GaleriModel;

class GaleriController extends BaseController
{
    protected $galeriModel;

    public function __construct()
    {
        $this->galeriModel = new GaleriModel();
    }

    //Untuk Super Admin & Admin
    // Index
    public function index()
    {
        $data = [
            'title'     => 'Galeri',
            'galeri'    => $this->galeriModel->getAllWithMahasiswa(),
            'mahasiswa' => (new \App\Models\MahasiswaModel())->findAll()
        ];

        return view('akademik/galeri', $data);
    }

    // Store
    public function store()
    {
        $mahasiswa_id = $this->request->getPost('mahasiswa_id');
        $judul        = $this->request->getPost('judul');
        $file         = $this->request->getFile('foto');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/galeri', $newName);

            $this->galeriModel->save([
                'mahasiswa_id' => $mahasiswa_id,
                'judul'        => $judul,
                'foto'         => $newName
            ]);

            return redirect()->to('/akademik/galeri')->with('success', 'Foto berhasil diupload.');
        }

        return redirect()->back()->with('error', 'Foto gagal diupload.');
    }

    // Update
    public function update($id)
    {
        $galeri = $this->galeriModel->find($id);
        if (!$galeri) return redirect()->back()->with('error', 'Foto tidak ditemukan.');

        $mahasiswa_id = $this->request->getPost('mahasiswa_id');
        $judul        = $this->request->getPost('judul');
        $file         = $this->request->getFile('foto');

        $dataUpdate = [
            'mahasiswa_id' => $mahasiswa_id,
            'judul'        => $judul
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (file_exists(FCPATH . 'uploads/galeri/' . $galeri['foto'])) {
                unlink(FCPATH . 'uploads/galeri/' . $galeri['foto']);
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/galeri', $newName);
            $dataUpdate['foto'] = $newName;
        }

        $this->galeriModel->update($id, $dataUpdate);
        return redirect()->to('/akademik/galeri')->with('success', 'Foto berhasil diperbarui.');
    }

    // Delete
    public function delete($id)
    {
        $foto = $this->galeriModel->find($id);

        if ($foto) {
            if (file_exists(FCPATH . 'uploads/galeri/' . $foto['foto'])) {
                unlink(FCPATH . 'uploads/galeri/' . $foto['foto']);
            }

            $this->galeriModel->delete($id);
            return redirect()->to('/akademik/galeri')->with('success', 'Foto berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Foto tidak ditemukan.');
    }

    // Untuk Mahasisa (Hanya Lihat Miliknya Sendiri)
    public function galeriMahasiswa()
    {
         $mahasiswa_id = session()->get('mahasiswa_id');

         $data = [
            'title'  => 'Galeri Saya',
            'galeri' => $this->galeriModel->getGaleriByMahasiswa($mahasiswa_id)
        ];

         return view('mahasiswa/galeri', $data);
    }


    public function storeMahasiswa()
    {
        $mahasiswa_id = session()->get('id'); // id mahasiswa login
        $judul        = $this->request->getPost('judul');
        $file         = $this->request->getFile('foto');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/galeri', $newName);

            $this->galeriModel->save([
                'mahasiswa_id' => $mahasiswa_id,
                'judul'        => $judul,
                'foto'         => $newName
            ]);

            return redirect()->to('/mahasiswa/galeri')->with('success', 'Foto berhasil diupload.');
        }

        return redirect()->back()->with('error', 'Foto gagal diupload.');
    }
}
