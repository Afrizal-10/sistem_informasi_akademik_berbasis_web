<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\KelasModel;
use App\Models\TugasModel;
use App\Models\MahasiswaMataKuliahModel;

class DashboardController extends BaseController
{
    protected $userModel;
    protected $dosenModel;
    protected $mahasiswaModel;
    protected $mataKuliahModel;
    protected $kelasModel;
    protected $mahasiswaMataKuliahModel;

    public function __construct()
    {
        $this->userModel               = new UserModel();
        $this->dosenModel              = new DosenModel();
        $this->mahasiswaModel          = new MahasiswaModel();
        $this->mataKuliahModel         = new MataKuliahModel();
        $this->kelasModel              = new KelasModel();
        $this->mahasiswaMataKuliahModel = new MahasiswaMataKuliahModel();
    }

    // Cek Role
    private function checkRole($role)
    {
        if (!session()->get('logged_in') || session()->get('role') !== $role) {
            return redirect()->to('/login');
        }
        return null;
    }

    // Dashboard Super Admin
    public function superAdmin()
    {
        if ($redirect = $this->checkRole('super_admin')) return $redirect;

        $data = [
            'total_admin'       => $this->userModel->whereIn('role', ['admin'])->countAllResults(),
            'total_dosen'       => $this->dosenModel->countAll(),
            'total_mahasiswa'   => $this->mahasiswaModel->countAll(),
            'total_mata_kuliah' => $this->mataKuliahModel->countAll(),
            'total_kelas'       => $this->kelasModel->countAll(),
        ];

        return view('dashboard/super_admin', $data);
    }

    // Dashboard Admin
    public function admin()
    {
        if ($redirect = $this->checkRole('admin')) return $redirect;

        $data = [
            'total_dosen'       => $this->dosenModel->countAll(),
            'total_mahasiswa'   => $this->mahasiswaModel->countAll(),
            'total_mata_kuliah' => $this->mataKuliahModel->countAll(),
            'total_kelas'       => $this->kelasModel->countAll(),
            'mata_kuliah'       => $this->mataKuliahModel->getWithRelation(),
            'kelas'             => $this->kelasModel->findAll(),
        ];

        return view('dashboard/admin', $data);
    }

    // Dashboard Dosen
    public function dosen()
    {
        if ($redirect = $this->checkRole('dosen')) return $redirect;

        $dosen_id = session()->get('dosen_id');
        $mata_kuliah = $this->mataKuliahModel->getByDosen($dosen_id);
        $total_mata_kuliah = count($mata_kuliah);
        $total_tugas       = (new TugasModel())->countByDosen($dosen_id);

        $kelas_ids   = array_unique(array_column($mata_kuliah, 'kelas_id'));
        $total_kelas = count($kelas_ids);

        return view('dashboard/dosen', [
            'mata_kuliah'       => $mata_kuliah,
            'total_mata_kuliah' => $total_mata_kuliah,
            'total_tugas'       => $total_tugas,
            'total_kelas'       => $total_kelas,
        ]);
    }

    // Menampilkan Halaman Mata Kuliah Dosen
    public function mataKuliahDosen()
    {
        $dosen_id = session()->get('dosen_id');
        $mata_kuliah = $this->mataKuliahModel->getByDosen($dosen_id);

        return view('dosen/mata-kuliah', ['mata_kuliah' => $mata_kuliah]);
    }

    // Menampilkan Halaman Dashboard Mahasiswa
    public function mahasiswa()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'mahasiswa') {
            return redirect()->to('/login');
        }

        $mata_kuliah = $this->mataKuliahModel->getWithRelation();
        $mahasiswa_id = session()->get('mahasiswa_id');

        // ambil mata kuliah yang sudah diambil mahasiswa
        $diambil = $this->mahasiswaMataKuliahModel->getByMahasiswa($mahasiswa_id);
        $diambil_ids = array_column($diambil, 'mata_kuliah_id');

        return view('dashboard/mahasiswa', [
            'mata_kuliah' => $mata_kuliah,
            'diambil_ids' => $diambil_ids,
        ]);
    }

    // Ambil Mata Kuliah
    public function ambilMataKuliah($id)
    {
        $mahasiswaId = session()->get('mahasiswa_id');

        if (!$this->mahasiswaMataKuliahModel->cekSudahAmbil($mahasiswaId, $id)) {
            $this->mahasiswaMataKuliahModel->insert([
                'mahasiswa_id'   => $mahasiswaId,
                'mata_kuliah_id' => $id,
                'created_at'     => date('Y-m-d H:i:s')
            ]);
        }

        // Redirect ke halaman kelas mahasiswa
        return redirect()->to('/mahasiswa/kelas')->with('success', 'Mata kuliah berhasil diambil');
    }

    // Halaman Kelas Mahasiswa
    public function kelasMahasiswa()
    {
        $mahasiswa_id = session()->get('mahasiswa_id');

        // ambil data mata kuliah yang sudah diambil mahasiswa
        $diambil = $this->mahasiswaMataKuliahModel->getByMahasiswa($mahasiswa_id);

        $mata_kuliah = [];
        foreach ($diambil as $mk) {
             $mata_kuliah[] = [
                'id'      => $mk['mata_kuliah_id'], 
                'nama_mk' => $mk['nama_mk'] ?? '-', 
                'kelas'   => $mk['kelas'] ?? '-',   
            ];
        }

         return view('mahasiswa/kelas', [
                     'mata_kuliah' => $mata_kuliah
             ]);
    }

    // Detail Kelas
    public function kelasDetail($mataKuliahId)
    {   
         $mahasiswa_id = session()->get('mahasiswa_id');

         $diambil = $this->mahasiswaMataKuliahModel->cekSudahAmbil($mahasiswa_id, $mataKuliahId);
         if (!$diambil) {
             return redirect()->to('/mahasiswa/kelas')->with('error', 'Anda belum mengambil mata kuliah ini.');
         }

        // Ambil data mata kuliah
         $mata_kuliah = $this->mataKuliahModel->find($mataKuliahId);

         // Ambil tugas
         $tugasModel = new TugasModel();
         $tugas = $tugasModel->where('mata_kuliah_id', $mataKuliahId)
                             ->orderBy('deadline', 'ASC')
                             ->findAll();

        // Ambil data pengumpulan tugas
         $pengumpulanModel = new \App\Models\PengumpulanModel();
         $pengumpulan = [];

         $tugasIds = array_column($tugas, 'id'); // ambil semua id tugas
         if (!empty($tugasIds)) {
         $pengumpulanData = $pengumpulanModel->where('mahasiswa_id', $mahasiswa_id)
                                             ->whereIn('tugas_id', $tugasIds)
                                             ->findAll();

        foreach ($pengumpulanData as $p) {
            $pengumpulan[$p['tugas_id']] = $p;
        }
    }

         return view('mahasiswa/kelas-detail', [
             'mata_kuliah' => $mata_kuliah,
             'tugas'       => $tugas,
             'pengumpulan' => $pengumpulan
    ]);
    }

    // Upload Tugas Mahasiswa
    public function uploadTugas($tugasId)
    {
         $mahasiswaId = session()->get('mahasiswa_id');
         $tugasModel = new TugasModel();
         $pengumpulanModel = new \App\Models\PengumpulanModel();

        // ambil data tugas
         $tugas = $tugasModel->find($tugasId);
         if (!$tugas) {
              return redirect()->back()->with('error', 'Tugas tidak ditemukan.');
            }

        $file = $this->request->getFile('file_tugas');
        if ($file && $file->isValid()) {
        $fileName = $file->getRandomName();
        $file->move(ROOTPATH . 'public/uploads/tugas', $fileName);

        // cek apakah mahasiswa sudah pernah mengumpulkan tugas 
        $existing = $pengumpulanModel->where('tugas_id', $tugasId)
                                     ->where('mahasiswa_id', $mahasiswaId)
                                     ->first();

        if ($existing) {
            // update file lama
            $pengumpulanModel->update($existing['id'], [
                'file_tugas' => $fileName,
                'waktu_upload' => date('Y-m-d H:i:s')
            ]);
        } else {
            // insert baru
            $pengumpulanModel->insert([
                'tugas_id' => $tugasId,
                'mahasiswa_id' => $mahasiswaId,
                'file_tugas' => $fileName,
                'waktu_upload' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    // redirect ke halaman kelas-detail sesuai mata kuliah
    return redirect()->to('/mahasiswa/kelas-detail/' . $tugas['mata_kuliah_id'])
                     ->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function prosesUploadTugas($tugasId)
    {
         $mahasiswa_id = session()->get('mahasiswa_id');

        $file = $this->request->getFile('file_tugas');

         if (!$file->isValid()) {
              return redirect()->back()->with('error', 'File tidak valid.');
            }

         $namaFile = $file->getRandomName();
         $file->move(ROOTPATH . 'public/uploads/pengumpulan', $namaFile);

         $pengumpulanModel = new \App\Models\PengumpulanModel();

         // cek dulu apakah mahasiswa sudah pernah kumpul tugas 
        $existing = $pengumpulanModel->where('tugas_id', $tugasId)
                                     ->where('mahasiswa_id', $mahasiswa_id)
                                     ->first();

    if ($existing) {
        // update file lama
        $pengumpulanModel->update($existing['id'], [
            'file_tugas' => $namaFile,
            'waktu_upload' => date('Y-m-d H:i:s')
        ]);
    } else {
        // insert baru
        $pengumpulanModel->insert([
            'tugas_id'     => $tugasId,
            'mahasiswa_id' => $mahasiswa_id,
            'file_tugas'   => $namaFile,
            'waktu_upload' => date('Y-m-d H:i:s'),
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ]);
    }

    return redirect()->to('/mahasiswa/kelas-detail/' . $tugasId)
                     ->with('success', 'Tugas berhasil dikumpulkan.');
    }
}
