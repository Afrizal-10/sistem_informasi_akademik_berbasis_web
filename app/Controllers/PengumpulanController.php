<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengumpulanModel;
use App\Models\MataKuliahModel;
use App\Models\TugasModel;

class PengumpulanController extends BaseController
{
    protected $pengumpulanModel;
    protected $mataKuliahModel;
    protected $tugasModel;

    public function __construct()
    {
        $this->pengumpulanModel = new PengumpulanModel();
        $this->mataKuliahModel  = new MataKuliahModel();
        $this->tugasModel       = new TugasModel();
    }

    // Cek Role
    private function checkRole($role)
    {
        if (!session()->get('logged_in') || session()->get('role') !== $role) {
            return redirect()->to('/login');
        }
        return null;
    }

    // Index Tampilkan Semua Pengumpulan
    public function index()
    {
        if ($redirect = $this->checkRole('dosen')) return $redirect;

        $dosen_id = session()->get('dosen_id');

        // Ambil semua mata kuliah dosen
        $mataKuliah = $this->mataKuliahModel->getByDosen($dosen_id);
        $mataKuliahIds = array_column($mataKuliah, 'id');

        // Ambil semua pengumpulan tugas untuk mata kuliah dosen
        $pengumpulan = $this->pengumpulanModel
                            ->select('pengumpulan.*, mahasiswa.nama, mahasiswa.npm, tugas.judul as tugas_judul')
                            ->join('mahasiswa', 'mahasiswa.id = pengumpulan.mahasiswa_id')
                            ->join('tugas', 'tugas.id = pengumpulan.tugas_id')
                            ->whereIn('tugas.mata_kuliah_id', $mataKuliahIds)
                            ->orderBy('tugas.deadline', 'ASC')
                            ->findAll();

        return view('dosen/pengumpulan', [
            'pengumpulan' => $pengumpulan
        ]);
    }

    // Beri Nilai dan Catatan
    public function beriNilai($pengumpulanId)
    {
        if ($redirect = $this->checkRole('dosen')) return $redirect;

        $nilai = $this->request->getPost('nilai');
        $catatan = $this->request->getPost('catatan');

        $this->pengumpulanModel->update($pengumpulanId, [
            'nilai' => $nilai,
            'catatan' => $catatan,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Nilai dan catatan berhasil disimpan');
    }

    // Delete
    public function delete($id)
    {
        if ($redirect = $this->checkRole('dosen')) return $redirect;

        $pengumpulan = $this->pengumpulanModel->find($id);
        if (!$pengumpulan) {
            return redirect()->back()->with('error', 'Data pengumpulan tidak ditemukan.');
        }

        // Hapus file fisik dulu kalau ada
        if (!empty($pengumpulan['file_tugas']) && file_exists(ROOTPATH . 'public/uploads/tugas/' . $pengumpulan['file_tugas'])) {
            unlink(ROOTPATH . 'public/uploads/tugas/' . $pengumpulan['file_tugas']);
        }

        // Hapus record di database
        $this->pengumpulanModel->delete($id);

          return redirect()->back()->with('success', 'Pengumpulan tugas berhasil dihapus.');
    }
}
