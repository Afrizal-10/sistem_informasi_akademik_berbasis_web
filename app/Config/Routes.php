<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =========================
// DEFAULT
// =========================
$routes->get('/', fn() => redirect()->to('/login/admin'));

    // LOGIN

    // Admin & Super Admin
    $routes->get('login/admin', 'AuthController::loginAdmin');
    $routes->post('login/admin', 'AuthController::loginProcessAdmin');

    // Dosen & Mahasiswa
    $routes->get('login/user', 'AuthController::loginUser');
    $routes->post('login/user', 'AuthController::loginProcessUser');

    // Logout (umum)
    $routes->get('logout', 'AuthController::logout');

    // Dashboard
    $routes->group('dashboard', ['filter' => 'auth'], function ($routes) {
        $routes->get('super-admin', 'DashboardController::superAdmin');
        $routes->get('admin', 'DashboardController::admin');
        $routes->get('dosen', 'DashboardController::dosen');
        $routes->get('mahasiswa', 'DashboardController::mahasiswa');
    });

    // Dashboard Dosen
    $routes->group('dosen', ['filter' => 'auth'], function ($routes) {
        $routes->get('mata-kuliah', 'DashboardController::mataKuliahDosen');
        $routes->get('tugas', 'TugasController::tugasDosen');
        // pengumpulan tugas
        $routes->get('pengumpulan', 'PengumpulanController::index');
        $routes->post('pengumpulan/nilai/(:num)', 'PengumpulanController::beriNilai/$1');
        $routes->get('pengumpulan/delete/(:num)', 'PengumpulanController::delete/$1');
         // tugas CRUD
         $routes->post('tugas/store', 'TugasController::store');
         $routes->post('tugas/update/(:num)', 'TugasController::update/$1');
         $routes->post('tugas/delete/(:num)', 'TugasController::delete/$1');
    });

    // Dashboard Mahasiswa
    $routes->group('mahasiswa', ['filter' => 'auth'], function($routes) {
        $routes->get('', 'DashboardController::mahasiswa');
        $routes->get('mata-kuliah/ambil/(:num)', 'DashboardController::ambilMataKuliah/$1');
        $routes->get('kelas', 'DashboardController::kelasMahasiswa');
        $routes->get('kelas-detail/(:num)', 'DashboardController::kelasDetail/$1');
        // upload tugas
        $routes->get('tugas/upload/(:num)', 'DashboardController::uploadTugas/$1');
        $routes->post('tugas/upload/(:num)', 'DashboardController::prosesUploadTugas/$1');
        $routes->get('galeri', 'GaleriController::galeriMahasiswa');
    });

    // Akademik
    $routes->group('akademik', ['filter' => 'auth'], function ($routes) {
        // Kelas
        $routes->get('kelas', 'KelasController::index');
        $routes->post('kelas/store', 'KelasController::create');
        $routes->post('kelas/update', 'KelasController::update');
        $routes->post('kelas/delete/(:num)', 'KelasController::delete/$1');
        // mata kuliah
        $routes->get('mata-kuliah', 'MataKuliahController::index');
        $routes->post('mata-kuliah/store', 'MataKuliahController::store');
        $routes->post('mata-kuliah/update', 'MataKuliahController::update');
        $routes->post('mata-kuliah/delete/(:num)', 'MataKuliahController::delete/$1');
        // galeri
        $routes->get('galeri', 'GaleriController::index');          // list galeri
        $routes->post('galeri/store', 'GaleriController::store');   // simpan foto
        $routes->post('galeri/update/(:num)', 'GaleriController::update/$1'); // update foto
        $routes->post('galeri/delete/(:num)', 'GaleriController::delete/$1');  // hapus foto
    });

    // Users
    $routes->group('users', ['filter' => 'auth'], function ($routes) {
        // admin
        $routes->get('admin', 'UserController::admin');
        $routes->post('admin/store', 'UserController::storeAdmin');
        $routes->post('admin/update', 'UserController::updateAdmin');
        $routes->post('admin/delete/(:num)', 'UserController::deleteAdmin/$1');
        // dosen
        $routes->get('dosen', 'DosenController::index');
        $routes->post('dosen/store', 'DosenController::store');
        $routes->post('dosen/update', 'DosenController::update');
        $routes->post('dosen/delete/(:num)', 'DosenController::delete/$1');
        // mahasiswa
        $routes->get('mahasiswa', 'MahasiswaController::index');
        $routes->post('mahasiswa/store', 'MahasiswaController::store');
        $routes->post('mahasiswa/update', 'MahasiswaController::update');
        $routes->post('mahasiswa/delete/(:num)', 'MahasiswaController::delete/$1');
    });

    // Optional Api Test Postmant (JSON)
    $routes->group('api', ['filter' => 'auth'], function ($routes) {
        // admin
        $routes->get('admin', 'UserController::admin');
        $routes->post('admin', 'UserController::storeAdmin');
        // dosen
        $routes->get('dosen', 'UserController::dosen');
        $routes->post('dosen', 'UserController::storeDosen');
        // mahasiswa
        $routes->get('mahasiswa', 'UserController::mahasiswa');
        $routes->post('mahasiswa', 'UserController::storeMahasiswa');
        // tugas
        $routes->get('tugas', 'TugasController::index');
        $routes->get('tugas/(:num)', 'TugasController::show/$1');
        // pengumpulan
        $routes->get('pengumpulan', 'PengumpulanController::index');
        $routes->get('pengumpulan/(:num)', 'PengumpulanController::show/$1');
        $routes->post('pengumpulan', 'PengumpulanController::create');
        $routes->post('pengumpulan/update/(:num)', 'PengumpulanController::update/$1');
        $routes->delete('pengumpulan/(:num)', 'PengumpulanController::delete/$1');
    });
