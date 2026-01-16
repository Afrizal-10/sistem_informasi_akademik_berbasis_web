<?php

namespace App\Controllers;

use App\Models\TugasModel;
use App\Models\MataKuliahModel;
use App\Models\DosenModel;
use CodeIgniter\RESTful\ResourceController;

class TugasController extends ResourceController
{
    protected $tugasModel;
    protected $mataKuliahModel;
    protected $dosenModel;

    public function __construct()
    {
        $this->tugasModel      = new TugasModel();
        $this->mataKuliahModel = new MataKuliahModel();
        $this->dosenModel      = new DosenModel();
    }

    // Halaman tugas dosen
    public function tugasDosen()
    {
         $dosenId = session()->get('dosen_id'); 

        // Ambil semua tugas milik dosen
        $tugas = $this->tugasModel->getByDosen($dosenId);

        $mata_kuliah = $this->mataKuliahModel->getByDosen($dosenId);

        return view('dosen/tugas', [
            'tugas' => $tugas,
            'mata_kuliah' => $mata_kuliah
        ]);
    }   


    // Simpan tugas baru
    public function store()
    {
        $postData = $this->request->getPost();
        $file     = $this->request->getFile('file');

        $mata_kuliah_id = $postData['mata_kuliah_id'] ?? null;
        $judul          = $postData['judul'] ?? null;
        $deskripsi      = $postData['deskripsi'] ?? null;
        $deadline       = $postData['deadline'] ?? null;

        if (!$mata_kuliah_id || !$judul || !$deadline) {
            return redirect()->back()->with('error', 'Mata kuliah, judul, dan deadline wajib diisi');
        }

        $fileName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/tugas', $fileName);
        }

        $this->tugasModel->save([
            'mata_kuliah_id' => $mata_kuliah_id,
            'judul'          => $judul,
            'deskripsi'      => $deskripsi,
            'deadline'       => $deadline,
            'file'           => $fileName
        ]);

        return redirect()->to('/dosen/tugas')->with('success', 'Tugas berhasil ditambahkan');
    }

    // Update tugas
    public function update($id = null)
    {
        $tugas = $this->tugasModel->find($id);
        if (!$tugas) {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan');
        }

        $postData = $this->request->getPost();
        $file     = $this->request->getFile('file');

        $mata_kuliah_id = $postData['mata_kuliah_id'] ?? null;
        $judul          = $postData['judul'] ?? null;
        $deskripsi      = $postData['deskripsi'] ?? null;
        $deadline       = $postData['deadline'] ?? null;

        if (!$mata_kuliah_id || !$judul || !$deadline) {
            return redirect()->back()->with('error', 'Mata kuliah, judul, dan deadline wajib diisi');
        }

        $dataUpdate = [
            'mata_kuliah_id' => $mata_kuliah_id,
            'judul'          => $judul,
            'deskripsi'      => $deskripsi,
            'deadline'       => $deadline,
        ];

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move(ROOTPATH . 'public/uploads/tugas', $fileName);
            $dataUpdate['file'] = $fileName;

            if (!empty($tugas['file']) && file_exists(ROOTPATH . 'public/uploads/tugas/' . $tugas['file'])) {
                unlink(ROOTPATH . 'public/uploads/tugas/' . $tugas['file']);
            }
        } else {
            $dataUpdate['file'] = $tugas['file'] ?? null;
        }

        $this->tugasModel->update($id, $dataUpdate);

        return redirect()->to('/dosen/tugas')->with('success', 'Tugas berhasil diupdate');
    }

    // Hapus tugas
    public function delete($id = null)
    {
        $tugas = $this->tugasModel->find($id);
        if (!$tugas) {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan');
        }

        if (!empty($tugas['file']) && file_exists(ROOTPATH . 'public/uploads/tugas/' . $tugas['file'])) {
            unlink(ROOTPATH . 'public/uploads/tugas/' . $tugas['file']);
        }

        $this->tugasModel->delete($id);

        return redirect()->to('/dosen/tugas')->with('success', 'Tugas berhasil dihapus');
    }
}
