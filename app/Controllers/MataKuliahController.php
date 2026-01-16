<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MataKuliahModel;
use App\Models\KelasModel;
use App\Models\DosenModel;

class MataKuliahController extends BaseController
{
    protected $mataKuliahModel;
    protected $kelasModel;
    protected $dosenModel;

    public function __construct()
    {
        $this->mataKuliahModel = new MataKuliahModel();
        $this->kelasModel      = new KelasModel();
        $this->dosenModel      = new DosenModel();
    }

    // Tampilkan Semua Mata Kuliah
    public function index()
    {
        return view('akademik/mata-kuliah', [
            'mata_kuliah' => $this->mataKuliahModel->getWithRelation(),
            'dosens'      => $this->dosenModel->orderBy('nama', 'ASC')->findAll(),
            'kelas'       => $this->kelasModel->findAll(),
        ]);
    }

    // Tambah Mata Kuliah
    public function store()
    {
        $data = [
            'nama_mk'     => $this->request->getPost('nama_mk'),
            'sks'         => $this->request->getPost('sks'),
            'dosen_id'    => $this->request->getPost('dosen_id'),
            'kelas_id'    => $this->request->getPost('kelas_id'),
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ];

        if (in_array(null, $data, true)) {
            return redirect()->back()->with('error', 'Semua field wajib diisi');
        }

        $this->mataKuliahModel->insert($data);

        return redirect()
            ->to('/akademik/mata-kuliah')
            ->with('success', 'Mata kuliah berhasil ditambahkan');
    }

    // Update Mata Kuliah
    public function update()
    {
        $id = $this->request->getPost('id');

        $data = [
            'nama_mk'     => $this->request->getPost('nama_mk'),
            'sks'         => $this->request->getPost('sks'),
            'dosen_id'    => $this->request->getPost('dosen_id'),
            'kelas_id'    => $this->request->getPost('kelas_id'),
            'hari'        => $this->request->getPost('hari'),
            'jam_mulai'   => $this->request->getPost('jam_mulai'),
            'jam_selesai' => $this->request->getPost('jam_selesai'),
        ];

        if (!$id || in_array(null, $data, true)) {
            return redirect()->back()->with('error', 'Semua field wajib diisi');
        }

        $this->mataKuliahModel->update($id, $data);

        return redirect()
            ->to('/akademik/mata-kuliah')
            ->with('success', 'Mata kuliah berhasil diperbarui');
    }
    // Hapus Mata Kuliah
    public function delete($id = null)
    {
        if (!$id) {
            return redirect()->back()->with('error', 'ID mata kuliah tidak valid');
        }

        if (!$this->mataKuliahModel->find($id)) {
            return redirect()->back()->with('error', 'Mata kuliah tidak ditemukan');
        }

        $this->mataKuliahModel->delete($id);

        return redirect()
            ->to('/akademik/mata-kuliah')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }
}
